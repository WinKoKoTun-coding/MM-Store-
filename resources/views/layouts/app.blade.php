<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MM Store')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</head>
<body>
<header>
    <nav class="nav">
        <a class="brand" href="{{ route('products.index') }}">MM Store</a>
        <a href="{{ route('products.index') }}">Shop</a>
        <a href="{{ route('cart.index') }}">Cart ({{ $cartItemCount }})</a>
        @auth
            <a href="{{ route('orders.index') }}">My orders</a>
            @if(auth()->user()->isAdmin())
                <details class="nav-menu">
                    <summary>Admin</summary>
                    <div class="nav-menu-panel">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a href="{{ route('admin.orders.index') }}">Orders</a>
                        <a href="{{ route('admin.products.index') }}">Products</a>
                        <a href="{{ route('admin.categories.index') }}">Categories</a>
                        <a href="{{ route('admin.inventory.index') }}">Inventory</a>
                    </div>
                </details>
            @endif
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="secondary" type="submit">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Log in</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
</header>
<main>
    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="error">
            <strong>Please check the form:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
