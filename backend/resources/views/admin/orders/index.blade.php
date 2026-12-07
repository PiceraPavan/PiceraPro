@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <div class="container py-4">
        <h1>Orders</h1>
        <p><a href="{{ route('admin.services.index') }}">Services</a> · <a href="{{ route('admin.instructions.index') }}">Instruction settings</a></p>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->client_name ?? $order->client_email ?? 'Guest' }}</td>
                            <td>{{ $order->service_name ?? '—' }}</td>
                            <td>{{ $order->currency }} {{ number_format((float) $order->total_amount, 2) }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($order->status)) }}</td>
                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td><a class="btn btn-sm btn-primary" href="{{ route('admin.orders.show', $order) }}">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    </div>
@endsection
