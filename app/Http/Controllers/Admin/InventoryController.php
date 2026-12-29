<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateInventoryRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        return view('admin.inventory.index', [
            'products' => Product::query()->with('category')->orderBy('name')->paginate(20),
        ]);
    }

    public function update(UpdateInventoryRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return back()->with('status', 'Inventory updated.');
    }
}
