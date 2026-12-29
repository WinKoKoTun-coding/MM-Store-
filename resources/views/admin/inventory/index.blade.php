@extends('layouts.app')

@section('title', 'Manage inventory')

@section('content')
    <h1>Manage inventory</h1>
    <p class="muted">Set the available stock quantity. Inactive products stay hidden from the shop; edit a product to change availability.</p>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Availability</th><th>Stock</th></tr></thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td><a href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a></td>
                    <td>{{ $product->category?->name ?? 'General' }}</td>
                    <td>{{ number_format($product->price) }} MMK</td>
                    <td>{{ $product->is_active ? 'Active' : 'Hidden' }}</td>
                    <td>
                        <form class="inline actions" method="post" action="{{ route('admin.inventory.update', $product) }}">
                            @csrf
                            @method('PATCH')
                            <input aria-label="Stock for {{ $product->name }}" name="stock" type="number" min="0" max="1000000"
                                   value="{{ $product->stock }}" required>
                            <button class="secondary" type="submit">Save stock</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No products found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $products->links() }}</div>
@endsection
