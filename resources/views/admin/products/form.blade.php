@extends('layouts.app')

@php($editing = $product->exists)

@section('title', $editing ? 'Edit product' : 'Add product')

@section('content')
    <h1>{{ $editing ? 'Edit product' : 'Add product' }}</h1>
    <form class="panel stack" method="post"
          action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="160">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" required>
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            <option value="">General</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
        <label for="price">Price (MMK)</label>
        <input id="price" name="price" type="number" min="0" max="1000000000" value="{{ old('price', $product->price) }}" required>
        <label for="stock">Stock</label>
        <input id="stock" name="stock" type="number" min="0" max="1000000" value="{{ old('stock', $product->stock ?? 0) }}" required>
        <input type="hidden" name="is_active" value="0">
        <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> Active in shop</label>
        <label for="image">Product image (JPG, PNG, WebP; up to 2 MB)</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
        @if ($product->image_path)
            <img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
        @endif
        <div class="actions">
            <button type="submit">{{ $editing ? 'Save changes' : 'Create product' }}</button>
            <a class="button secondary" href="{{ route('admin.products.index') }}">Cancel</a>
        </div>
    </form>
@endsection
