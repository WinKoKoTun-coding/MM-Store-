@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <p><a href="{{ route('products.index') }}">← Shop</a></p>
    <section class="panel">
        @if ($product->image_path)
            <img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
        @endif
        <p class="muted">{{ $product->category?->name ?? 'General' }}</p>
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description }}</p>
        <p class="price">{{ number_format($product->price) }} MMK</p>
        <p class="muted">{{ $product->stock }} in stock</p>

        @if ($product->stock > 0)
            <form method="post" action="{{ route('cart.items.store') }}" class="stack">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <label for="quantity">Quantity</label>
                <input id="quantity" name="quantity" type="number" min="1" max="{{ min(99, $product->stock) }}" value="1" required>
                <button type="submit">Add to cart</button>
                <a class="button secondary" href="{{ route('cart.index') }}">View cart</a>
            </form>
        @else
            <button type="button" disabled>Out of stock</button>
        @endif
    </section>
@endsection
