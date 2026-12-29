<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(private readonly CartService $carts) {}

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $guestCartSessionId = $request->session()->getId();
        $user = User::query()->create($request->safe()->only(['name', 'email', 'password']));
        Auth::login($user);
        $hasGuestCart = $this->carts->mergeGuestCart($guestCartSessionId, $user);
        $request->session()->regenerate();

        return $hasGuestCart
            ? to_route('checkout.create')
            : to_route('products.index');
    }
}
