@extends('layouts.app')

@section('title', 'Something went wrong')

@section('content')
    <div class="panel">
        <h1>Something went wrong</h1>
        <p>The error was recorded. Please try again later.</p>
        <a class="button" href="{{ route('products.index') }}">Return to shop</a>
    </div>
@endsection
