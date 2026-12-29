@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>
    <form class="panel stack" method="post" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        <label><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button type="submit">Log in</button>
        <a href="{{ route('password.request') }}">Forgot your password?</a>
    </form>
@endsection
