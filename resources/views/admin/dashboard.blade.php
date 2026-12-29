@extends('layouts.app')

@section('title', 'Admin dashboard')

@section('content')
    <h1>Admin dashboard</h1>
    <div class="grid dashboard-grid">
        <section class="panel"><span class="muted">All orders</span><strong class="metric">{{ $orderCount }}</strong></section>
        <section class="panel"><span class="muted">Pending orders</span><strong class="metric">{{ $pendingCount }}</strong></section>
        <section class="panel"><span class="muted">Active products</span><strong class="metric">{{ $activeProductCount }}</strong></section>
        <section class="panel"><span class="muted">Low stock (5 or fewer)</span><strong class="metric">{{ $lowStockCount }}</strong></section>
    </div>
    <section class="panel dashboard-value">
        <span class="muted">Order value excluding cancelled orders</span>
        <strong class="metric">{{ number_format($orderValue) }} MMK</strong>
        <p class="muted">This is order value, not confirmed collected revenue. Payment providers are not connected.</p>
    </section>
    <div class="actions">
        <a class="button" href="{{ route('admin.orders.index') }}">Manage orders</a>
        <a class="button secondary" href="{{ route('admin.inventory.index') }}">Manage inventory</a>
        <a class="button secondary" href="{{ route('admin.products.index') }}">Manage products</a>
        <a class="button secondary" href="{{ route('admin.categories.index') }}">Manage categories</a>
    </div>
    <h2>Recent orders</h2>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th>Created</th></tr></thead>
            <tbody>
            @forelse ($recentOrders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
                    <td>{{ $order->user?->name ?? 'Account removed' }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>{{ number_format($order->total) }} MMK</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
