# Inventory Management System

A multi-tenant inventory management REST API built with Laravel and MySQL.

## Implemented

- Database migrations and Eloquent models with relationships.
- Composite foreign keys and unique constraints for data integrity.
- Tenant resolution through the `X-Tenant-ID` request header.
- Tenant isolation using Eloquent Global Scopes.
- Manual testing of tenant filtering using curl.

## In Progress

- Stock movements (in, out, transfer).
- Transaction handling and row-level locking.
- Stock reconciliation command.
- REST API endpoints and validation.
- Concurrency testing and query optimization.

## Project Status

Work in progress. Setup instructions, architectural decisions, and testing documentation will be added upon completion.
