@extends('layouts.app')

@section('title', 'Order Summary | Picera Pro')

@push('styles')
    <style>
        /* Base Layout */
        .ftf-page-wrap {
            background: #ffffff;
            min-height: 100vh;
            padding-bottom: 100px;
            /* Space for fixed bottom bar */
            font-family: system-ui, -apple-system, sans-serif;
            color: #334155;
        }

        /* Top Header */
        .ftf-summary-header {
            background: #f8fafc;
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .ftf-summary-badge {
            display: inline-block;
            background: #3b82f6;
            /* Blue from image */
            color: #fff;
            padding: 6px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 4px;
            letter-spacing: 0.05em;
        }

        /* Main Container */
        .ftf-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Line Items */
        .ftf-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 16px 20px;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .ftf-item-left {
            flex: 1;
        }

        .ftf-item-title {
            font-weight: 600;
            font-size: 15px;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .ftf-item-desc {
            font-size: 14px;
            color: #475569;
        }

        .ftf-item-price {
            font-weight: 600;
            font-size: 15px;
            color: #0f172a;
            white-space: nowrap;
            margin-left: 20px;
        }

        /* Subtotal */
        .ftf-subtotal-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 20px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            margin-top: 10px;
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 15px;
            text-transform: uppercase;
        }

        /* Extras (Rush & Coupon) */
        .ftf-section-title {
            font-size: 15px;
            color: #475569;
            margin-bottom: 15px;
        }

        .ftf-checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }

        .ftf-checkbox-row {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            font-size: 15px;
            color: #334155;
        }

        .ftf-checkbox-row input[type="checkbox"] {
            width: 20px;
            height: 20px;
            border: 2px solid #cbd5e1;
            border-radius: 4px;
            cursor: pointer;
            accent-color: #3b82f6;
        }

        /* Coupon Section */
        .ftf-coupon-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 15px;
            color: #475569;
            cursor: pointer;
        }

        .ftf-coupon-row:hover {
            color: #0f172a;
        }

        /* Total Block */
        .ftf-total-block {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 30px;
            margin-bottom: 20px;
        }

        .ftf-total-price {
            font-size: 22px;
        }

        /* Fixed Bottom Bar */
        .ftf-bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
        }

        .ftf-btn-back {
            font-size: 15px;
            color: #475569;
            text-decoration: none;
            font-weight: 500;
        }

        .ftf-btn-back:hover {
            color: #0f172a;
        }

        .ftf-btn-continue {
            background: #f59e0b;
            color: #fff;
            border: 0;
            padding: 12px 40px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .ftf-btn-continue:hover {
            background: #d97706;
        }
    </style>
@endpush

@section('content')
    <div class="ftf-page-wrap">

        <!-- Top Header -->
        <div class="ftf-summary-header">
            <span class="ftf-summary-badge">ORDER SUMMARY</span>
        </div>

        <!-- Main Container -->
        <div class="ftf-container">
            <form action="{{ route('summary.submit') }}" method="POST" id="summaryForm">
                @csrf

                <!-- Line Items -->
                @php $itemsTotal = 0; @endphp
                @if(isset($groupedItems) && count($groupedItems) > 0)
                    @foreach($groupedItems as $item)
                        <div class="ftf-item">
                            <div class="ftf-item-left">
                                <div class="ftf-item-title">{{ $item['name'] }}</div>
                                <div class="ftf-item-desc">
                                    {{ $symbol }}{{ number_format($item['rate'], 2) }} per {{ $item['unit'] }} x {{ number_format($item['qty'], 2) }}
                                </div>
                            </div>
                            <div class="ftf-item-price">{{ $symbol }}{{ number_format($item['total'], 2) }}</div>
                        </div>
                        @php $itemsTotal += $item['total']; @endphp
                    @endforeach
                @else
                    <div class="ftf-item">
                        <div class="ftf-item-left">
                            <div class="ftf-item-title">No items added</div>
                        </div>
                    </div>
                @endif

                <!-- Subtotal -->
                <div class="ftf-subtotal-row">
                    <span>SUBTOTAL</span>
                    <span>{{ $symbol }}{{ number_format($subtotal, 2) }}</span>
                </div>

                <!-- Rush Service -->
                <div class="ftf-section-title">Rush service</div>
                <div class="ftf-checkbox-group">
                    <label class="ftf-checkbox-row">
                        <input type="checkbox" name="rush_service" value="36" onchange="calculateTotal()">
                        Rush service (up to 36 hours) Subtotal + 50%
                    </label>
                    <label class="ftf-checkbox-row">
                        <input type="checkbox" name="rush_service" value="24" onchange="calculateTotal()">
                        Rush service (up to 24 hours) Subtotal + 75%
                    </label>
                </div>

                <!-- Coupon Code -->
                <div class="ftf-coupon-row" onclick="toggleCoupon()">
                    <span>Apply Coupon Code</span>
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <div id="couponInputWrap" style="display:none; margin-top: 15px; margin-bottom: 20px;">
                    <input type="text" name="coupon_code" class="ftf-input" placeholder="Enter coupon code"
                        style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>

                <!-- Total Block -->
                <div class="ftf-total-block">
                    <span>Total:</span>
                    <span class="ftf-total-price" id="totalDisplay">{{ $symbol }}{{ number_format($subtotal, 2) }}</span>
                    <input type="hidden" name="total_amount" id="totalAmountInput" value="{{ $subtotal }}">
                </div>

                <!-- Fixed Bottom Bar -->
                <div class="ftf-bottom-bar">
                    <a href="{{ route('instructions') }}" class="ftf-btn-back">&lt; Back</a>
                    <button type="submit" class="ftf-btn-continue">Continue &gt;</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const subtotal = {{ $subtotal }};
        const currencySymbol = @json($symbol);

        function calculateTotal() {
            let total = subtotal;

            const rushCheckboxes = document.querySelectorAll('input[name="rush_service"]:checked');
            if (rushCheckboxes.length > 0) {
                let maxRush = 0;
                rushCheckboxes.forEach(cb => {
                    let val = parseInt(cb.value, 10);
                    if (val > maxRush) maxRush = val;
                });

                if (maxRush === 36) total += subtotal * 0.50;
                if (maxRush === 24) total += subtotal * 0.75;
            }

            document.getElementById('totalDisplay').innerText = currencySymbol + total.toFixed(2);
            document.getElementById('totalAmountInput').value = total.toFixed(2);
        }

        // Ensure only one rush service can be selected at a time
        document.querySelectorAll('input[name="rush_service"]').forEach(cb => {
            cb.addEventListener('change', function () {
                if (this.checked) {
                    document.querySelectorAll('input[name="rush_service"]').forEach(other => {
                        if (other !== this) other.checked = false;
                    });
                }
                calculateTotal();
            });
        });

        function toggleCoupon() {
            const wrap = document.getElementById('couponInputWrap');
            wrap.style.display = wrap.style.display === 'none' ? 'block' : 'none';
        }
    </script>
@endpush