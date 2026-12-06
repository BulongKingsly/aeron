# Aeron — Storefront & Stock Manager Plus

**Theme:** Stock Manager Plus (E-Commerce Storefront + Inventory Management)  
**Framework:** Laravel 12 (PHP 8.2+) & SQLite  
**CSS Approach:** Tailwind CSS v4 (bundled via Vite — no mixed CSS frameworks)

Aeron is a full-stack Laravel web application for an aesthetic-black vape pod storefront established in **October 2026**, featuring **Black Teo Transparent (50K)**, **Black Elite Pro (50K)**, and **XBLACK CLEAR Refillable v2** pods (all at **₱325.00**). Guests land on a public 3D pod showcase storefront to browse pod lines, filter by flavor or category, view official flavor guides, and inspect live stock availability. Signing in unlocks the **Stock Manager** workspace for flavor/product CRUD with optional photo uploads, transactional stock adjustments with audit history, customer order management with a many-to-many product pivot table, supplier stock-movement tracking, and admin-only pod line and supplier management.

---

## Entity Relationship Diagram (ERD)

![Aeron ERD](docs/erd.png)

### Relationships Summary
- **One-to-Many (1:N):**
  - `categories` → `products` (`products.category_id`, `restrictOnDelete` — blocks deleting a category that still has products)
  - `suppliers` → `products` (`products.supplier_id`, `restrictOnDelete` — protects product records from accidental supplier deletion)
  - `products` → `stock_logs` (`stock_logs.product_id`, `cascadeOnDelete` — stock logs have no meaning without their parent product)
  - `users` → `products` (`products.user_id`, `cascadeOnDelete`), `users` → `orders` (`orders.user_id`, `cascadeOnDelete`), `users` → `stock_logs` (`stock_logs.user_id`, `nullOnDelete` — preserves audit history if a staff user is removed)
- **Many-to-Many (M:N) with Pivot Columns:**
  - `orders` ↔ `products` via `order_product` (`order_id`, `product_id`, `quantity`, `unit_price`, timestamps, composite `unique(['order_id', 'product_id'])`)
- **Has-Many-Through:**
  - `suppliers` → `products` → `stock_logs` (`Supplier::stockLogs()` via `hasManyThrough(StockLog::class, Product::class)`), displayed on `/suppliers/{supplier}`
  - `categories` → `products` → `stock_logs` (`Category::stockLogs()`)

---

## Features by User Role

| Role | Capabilities |
| --- | --- |
| **Guest** | Browse storefront landing page (`/`), search/filter product catalog (`/products`), inspect product details and stock logs, view categories, suppliers (including has-many-through stock movements), and order summaries (read-only; no edit/delete/stock controls). |
| **Logged-in User (Staff)** | Register & sign in by hand, access `/dashboard` Stock Manager overview, create new products and orders (owner automatically set from `$request->user()`). |
| **Owner of a Record** | Edit/delete their own products and orders, run transactional stock adjustments on their own products, and attach, update, detach, or bulk-sync products (`quantity`, `unit_price`) on their own orders. Attempting to modify another user's record returns `403 Forbidden`. |
| **Admin (`is_admin`)** | Everything above across **all** records, plus full CRUD for lookup tables (`Categories` and `Suppliers`) enforced by the custom `admin` middleware (`EnsureUserIsAdmin`). |

---

## Setup Instructions

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
composer run dev
```

*(On Windows PowerShell, use `copy .env.example .env` instead of `cp`.)*

Run automated feature tests with:

```bash
php artisan test
```

---

## Demo Accounts (Seeded)

| Role | Name | Email | Password |
| --- | --- | --- | --- |
| **Owner / Admin** | Kingsly Bulong | `bulongkingsly@gmail.com` | `admin123` |
| **Admin** | Aeron Admin | `admin@aeron.test` | `password` |
| **Staff (User 1)** | Alex Rivera | `staff@aeron.test` | `password` |
| **Staff (User 2)** | Jamie Santos | `jamie@aeron.test` | `password` |

---

## Key Advanced Eloquent & Security Highlights
- **Accessors & Mutators (`Attribute::make`)**: `Product::formatted_price`, `Product::stock_status`, `Product::image_url`, `Product::sku` (uppercase mutator), `Product::flavor`, `Order::total_amount`, `Order::formatted_total`, `Order::order_number`, `User::email` (lowercase mutator), `Supplier::contact_email`.
- **Custom Validation Rule**: `App\Rules\ValidSkuFormat` enforces structured SKUs (e.g., `BTEO-YKL-001`, `BELT-GRP-001`, `XBLK-MTC-001`) inside `StoreProductRequest` and `UpdateProductRequest` (alongside `Rule::unique()->ignore()`).
- **N+1 Prevention**: `Model::preventLazyLoading(! app()->isProduction())` enabled in `AppServiceProvider`, with `with()`, `withCount()`, and `load()` across all controllers.

---

## Screenshots

### 1. Public Storefront & 3D Pod Showcase (`/`)
![Aeron Storefront](docs/screenshots/01-storefront.png)

### 2. Product Detail, Stock Adjustment & Movement History (`/products/1`)
![Product Detail and Stock Adjustment](docs/screenshots/02-product-detail.png)

### 3. Stock Manager Dashboard (`/dashboard`)
![Stock Manager Dashboard](docs/screenshots/03-dashboard.png)

### 4. Order Detail — Many-to-Many Pivot Management (`/orders/1`)
![Order Detail Pivot Management](docs/screenshots/04-order-pivot.png)

### 5. Supplier Stock Movements — Has-Many-Through (`/suppliers/1`)
![Supplier Has-Many-Through Stock Movements](docs/screenshots/05-supplier-through.png)

### 6. Server-Side Validation Errors & Custom SKU Rule (`/products/create`)
![Validation Errors on Create Product Form](docs/screenshots/06-validation-errors.png)
