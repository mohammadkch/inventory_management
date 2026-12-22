<?php

use Illuminate\Support\Facades\Route;
use App\Support\TenantContext;

use App\Models\Product;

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
