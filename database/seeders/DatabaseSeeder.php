<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Electronics', 'slug' => 'electronics'],
            ['name' => 'Accessories', 'slug' => 'accessories'],
            ['name' => 'Home', 'slug' => 'home'],
        ])->map(fn (array $category) => Category::query()->firstOrCreate(
            ['slug' => $category['slug']],
            ['name' => $category['name']]
        ));

        if (app()->environment(['local', 'testing']) && ! Product::query()->exists()) {
            foreach (range(1, 12) as $index) {
                Product::factory()->create([
                    'category_id' => $categories->random()->id,
                    'name' => "Sample Product {$index}",
                    'slug' => "sample-product-{$index}",
                ]);
            }
        }

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (is_string($email) && $email !== '' && is_string($password) && $password !== '') {
            $admin = User::query()->firstOrCreate(
                ['email' => $email],
                ['name' => 'Store Admin', 'password' => Hash::make($password)]
            );
            $admin->forceFill(['role' => 'admin'])->save();
        }
    }
}
