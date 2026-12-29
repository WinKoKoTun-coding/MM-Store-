<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_create_products(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->post(route('admin.products.store'), [
                'name' => 'Protected Product',
                'slug' => 'protected-product',
                'price' => 1000,
                'stock' => 2,
            ])
            ->assertForbidden();
    }

    public function test_admin_can_create_a_validated_product(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Test Laptop',
                'slug' => 'test-laptop',
                'description' => 'A demo product',
                'price' => 500000,
                'stock' => 4,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'name' => 'Test Laptop',
            'slug' => 'test-laptop',
            'category_id' => $category->id,
            'price' => 500000,
            'stock' => 4,
            'is_active' => true,
        ]);
    }

    public function test_admin_product_updates_are_visible_on_the_public_storefront(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $product = Product::factory()->create([
            'name' => 'Old storefront name',
            'slug' => 'old-storefront-name',
            'price' => 1000,
            'stock' => 4,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name' => 'Updated storefront name',
                'slug' => 'updated-storefront-name',
                'description' => 'Updated by an administrator',
                'price' => 2500,
                'stock' => 6,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Updated storefront name')
            ->assertSee('2,500 MMK')
            ->assertDontSee('Old storefront name');
    }

    public function test_admin_product_management_pages_render(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk();

        $this->get(route('admin.products.create'))->assertOk();
    }

    public function test_public_catalog_hides_inactive_products(): void
    {
        Product::factory()->create(['name' => 'Visible product', 'is_active' => true]);
        Product::factory()->create(['name' => 'Hidden product', 'is_active' => false]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Visible product')
            ->assertDontSee('Hidden product');
    }

    public function test_database_seeder_does_not_create_sample_products_in_production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        try {
            app(DatabaseSeeder::class)->run();
        } finally {
            $this->app->detectEnvironment(fn () => 'testing');
        }

        $this->assertDatabaseCount('products', 0);
    }
}
