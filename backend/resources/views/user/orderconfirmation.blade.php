@extends('layouts.app')

@section('title', 'Order Confirmed | Picera Pro')

@section('content')
    @php
        $details = $order->details;
        $symbol = $details['currency']['symbol'] ?? $order->currency;
        $lineItems = $details['line_items'] ?? [];
        $photos = $details['photos'] ?? [];
        $instructions = $details['instructions'] ?? [];
        $instructionFields = $details['instruction_fields'] ?? [];
        $clientInfo = $details['client_info'] ?? [];
        $requirements = $details['requirements'] ?? [];
    @endphp
    <div class="container py-5" style="max-width:900px">
        <div class="alert alert-success">
            <h1 class="h3">Order confirmed</h1>
            <p class="mb-0">Your order ID is <strong>{{ $order->order_number }}</strong>.</p>
        </div>

        <h2 class="h5 mt-4">Order summary</h2>
        <dl class="row">
            <dt class="col-sm-4">Service</dt><dd class="col-sm-8">{{ $order->service_name ?? 'Not specified' }}{{ !empty($details['service']['category']) ? ' · '.$details['service']['category'] : '' }}</dd>
            <dt class="col-sm-4">Files</dt><dd class="col-sm-8">{{ count($photos) }}</dd>
            <dt class="col-sm-4">Currency</dt><dd class="col-sm-8">{{ $order->currency }}</dd>
            <dt class="col-sm-4">Subtotal</dt><dd class="col-sm-8">{{ $symbol }}{{ number_format((float) $order->subtotal, 2) }}</dd>
            <dt class="col-sm-4">Rush service</dt><dd class="col-sm-8">{{ $order->rush_service ? $order->rush_service.' hours' : 'None' }}</dd>
            <dt class="col-sm-4">Total</dt><dd class="col-sm-8"><strong>{{ $symbol }}{{ number_format((float) $order->total_amount, 2) }}</strong></dd>
        </dl>

        @if($clientInfo)
            <h2 class="h5 mt-4">Client details</h2>
            <dl class="row">
                <dt class="col-sm-4">Lead name</dt><dd class="col-sm-8">{{ $clientInfo['lead_name'] ?? '—' }}</dd>
                <dt class="col-sm-4">Spouse name</dt><dd class="col-sm-8">{{ $clientInfo['spouse_name'] ?? '—' }}</dd>
                <dt class="col-sm-4">Capture date</dt><dd class="col-sm-8">{{ $clientInfo['capture_date'] ?? '—' }}</dd>
                <dt class="col-sm-4">Package</dt><dd class="col-sm-8">{{ $clientInfo['package'] ?? '—' }}</dd>
                @if(!empty($clientInfo['editor_note']))
                    <dt class="col-sm-4">Editor note</dt><dd class="col-sm-8">{{ $clientInfo['editor_note'] }}</dd>
                @endif
            </dl>
        @endif

        @if(!empty($requirements['services_included']) || !empty($requirements['complementary_services']))
            <h2 class="h5 mt-4">Service requirements</h2>
            @foreach([
                'Services included' => $requirements['services_included'] ?? [],
                'Complementary services' => $requirements['complementary_services'] ?? [],
            ] as $heading => $items)
                @if($items)
                    <h3 class="h6">{{ $heading }}</h3>
                    <ul>
                        @foreach($items as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif
            @endforeach
        @endif

        <h2 class="h5 mt-4">Pricing details</h2>
        <ul class="list-group mb-4">
            @forelse($lineItems as $item)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $item['name'] }} — {{ $item['qty'] }} × {{ $symbol }}{{ number_format($item['rate'], 2) }} / {{ $item['unit'] }}</span>
                    <strong>{{ $symbol }}{{ number_format($item['total'], 2) }}</strong>
                </li>
            @empty
                <li class="list-group-item">No priced options were selected.</li>
            @endforelse
        </ul>

        <h2 class="h5">Files</h2>
        <ul>
            @foreach($photos as $photo)
                <li>{{ $photo['name'] ?? 'File' }}</li>
            @endforeach
        </ul>

        <h2 class="h5 mt-4">Instructions</h2>
        @foreach($instructions['photos'] ?? [] as $photoId => $answers)
            <div class="border rounded p-3 mb-2">
                <strong>{{ collect($photos)->firstWhere('id', $photoId)['name'] ?? 'File '.$loop->iteration }}</strong>
                <ul class="mb-0">
                    @foreach($answers as $key => $value)
                        @if($key !== 'quantities')
                            <li>{{ $instructionFields[$key]['label'] ?? str_replace('_', ' ', ucfirst($key)) }}: {{ is_array($value) ? implode(', ', $value) : $value }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endforeach
        @if(!empty($instructions['project']))
            <h3 class="h6 mt-3">Project-wide instructions</h3>
            <ul>
                @foreach($instructions['project'] as $key => $value)
                    <li>{{ $instructionFields[$key]['label'] ?? str_replace('_', ' ', ucfirst($key)) }}: {{ $value }}</li>
                @endforeach
            </ul>
        @endif

        <a class="btn btn-primary mt-3" href="{{ route('upload') }}">Start another order</a>
    </div>
@endsection
