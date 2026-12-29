@extends('layouts.app')

@section('title', 'Shop products')

@section('content')
    <h1>Shop products</h1>
    <p class="muted">A small Laravel e-commerce learning app. Prices are shown in MMK.</p>

    @if ($products->isEmpty())
        <div class="panel">No products yet. An admin can add products from Manage products.</div>
    @else
        <div class="grid">
            @foreach ($products as $product)
                <article class="card">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                    @endif
                    <p class="muted">{{ $product->category?->name ?? 'General' }}</p>
                    <h2><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h2>
                    <p class="price">{{ number_format($product->price) }} MMK</p>
                    <p class="muted">{{ $product->stock > 0 ? $product->stock.' in stock' : 'Out of stock' }}</p>
                    <div class="actions">
                        <a class="button" href="{{ route('products.show', $product) }}">View product</a>
                        @if ($product->stock > 0)
                            <form method="post" action="{{ route('cart.items.store') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button class="secondary" type="submit">Add to cart</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <div class="pagination">{{ $products->links() }}</div>
    @endif
@endsection
