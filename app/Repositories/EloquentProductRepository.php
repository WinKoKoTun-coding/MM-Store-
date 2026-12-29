<?php

namespace App\Repositories;

use App\Contracts\ProductRepository;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentProductRepository implements ProductRepository
{
    public function paginateActive(int $perPage = 12): LengthAwarePaginator
    {
        return Product::query()
            ->active()
            ->with('category')
            ->latest()
            ->paginate($perPage);
    }

    public function paginateAll(int $perPage = 15): LengthAwarePaginator
    {
        return Product::query()
            ->with('category')
            ->latest()
            ->paginate($perPage);
    }

    public function findActiveOrFail(int $id): Product
    {
        return Product::query()
            ->active()
            ->with('category')
            ->findOrFail($id);
    }

    public function create(array $attributes): Product
    {
        return Product::query()->create($attributes);
    }

    public function update(Product $product, array $attributes): Product
    {
        $product->update($attributes);

        return $product->refresh();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
