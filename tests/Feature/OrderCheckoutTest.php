<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_records_order_and_decrements_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => 2500,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect(route('cart.index'));

        $this->post(route('checkout.store'), $this->deliveryDetails())
            ->assertRedirect();

        $order = Order::query()->with('items')->firstOrFail();
        $this->assertSame(5000, $order->total);
        $this->assertSame('pending', $order->status);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
    }

    public function test_insufficient_stock_rolls_back_without_creating_an_order(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 1, 'is_active' => true]);

        $this->actingAs($user)
            ->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertRedirect(route('cart.index'));
        $product->update(['stock' => 0]);

        $this->post(route('checkout.store'), $this->deliveryDetails('wavepay'))
            ->assertStatus(409)
            ->assertViewIs('errors.stock');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 0]);
    }

    public function test_checkout_is_rate_limited_per_customer(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 20, 'is_active' => true]);
        $this->actingAs($user)
            ->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertRedirect(route('cart.index'));
        $payload = $this->deliveryDetails();

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->post(route('checkout.store'), $payload)
                ->assertRedirect();
        }

        $this->post(route('checkout.store'), $payload)
            ->assertTooManyRequests();
    }

    public function test_sanctum_token_can_create_order_via_api(): void
    {
        $user = User::factory()->create(['password' => 'correct-horse-battery']);
        $product = Product::factory()->create(['price' => 1000, 'stock' => 2, 'is_active' => true]);

        $tokenResponse = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'correct-horse-battery',
        ])->assertOk()->assertJsonStructure(['token', 'token_type']);

        $this->withToken($tokenResponse->json('token'))
            ->postJson('/api/v1/orders', [
                'items' => [['product_id' => $product->id, 'quantity' => 1]],
                'payment_method' => 'cash_on_delivery',
            ])
            ->assertCreated()
            ->assertJsonPath('data.total', 1000);
    }

    /**
     * @return array<string, string>
     */
    private function deliveryDetails(string $paymentMethod = 'cash_on_delivery'): array
    {
        return [
            'recipient_name' => 'Test Customer',
            'phone' => '09123456789',
            'delivery_address' => 'No. 1 Test Street',
            'city' => 'Yangon',
            'delivery_note' => '',
            'payment_method' => $paymentMethod,
        ];
    }
}
