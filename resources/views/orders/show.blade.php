@extends('layouts.app')

@section('title', 'Order #'.$order->id)

@section('content')
    <h1>Order #{{ $order->id }}</h1>
    <p class="muted">Status: {{ ucfirst($order->status) }} · Payment: {{ str_replace('_', ' ', ucfirst($order->payment_method)) }} ({{ ucfirst($order->payment_status ?? 'unpaid') }})</p>
    @if ($order->recipient_name)
        <section class="panel delivery-summary">
            <h2>Delivery details</h2>
            <p><strong>{{ $order->recipient_name }}</strong> · {{ $order->phone }}</p>
            <p>{{ $order->delivery_address }}, {{ $order->city }}</p>
            @if ($order->delivery_note)
                <p class="muted">{{ $order->delivery_note }}</p>
            @endif
        </section>
    @endif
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
        <p class="muted">Payment providers are demo-only; no real charge was made.</p>
    </div>
@endsection
