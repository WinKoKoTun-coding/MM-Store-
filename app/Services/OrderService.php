<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     * @param  array{recipient_name?: string, phone?: string, delivery_address?: string, city?: string, delivery_note?: string|null}  $deliveryDetails
     */
    public function place(
        User $user,
        array $items,
        string $paymentMethod,
        array $deliveryDetails = []
    ): Order
    {
        return DB::transaction(function () use ($user, $items, $paymentMethod, $deliveryDetails): Order {
            $ids = collect($items)->pluck('product_id')->unique()->values();
            $products = Product::query()
                ->active()
                ->whereIn('id', $ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $ids->count()) {
                throw ValidationException::withMessages([
                    'items' => 'A selected product is no longer available.',
                ]);
            }

            foreach ($items as $item) {
                $product = $products->get($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new InsufficientStockException(
                        "Not enough stock for {$product->name}."
                    );
                }
            }

            $order = $user->orders()->create([
                'status' => 'pending',
                'payment_method' => $paymentMethod,
                'total' => 0,
                ...$deliveryDetails,
            ]);
            $total = 0;

            foreach ($items as $item) {
                $product = $products->get($item['product_id']);
                $quantity = $item['quantity'];
                $lineTotal = $product->price * $quantity;

                $product->decrement('stock', $quantity);
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ]);
                $total += $lineTotal;
            }

            $order->update(['total' => $total]);

            return $order->load('items');
        });
    }
}
