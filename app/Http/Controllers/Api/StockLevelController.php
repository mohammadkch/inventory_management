<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\IndexStockLevelRequest;
use App\Http\Resources\StockLevelResource;
use App\Models\StockLevel;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StockLevelController extends Controller
{

    public function index(IndexStockLevelRequest $request): AnonymousResourceCollection
    {
        $data = $request->validated();

        $query = StockLevel::query();

        if (isset($data['product_id'])) {
            $query->where('product_id', $data['product_id']);
        }

        if (isset($data['warehouse_id'])) {
            $query->where('warehouse_id', $data['warehouse_id']);
        }

        $stockLevels = $query
            ->orderBy('id')
            ->cursorPaginate($data['per_page'] ?? 20)
            ->withQueryString();

        return StockLevelResource::collection($stockLevels);
    }

}
