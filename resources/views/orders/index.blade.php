@extends('layouts.app')

@section('title', 'My orders')

@section('content')
    <h1>My orders</h1>
    @forelse ($orders as $order)
        <article class="panel" style="margin-bottom: 14px">
            <div class="actions">
                <strong>Order #{{ $order->id }}</strong>
                <span class="muted">{{ $order->created_at->format('Y-m-d H:i') }}</span>
                <span>{{ ucfirst($order->status) }}</span>
            </div>
            <p>{{ $order->items->count() }} item(s) · {{ number_format($order->total) }} MMK</p>
            <a href="{{ route('orders.show', $order) }}">View order</a>
        </article>
    @empty
        <div class="panel">You have not placed any orders yet.</div>
    @endforelse
    <div class="pagination">{{ $orders->links() }}</div>
@endsection
