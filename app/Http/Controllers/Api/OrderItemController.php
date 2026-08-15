<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderItem\StoreOrderItemRequest;
use App\Http\Requests\OrderItem\UpdateOrderItemRequest;
use App\Http\Resources\OrderItemResource;
use App\Services\OrderItemService;

class OrderItemController extends Controller
{
    protected OrderItemService $service;

    public function __construct(OrderItemService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return OrderItemResource::collection(
            $this->service->paginate()
        );
    }

    public function store(StoreOrderItemRequest $request)
    {
        return new OrderItemResource(
            $this->service->create($request->validated())
        );
    }

    public function show($id)
    {
        return new OrderItemResource(
            $this->service->find($id)
        );
    }

    public function update(UpdateOrderItemRequest $request, $id)
    {
        return new OrderItemResource(
            $this->service->update($id, $request->validated())
        );
    }

    public function destroy($id)
    {
        $this->service->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Order item deleted successfully.'
        ]);
    }
}