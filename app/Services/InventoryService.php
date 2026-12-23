<?php

namespace App\Services;

use App\Models\StockLevel;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

use App\Support\TenantContext;
use App\Exceptions\InsufficientStockException;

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

    public function stockOut(int $product_id, int $warehouse_id, int $quantity, ?string $reference = null): StockMovement {

        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be positive.');
        }

        DB::beginTransaction();

        try {
            $stockLevel = $this->lockStockLevel($product_id, $warehouse_id);

            if ($stockLevel->quantity < $quantity) {
                throw new InsufficientStockException();
            }

            $stockLevel->decrement('quantity', $quantity);

            $movement = StockMovement::create([
                'product_id' => $product_id,
                'warehouse_id' => $warehouse_id,
                'type' => 'out',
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

    public function transfer(int $product_id, int $from_warehouse_id, int $to_warehouse_id, int $quantity, ?string $reference = null): StockMovement
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be positive.');
        }

        if ($from_warehouse_id === $to_warehouse_id) {
            throw new \InvalidArgumentException(
                'Source and destination warehouses must be different.'
            );
        }

        DB::beginTransaction();

        try {
            $warehouse_ids = [$from_warehouse_id, $to_warehouse_id];
            sort($warehouse_ids);

            $levels = [];

            foreach ($warehouse_ids as $warehouse_id) {
                $levels[$warehouse_id] = $this->lockStockLevel(
                    $product_id,
                    $warehouse_id
                );
            }

            $source = $levels[$from_warehouse_id];
            $destination = $levels[$to_warehouse_id];

            if ($source->quantity < $quantity) {
                throw new InsufficientStockException();
            }

            $source->decrement('quantity', $quantity);
            $destination->increment('quantity', $quantity);

            $movement = StockMovement::create([
                'product_id' => $product_id,
                'warehouse_id' => $from_warehouse_id,
                'type' => 'transfer',
                'quantity' => $quantity,
                'reference' => $reference,
                'meta' => [
                    'from_warehouse_id' => $from_warehouse_id,
                    'to_warehouse_id' => $to_warehouse_id,
                ],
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
        $tenant_id = app(TenantContext::class)->get()->id; // because of using raw query, i must use tenant_id because scope does't work

        DB::statement(
            'INSERT INTO stock_levels
                (tenant_id, product_id, warehouse_id, quantity)
            VALUES (?, ?, ?, 0)
            ON DUPLICATE KEY UPDATE id = id', // if row exists, do not update any value
            [$tenant_id, $product_id, $warehouse_id]
        );

        return StockLevel::where('product_id', $product_id)
            ->where('warehouse_id', $warehouse_id)
            ->lockForUpdate()
            ->firstOrFail();
    }
}
