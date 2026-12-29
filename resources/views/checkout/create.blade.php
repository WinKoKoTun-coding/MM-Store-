@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1>Checkout</h1>
    @php($checkoutTotal = $cart->items->sum(fn ($item) => $item->product ? $item->product->price * $item->quantity : 0))
    <div class="checkout-grid">
        <form class="panel stack" method="post" action="{{ route('checkout.store') }}">
            @csrf
            <h2>Delivery details</h2>
            <label for="recipient_name">Recipient name</label>
            <input id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required maxlength="160">
            <label for="phone">Phone number</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="32" autocomplete="tel">
            <label for="delivery_address">Delivery address</label>
            <textarea id="delivery_address" name="delivery_address" rows="3" required maxlength="1000">{{ old('delivery_address') }}</textarea>
            <label for="city">Township / city</label>
            <input id="city" name="city" value="{{ old('city') }}" required maxlength="120">
            <label for="delivery_note">Delivery note (optional)</label>
            <textarea id="delivery_note" name="delivery_note" rows="2" maxlength="500">{{ old('delivery_note') }}</textarea>
            <label for="payment_method">Payment method</label>
            <select id="payment_method" name="payment_method" required>
                <option value="cash_on_delivery" @selected(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery')>Cash on delivery</option>
                <option value="kbzpay" @selected(old('payment_method') === 'kbzpay')>KBZPay (demo/manual)</option>
                <option value="wavepay" @selected(old('payment_method') === 'wavepay')>WavePay (demo/manual)</option>
            </select>
            <p class="muted">Online payment options are not connected to a payment provider.</p>
            <button type="submit">Place order</button>
        </form>

        <section class="panel">
            <h2>Order summary</h2>
            @foreach ($cart->items as $item)
                @if ($item->product)
                    <div class="summary-row">
                        <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                        <strong>{{ number_format($item->product->price * $item->quantity) }} MMK</strong>
                    </div>
                @endif
            @endforeach
            <hr>
            <div class="summary-row">
                <strong>Subtotal</strong>
                <strong>{{ number_format($checkoutTotal) }} MMK</strong>
            </div>
            <p class="muted">No delivery fee is calculated yet. The store will confirm delivery arrangements.</p>
            <a href="{{ route('cart.index') }}">Return to cart</a>
        </section>
    </div>
@endsection
