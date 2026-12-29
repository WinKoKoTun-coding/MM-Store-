<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $carts,
        private readonly OrderService $orders
    ) {}

    public function create(Request $request): View|RedirectResponse
    {
        $cart = $this->carts->forRequest($request)->load('items.product');

        if ($cart->items->isEmpty()) {
            return to_route('cart.index')->with('status', 'Add a product before checkout.');
        }

        return view('checkout.create', ['cart' => $cart]);
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $cart = $this->carts->forRequest($request)->load('items.product');

        if ($cart->items->isEmpty()) {
            return to_route('cart.index')->withErrors([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $items = $cart->items->map(fn ($item): array => [
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
        ])->all();
        $details = Arr::only($request->validated(), [
            'recipient_name',
            'phone',
            'delivery_address',
            'city',
            'delivery_note',
        ]);

        $order = $this->orders->place(
            $request->user(),
            $items,
            $request->validated('payment_method'),
            $details
        );

        $cart->items()->delete();

        return to_route('orders.show', $order)->with('status', 'Order placed successfully.');
    }
}
