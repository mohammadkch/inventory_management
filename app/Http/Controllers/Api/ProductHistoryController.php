<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\ProductHistoryRequest;
use App\Http\Resources\StockMovementResource;
use App\Models\Product;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductHistoryController extends Controller
{
    public function index(ProductHistoryRequest $request, string $sku): AnonymousResourceCollection
    {
        $product = Product::where('sku', $sku)->firstOrFail();

        $movements = $product->stockMovements()
            ->orderByDesc('id')
            ->cursorPaginate($request->validated('per_page', 20))
            ->withQueryString();

        return StockMovementResource::collection($movements);
    }
}
