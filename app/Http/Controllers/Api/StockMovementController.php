<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\StoreStockMovementRequest;
use App\Http\Resources\StockMovementResource;
use App\Services\InventoryService;

class StockMovementController extends Controller
{

    public function store(StoreStockMovementRequest $request, InventoryService $inventoryService): StockMovementResource
    {
        $data = $request->validated();

        $movement = match ($data['type']) {
            'in' => $inventoryService->stockIn(
                $data['product_id'],
                $data['warehouse_id'],
                $data['quantity'],
                $data['reference'] ?? null
            ),

            'out' => $inventoryService->stockOut(
                $data['product_id'],
                $data['warehouse_id'],
                $data['quantity'],
                $data['reference'] ?? null
            ),

            'transfer' => $inventoryService->transfer(
                $data['product_id'],
                $data['warehouse_id'],
                $data['to_warehouse_id'],
                $data['quantity'],
                $data['reference'] ?? null
            ),
        };

        return new StockMovementResource($movement);
    }

}
