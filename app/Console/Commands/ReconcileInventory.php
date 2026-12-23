<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use App\Models\Tenant;
use App\Services\InventoryReconciliationService;
use Illuminate\Support\Facades\Log;

#[Signature('inventory:reconcile {tenant}')]
#[Description('Check inventory discrepancies for a given tenant')]
class ReconcileInventory extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(InventoryReconciliationService $service): int
    {
        $tenantId = $this->argument('tenant');

        if (!ctype_digit($tenantId) || (int) $tenantId < 1) {
            $this->error('Invalid tenant ID.');
            return self::FAILURE;
        }

        $tenant = Tenant::find($tenantId);

        if (!$tenant) {
            $this->error('Tenant not found.');
            return self::FAILURE;
        }

        $discrepancies = $service->getDiscrepancies($tenant->id);

        foreach ($discrepancies as $item) {
            Log::warning('Inventory discrepancy detected.', [
                'tenant_id' => $tenant->id,
                'product_id' => $item->product_id,
                'warehouse_id' => $item->warehouse_id,
                'expected' => $item->expected_quantity,
                'actual' => $item->actual_quantity,
            ]);
        }

        $this->info('Discrepancies found: ' . count($discrepancies));

        return self::SUCCESS;
    }
}
