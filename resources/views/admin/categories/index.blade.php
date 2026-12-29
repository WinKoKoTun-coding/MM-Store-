@extends('layouts.app')

@section('title', 'Manage categories')

@section('content')
    <div class="actions">
        <h1>Manage categories</h1>
        <a class="button" href="{{ route('admin.categories.create') }}">Add category</a>
    </div>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td class="actions">
                        <a class="button secondary" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                        <form method="post" action="{{ route('admin.categories.destroy', $category) }}"
                              onsubmit="return confirm('Delete this category? Products will become uncategorized.')">
                            @csrf
                            @method('DELETE')
                            <button class="danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No categories yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $categories->links() }}</div>
@endsection
