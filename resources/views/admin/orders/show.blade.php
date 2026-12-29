@extends('layouts.app')

@section('title', 'Manage order #'.$order->id)

@section('content')
    <p><a href="{{ route('admin.orders.index') }}">← Orders</a></p>
    <h1>Order #{{ $order->id }}</h1>
    <div class="admin-order-grid">
        <section class="panel">
            <h2>Customer</h2>
            <p>{{ $order->user?->name ?? 'Account removed' }}</p>
            @if ($order->user)
                <p><a href="mailto:{{ $order->user->email }}">{{ $order->user->email }}</a></p>
            @endif
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Payment:</strong> {{ str_replace('_', ' ', ucfirst($order->payment_method)) }} ({{ ucfirst($order->payment_status ?? 'unpaid') }})</p>
            <p class="muted">Payment status must only be changed after verifying payment outside this demo.</p>
        </section>
        <section class="panel">
            <h2>Delivery</h2>
            @if ($order->recipient_name)
                <p><strong>{{ $order->recipient_name }}</strong></p>
                <p>{{ $order->phone }}</p>
                <p>{{ $order->delivery_address }}, {{ $order->city }}</p>
                @if ($order->delivery_note)<p class="muted">{{ $order->delivery_note }}</p>@endif
            @else
                <p class="muted">No delivery details were recorded for this order.</p>
            @endif
        </section>
    </div>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Product</th><th>Unit price</th><th>Quantity</th><th>Line total</th></tr></thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ number_format($item->unit_price) }} MMK</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->line_total) }} MMK</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <h2>Total: {{ number_format($order->total) }} MMK</h2>
    </div>
    @if (count($nextStatuses))
        <form class="panel actions status-form" method="post" action="{{ route('admin.orders.update-status', $order) }}">
            @csrf
            @method('PATCH')
            <label for="status">Move order to</label>
            <select id="status" name="status" required>
                @foreach ($nextStatuses as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button type="submit">Update status</button>
            @if (in_array('cancelled', $nextStatuses, true))
                <p class="muted">Cancelling this order restores its items to stock.</p>
            @endif
        </form>
    @else
        <p class="muted">This order is {{ $order->status }} and cannot move to another status.</p>
    @endif
@endsection
