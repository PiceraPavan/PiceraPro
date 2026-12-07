<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstructionField;
use App\Models\InstructionSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use JsonException;

class InstructionAdminController extends Controller
{
    public function index(): View
    {
        $fields = InstructionField::orderBy('scope')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $settings = InstructionSetting::firstOrFail();

        return view('admin.instructions.index', compact('fields', 'settings'));
    }

    public function store(Request $request): RedirectResponse
    {
        InstructionField::create($this->validateField($request));

        return redirect()->route('admin.instructions.index')->with('success', 'Instruction field added.');
    }

    public function update(Request $request, InstructionField $field): RedirectResponse
    {
        $field->update($this->validateField($request, $field));

        return redirect()->route('admin.instructions.index')->with('success', 'Instruction field updated.');
    }

    public function destroy(InstructionField $field): RedirectResponse
    {
        $field->delete();

        return redirect()->route('admin.instructions.index')->with('success', 'Instruction field deleted.');
    }

    public function updateCurrencies(Request $request): RedirectResponse
    {
        $currencies = $this->validateCurrencies($request);
        InstructionSetting::firstOrFail()->update(['currencies' => $currencies]);

        return redirect()->route('admin.instructions.index')->with('success', 'Currencies updated.');
    }

    public function apiIndex(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'fields' => InstructionField::orderBy('scope')->orderBy('sort_order')->get(),
                'currencies' => $this->currencyResponseData(InstructionSetting::firstOrFail()->currencies),
            ],
        ]);
    }

    public function apiStore(Request $request): JsonResponse
    {
        $field = InstructionField::create($this->validateField($request));

        return response()->json([
            'success' => true,
            'message' => 'Instruction field added.',
            'data' => $field,
        ], 201);
    }

    public function apiShow(InstructionField $field): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $field]);
    }

    public function apiUpdate(Request $request, InstructionField $field): JsonResponse
    {
        $field->update($this->validateField($request, $field));

        return response()->json([
            'success' => true,
            'message' => 'Instruction field updated.',
            'data' => $field->refresh(),
        ]);
    }

    public function apiDestroy(InstructionField $field): JsonResponse
    {
        $field->delete();

        return response()->json(['success' => true, 'message' => 'Instruction field deleted.']);
    }

    public function apiUpdateCurrencies(Request $request): JsonResponse
    {
        $currencies = $this->validatedCurrencies($request);
        $this->saveCurrencies($currencies);

        return response()->json([
            'success' => true,
            'message' => 'Currencies updated.',
            'data' => $this->currencyResponseData($currencies),
        ]);
    }

    private function validateField(Request $request, ?InstructionField $field = null): array
    {
        $this->setFieldDefaults($request, $field);

        if ($request->exists('options_rows')) {
            $rows = $request->input('options_rows');
            if (! is_array($rows)) {
                throw ValidationException::withMessages([
                    'options_rows' => 'Options must be submitted as rows.',
                ]);
            }

            $options = [];
            foreach ($rows as $row) {
                if (! is_array($row)) {
                    $options[] = $row;

                    continue;
                }

                if (collect($row)->every(fn ($value) => blank($value))) {
                    continue;
                }

                $price = blank($row['price_usd'] ?? null) ? null : $row['price_usd'];
                $options[] = [
                    'label' => $row['label'] ?? null,
                    'value' => $row['value'] ?? null,
                    'price_usd' => $price,
                    'billing_unit' => blank($row['billing_unit'] ?? null)
                        ? ($price === null ? null : 'per_image')
                        : $row['billing_unit'],
                    'multiplier' => blank($row['multiplier'] ?? null) ? null : $row['multiplier'],
                    'included' => $row['included'] ?? null,
                ];
            }

            $request->merge(['options' => $this->normalizeOptions($options)]);
        } elseif ($request->exists('options_json')) {
            $rawOptions = trim((string) $request->input('options_json'));
            try {
                $options = $rawOptions === '' ? null : json_decode($rawOptions, true, 512, JSON_THROW_ON_ERROR);
                $request->merge([
                    'options' => is_array($options) ? $this->normalizeOptions($options) : $options,
                ]);
            } catch (JsonException) {
                throw ValidationException::withMessages([
                    'options_json' => 'Options must contain valid JSON.',
                ]);
            }
        } elseif (is_array($request->input('options'))) {
            $request->merge(['options' => $this->normalizeOptions($request->input('options'))]);
        }

        if ($field && is_array($request->input('options'))) {
            $existingOptions = collect($field->options ?? [])->keyBy('value');
            $options = $request->input('options');

            foreach ($options as &$option) {
                if (! is_array($option) || isset($option['multiplier'])) {
                    continue;
                }

                $multiplier = $existingOptions->get($option['value'] ?? null)['multiplier'] ?? null;
                if ($multiplier !== null) {
                    $option['multiplier'] = $multiplier;
                }
            }
            unset($option);

            $request->merge(['options' => $options]);
        }

        $validated = $request->validate([
            'field_key' => [
                'required',
                'string',
                'alpha_dash',
                'max:64',
                Rule::unique('instruction_fields', 'field_key')->ignore($field?->id),
            ],
            'label' => ['required', 'string', 'max:255'],
            'scope' => ['required', Rule::in(['photo', 'project'])],
            'type' => ['required', Rule::in(['text', 'textarea', 'number', 'select', 'radio', 'checkbox', 'file'])],
            'description' => ['nullable', 'string', 'max:2000'],
            'options' => ['nullable', 'array'],
            'options.*.value' => ['required', 'string', 'max:100', 'distinct'],
            'options.*.label' => ['required', 'string', 'max:255'],
            'options.*.price_usd' => ['nullable', 'numeric', 'min:0'],
            'options.*.billing_unit' => ['nullable', Rule::in(['per_image', 'per_hour', 'per_minute', 'per_event'])],
            'options.*.multiplier' => ['nullable', 'numeric', 'gt:0'],
            'options.*.included' => ['nullable', 'boolean'],
            'is_required' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        if ($validated['type'] === 'file' && $validated['scope'] !== 'project') {
            throw ValidationException::withMessages([
                'type' => 'File fields must apply to the entire project.',
            ]);
        }

        if (\in_array($validated['type'], ['select', 'radio', 'checkbox'], true) && empty($validated['options'])) {
            throw ValidationException::withMessages([
                'options_rows' => 'Choice fields must have at least one option.',
            ]);
        }

        foreach ($validated['options'] ?? [] as $index => $option) {
            if (isset($option['included']) && $option['included'] && $validated['type'] !== 'checkbox') {
                throw ValidationException::withMessages([
                    "options.{$index}.included" => 'Included options are only supported by checkbox fields.',
                ]);
            }

            if (isset($option['multiplier']) && $validated['type'] !== 'checkbox') {
                throw ValidationException::withMessages([
                    "options.{$index}.multiplier" => 'Price multipliers are only supported by checkbox fields.',
                ]);
            }

            if (isset($option['billing_unit']) && ! isset($option['price_usd'])) {
                throw ValidationException::withMessages([
                    "options.{$index}.billing_unit" => 'A billing unit requires a USD price.',
                ]);
            }
        }

        $validated['is_required'] = $request->boolean('is_required');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function validateCurrencies(Request $request): array
    {
        if ($request->exists('currencies_json')) {
            try {
                $request->merge([
                    'currencies' => json_decode((string) $request->input('currencies_json'), true, 512, JSON_THROW_ON_ERROR),
                ]);
            } catch (JsonException) {
                throw ValidationException::withMessages([
                    'currencies_json' => 'Currencies must contain valid JSON.',
                ]);
            }
        }

        return $this->validatedCurrencies($request);
    }

    private function validatedCurrencies(Request $request): array
    {
        $currencies = $request->validate([
            'currencies' => ['required', 'array', 'min:1'],
            'currencies.*.code' => ['required', 'string', 'regex:/^[A-Z]{3}$/', 'distinct'],
            'currencies.*.symbol' => ['required', 'string', 'max:8'],
            'currencies.*.exchange_rate' => ['required', 'numeric', 'gt:0'],
            'currencies.*.is_default' => ['nullable', 'boolean'],
        ])['currencies'];

        $defaultCount = 0;
        foreach ($currencies as $index => &$currency) {
            $currency['label'] = $currency['code'];
            $currency['countries'] = ($currency['code'] ?? null) === 'INR' ? ['IN'] : [];
            $currency['is_default'] = filter_var($currency['is_default'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $defaultCount += $currency['is_default'] ? 1 : 0;
        }
        unset($currency);

        if ($defaultCount > 1) {
            throw ValidationException::withMessages([
                'currencies' => 'Only one currency can be the default for other countries.',
            ]);
        }

        if ($defaultCount === 0) {
            $defaultIndex = null;
            foreach ($currencies as $index => $currency) {
                if (($currency['code'] ?? null) === 'USD') {
                    $defaultIndex = $index;
                    break;
                }
            }
            $defaultIndex ??= array_key_first($currencies);
            $currencies[$defaultIndex]['is_default'] = true;
        }

        return $currencies;
    }

    private function normalizeOptions(array $options): array
    {
        $normalized = [];
        $usedValues = [];

        foreach ($options as $option) {
            if (! is_array($option)) {
                $normalized[] = $option;

                continue;
            }

            if (isset($option['label'])) {
                if (! is_scalar($option['label'])) {
                    $normalized[] = $option;

                    continue;
                }

                if (! array_key_exists('value', $option) || blank($option['value'])) {
                    $option['value'] = $this->uniqueOptionValue((string) $option['label'], $usedValues);
                } elseif (is_scalar($option['value'])) {
                    $usedValues[(string) $option['value']] = true;
                }

                if (isset($option['price_usd']) && ! isset($option['billing_unit'])) {
                    $option['billing_unit'] = 'per_image';
                }
                $normalized[] = $option;

                continue;
            }

            if (isset($option['code'])) {
                if (! is_scalar($option['code'])) {
                    $normalized[] = $option;

                    continue;
                }

                $code = strtoupper((string) $option['code']);
                $currency = collect(InstructionSetting::firstOrFail()->currencies)->firstWhere('code', $code);
                $exchangeRate = $currency['exchange_rate'] ?? null;

                if ($code !== 'USD' && (! is_numeric($exchangeRate) || (float) $exchangeRate <= 0)) {
                    throw ValidationException::withMessages([
                        'options' => "No exchange rate is configured for {$code}.",
                    ]);
                }

                foreach ($option as $name => $amount) {
                    if ($name === 'code') {
                        continue;
                    }

                    $numericAmount = is_scalar($amount) ? preg_replace('/[^0-9.]/', '', (string) $amount) : '';
                    if (! is_numeric($numericAmount)) {
                        throw ValidationException::withMessages([
                            'options' => "The price for {$name} must be a numeric amount.",
                        ]);
                    }

                    $price = (float) $numericAmount;
                    $value = $this->uniqueOptionValue((string) $name, $usedValues);
                    $normalized[] = [
                        'label' => Str::headline((string) $name),
                        'value' => $value,
                        'price_usd' => $code === 'USD' ? $price : ($exchangeRate ? round($price / $exchangeRate, 2) : null),
                    ];
                }

                continue;
            }

            if (isset($option['name'])) {
                if (! is_scalar($option['name'])) {
                    $normalized[] = $option;

                    continue;
                }

                $label = (string) $option['name'];
                $value = $option['value'] ?? null;
                if (blank($value)) {
                    $value = $this->uniqueOptionValue($label, $usedValues);
                } elseif (is_scalar($value)) {
                    $usedValues[(string) $value] = true;
                }
                $normalized[] = [
                    ...$option,
                    'label' => $label,
                    'value' => $value,
                ];

                continue;
            }

            $normalized[] = $option;
        }

        return $normalized;
    }

    private function saveCurrencies(array $currencies): void
    {
        InstructionSetting::firstOrFail()->update(['currencies' => $currencies]);
    }

    private function setFieldDefaults(Request $request, ?InstructionField $field): void
    {
        if (blank($request->input('field_key'))) {
            $fieldKey = $field?->field_key ?? $this->uniqueFieldKey((string) $request->input('label', 'field'));
            $request->merge(['field_key' => $fieldKey]);
        }

        if (blank($request->input('sort_order'))) {
            $sortOrder = $field?->sort_order ?? ((int) InstructionField::max('sort_order') + 1);
            $request->merge(['sort_order' => $sortOrder]);
        }
    }

    private function uniqueFieldKey(string $label): string
    {
        $base = substr(Str::slug($label, '_'), 0, 55) ?: 'instruction_field';
        $fieldKey = $base;
        $suffix = 2;

        while (InstructionField::where('field_key', $fieldKey)->exists()) {
            $ending = '_'.$suffix++;
            $fieldKey = substr($base, 0, 64 - strlen($ending)).$ending;
        }

        return $fieldKey;
    }

    private function uniqueOptionValue(string $label, array &$usedValues): string
    {
        $base = substr(Str::slug($label, '_'), 0, 90) ?: 'option';
        $value = $base;
        $suffix = 2;

        while (isset($usedValues[$value])) {
            $ending = '_'.$suffix++;
            $value = substr($base, 0, 100 - strlen($ending)).$ending;
        }
        $usedValues[$value] = true;

        return $value;
    }

    private function currencyResponseData(array $currencies): array
    {
        return array_map(static fn (array $currency): array => [
            'code' => $currency['code'],
            'symbol' => $currency['symbol'],
            'exchange_rate' => $currency['exchange_rate'],
            'is_default' => $currency['is_default'] ?? false,
        ], $currencies);
    }
}
