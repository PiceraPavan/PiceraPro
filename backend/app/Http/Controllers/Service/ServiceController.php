<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->integer('category')
            ? Service::active()->with(['children' => fn ($query) => $query->active()])->find($request->integer('category'))
            : null;

        $services = Service::active()
            ->with([
                'parent',
                'children' => fn ($query) => $query->active(),
            ])
            ->when(
                $category,
                fn ($query) => $query->where('parent_id', $category->id),
                fn ($query) => $query->whereNull('parent_id'),
            )
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('services.index', compact('services', 'category'));
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $category = $request->filled('category')
            ? Service::active()->findOrFail($request->integer('category'))
            : null;

        $services = Service::active()
            ->with([
                'parent',
                'children' => fn ($query) => $query->active(),
            ])
            ->when(
                $category,
                fn ($query) => $query->where('parent_id', $category->id),
                fn ($query) => $query->whereNull('parent_id'),
            )
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'data' => $services->map(fn (Service $service): array => $this->serviceData($service))->values(),
        ]);
    }

    public function apiShow(Service $service): JsonResponse
    {
        $service = Service::active()
            ->with([
                'parent',
                'children' => fn ($query) => $query->active(),
            ])
            ->findOrFail($service->id);

        return response()->json(['data' => $this->serviceData($service)]);
    }

    private function serviceData(Service $service): array
    {
        $children = $service->relationLoaded('children')
            ? $service->children
            : $service->children()->active()->get();

        return [
            'id' => $service->id,
            'parent_id' => $service->parent_id,
            'title' => $service->title,
            'slug' => $service->slug,
            'image_url' => $service->image_url,
            'description' => $service->description,
            'category' => $service->parent?->title,
            'has_sub_services' => $children->isNotEmpty(),
            'requirements' => [
                'services_included' => $service->features ?? [],
                'complementary_services' => $service->complementary_services ?? [],
            ],
        ];
    }
}
