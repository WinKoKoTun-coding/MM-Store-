@extends('layouts.app')

@php($editing = $category->exists)

@section('title', $editing ? 'Edit category' : 'Add category')

@section('content')
    <h1>{{ $editing ? 'Edit category' : 'Add category' }}</h1>
    <form class="panel stack" method="post"
          action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="100">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" value="{{ old('slug', $category->slug) }}" required maxlength="120">
        <div class="actions">
            <button type="submit">{{ $editing ? 'Save category' : 'Create category' }}</button>
            <a class="button secondary" href="{{ route('admin.categories.index') }}">Cancel</a>
        </div>
    </form>
@endsection
