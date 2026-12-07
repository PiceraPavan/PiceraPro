<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientInfo;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;

class ClientInfoApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $clientInfos = ClientInfo::with(['order:id,order_number', 'service:id,title'])
            ->where('keycloak_user_id', $this->userId($request))
            ->latest()
            ->get();

        return response()->json(['data' => $clientInfos]);
    }

    public function requirements(Service $service): JsonResponse
    {
        $service = Service::active()->findOrFail($service->id);

        return response()->json([
            'data' => [
                'service' => [
                    'id' => $service->id,
                    'title' => $service->title,
                ],
                'requirements' => [
                    'services_included' => $service->features ?? [],
                    'complementary_services' => $service->complementary_services ?? [],
                ],
            ],
        ]);
    }

    public function show(Request $request, ClientInfo $clientInfo): JsonResponse
    {
        if ($clientInfo->keycloak_user_id !== $this->userId($request)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json([
            'data' => $clientInfo->load(['order:id,order_number', 'service:id,title']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'service_id' => 'required|integer|exists:services,id',
                'lead_name' => 'required|string|max:255',
                'spouse_name' => 'required|string|max:255',
                'capture_date' => 'required|date_format:d-m-Y',
                'package' => 'required|string|max:255',
                'photo' => ['required_without:photo_link', 'nullable', File::image()->max('10mb')],
                'photo_link' => 'required_without:photo|nullable|url',
                'editor_note' => 'nullable|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        $service = Service::active()->findOrFail($data['service_id']);
        if ($service->children()->active()->exists()) {
            return response()->json([
                'message' => 'Choose a service without active sub-services.',
            ], 422);
        }

        $data['capture_date'] = \DateTimeImmutable::createFromFormat('!d-m-Y', $data['capture_date'])->format('Y-m-d');

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('client-photos', 'public');
        }
        unset($data['photo']);

        $data['event_type'] = $service->title;
        $data['services_included'] = $service->features ?? [];
        $data['complementary_services'] = $service->complementary_services ?? [];
        $data['keycloak_user_id'] = $this->userId($request);

        $clientInfo = ClientInfo::create($data);

        return response()->json([
            'message' => 'Client info created successfully.',
            'data' => $clientInfo->load('service'),
        ], 201);
    }

    private function userId(Request $request): string
    {
        $userId = $request->attributes->get('keycloak_user')?->sub;

        abort_unless(is_string($userId) && $userId !== '', 401, 'Authenticated user identifier is missing.');

        return $userId;
    }
}
