<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ServiceAdminController extends Controller
{
    public function index()
    {
        $services = $this->withAdminPaths(Service::with('parent')->orderBy('sort_order')->orderBy('id')->get());

        return view('admin.services.index', compact('services'));
    }

    public function apiIndex(): JsonResponse
    {
        $services = Service::with('parent')->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $childrenByParent = $services->whereNotNull('parent_id')->groupBy('parent_id');
        $data = $services->map(fn (Service $service) => $this->serviceResponseData($service, $childrenByParent))->values();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function apiShow(Service $service): JsonResponse
    {
        $services = Service::with('parent')->orderBy('sort_order')->orderBy('id')->get();
        $childrenByParent = $services->whereNotNull('parent_id')->groupBy('parent_id');
        $service = $services->firstWhere('id', $service->id) ?? $service->loadMissing('parent');

        return response()->json([
            'success' => true,
            'data' => $this->serviceResponseData($service, $childrenByParent),
        ]);
    }

    public function create(Request $request)
    {
        $parentServices = $this->parentOptions();
        $selectedParentId = $request->query('parent_id');

        return view('admin.services.create', compact('parentServices', 'selectedParentId'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateService($request);
        $validated = $this->prepareServiceData($request, $validated);

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function apiStore(Request $request): JsonResponse
    {
        $validated = $this->validateService($request, allowFeatureArray: true);
        $validated = $this->prepareServiceData($request, $validated);
        $service = Service::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Service created successfully.',
            'data' => $this->serviceResponseData($service, collect()),
        ], 201);
    }

    public function edit(Service $service)
    {
        $parentServices = $this->parentOptions($service);

        return view('admin.services.edit', compact('service', 'parentServices'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $this->validateService($request, $service);
        $validated = $this->prepareServiceData($request, $validated, $service);

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function apiUpdate(Request $request, Service $service): JsonResponse
    {
        return $this->updateApiService($request, $service);
    }

    public function apiPatch(Request $request, Service $service): JsonResponse
    {
        return $this->updateApiService($request, $service, partial: true);
    }

    private function updateApiService(Request $request, Service $service, bool $partial = false): JsonResponse
    {
        $validated = $this->validateService(
            $request,
            $service,
            allowFeatureArray: true,
            partial: $partial,
        );
        $validated = $this->prepareServiceData($request, $validated, $service, partial: $partial);
        $service->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Service updated successfully.',
            'data' => $this->serviceTreeData($service->refresh()),
        ]);
    }

    public function destroy(Service $service)
    {
        $this->deleteImage($service);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted.');
    }

    public function apiDestroy(Service $service): JsonResponse
    {
        $this->deleteImage($service);
        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully.',
        ]);
    }

    private function validateService(
        Request $request,
        ?Service $service = null,
        bool $allowFeatureArray = false,
        bool $partial = false,
    ): array {
        $rules = [
            'title' => ($partial ? 'sometimes|' : '').'required|string|max:255',
            'parent_id' => [
                'nullable',
                'integer',
                'exists:services,id',
                function ($attribute, $value, $fail) use ($service): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    if ($service && $this->wouldCreateCycle($service, (int) $value)) {
                        $fail('A service cannot be placed inside itself or one of its subcategories.');

                    }
                },
            ],
            'image' => ($service ? 'nullable' : 'required').'|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];

        foreach (['features', 'complementary_services'] as $listField) {
            $rules[$listField] = $allowFeatureArray
                ? [
                    'nullable',
                    function ($attribute, $value, $fail) use ($listField): void {
                        if (! is_string($value) && ! is_array($value)) {
                            $fail("The {$listField} field must be a string or an array.");
                        }
                    },
                ]
                : 'nullable|string';

            if ($allowFeatureArray) {
                $rules[$listField.'.*'] = 'string|max:255';
            }
        }

        return $request->validate($rules);
    }

    private function prepareServiceData(
        Request $request,
        array $validated,
        ?Service $service = null,
        bool $partial = false,
    ): array {
        if ($request->hasFile('image')) {
            if ($service) {
                $this->deleteImage($service);
            }

            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        foreach (['features', 'complementary_services'] as $listField) {
            if (! $partial || array_key_exists($listField, $validated)) {
                $items = $request->input($listField);
                $validated[$listField] = is_array($items)
                    ? array_values(array_filter(array_map('trim', $items)))
                    : $this->parseFeatures(is_string($items) ? $items : null);
            }
        }

        if (array_key_exists('title', $validated)) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $service);
        }

        if ($request->exists('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        } elseif (! $partial) {
            $validated['is_active'] = false;
        }

        if (array_key_exists('sort_order', $validated)) {
            $validated['sort_order'] = $request->input('sort_order', 0);
        } elseif (! $partial) {
            $validated['sort_order'] = 0;
        }

        return $validated;
    }

    private function serviceResponseData(
        Service $service,
        Collection $childrenByParent,
        array $visited = [],
    ): array {
        if (in_array($service->getKey(), $visited, true)) {
            $children = collect();
        } else {
            $visited[] = $service->getKey();
            $children = $childrenByParent->get($service->getKey(), collect());
        }

        return array_merge($service->toArray(), [
            'image_url' => $service->image_url,
            'category' => $service->parent?->title,
            'requirements' => [
                'services_included' => $service->features ?? [],
                'complementary_services' => $service->complementary_services ?? [],
            ],
            'sub_services' => $children->map(
                fn (Service $child) => $this->serviceResponseData($child, $childrenByParent, $visited)
            )->values(),
        ]);
    }

    private function serviceTreeData(Service $service): array
    {
        $services = Service::with('parent')->orderBy('sort_order')->orderBy('id')->get();
        $childrenByParent = $services->whereNotNull('parent_id')->groupBy('parent_id');
        $service = $services->firstWhere('id', $service->id) ?? $service->loadMissing('parent');

        return $this->serviceResponseData($service, $childrenByParent);
    }

    private function parentOptions(?Service $service = null): Collection
    {
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $services = $this->withAdminPaths($services);

        if (! $service) {
            return $services;
        }

        $excludedIds = [$service->getKey() => true];
        $frontier = [$service->getKey()];
        while ($frontier !== []) {
            $children = Service::whereIn('parent_id', $frontier)->pluck('id')->all();
            $frontier = [];
            foreach ($children as $childId) {
                if (! isset($excludedIds[$childId])) {
                    $excludedIds[$childId] = true;
                    $frontier[] = $childId;
                }
            }
        }

        return $services->reject(fn (Service $candidate) => isset($excludedIds[$candidate->getKey()]))->values();
    }

    private function withAdminPaths(Collection $services): Collection
    {
        $servicesById = $services->keyBy('id');

        foreach ($services as $service) {
            $parts = [];
            $visited = [];
            $current = $service;

            while ($current && ! isset($visited[$current->getKey()])) {
                $visited[$current->getKey()] = true;
                array_unshift($parts, $current->title);
                $current = $servicesById->get($current->parent_id);
            }

            $service->setAttribute('admin_path', implode(' / ', $parts));
            $service->setAttribute(
                'admin_parent_path',
                count($parts) > 1 ? implode(' / ', array_slice($parts, 0, -1)) : 'Top-level',
            );
        }

        return $services;
    }

    private function wouldCreateCycle(Service $service, int $parentId): bool
    {
        $parent = Service::find($parentId);
        $visited = [];

        while ($parent && ! isset($visited[$parent->getKey()])) {
            if ($parent->is($service)) {
                return true;
            }

            $visited[$parent->getKey()] = true;
            $parent = $parent->parent;
        }

        return false;
    }

    private function uniqueSlug(string $title, ?Service $service = null): string
    {
        $baseSlug = Str::slug($title) ?: 'service';
        $slug = $baseSlug;
        $suffix = 2;

        while (
            Service::where('slug', $slug)
                ->when($service, fn ($query) => $query->where('id', '<>', $service->getKey()))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return $slug;
    }

    private function deleteImage(Service $service): void
    {
        if ($service->image && file_exists(public_path('uploads/services/'.$service->image))) {
            unlink(public_path('uploads/services/'.$service->image));
        }
    }

    private function uploadImage($file): string
    {
        $filename = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
        $destination = public_path('uploads/services');

        if (! file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        return $filename;
    }

    private function parseFeatures(?string $features): array
    {
        if (empty($features)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", $features))));
    }
}
