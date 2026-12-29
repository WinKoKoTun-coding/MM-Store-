@extends('layouts.app')

@section('title', 'Manage products')

@section('content')
    <div class="actions">
        <h1>Manage products</h1>
        <a class="button" href="{{ route('admin.products.create') }}">Add product</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
            <tr><th>Product</th><th>Price (MMK)</th><th>Stock</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->price) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->is_active ? 'Active' : 'Hidden' }}</td>
                    <td class="actions">
                        <a class="button secondary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        <form method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button class="danger" type="submit">Delete</button>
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
