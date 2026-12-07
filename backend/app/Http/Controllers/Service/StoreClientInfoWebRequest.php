<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;

class StoreClientInfoWebRequest extends Controller
{
    public function create(Request $request)
    {
        $serviceId = $request->has('service')
            ? $request->validate(['service' => ['required', 'integer']])['service']
            : session('order.service_id');

        if (! $serviceId) {
            return redirect()->route('services.index');
        }

        $service = Service::active()->with('parent')->findOrFail($serviceId);
        if ($service->children()->active()->exists()) {
            return redirect()->route('services.index', ['category' => $service->id]);
        }

        if ((int) session('order.service_id') !== $service->id) {
            session()->forget('order');
        }
        session()->put('order.service_id', $service->id);

        return view('admin.client-info.create', compact('service'));
    }

    public function store(Request $request)
    {
        $service = Service::active()->findOrFail(session('order.service_id'));
        $data = $request->validate([
            'lead_name' => 'required|string|max:255',
            'spouse_name' => 'required|string|max:255',
            'capture_date' => 'required|date_format:d-m-Y',
            'package' => 'required|string|max:255',
            'photo' => ['required_without:photo_link', 'nullable', File::image()->max('10mb')],
            'photo_link' => 'required_without:photo|nullable|url',
            'editor_note' => 'nullable|string',
        ]);

        $data['capture_date'] = \DateTimeImmutable::createFromFormat('!d-m-Y', $data['capture_date'])->format('Y-m-d');

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('client-photos', 'public');
        }
        unset($data['photo']);

        $data['event_type'] = $service->title;
        $data['service_id'] = $service->id;
        $data['services_included'] = $service->features ?? [];
        $data['complementary_services'] = $service->complementary_services ?? [];
        $data['keycloak_user_id'] = $request->user()->provider_id;
        session()->put('order.client_info', $data);

        return redirect()->route('upload')->with('success', 'Client details saved. Upload your files to continue.');
    }
}
