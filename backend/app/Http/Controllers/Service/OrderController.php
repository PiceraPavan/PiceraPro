<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\InstructionField;
use App\Models\InstructionSetting;
use App\Models\Order;
use App\Models\Service;
use App\Services\GeoIpCountryLookup;
use App\Services\OrderPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function uploadPage(Request $request): View|RedirectResponse
    {
        if ($request->has('service')) {
            return redirect()->route('client-info.create', ['service' => $request->integer('service')]);
        }

        $serviceId = session('order.service_id');
        if (! $serviceId) {
            return redirect()->route('services.index');
        }
        if (! is_array(session('order.client_info'))) {
            return redirect()->route('client-info.create', ['service' => $serviceId]);
        }

        $photos = session()->get('order.photos', []);

        return view('user.upload', compact('photos'));
    }

    public function storeUploads(Request $request): RedirectResponse
    {
        $serviceId = session('order.service_id');
        if (! $serviceId) {
            return redirect()->route('services.index');
        }
        if (! is_array(session('order.client_info'))) {
            return redirect()->route('client-info.create', ['service' => $serviceId]);
        }

        $request->validate([
            'files.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,psd,zip|max:20480',
            'links.*' => 'nullable|url',
        ]);

        $photos = session()->get('order.photos', []);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if (! $file->isValid()) {
                    continue;
                }

                $path = $file->store('uploads', 'public');
                $photos[] = [
                    'id' => (string) Str::uuid(),
                    'source' => 'upload',
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'url' => Storage::disk('public')->url($path),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        if ($request->filled('links')) {
            foreach ($request->input('links') as $link) {
                $link = trim($link);
                if ($link === '') {
                    continue;
                }

                $photos[] = [
                    'id' => (string) Str::uuid(),
                    'source' => 'link',
                    'name' => basename(parse_url($link, PHP_URL_PATH) ?: 'Linked file'),
                    'url' => $link,
                    'size' => 0,
                    'mime' => 'external',
                ];
            }
        }

        session()->put('order.photos', $photos);

        if ($photos === []) {
            return back()->withErrors(['files' => 'Add at least one file or link to continue.']);
        }

        return redirect()->route('instructions');
    }

    public function instructionsPage(
        Request $request,
        GeoIpCountryLookup $geoIp,
        OrderPricingService $pricing,
    ): RedirectResponse|View {
        $photos = session()->get('order.photos', []);
        if ($photos === []) {
            return redirect()->route('upload')->with('error', 'Please add at least one photo.');
        }

        $fields = InstructionField::where('is_active', true)
            ->orderBy('scope')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $currencies = InstructionSetting::firstOrFail()->currencies;
        $country = session('order.country') ?? $geoIp->countryCode($request->ip());
        $currency = $pricing->currencyForCountry($currencies, $country);
        session()->put([
            'order.country' => $country,
            'order.currency' => $currency['code'],
        ]);

        return view('user.instructions', compact('photos', 'fields', 'currency'));
    }

    public function saveInstructions(
        Request $request,
        OrderPricingService $pricing,
    ): RedirectResponse {
        $photos = session()->get('order.photos', []);
        if ($photos === []) {
            return redirect()->route('upload')->with('error', 'Please add at least one photo.');
        }

        $fields = InstructionField::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        $rules = [];

        foreach ($photos as $photo) {
            $photoId = $photo['id'];
            $rules["photos.{$photoId}"] = ['required', 'array'];

            foreach ($fields->where('scope', 'photo') as $field) {
                $key = "photos.{$photoId}.{$field->field_key}";
                $required = $field->is_required ? 'required' : 'nullable';
                $options = $field->options ?? [];

                if (\in_array($field->type, ['select', 'radio'], true)) {
                    $allowed = array_column($options, 'value');
                    $rules[$key] = [$required, 'string', Rule::in($allowed)];
                } elseif ($field->type === 'checkbox') {
                    $rules[$key] = $field->is_required ? ['required', 'array', 'min:1'] : ['nullable', 'array'];
                    $rules[$key.'.*'] = ['string', Rule::in(array_column($options, 'value'))];
                } elseif ($field->type === 'number') {
                    $rules[$key] = [$required, 'numeric', 'min:0'];
                } elseif ($field->type !== 'file') {
                    $rules[$key] = [$required, 'string', 'max:5000'];
                }

                $selectedValues = (array) $request->input("photos.{$photoId}.{$field->field_key}");
                $needsQuantity = collect($options)->contains(fn (array $option) => \in_array($option['value'] ?? null, $selectedValues, true)
                    && \in_array($option['billing_unit'] ?? '', ['per_hour', 'per_minute'], true)
                );
                if ($needsQuantity) {
                    $rules["photos.{$photoId}.quantities.{$field->field_key}"] = ['required', 'numeric', 'gt:0'];
                }
            }
        }

        foreach ($fields->where('scope', 'project') as $field) {
            $key = "project_fields.{$field->field_key}";
            if (\in_array($field->type, ['select', 'radio'], true)) {
                $rules[$key] = [
                    $field->is_required ? 'required' : 'nullable',
                    'string',
                    Rule::in(array_column($field->options ?? [], 'value')),
                ];
            } elseif ($field->type === 'checkbox') {
                $rules[$key] = $field->is_required ? ['required', 'array', 'min:1'] : ['nullable', 'array'];
                $rules[$key.'.*'] = ['string', Rule::in(array_column($field->options ?? [], 'value'))];
            } elseif ($field->type === 'file') {
                $rules[$key] = [$field->is_required ? 'required' : 'nullable', 'image', 'max:10240'];
            } elseif ($field->type === 'number') {
                $rules[$key] = [$field->is_required ? 'required' : 'nullable', 'numeric', 'min:0'];
            } else {
                $rules[$key] = [$field->is_required ? 'required' : 'nullable', 'string', 'max:5000'];
            }
        }

        $validated = $request->validate($rules);
        $country = session('order.country');
        $currency = $pricing->currencyForCountry($pricing->currencies(), $country);
        $projectFields = $validated['project_fields'] ?? [];
        $referencePhoto = null;
        foreach ($fields->where('scope', 'project')->where('type', 'file') as $field) {
            $file = $request->file("project_fields.{$field->field_key}");
            if ($file) {
                $referencePhoto = $file->store('references', 'public');
                unset($projectFields[$field->field_key]);
            }
        }

        session()->put('order.instructions', [
            'photos' => $validated['photos'],
            'project' => $projectFields,
            'reference_photo' => $referencePhoto,
            'currency' => $currency['code'],
        ]);
        session()->put([
            'order.country' => $country,
            'order.currency' => $currency['code'],
        ]);

        return redirect()->route('summary');
    }

    public function summaryPage(OrderPricingService $pricing): RedirectResponse|View
    {
        $photos = session()->get('order.photos', []);
        $instructions = session()->get('order.instructions', []);
        if ($photos === []) {
            return redirect()->route('upload')->with('error', 'Please add photos first.');
        }
        if (empty($instructions['photos'])) {
            return redirect()->route('instructions')->with('error', 'Please complete the instructions first.');
        }

        $currencies = $pricing->currencies();
        $currency = $pricing->currency($currencies, $instructions['currency'] ?? 'USD');
        $calculation = $pricing->calculate(
            $photos,
            $instructions['photos'],
            $currency['code'],
            null,
            $currencies,
            $pricing->activePhotoFields(),
        );

        return view('user.ordersummary', [
            'photos' => $photos,
            'instructions' => $instructions,
            'groupedItems' => $calculation['line_items'],
            'subtotal' => $calculation['subtotal'],
            'currency' => $currency,
            'symbol' => $currency['symbol'],
        ]);
    }

    public function submit(Request $request, OrderPricingService $pricing): RedirectResponse
    {
        $photos = session()->get('order.photos', []);
        $instructions = session()->get('order.instructions', []);
        if ($photos === [] || empty($instructions['photos'])) {
            return redirect()->route('instructions')->with('error', 'Complete the order instructions before submitting.');
        }

        $validated = $request->validate([
            'rush_service' => ['nullable', Rule::in(['36', '24'])],
            'coupon_code' => ['nullable', 'string', 'max:100'],
        ]);
        $currencies = $pricing->currencies();
        $currency = $pricing->currency($currencies, $instructions['currency'] ?? 'USD');
        $calculation = $pricing->calculate(
            $photos,
            $instructions['photos'],
            $currency['code'],
            $validated['rush_service'] ?? null,
            $currencies,
            $pricing->activePhotoFields(),
        );
        $serviceId = session('order.service_id');
        $service = $serviceId ? Service::with('parent')->find($serviceId) : null;
        $clientInfo = session('order.client_info');
        $user = $request->user();
        $instructionFields = InstructionField::where('is_active', true)
            ->get()
            ->mapWithKeys(fn (InstructionField $field) => [
                $field->field_key => ['label' => $field->label, 'scope' => $field->scope],
            ])
            ->all();
        $order = DB::transaction(function () use (
            $service,
            $serviceId,
            $clientInfo,
            $user,
            $currency,
            $calculation,
            $validated,
            $photos,
            $instructions,
            $instructionFields,
        ): Order {
            $requirements = [
                'services_included' => $clientInfo['services_included'] ?? $service?->features ?? [],
                'complementary_services' => $clientInfo['complementary_services'] ?? $service?->complementary_services ?? [],
            ];
            $serviceTitle = $service?->title ?? ($clientInfo['event_type'] ?? null);
            $order = Order::create([
                'order_number' => 'PE-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'client_user_id' => $user?->getAuthIdentifier() ? (string) $user->getAuthIdentifier() : null,
                'client_name' => $clientInfo['lead_name'] ?? $user?->name,
                'client_email' => $user?->email,
                'service_id' => $service?->id ?? $serviceId,
                'service_name' => $serviceTitle,
                'currency' => $currency['code'],
                'subtotal' => $calculation['subtotal'],
                'rush_service' => $validated['rush_service'] ?? null,
                'coupon_code' => $validated['coupon_code'] ?? null,
                'total_amount' => $calculation['total'],
                'details' => [
                    'service' => $serviceTitle ? [
                        'id' => $service?->id ?? $serviceId,
                        'title' => $serviceTitle,
                        'category' => $service?->parent?->title,
                    ] : null,
                    'requirements' => $requirements,
                    'client_info' => is_array($clientInfo)
                        ? collect($clientInfo)->except('keycloak_user_id')->all()
                        : null,
                    'photos' => $photos,
                    'instructions' => $instructions,
                    'instruction_fields' => $instructionFields,
                    'line_items' => $calculation['line_items'],
                    'rush_percent' => $calculation['rush_percent'],
                    'currency' => $currency,
                ],
            ]);

            return $order;
        });

        session()->forget('order');
        session()->put('order.last_order', $order->order_number);

        return redirect()->route('orders.confirmation', $order->order_number);
    }

    public function confirmation(Request $request, Order $order): View
    {
        $sameOwner = $request->user()
            && (string) $request->user()->getAuthIdentifier() === (string) $order->client_user_id;
        abort_unless($sameOwner || session('order.last_order') === $order->order_number, 404);

        return view('user.orderconfirmation', compact('order'));
    }
}
