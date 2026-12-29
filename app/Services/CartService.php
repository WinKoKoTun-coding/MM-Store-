<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function forRequest(Request $request): Cart
    {
        if ($request->user()) {
            return Cart::query()->firstOrCreate(['user_id' => $request->user()->id]);
        }

        return Cart::query()->firstOrCreate(['session_id' => $request->session()->getId()]);
    }

    public function add(Request $request, Product $product, int $quantity): void
    {
        if (! $product->is_active || $product->stock < 1) {
            throw ValidationException::withMessages([
                'product_id' => 'This product is currently unavailable.',
            ]);
        }

        $cart = $this->forRequest($request);
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $newQuantity = ($item->exists ? $item->quantity : 0) + $quantity;

        if ($newQuantity > 99 || $newQuantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock} of this product are available.",
            ]);
        }

        $item->quantity = $newQuantity;
        $item->save();
    }

    public function update(Request $request, CartItem $item, int $quantity): void
    {
        $cart = $this->forRequest($request);
        abort_unless($item->cart_id === $cart->id, 404);

        $product = $item->product;

        if (! $product || ! $product->is_active || $quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => 'The requested quantity is not available.',
            ]);
        }

        $item->update(['quantity' => $quantity]);
    }

    public function remove(Request $request, CartItem $item): void
    {
        $cart = $this->forRequest($request);
        abort_unless($item->cart_id === $cart->id, 404);
        $item->delete();
    }

    public function mergeGuestCart(string $sessionId, User $user): bool
    {
        return DB::transaction(function () use ($sessionId, $user): bool {
            $guestCart = Cart::query()
                ->whereNull('user_id')
                ->where('session_id', $sessionId)
                ->lockForUpdate()
                ->first();

            if (! $guestCart || ! $guestCart->items()->exists()) {
                return false;
            }

            $userCart = Cart::query()->firstOrCreate(['user_id' => $user->id]);

            foreach ($guestCart->items as $guestItem) {
                $userItem = $userCart->items()->firstOrNew([
                    'product_id' => $guestItem->product_id,
                ]);
                $userItem->quantity = min(99, ($userItem->exists ? $userItem->quantity : 0) + $guestItem->quantity);
                $userItem->save();
            }

            $guestCart->delete();

            return true;
        });
    }

    public function itemCount(Request $request): int
    {
        $query = Cart::query();

        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        } else {
            $query->where('session_id', $request->session()->getId());
        }

        $cart = $query->first();

        return $cart ? (int) $cart->items()->sum('quantity') : 0;
    }
}
