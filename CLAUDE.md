# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

E-commerce and product catalog platform for **Idea Iluminación** (lighting company). Built on Laravel 12 with a Stisla Bootstrap 5 admin template. Products are synced from an external **Pimcore GraphQL API** (ERP/PIM system). The app has two separate user types: admin users (`User` model) and customers (`Cliente` model) with independent authentication guards.

## Development Commands

```bash
# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate

# Development server
php artisan serve

# Asset build (Vite)
npm run dev          # Dev server with HMR
npm run build        # Production build

# Sync products from Pimcore
php artisan pimcore:sync-products
php artisan pimcore:sync-products --force   # Force update all products

# Linting
./vendor/bin/pint

# Tests
./vendor/bin/phpunit
./vendor/bin/phpunit --filter=TestName      # Single test
./vendor/bin/phpunit tests/Unit             # Unit tests only
./vendor/bin/phpunit tests/Feature          # Feature tests only
```

## Architecture

### Dual Authentication System

Two independent session-based auth guards defined in `config/auth.php`:
- **`web` guard** → `User` model → Admin panel (`/admin/*` routes, middleware `auth`)
- **`cliente` guard** → `Cliente` model → Customer area (middleware `checkcliente` in `App\Http\Middleware\CheckCliente`)

Customer login/register uses dedicated controllers in `App\Http\Controllers\Cliente\`. Admin auth uses Laravel's default `Auth::routes()`.

### Pimcore Integration

Products originate from Pimcore PIM and are synced via GraphQL:
- **Service:** `App\Services\PimcoreGraphQLService` — fetches all products in a single GraphQL query
- **Command:** `App\Console\Commands\SyncPimcoreProducts` (`pimcore:sync-products`)
- **Config:** `config/services.php` → `pimcore` key, env vars: `PIMCORE_API_KEY`, `PIMCORE_ENDPOINT`
- **Base URL:** `https://pim.ideailuminacion.com.ar`
- Products store raw Pimcore data in `pimcore_data` JSON column, with optional `custom_title`, `custom_description`, `custom_image` overrides

### Product Variant System

Products use a self-referential grouping via `codigo_agrupa` field:
- `codigo_agrupa = NULL` → parent/standalone product (scope `padres()`)
- `codigo_agrupa = value` → variant grouped with others sharing the same value (scope `variantes()`)
- `variantes()` relationship returns sibling products with same `codigo_agrupa`
- Display attributes (`displayTitle`, `displayDescription`, `displayImage`) use custom values with Pimcore fallback

### Product Categories & Templates

`ProductCategory` models define product families. Each category has a `template` field (integer 1-5) that determines which Blade component layout is used to render products of that family. Template views are in `resources/views/components/page/producto/producto{1-5}.blade.php`.

### Route Structure (`routes/web.php`)

Three main groups:
1. **Public routes** — product catalog, blog, inspirations, projects, contact, store locator
2. **Client routes** (`checkcliente` middleware) — profile, cart, orders, folders/favorites, downloads, sample requests
3. **Admin routes** (`/admin/*`, `auth` middleware) — full CMS, product management, orders, invoices, blog, inspirations

### Key Models & Relationships

- **Product** → belongsTo ProductCategory, hasMany ProductImage, belongsToMany Space/Content, self-referential variants via `codigo_agrupa`
- **Cliente** → hasMany CartItem, Order, Folder, SampleRequest; belongsToMany Download
- **Folder** → hasMany FolderItem (polymorphic: can contain Product, Content, or Inspiration)
- **Inspiration** → hasMany Space → belongsToMany Product
- **Order** → hasMany OrderItem → belongsTo Product; hasOne Invoice

### View Organization

- `resources/views/layouts/app.blade.php` — Admin layout (Stisla)
- `resources/views/layouts/apppage.blade.php` — Public/customer-facing layout
- `resources/views/admin/` — Admin panel views
- `resources/views/components/page/` — Public page component partials
- `resources/views/components/page/producto/` — Product detail template variants (1-5)

### Key Packages

- **barryvdh/laravel-dompdf** — PDF invoice generation (stored in `public/invoices/`)
- **maatwebsite/excel** — Excel import (glossary/academy content) and export (orders)
- **laravel/ui** — Auth scaffolding

## Codebase Conventions

- The codebase uses Spanish for most route names, model names, and UI text (e.g., `Cliente`, `pedidos`, `carrito`, `quienes-somos`)
- File uploads go to `public/` subdirectories (products, downloads, invoices) rather than `storage/`
- Admin CRUD follows a pattern: index/create/edit views in `resources/views/admin/{feature}/`, controllers in `app/Http/Controllers/Admin/`
- Public-facing API endpoints use `/api/` prefix but are defined in `routes/web.php` (not `routes/api.php`)

extra:

A la hora de modificar o crear no dejes comentarios en el codigo.
