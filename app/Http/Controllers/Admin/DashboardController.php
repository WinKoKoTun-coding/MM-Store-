<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'orderCount' => Order::query()->count(),
            'pendingCount' => Order::query()->where('status', 'pending')->count(),
            'activeProductCount' => Product::query()->where('is_active', true)->count(),
            'lowStockCount' => Product::query()->where('is_active', true)->where('stock', '<=', 5)->count(),
            'orderValue' => Order::query()->whereNotIn('status', ['cancelled'])->sum('total'),
            'recentOrders' => Order::query()->with('user')->latest()->limit(8)->get(),
        ]);
    }
}
