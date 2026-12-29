<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orders) {}

    public function store(CheckoutRequest $request): OrderResource
    {
        $order = $this->orders->place(
            $request->user(),
            $request->validated('items'),
            $request->validated('payment_method')
        );

        return new OrderResource($order);
    }
}
