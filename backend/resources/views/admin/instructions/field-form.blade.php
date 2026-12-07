@php
    $formId = $field?->id ?? 'new';
    $hasOldInput = (string) old('_field_id', '') === (string) $formId;
    $oldFieldInput = fn (string $key, mixed $default) => $hasOldInput ? old($key, $default) : $default;
    $optionRows = $oldFieldInput('options_rows', $field?->options ?? []);
    if (!is_array($optionRows) || $optionRows === []) {
        $optionRows = [[]];
    }
@endphp

<div class="row">
    <input type="hidden" name="_field_id" value="{{ $formId }}">
    <div class="col-md-5 mb-2">
        <label class="form-label">Label</label>
        <input class="form-control" name="label" value="{{ $oldFieldInput('label', $field?->label ?? '') }}" required>
    </div>
    <div class="col-md-3 mb-2">
        <label class="form-label">Applies to</label>
        <select class="form-control" name="scope" required>
            @foreach(['photo' => 'Each file', 'project' => 'Entire project'] as $value => $label)
                <option value="{{ $value }}" @selected($oldFieldInput('scope', $field?->scope ?? 'photo') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 mb-2">
        <label class="form-label">Input type</label>
        <select class="form-control" name="type" required>
            @foreach(['text', 'textarea', 'number', 'select', 'radio', 'checkbox', 'file'] as $type)
                <option value="{{ $type }}" @selected($oldFieldInput('type', $field?->type ?? 'text') === $type)>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-1 mb-2 pt-4">
        <label><input type="checkbox" name="is_required" value="1" @checked($oldFieldInput('is_required', $field?->is_required ?? false))> Required</label>
        <label><input type="checkbox" name="is_active" value="1" @checked($oldFieldInput('is_active', $field?->is_active ?? true))> Active</label>
    </div>
    <div class="col-12 mb-2">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="2">{{ $oldFieldInput('description', $field?->description ?? '') }}</textarea>
    </div>
    <div class="col-12 mb-3" data-option-editor data-next-index="{{ count($optionRows) }}">
        <label class="form-label">Options</label>
        <small class="form-text text-muted d-block mb-2">
            Option names are what customers choose. Enter the base price in USD; the customer's currency is applied automatically.
        </small>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Option name</th>
                        <th>Price</th>
                        <th>Billing unit</th>
                        <th>Included</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody data-option-list>
                    @foreach($optionRows as $index => $option)
                        @php($option = is_array($option) ? $option : [])
                        <tr data-option-row>
                            <td>
                                @if(!empty($option['value']))
                                    <input type="hidden" name="options_rows[{{ $index }}][value]" value="{{ $option['value'] }}">
                                @endif
                                @if(isset($option['multiplier']))
                                    <input type="hidden" name="options_rows[{{ $index }}][multiplier]" value="{{ $option['multiplier'] }}">
                                @endif
                                <input class="form-control" name="options_rows[{{ $index }}][label]" value="{{ $option['label'] ?? '' }}" placeholder="Basic" aria-label="Option name">
                                @error("options.{$index}.label") <div class="text-danger small">{{ $message }}</div> @enderror
                                @error("options.{$index}.value") <div class="text-danger small">{{ $message }}</div> @enderror
                            </td>
                            <td>
                                <input class="form-control" type="number" min="0" step="0.01" name="options_rows[{{ $index }}][price_usd]" value="{{ $option['price_usd'] ?? '' }}" placeholder="10.00" aria-label="Price">
                                @error("options.{$index}.price_usd") <div class="text-danger small">{{ $message }}</div> @enderror
                            </td>
                            <td>
                                <select class="form-control" name="options_rows[{{ $index }}][billing_unit]" aria-label="Billing unit">
                                    <option value="">No charge</option>
                                    @foreach(['per_image' => 'Per image', 'per_hour' => 'Per hour', 'per_minute' => 'Per minute', 'per_event' => 'Per event'] as $unit => $label)
                                        <option value="{{ $unit }}" @selected(($option['billing_unit'] ?? (isset($option['price_usd']) ? 'per_image' : '')) === $unit)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error("options.{$index}.billing_unit") <div class="text-danger small">{{ $message }}</div> @enderror
                            </td>
                            <td class="text-center">
                                <input type="checkbox" name="options_rows[{{ $index }}][included]" value="1" @checked(!empty($option['included'])) aria-label="Included option">
                            </td>
                            <td><button class="btn btn-sm btn-outline-danger" type="button" data-remove-option>Remove</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <template data-option-template>
            <tr data-option-row>
                <td><input class="form-control" name="options_rows[__INDEX__][label]" placeholder="Basic" aria-label="Option name"></td>
                <td><input class="form-control" type="number" min="0" step="0.01" name="options_rows[__INDEX__][price_usd]" placeholder="10.00" aria-label="Price"></td>
                <td>
                    <select class="form-control" name="options_rows[__INDEX__][billing_unit]" aria-label="Billing unit">
                        <option value="">No charge</option>
                        <option value="per_image">Per image</option>
                        <option value="per_hour">Per hour</option>
                        <option value="per_minute">Per minute</option>
                        <option value="per_event">Per event</option>
                    </select>
                </td>
                <td class="text-center"><input type="checkbox" name="options_rows[__INDEX__][included]" value="1" aria-label="Included option"></td>
                <td><button class="btn btn-sm btn-outline-danger" type="button" data-remove-option>Remove</button></td>
            </tr>
        </template>
        @error('options_rows') <div class="text-danger small">{{ $message }}</div> @enderror
        @error('options') <div class="text-danger small">{{ $message }}</div> @enderror
        <button class="btn btn-sm btn-outline-primary" type="button" data-add-option>Add option</button>
    </div>
</div>

@once
    @push('scripts')
        <script>
            (() => {
                if (window.instructionOptionEditorReady) return;
                window.instructionOptionEditorReady = true;

                document.addEventListener('click', event => {
                    const addButton = event.target.closest('[data-add-option]');
                    if (addButton) {
                        const editor = addButton.closest('[data-option-editor]');
                        const index = Number(editor.dataset.nextIndex);
                        editor.dataset.nextIndex = String(index + 1);
                        const template = editor.querySelector('[data-option-template]');
                        editor.querySelector('[data-option-list]').insertAdjacentHTML(
                            'beforeend',
                            template.innerHTML.replace(/__INDEX__/g, String(index))
                        );
                        return;
                    }

                    const removeButton = event.target.closest('[data-remove-option]');
                    if (!removeButton) return;
                    const editor = removeButton.closest('[data-option-editor]');
                    removeButton.closest('[data-option-row]').remove();
                    editor.querySelectorAll('[data-option-row]').forEach((row, index) => {
                        row.querySelectorAll('[name]').forEach(input => {
                            input.name = input.name.replace(/options_rows\[\d+\]/, `options_rows[${index}]`);
                        });
                    });
                    editor.dataset.nextIndex = String(editor.querySelectorAll('[data-option-row]').length);
                });
            })();
        </script>
    @endpush
@endonce
