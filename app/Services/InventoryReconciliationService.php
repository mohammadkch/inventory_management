<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class InventoryReconciliationService
{
    public function getDiscrepancies(int $tenantId): array
    {
        $sql = "
            SELECT
                product_id,
                warehouse_id,
                SUM(expected) AS expected_quantity,
                SUM(actual) AS actual_quantity
            FROM (
                SELECT
                    product_id,
                    warehouse_id,
                    CASE
                        WHEN type = 'in' THEN quantity
                        ELSE -CAST(quantity AS SIGNED)
                    END AS expected,
                    0 AS actual
                FROM stock_movements
                WHERE tenant_id = ?

                UNION ALL

                SELECT
                    product_id,
                    CAST(JSON_UNQUOTE(JSON_EXTRACT(meta, '$.to_warehouse_id')) AS UNSIGNED) AS warehouse_id,
                    quantity AS expected,
                    0 AS actual
                FROM stock_movements
                WHERE tenant_id = ?
                    AND type = 'transfer'

                UNION ALL

                SELECT
                    product_id,
                    warehouse_id,
                    0 AS expected,
                    quantity AS actual
                FROM stock_levels
                WHERE tenant_id = ?
            ) AS inventory
            GROUP BY product_id, warehouse_id
            HAVING SUM(expected) <> SUM(actual)
        ";

        return DB::select($sql, [$tenantId, $tenantId, $tenantId]);
    }
}
