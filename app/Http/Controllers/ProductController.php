<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Fluent;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $products) {}

    public function index(): View
    {
        return view('store.index', [
            'products' => $this->products->catalog(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active || auth()->user()?->isAdmin(), 404);

        return view('store.show', [
            'product' => $product->load('category'),
        ]);
    }

    public function manage(): View
    {
        $this->authorize('manage-products');

        return view('admin.products.index', [
            'products' => $this->products->adminCatalog(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('admin.products.form', [
            'product' => new Fluent(['is_active' => true, 'stock' => 0]),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        $image = $request->file('image');

        if ($image instanceof UploadedFile) {
            $data['image_path'] = $this->storeImage($image);
        }

        $product = $this->products->create($data);

        return to_route('products.show', $product)->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $oldImage = $product->image_path;

        $image = $request->file('image');

        if ($image instanceof UploadedFile) {
            $data['image_path'] = $this->storeImage($image);
        }

        $this->products->update($product, $data);

        if (isset($data['image_path']) && $oldImage) {
            $this->deleteImage($oldImage);
        }

        return to_route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        $image = $product->image_path;
        $this->products->delete($product);

        $this->deleteImage($image);

        return to_route('admin.products.index')->with('status', 'Product deleted.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->store('products', 'public');

        if (! \is_string($path)) {
            throw new \RuntimeException('The product image could not be stored.');
        }

        return $path;
    }

    private function deleteImage(?string $path): void
    {
        if ($path !== null && ! Storage::disk('public')->delete($path)) {
            Log::warning('Unable to delete a product image.', ['path' => $path]);
        }
    }
}
