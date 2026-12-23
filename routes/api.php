<?php

use Illuminate\Support\Facades\Route;
use App\Support\TenantContext;

use App\Models\Product;
use App\Services\InventoryService;

use App\Http\Controllers\Api\StockMovementController;
use App\Http\Controllers\Api\StockLevelController;
use App\Http\Controllers\Api\ProductHistoryController;

Route::get('/test-tenant', function (TenantContext $tenantContext) {
    return response()->json($tenantContext->get());
});

Route::get('/test-products', function () {
    return Product::all();
});

Route::post('/test-products', function () {
    return Product::create([
        'sku' => 'P-200',
        'name' => 'Monitor',
        'unit_price' => 500,
    ]);
});

/////////////

Route::post('/test-stock-in', function (InventoryService $inventoryService) {
    return $inventoryService->stockIn(5, 1, 100, 'REF-001');
});

Route::post('/test-stock-out', function (InventoryService $inventoryService) {
    // return $inventoryService->stockOut(5, 1, 50, 'REF-002');
    return $inventoryService->stockOut(5, 1, 200, 'REF-003'); // for testing insufficient exception
});

Route::post('/test-transfer', function (InventoryService $inventoryService) {
    return $inventoryService->transfer(5, 1, 2, 50, 'REF-004');
});
/////////////

Route::post('/stock-movements', [StockMovementController::class, 'store']);
Route::get('/stock-levels', [StockLevelController::class, 'index']);
Route::get('/products/{sku}/history', [ProductHistoryController::class, 'index']);
