@extends('layouts.app')

@section('title', 'Forbidden')

@section('content')
    <div class="panel">
        <h1>403 — You do not have permission</h1>
        <p>This action is restricted to the account owner or an administrator.</p>
        <a class="button" href="{{ route('products.index') }}">Return to shop</a>
    </div>
@endsection
