<div class="form-group">
    <label>Title *</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $service->title ?? '') }}" required>
</div>

<div class="form-group">
    <label>Parent service or category (optional)</label>
    <select name="parent_id" class="form-control">
        <option value="" {{ (string) old('parent_id', $service->parent_id ?? ($selectedParentId ?? '')) === '' ? 'selected' : '' }}>Top-level category</option>
        @foreach($parentServices as $parentService)
            <option value="{{ $parentService->id }}" {{ (string) old('parent_id', $service->parent_id ?? ($selectedParentId ?? '')) === (string) $parentService->id ? 'selected' : '' }}>
                {{ $parentService->admin_path }}
            </option>
        @endforeach
    </select>
    <small class="form-text text-muted">Choose any existing category to add a subcategory or service beneath it.</small>
</div>

<div class="form-group">
    <label>Image {{ isset($service) ? '' : '*' }}</label>
    <input type="file" name="image" class="form-control" accept="image/*">
    @if(!empty($service->image))
        <img src="{{ $service->image_url }}" width="120" class="mt-2">
    @endif
</div>

<div class="form-group">
    <label>Services included / requirements (one per line)</label>
    <textarea name="features" rows="6"
        class="form-control">{{ old('features', isset($service) ? implode("\n", $service->features ?? []) : '') }}</textarea>
</div>

<div class="form-group">
    <label>Complementary services (one per line)</label>
    <textarea name="complementary_services" rows="6"
        class="form-control">{{ old('complementary_services', isset($service) ? implode("\n", $service->complementary_services ?? []) : '') }}</textarea>
</div>

<div class="form-group">
    <label>Description (bottom of card)</label>
    <textarea name="description" rows="2"
        class="form-control">{{ old('description', $service->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Link (e.g. /photo-editing)</label>
    <input type="text" name="link" class="form-control" value="{{ old('link', $service->link ?? '#') }}">
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" class="form-control"
            value="{{ old('sort_order', $service->sort_order ?? 0) }}">
    </div>
    <div class="col-md-6 form-group">
        <label>Active</label><br>
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
    </div>
</div>