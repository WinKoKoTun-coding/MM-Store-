<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $products) {}

    public function index(): AnonymousResourceCollection
    {
        return ProductResource::collection($this->products->catalog());
    }

    public function show(int $product): ProductResource
    {
        return new ProductResource($this->products->findActive($product));
    }
}
