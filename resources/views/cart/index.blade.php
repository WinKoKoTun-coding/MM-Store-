@extends('layouts.app')

@section('title', 'Your cart')

@section('content')
    <h1>Your cart</h1>
    @if ($cart->items->isEmpty())
        <section class="panel cart-empty">
            <p>Your cart is empty.</p>
            <a class="button" href="{{ route('products.index') }}">Continue shopping</a>
        </section>
    @else
        @php($cartTotal = $cart->items->sum(fn ($item) => $item->product ? $item->product->price * $item->quantity : 0))
        <div class="cart-layout">
            <div class="cart-items-list">
                @foreach ($cart->items as $item)
                    @if ($item->product)
                        <article class="cart-item">
                            <a class="cart-item-image" href="{{ route('products.show', $item->product) }}">
                                @if ($item->product->image_path)
                                    <img src="{{ asset('storage/'.$item->product->image_path) }}" alt="{{ $item->product->name }}">
                                @else
                                    <span class="cart-image-placeholder" aria-label="No product image">No image</span>
                                @endif
                            </a>
                            <div class="cart-item-details">
                                <a class="cart-item-name" href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a>
                                <p class="muted">{{ number_format($item->product->price) }} MMK each</p>
                                @if (!$item->product->is_active || $item->product->stock < $item->quantity)
                                    <p class="cart-item-warning">This quantity is currently unavailable. Update it or remove the item.</p>
                                @endif
                                <div class="cart-item-controls">
                                    <form class="cart-quantity-form" method="post" action="{{ route('cart.items.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="quantity-{{ $item->id }}">Quantity</label>
                                        <input id="quantity-{{ $item->id }}" name="quantity" type="number" min="1" max="99"
                                               value="{{ $item->quantity }}" required>
                                        <button class="secondary" type="submit">Update</button>
                                    </form>
                                    <form method="post" action="{{ route('cart.items.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="danger" type="submit">Remove</button>
                                    </form>
                                </div>
                            </div>
                            <div class="cart-item-total">
                                <span class="muted">Subtotal</span>
                                <strong>{{ number_format($item->product->price * $item->quantity) }} MMK</strong>
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
            <aside class="panel cart-summary-card">
                <h2>Order summary</h2>
                <div class="summary-row">
                    <span>Items ({{ $cart->items->sum('quantity') }})</span>
                    <strong>{{ number_format($cartTotal) }} MMK</strong>
                </div>
                <div class="summary-row">
                    <span>Delivery</span>
                    <span class="muted">Confirmed separately</span>
                </div>
                <hr>
                <div class="summary-row cart-total-row">
                    <strong>Subtotal</strong>
                    <strong>{{ number_format($cartTotal) }} MMK</strong>
                </div>
                <p class="muted">No delivery fee is calculated yet.</p>
                <a class="button" href="{{ route('checkout.create') }}">Continue to checkout</a>
                <a class="cart-continue-shopping" href="{{ route('products.index') }}">Continue shopping</a>
            </aside>
        </div>
    @endif
@endsection
