<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCheckoutWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_update_and_remove_cart_items(): void
    {
        $product = Product::factory()->create([
            'stock' => 8,
            'is_active' => true,
            'image_path' => 'products/cart-thumbnail.webp',
        ]);
        $noImageProduct = Product::factory()->create(['stock' => 3, 'is_active' => true]);

        $this->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect(route('cart.index'));
        $guestCart = Cart::query()->whereNotNull('session_id')->firstOrFail();
        $this->withCookie(config('session.cookie'), $guestCart->session_id);
        $this->post(route('cart.items.store'), ['product_id' => $noImageProduct->id, 'quantity' => 1])
            ->assertRedirect(route('cart.index'));
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('storage/products/cart-thumbnail.webp')
            ->assertSee('No image')
            ->assertSee('Order summary');

        $item = CartItem::query()->where('product_id', $product->id)->firstOrFail();
        $this->patch(route('cart.items.update', $item), ['quantity' => 3])
            ->assertRedirect(route('cart.index'));
        $this->assertDatabaseHas('cart_items', ['id' => $item->id, 'quantity' => 3]);

        $this->delete(route('cart.items.destroy', $item))->assertRedirect(route('cart.index'));
        $this->assertDatabaseCount('cart_items', 1);
        $this->delete(route('cart.items.destroy', CartItem::query()->firstOrFail()))
            ->assertRedirect(route('cart.index'));
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_guest_cart_merges_into_customer_cart_on_login(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 8, 'is_active' => true]);
        $userCart = Cart::query()->create(['user_id' => $user->id]);
        $userCart->items()->create(['product_id' => $product->id, 'quantity' => 1]);

        $this->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 2]);
        $guestCart = Cart::query()->whereNotNull('session_id')->firstOrFail();
        $this->withCookie(config('session.cookie'), $guestCart->session_id);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('checkout.create'));

        $this->assertDatabaseHas('carts', ['user_id' => $user->id, 'session_id' => null]);
        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $user->cart()->value('id'),
            'product_id' => $product->id,
            'quantity' => 3,
        ]);
        $this->assertDatabaseMissing('carts', ['id' => $guestCart->id]);
    }

    public function test_guest_cart_merges_after_registration(): void
    {
        $product = Product::factory()->create(['stock' => 5, 'is_active' => true]);

        $this->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 1]);
        $guestCart = Cart::query()->whereNotNull('session_id')->firstOrFail();
        $this->withCookie(config('session.cookie'), $guestCart->session_id);

        $this->post(route('register.store'), [
            'name' => 'New Cart Customer',
            'email' => 'cart-customer@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ])->assertRedirect(route('checkout.create'));

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => Cart::query()->where('user_id', User::query()->where('email', 'cart-customer@example.test')->value('id'))->value('id'),
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_checkout_requires_delivery_details_and_clears_the_cart_after_success(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 2500, 'stock' => 5, 'is_active' => true]);
        $cart = Cart::query()->create(['user_id' => $user->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($user)
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('Delivery details')
            ->assertSee($product->name);

        $this->post(route('checkout.store'), [
            'payment_method' => 'cash_on_delivery',
        ])
            ->assertSessionHasErrors(['recipient_name', 'phone', 'delivery_address', 'city']);
        $this->assertDatabaseCount('orders', 0);

        $this->post(route('checkout.store'), [
            'recipient_name' => 'Test Recipient',
            'phone' => '09123456789',
            'delivery_address' => 'No. 1 Test Street',
            'city' => 'Yangon',
            'delivery_note' => 'Call on arrival',
            'payment_method' => 'cash_on_delivery',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total' => 5000,
            'recipient_name' => 'Test Recipient',
            'city' => 'Yangon',
            'payment_status' => 'unpaid',
        ]);
        $this->assertDatabaseCount('cart_items', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
    }
}
