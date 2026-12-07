@extends('layouts.app')

@section('title', 'Order '.$order->order_number)

@section('content')
    <div class="container py-4">
        <a href="{{ route('admin.orders.index') }}">&lt; Orders</a>
        <h1 class="mt-3">{{ $order->order_number }}</h1>
        <dl class="row">
            <dt class="col-sm-3">Customer</dt><dd class="col-sm-9">{{ $order->client_name ?? 'Guest' }} {{ $order->client_email ? '('.$order->client_email.')' : '' }}</dd>
            <dt class="col-sm-3">Service</dt><dd class="col-sm-9">{{ $order->service_name ?? '—' }}</dd>
            <dt class="col-sm-3">Currency</dt><dd class="col-sm-9">{{ $order->currency }}</dd>
            <dt class="col-sm-3">Subtotal</dt><dd class="col-sm-9">{{ number_format((float) $order->subtotal, 2) }}</dd>
            <dt class="col-sm-3">Rush service</dt><dd class="col-sm-9">{{ $order->rush_service ? $order->rush_service.' hours' : 'No' }}</dd>
            <dt class="col-sm-3">Total</dt><dd class="col-sm-9">{{ number_format((float) $order->total_amount, 2) }}</dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ str_replace('_', ' ', ucfirst($order->status)) }}</dd>
        </dl>

        <h2 class="h4">Order details</h2>
        <pre class="border rounded p-3 bg-light">{{ json_encode($order->details, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
    </div>
@endsection
