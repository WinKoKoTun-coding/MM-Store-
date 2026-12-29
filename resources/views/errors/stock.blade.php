@extends('layouts.app')

@section('title', 'Stock unavailable')

@section('content')
    <div class="panel">
        <h1>Stock unavailable</h1>
        <p>{{ $message }}</p>
        <a class="button" href="{{ route('products.index') }}">Return to shop</a>
    </div>
@endsection
