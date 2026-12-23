<?php

namespace App\Services;

use App\Models\StockLevel;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

use App\Support\TenantContext;

class InventoryService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

    }

    public function stockIn(int $product_id, int $warehouse_id, int $quantity, ?string $reference = null): StockMovement
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be positive.');
        }

        DB::beginTransaction();

        try {
            $stockLevel = $this->lockStockLevel($product_id, $warehouse_id);
            $stockLevel->increment('quantity', $quantity);

            $movement = StockMovement::create([
                'product_id' => $product_id,
                'warehouse_id' => $warehouse_id,
                'type' => 'in',
                'quantity' => $quantity,
                'reference' => $reference,
            ]);

            DB::commit();
            return $movement;

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function lockStockLevel(int $product_id, int $warehouse_id): StockLevel
    {
        $tenant_id = app(TenantContext::class)->get()->id;

        DB::statement(
            'INSERT INTO stock_levels
                (tenant_id, product_id, warehouse_id, quantity)
            VALUES (?, ?, ?, 0)
            ON DUPLICATE KEY UPDATE id = id',
            [$tenant_id, $product_id, $warehouse_id]
        ); // because of raw query, i must use tenant_id because scope does't work

        return StockLevel::where('product_id', $product_id)
            ->where('warehouse_id', $warehouse_id)
            ->lockForUpdate()
            ->firstOrFail();
    }
}
