@extends('layouts.app')

@section('title', 'Instructions | Picera Pro')

@push('styles')
    <style>
        .ftf-page-wrap { background:#fff; min-height:100vh; padding-bottom:110px; color:#334155; font-family:system-ui,-apple-system,sans-serif; }
        .ftf-sub-nav { display:flex; justify-content:center; gap:35px; padding:22px; border-bottom:1px solid #e2e8f0; }
        .ftf-sub-nav span { font-size:14px; font-weight:600; color:#0f172a; text-transform:uppercase; }
        .ftf-container { max-width:1150px; margin:0 auto; padding:30px 20px; }
        .ftf-instr-card { display:flex; gap:35px; padding:28px 0; border-bottom:1px solid #e2e8f0; }
        .ftf-photo-side { width:300px; flex-shrink:0; }
        .ftf-photo-box { border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#fff; }
        .ftf-photo-img-wrap { height:230px; padding:20px; display:flex; align-items:center; justify-content:center; background:#f8fafc; }
        .ftf-photo-img { max-width:100%; max-height:100%; object-fit:contain; }
        .ftf-photo-meta { padding:14px 18px; overflow-wrap:anywhere; }
        .ftf-form-side { flex:1; min-width:0; }
        .ftf-form-title { font-size:16px; font-weight:600; margin:0 0 18px; }
        .ftf-form-group { margin-bottom:22px; }
        .ftf-label { display:block; font-size:14px; font-weight:600; margin-bottom:9px; }
        .ftf-control { width:100%; padding:11px 13px; border:1px solid #cbd5e1; border-radius:8px; background:#fff; color:#0f172a; font:inherit; }
        .ftf-control:focus { outline:2px solid #c7d2fe; border-color:#6366f1; }
        .ftf-option-list { display:flex; flex-direction:column; gap:10px; }
        .ftf-option { display:flex; gap:9px; align-items:flex-start; font-size:14px; }
        .ftf-option input { margin-top:4px; }
        .ftf-help { color:#64748b; font-size:13px; margin-top:5px; }
        .ftf-error { color:#dc2626; font-size:13px; margin-top:5px; }
        .ftf-project-section { margin-top:30px; padding-top:25px; border-top:2px solid #e2e8f0; }
        .ftf-bottom-bar { position:fixed; bottom:0; left:0; right:0; display:flex; justify-content:space-between; align-items:center; padding:16px 35px; border-top:1px solid #e2e8f0; background:#fff; z-index:100; }
        .ftf-btn-continue { border:0; border-radius:25px; padding:12px 38px; color:#fff; background:#f59e0b; font-weight:600; }
        .ftf-copy-btn { border:0; background:none; color:#475569; cursor:pointer; }
        @media(max-width:700px) { .ftf-instr-card { display:block; } .ftf-photo-side { width:100%; margin-bottom:20px; } .ftf-bottom-bar { padding:12px 15px; } }
    </style>
@endpush

@section('content')
    <div class="ftf-page-wrap">
        <div class="ftf-sub-nav">
            <span>Instructions for each file</span>
            <span>Instructions for the entire project</span>
        </div>

        <div class="ftf-container">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form action="{{ route('instructions.save') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @foreach($photos as $i => $photo)
                    <div class="ftf-instr-card">
                        <div class="ftf-photo-side">
                            <div class="ftf-photo-box">
                                <div class="ftf-photo-img-wrap">
                                    @if(($photo['mime'] ?? '') === 'external')
                                        <span aria-label="External file" style="font-size:44px">🔗</span>
                                    @else
                                        <img class="ftf-photo-img" src="{{ $photo['url'] }}" alt="{{ $photo['name'] }}">
                                    @endif
                                </div>
                                <div class="ftf-photo-meta">
                                    <strong>{{ $photo['name'] }}</strong>
                                    @if(!empty($photo['size']))
                                        <div>{{ number_format($photo['size'] / 1024, 2) }} kB</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="ftf-form-side">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="ftf-form-title">{{ $photo['name'] }}</h2>
                                @if($i > 0)
                                    <button type="button" class="ftf-copy-btn" onclick="ftfCopyPrev({{ $i }})">Copy previous settings</button>
                                @endif
                            </div>

                            @foreach($fields->where('scope', 'photo') as $field)
                                @php
                                    $key = "photos.{$photo['id']}.{$field->field_key}";
                                    $options = $field->options ?? [];
                                    $oldValue = old($key);
                                    $hasTimeRate = collect($options)->contains(fn ($option) => in_array($option['billing_unit'] ?? '', ['per_hour', 'per_minute'], true));
                                @endphp
                                <div class="ftf-form-group">
                                    <label class="ftf-label" for="{{ $field->field_key }}-{{ $i }}">
                                        {{ $field->label }}@if($field->is_required) <span class="text-danger">*</span> @endif
                                    </label>

                                    @if($field->type === 'textarea')
                                        <textarea class="ftf-control" rows="3" id="{{ $field->field_key }}-{{ $i }}"
                                            name="photos[{{ $photo['id'] }}][{{ $field->field_key }}]"
                                            data-photo-index="{{ $i }}" data-field-key="{{ $field->field_key }}"
                                            @required($field->is_required)>{{ $oldValue }}</textarea>
                                    @elseif($field->type === 'text' || $field->type === 'number')
                                        <input class="ftf-control" id="{{ $field->field_key }}-{{ $i }}"
                                            type="{{ $field->type }}" name="photos[{{ $photo['id'] }}][{{ $field->field_key }}]"
                                            value="{{ $oldValue }}" data-photo-index="{{ $i }}" data-field-key="{{ $field->field_key }}"
                                            @if($field->type === 'number') min="0" step="any" @endif @required($field->is_required)>
                                    @elseif($field->type === 'select')
                                        <select class="ftf-control js-choice" id="{{ $field->field_key }}-{{ $i }}"
                                            name="photos[{{ $photo['id'] }}][{{ $field->field_key }}]"
                                            data-photo-index="{{ $i }}" data-field-key="{{ $field->field_key }}"
                                            @required($field->is_required) onchange="ftfUpdateQuantity({{ $i }}, '{{ $field->field_key }}')">
                                            <option value="">-- Select --</option>
                                            @foreach($options as $option)
                                                @php
                                                    $unit = isset($option['price_usd']) ? ($option['billing_unit'] ?? 'per_image') : ($option['billing_unit'] ?? '');
                                                    $amount = isset($option['price_usd']) ? $option['price_usd'] * $currency['exchange_rate'] : null;
                                                @endphp
                                                <option value="{{ $option['value'] }}" data-unit="{{ $unit }}"
                                                    data-price-usd="{{ $option['price_usd'] ?? '' }}"
                                                    data-option-label="{{ $option['label'] }}"
                                                    @selected((string) $oldValue === (string) $option['value'])>
                                                    {{ $option['label'] }}@if($amount !== null) — {{ $currency['symbol'] }}{{ number_format($amount, 2) }}{{ $unit ? ' / '.str_replace('per_', '', $unit) : '' }}@endif
                                                </option>
                                            @endforeach
                                        </select>
                                    @elseif($field->type === 'radio' || $field->type === 'checkbox')
                                        <div class="ftf-option-list">
                                            @foreach($options as $option)
                                                @php
                                                    $inputType = $field->type === 'radio' ? 'radio' : 'checkbox';
                                                    $inputValue = $inputType === 'checkbox' ? (array) $oldValue : [$oldValue];
                                                    $unit = isset($option['price_usd']) ? ($option['billing_unit'] ?? 'per_image') : ($option['billing_unit'] ?? '');
                                                    $amount = isset($option['price_usd']) ? $option['price_usd'] * $currency['exchange_rate'] : null;
                                                @endphp
                                                <label class="ftf-option">
                                                    @if(!empty($option['included']))
                                                        <input type="hidden" name="photos[{{ $photo['id'] }}][{{ $field->field_key }}][]" value="{{ $option['value'] }}">
                                                        <span>{{ $option['label'] }} (included)</span>
                                                    @else
                                                        <input type="{{ $inputType }}"
                                                            name="photos[{{ $photo['id'] }}][{{ $field->field_key }}]{{ $inputType === 'checkbox' ? '[]' : '' }}"
                                                            value="{{ $option['value'] }}" data-photo-index="{{ $i }}"
                                                            data-field-key="{{ $field->field_key }}" data-unit="{{ $unit }}"
                                                            @checked(in_array($option['value'], $inputValue, true))
                                                            @required($field->is_required && $loop->first)
                                                            @if($hasTimeRate) onchange="ftfUpdateQuantity({{ $i }}, '{{ $field->field_key }}')" @endif>
                                                    <span data-option-label="{{ $option['label'] }}"
                                                        data-price-usd="{{ $option['price_usd'] ?? '' }}"
                                                        data-unit="{{ $unit }}">
                                                        {{ $option['label'] }}
                                                        @if($amount !== null)
                                                            — {{ $currency['symbol'] }}{{ number_format($amount, 2) }}{{ $unit ? ' / '.str_replace('per_', '', $unit) : '' }}
                                                        @endif
                                                        @if(($option['multiplier'] ?? 1) > 1)
                                                            ({{ number_format(($option['multiplier'] - 1) * 100) }}% extra)
                                                        @endif
                                                    </span>
                                                    @endif
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if($field->description)
                                        <div class="ftf-help">{{ $field->description }}</div>
                                    @endif
                                    @error($key) <div class="ftf-error">{{ $message }}</div> @enderror

                                    @if($hasTimeRate)
                                        <div class="ftf-quantity-wrap mt-2" data-quantity-photo="{{ $i }}" data-quantity-field="{{ $field->field_key }}" hidden>
                                            <label class="ftf-help" data-quantity-label>Quantity for this file</label>
                                            <input class="ftf-control" type="number" min="0.01" step="any"
                                                name="photos[{{ $photo['id'] }}][quantities][{{ $field->field_key }}]"
                                                value="{{ old("photos.{$photo['id']}.quantities.{$field->field_key}", 1) }}">
                                            @error("photos.{$photo['id']}.quantities.{$field->field_key}") <div class="ftf-error">{{ $message }}</div> @enderror
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <section class="ftf-project-section">
                    <h2 class="h5 mb-4">Entire project</h2>
                    @foreach($fields->where('scope', 'project') as $field)
                        @php
                            $key = "project_fields.{$field->field_key}";
                            $value = old($key);
                        @endphp
                        <div class="ftf-form-group">
                            <label class="ftf-label" for="project-{{ $field->field_key }}">{{ $field->label }}@if($field->is_required) <span class="text-danger">*</span> @endif</label>
                            @if($field->type === 'file')
                                <input class="ftf-control" id="project-{{ $field->field_key }}" type="file"
                                    name="project_fields[{{ $field->field_key }}]" accept="image/*" @required($field->is_required)>
                            @elseif($field->type === 'textarea')
                                <textarea class="ftf-control" rows="4" id="project-{{ $field->field_key }}"
                                    name="project_fields[{{ $field->field_key }}]" @required($field->is_required)>{{ $value }}</textarea>
                            @elseif($field->type === 'text' || $field->type === 'number')
                                <input class="ftf-control" id="project-{{ $field->field_key }}" type="{{ $field->type }}"
                                    name="project_fields[{{ $field->field_key }}]" value="{{ $value }}" @required($field->is_required)>
                            @elseif($field->type === 'select')
                                <select class="ftf-control" id="project-{{ $field->field_key }}" name="project_fields[{{ $field->field_key }}]" @required($field->is_required)>
                                    <option value="">-- Select --</option>
                                    @foreach($field->options ?? [] as $option)
                                        <option value="{{ $option['value'] }}" @selected((string) $value === (string) $option['value'])>{{ $option['label'] }}</option>
                                    @endforeach
                                </select>
                            @elseif($field->type === 'radio' || $field->type === 'checkbox')
                                @foreach($field->options ?? [] as $option)
                                    @php
                                        $inputType = $field->type === 'radio' ? 'radio' : 'checkbox';
                                        $selectedValues = $inputType === 'checkbox' ? (array) $value : [$value];
                                    @endphp
                                    <label class="ftf-option">
                                        <input type="{{ $inputType }}" name="project_fields[{{ $field->field_key }}]{{ $inputType === 'checkbox' ? '[]' : '' }}"
                                            value="{{ $option['value'] }}" @checked(in_array($option['value'], $selectedValues, true))
                                            @required($field->is_required && $loop->first)>
                                        <span>{{ $option['label'] }}</span>
                                    </label>
                                @endforeach
                            @endif
                            @if($field->description) <div class="ftf-help">{{ $field->description }}</div> @endif
                            @error($key) <div class="ftf-error">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                </section>

                <div class="ftf-bottom-bar">
                    <a href="{{ route('upload') }}">&lt; Back</a>
                    <button type="submit" class="ftf-btn-continue">Continue &gt;</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function ftfUpdateQuantity(photoIndex, fieldKey) {
            const wrap = document.querySelector(`[data-quantity-photo="${photoIndex}"][data-quantity-field="${fieldKey}"]`);
            if (!wrap) return;
            const choices = document.querySelectorAll(`[data-photo-index="${photoIndex}"][data-field-key="${fieldKey}"]`);
            const selectedUnits = Array.from(choices).map(choice => {
                if (choice.tagName === 'SELECT') return choice.selectedOptions[0]?.dataset.unit || '';
                return choice.checked ? choice.dataset.unit || '' : '';
            }).filter(Boolean);
            const show = Array.from(choices).some(choice => {
                if (choice.tagName === 'SELECT') {
                    return ['per_hour', 'per_minute'].includes(choice.selectedOptions[0]?.dataset.unit || '');
                }
                return choice.checked && ['per_hour', 'per_minute'].includes(choice.dataset.unit || '');
            });
            wrap.hidden = !show;
            if (show) {
                const label = wrap.querySelector('[data-quantity-label]');
                label.textContent = selectedUnits[0] === 'per_hour' ? 'Number of hours' : 'Number of minutes';
            }
        }

        function ftfCopyPrev(index) {
            const previous = index - 1;
            document.querySelectorAll(`[data-photo-index="${previous}"]`).forEach(source => {
                const target = document.querySelector(`[data-photo-index="${index}"][data-field-key="${source.dataset.fieldKey}"][value="${CSS.escape(source.value)}"]`);
                if (source.type === 'radio' || source.type === 'checkbox') {
                    if (target) target.checked = source.checked;
                } else {
                    const targetField = document.querySelector(`[data-photo-index="${index}"][data-field-key="${source.dataset.fieldKey}"]`);
                    if (targetField) targetField.value = source.value;
                }
            });
            document.querySelectorAll(`[data-quantity-photo="${index}"]`).forEach(wrap => {
                const key = wrap.dataset.quantityField;
                const source = document.querySelector(`[data-quantity-photo="${previous}"][data-quantity-field="${key}"] input`);
                const target = wrap.querySelector('input');
                if (source && target) target.value = source.value;
                ftfUpdateQuantity(index, key);
            });
        }

        document.querySelectorAll('[data-quantity-photo]').forEach(wrap => {
            ftfUpdateQuantity(wrap.dataset.quantityPhoto, wrap.dataset.quantityField);
        });
    </script>
@endpush
