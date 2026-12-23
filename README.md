# Inventory Management System

A multi-tenant inventory management REST API built with Laravel.

## Environment

- PHP 8.5
- Laravel 13
- MariaDB 10.4 (local development)
- MySQL (target database)

## Implemented

- Database migrations and Eloquent models with relationships.
- Composite foreign keys and unique constraints for data integrity.
- Tenant resolution through the `X-Tenant-ID` request header.
- Tenant isolation using Eloquent Global Scopes.
- Automatic tenant assignment on model creation.
- Stock-in, stock-out and atomic warehouse transfers.
- Database transactions and row-level locking.
- Consistent lock ordering to reduce deadlocks.
- Insufficient stock exception handling.
- Form Request validation and API Resources.
- Stock level filtering and cursor pagination.

## Database

A database dump containing the current schema and sample data is included in `inventory_management.sql`.

## Available Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/stock-movements | Record a stock movement |
| GET | /api/stock-levels | Retrieve current stock levels |

## Example Requests

Retrieve stock levels for a tenant:

```bash
curl -H "X-Tenant-ID: 1" \
  "http://127.0.0.1:8000/api/stock-levels"
```

Filter stock levels by product and warehouse:

```bash
curl -H "X-Tenant-ID: 1" \
  "http://127.0.0.1:8000/api/stock-levels?product_id=5&warehouse_id=1"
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

## Remaining Tasks

- Product stock movement history endpoint.
- Stock reconciliation command.
- Automated tests and concurrency testing.
- Performance benchmarking with one million stock level records.
- Index optimization and final documentation.

## Project Status

Work in progress. Stock operations and tenant isolation have been manually tested. Automated testing and performance benchmarking are pending.
