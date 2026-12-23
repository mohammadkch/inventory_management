# Inventory Management System

A multi-tenant inventory management REST API built with Laravel.

## Environment

- PHP 8.5
- Laravel 13
- MariaDB 10.4 (local development)
- MySQL (target database)

## Implemented

- Database migrations and Eloquent models with relationships.
- Composite foreign keys and unique constraints.
- Tenant resolution through the `X-Tenant-ID` header.
- Tenant isolation using Eloquent Global Scopes.
- Automatic tenant assignment on model creation.
- Stock-in, stock-out and atomic warehouse transfers.
- Database transactions and row-level locking.
- Consistent lock ordering to reduce deadlocks.
- Insufficient stock exception handling.
- Form Request validation and API Resources.
- Stock level filtering and cursor pagination.
- Product movement history by SKU.
- Inventory reconciliation and discrepancy logging.

## Database

A database dump containing the schema and sample data is included in `inventory_management.sql`.

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/stock-movements | Record a stock movement |
| GET | /api/stock-levels | Retrieve current stock levels |
| GET | /api/products/{sku}/history | Retrieve product movement history |

## Example Requests

Retrieve stock levels:

```bash
curl -H "X-Tenant-ID: 1" \
  "http://127.0.0.1:8000/api/stock-levels"
```

Filter by product and warehouse:

```bash
curl -H "X-Tenant-ID: 1" \
  "http://127.0.0.1:8000/api/stock-levels?product_id=5&warehouse_id=1"
```

Retrieve product history:

```bash
curl -H "X-Tenant-ID: 1" \
  "http://127.0.0.1:8000/api/products/P-100/history"
```

Record a stock movement:

```bash
curl -X POST "http://127.0.0.1:8000/api/stock-movements" \
  -H "X-Tenant-ID: 1" \
  -H "Content-Type: application/json" \
  -d '{
    "type": "in",
    "product_id": 5,
    "warehouse_id": 1,
    "quantity": 20,
    "reference": "REF-EXAMPLE"
  }'
```

## Inventory Reconciliation

Run the following command for a specific tenant:

```bash
php artisan inventory:reconcile 1
```

The command recalculates inventory from stock movements, compares it with current stock levels and logs discrepancies without modifying inventory.

## Remaining Tasks

- Complete automated feature tests.
- Concurrency testing with 100 simultaneous stock-out operations.
- Performance benchmarking with one million stock level records.
- Additional index optimization 

## Project Status

Core inventory operations and all three api endpoints are implemented.
Automated testing and performance optimization are in progress.
