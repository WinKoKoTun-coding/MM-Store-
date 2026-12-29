<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCommerceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_can_open_commerce_management_pages(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
        $this->get(route('admin.orders.index'))->assertForbidden();
        $this->get(route('admin.categories.index'))->assertForbidden();
        $this->get(route('admin.inventory.index'))->assertForbidden();
    }

    public function test_admin_can_manage_categories_and_inventory(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 4,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), ['name' => 'Home Goods', 'slug' => 'home-goods'])
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Home Goods', 'slug' => 'home-goods']);
        $newCategory = Category::query()->where('slug', 'home-goods')->firstOrFail();
        $this->put(route('admin.categories.update', $newCategory), [
            'name' => 'Home and Goods',
            'slug' => 'home-goods',
        ])->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $newCategory->id, 'name' => 'Home and Goods']);

        $this->patch(route('admin.inventory.update', $product), ['stock' => 12])
            ->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 12]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'category_id' => null]);
    }

    public function test_cancelling_order_restocks_once_and_terminal_status_cannot_be_reopened(): void
    {
        $admin = $this->admin();
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);
        $order = $customer->orders()->create([
            'status' => 'pending',
            'payment_method' => 'cash_on_delivery',
            'total' => 2000,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 1000,
            'quantity' => 2,
            'line_total' => 2000,
        ]);
        $product->update(['stock' => 1]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'cancelled'])
            ->assertRedirect(route('admin.orders.show', $order));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);

        $this->patch(route('admin.orders.update-status', $order), ['status' => 'processing'])
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
    }

    public function test_admin_dashboard_and_order_search_render(): void
    {
        $admin = $this->admin();
        $customer = User::factory()->create();
        $customer->orders()->create([
            'status' => 'pending',
            'payment_method' => 'cash_on_delivery',
            'total' => 1000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pending orders');
        $order = $customer->orders()->first();
        $this->get(route('admin.orders.index', ['search' => $customer->email]))
            ->assertOk()
            ->assertSee($customer->email);
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('Delivery');
        $this->get(route('admin.categories.create'))->assertOk();
        $category = Category::factory()->create();
        $this->get(route('admin.categories.edit', $category))->assertOk();
        $this->get(route('admin.inventory.index'))->assertOk();
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }
}
