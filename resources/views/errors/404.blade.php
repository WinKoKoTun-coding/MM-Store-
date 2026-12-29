@extends('layouts.app')

@section('title', 'Page not found')

@section('content')
    <div class="panel">
        <h1>404 — Page not found</h1>
        <p>The page or product may have been removed.</p>
        <a class="button" href="{{ route('products.index') }}">Return to shop</a>
    </div>
@endsection
