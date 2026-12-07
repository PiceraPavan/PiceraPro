@extends('layouts.app')

@section('title', 'Manage Instructions')

@section('content')
    <div class="container py-4">
        @php
            $currencyRows = old('currencies', $settings->currencies);
            if (!is_array($currencyRows) || $currencyRows === []) {
                $currencyRows = [[]];
            }
        @endphp
        <h1>Instruction Settings</h1>
        <p><a href="{{ route('admin.services.index') }}">Services</a> · <a href="{{ route('admin.orders.index') }}">Orders</a></p>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <section class="card card-body mb-4">
            <h2 class="h5">Currencies</h2>
            <p>Exchange rates are relative to USD. India automatically uses INR; the selected default currency is used for every other country.</p>
            <p class="small text-muted">Country detection uses the local MaxMind GeoLite2 Country database at <code>storage/app/geoip/GeoLite2-Country.mmdb</code>. If it is unavailable, the default currency is used.</p>
            <form action="{{ route('admin.instructions.currencies.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="table-responsive" data-currency-editor data-next-index="{{ count($currencyRows) }}">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Symbol</th>
                                <th>Rate per USD</th>
                                <th>Default for other countries</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody data-currency-list>
                            @foreach($currencyRows as $index => $currencyRow)
                                @php
                                    $currencyRow = is_array($currencyRow) ? $currencyRow : [];
                                @endphp
                                <tr data-currency-row>
                                    <td>
                                        <input class="form-control" name="currencies[{{ $index }}][code]" value="{{ $currencyRow['code'] ?? '' }}" placeholder="USD" required>
                                        @error("currencies.{$index}.code") <div class="text-danger small">{{ $message }}</div> @enderror
                                    </td>
                                    <td><input class="form-control" name="currencies[{{ $index }}][symbol]" value="{{ $currencyRow['symbol'] ?? '' }}" placeholder="$" required></td>
                                    <td><input class="form-control" type="number" min="0.000001" step="any" name="currencies[{{ $index }}][exchange_rate]" value="{{ $currencyRow['exchange_rate'] ?? '' }}" required></td>
                                    <td class="text-center"><input type="checkbox" name="currencies[{{ $index }}][is_default]" value="1" @checked(!empty($currencyRow['is_default']) || (!array_key_exists('is_default', $currencyRow) && ($currencyRow['code'] ?? null) === 'USD')) aria-label="Default currency"></td>
                                    <td><button class="btn btn-sm btn-outline-danger" type="button" data-remove-currency>Remove</button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <template data-currency-template>
                        <tr data-currency-row>
                            <td><input class="form-control" name="currencies[__INDEX__][code]" placeholder="USD" required></td>
                            <td><input class="form-control" name="currencies[__INDEX__][symbol]" placeholder="$" required></td>
                            <td><input class="form-control" type="number" min="0.000001" step="any" name="currencies[__INDEX__][exchange_rate]" required></td>
                            <td class="text-center"><input type="checkbox" name="currencies[__INDEX__][is_default]" value="1" aria-label="Default currency"></td>
                            <td><button class="btn btn-sm btn-outline-danger" type="button" data-remove-currency>Remove</button></td>
                        </tr>
                    </template>
                </div>
                @error('currencies') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                <button class="btn btn-sm btn-outline-primary mb-2" type="button" data-add-currency>Add currency</button>
                <div><button class="btn btn-primary">Save currencies</button></div>
            </form>
        </section>

        <h2 class="h4">Fields</h2>
        @foreach($fields as $field)
            <section class="card card-body mb-3">
                <form action="{{ route('admin.instructions.fields.update', $field) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.instructions.field-form', ['field' => $field])
                    <button class="btn btn-primary">Save field</button>
                </form>
                <form action="{{ route('admin.instructions.fields.destroy', $field) }}" method="POST" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger" onclick="return confirm('Delete this instruction field?')">Delete field</button>
                </form>
            </section>
        @endforeach

        <section class="card card-body mt-4">
            <h2 class="h5">Add instruction field</h2>
            <form action="{{ route('admin.instructions.fields.store') }}" method="POST">
                @csrf
                @include('admin.instructions.field-form', ['field' => null])
                <button class="btn btn-success">Add field</button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('click', event => {
            const addButton = event.target.closest('[data-add-currency]');
            if (addButton) {
                const editor = document.querySelector('[data-currency-editor]');
                const index = Number(editor.dataset.nextIndex);
                editor.dataset.nextIndex = String(index + 1);
                const template = editor.querySelector('[data-currency-template]');
                editor.querySelector('[data-currency-list]').insertAdjacentHTML(
                    'beforeend',
                    template.innerHTML.replace(/__INDEX__/g, String(index))
                );
                return;
            }

            const removeButton = event.target.closest('[data-remove-currency]');
            if (!removeButton) return;
            const editor = removeButton.closest('[data-currency-editor]');
            removeButton.closest('[data-currency-row]').remove();
            editor.querySelectorAll('[data-currency-row]').forEach((row, index) => {
                row.querySelectorAll('[name]').forEach(input => {
                    input.name = input.name.replace(/currencies\[\d+\]/, `currencies[${index}]`);
                });
            });
            editor.dataset.nextIndex = String(editor.querySelectorAll('[data-currency-row]').length);
        });
    </script>
@endpush
