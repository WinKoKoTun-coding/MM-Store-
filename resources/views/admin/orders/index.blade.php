@extends('layouts.app')

@section('title', 'Manage orders')

@section('content')
    <h1>Manage orders</h1>
    <form class="panel actions filters" method="get" action="{{ route('admin.orders.index') }}">
        <label for="order-search">Search order ID, customer, or email</label>
        <input id="order-search" name="search" value="{{ request('search') }}" type="search">
        <label for="order-status">Status</label>
        <select id="order-status" name="status">
            <option value="">All statuses</option>
            @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
        <a class="button secondary" href="{{ route('admin.orders.index') }}">Clear</a>
    </form>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Payment</th><th>Total</th><th>Created</th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
                    <td>{{ $order->user?->name ?? 'Account removed' }}<br><span class="muted">{{ $order->user?->email }}</span></td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>{{ str_replace('_', ' ', ucfirst($order->payment_method)) }}<br><span class="muted">{{ ucfirst($order->payment_status ?? 'unpaid') }}</span></td>
                    <td>{{ number_format($order->total) }} MMK</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No matching orders.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $orders->links() }}</div>
@endsection
