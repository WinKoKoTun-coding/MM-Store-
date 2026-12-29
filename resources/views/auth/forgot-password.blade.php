@extends('layouts.app')

@section('title', 'Reset password')

@section('content')
    <h1>Reset your password</h1>
    <p class="muted">Enter your email and we will send a reset link.</p>
    <form class="panel stack" method="post" action="{{ route('password.email') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        <button type="submit">Send reset link</button>
    </form>
@endsection
