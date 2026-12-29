<?php

namespace App\Services;

use App\Contracts\ProductRepository;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(private readonly ProductRepository $products) {}

    public function catalog(int $perPage = 12): LengthAwarePaginator
    {
        return $this->products->paginateActive($perPage);
    }

    public function adminCatalog(int $perPage = 15): LengthAwarePaginator
    {
        return $this->products->paginateAll($perPage);
    }

    public function findActive(int $id): Product
    {
        return $this->products->findActiveOrFail($id);
    }

    public function create(array $attributes): Product
    {
        return $this->products->create($attributes);
    }

    public function update(Product $product, array $attributes): Product
    {
        return $this->products->update($product, $attributes);
    }

    public function delete(Product $product): void
    {
        $this->products->delete($product);
    }
}
