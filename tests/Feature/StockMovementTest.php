<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\Product;
use App\Models\Warehouse;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private Product $product;
    private Warehouse $warehouse;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create([
            'name' => 'Company A',
            'subdomain' => 'company-a',
        ]);

        app(TenantContext::class)->set($this->tenant);

        $this->product = Product::create([
            'sku' => 'P-100',
            'name' => 'Laptop',
            'unit_price' => 1500,
        ]);

        $this->warehouse = Warehouse::create([
            'name' => 'Main Warehouse',
            'location' => 'Tehran',
        ]);
    }

    public function test_stock_in_increases_inventory(): void
    {
        $response = $this->postJson('/api/stock-movements', [
            'type' => 'in',
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 100,
            ],
            ['X-Tenant-ID' => $this->tenant->id,]
        );

        $response->assertCreated();
        $this->assertDatabaseHas('stock_levels', [
            'tenant_id' => $this->tenant->id,
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'quantity' => 100,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'tenant_id' => $this->tenant->id,
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'type' => 'in',
            'quantity' => 100,
        ]);
    }
}
