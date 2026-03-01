Below is a **comprehensive Markdown implementation plan** for building a **General-Purpose Business Inventory System** using:

* **Laravel 12+**
* **Filament 5**
* **Spatie Laravel Permission (RBAC)**
* **Spatie Activitylog (Audit Logs)**
* **Spatie Health**
* Receipt / Invoice generation (PDF + Print)
* Reporting Engine
* Admin Dashboard

This guide is written so an **AI coding agent** can follow it deterministically from a fresh Laravel 12 project.

---

# 🏗 Business Inventory System

### Laravel 12 + Filament 5 + Spatie Ecosystem

---

# 1️⃣ SYSTEM ARCHITECTURE OVERVIEW

## Core Modules

| Module            | Responsibility                |
| ----------------- | ----------------------------- |
| Authentication    | User login/logout             |
| RBAC              | Roles & permissions           |
| Inventory         | Products, Categories, Stock   |
| Sales             | POS, Sales Orders, Receipts   |
| Invoicing         | Invoice generation & tracking |
| Purchasing        | Supplier purchases            |
| Reporting         | Sales, inventory, profit      |
| Audit             | Activity logs                 |
| Health Monitoring | System diagnostics            |
| Printing          | Receipt & Invoice printing    |

---

# 2️⃣ TECH STACK

| Component     | Package                         |
| ------------- | ------------------------------- |
| Admin Panel   | Filament v5                     |
| RBAC          | Spatie                          |
| Audit Logs    | Spatie                          |
| Health Checks | Spatie                          |
| PDF           | barryvdh/laravel-dompdf         |
| Reports       | Native queries + charts         |
| DB            | MySQL (default), multi-db ready |

---

# 3️⃣ PROJECT STRUCTURE

```
app/
 ├── Actions/
 ├── Services/
 ├── Domains/
 │    ├── Inventory/
 │    ├── Sales/
 │    ├── Purchasing/
 │    ├── Reports/
 │    └── Users/
 ├── Models/
 ├── Policies/
 └── Filament/
      ├── Resources/
      ├── Pages/
      └── Widgets/
```

---

# 4️⃣ DATABASE DESIGN

## USERS

* id
* name
* email
* password
* is_active
* timestamps

---

## ROLES & PERMISSIONS (Spatie)

* roles
* permissions
* model_has_roles
* role_has_permissions

---

## PRODUCTS

* id
* name
* sku
* barcode
* category_id
* cost_price
* selling_price
* stock_quantity
* reorder_level
* unit
* is_active
* timestamps

---

## CATEGORIES

* id
* name
* description

---

## SUPPLIERS

* id
* name
* email
* phone
* address

---

## PURCHASES

* id
* supplier_id
* reference_no
* total_amount
* status
* purchased_at

---

## PURCHASE_ITEMS

* purchase_id
* product_id
* quantity
* cost_price
* subtotal

---

## SALES

* id
* invoice_number
* customer_name (nullable)
* total_amount
* paid_amount
* payment_method
* status
* sold_at

---

## SALE_ITEMS

* sale_id
* product_id
* quantity
* price
* subtotal

---

## INVENTORY_MOVEMENTS

Tracks stock changes.

* product_id
* type (purchase, sale, adjustment)
* quantity
* reference_id
* reference_type

---

# 5️⃣ IMPLEMENTATION PHASES

---

# PHASE 1 — Core Setup

## 1. Install Dependencies

```bash
composer require filament/filament
composer require spatie/laravel-permission
composer require spatie/laravel-activitylog
composer require spatie/laravel-health
composer require barryvdh/laravel-dompdf
```

---

## 2. Configure Filament Panel

Create **Admin Panel**:

```bash
php artisan make:filament-panel admin
```

Panel config:

* Path: `/admin`
* Middleware: auth
* Guard: web

---

## 3. Setup RBAC

Publish migrations:

```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

Modify `User` model:

```php
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
}
```

Seed Roles:

* super-admin
* admin
* manager
* cashier
* auditor

---

## 4. Setup Activity Log

Publish config:

```bash
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider"
```

Add trait to auditable models:

```php
use Spatie\Activitylog\Traits\LogsActivity;
```

---

## 5. Setup Health Monitoring

Publish:

```bash
php artisan vendor:publish --tag="health-config"
```

Add checks:

```php
DatabaseCheck::new(),
QueueCheck::new(),
CacheCheck::new(),
```

---

# PHASE 2 — Inventory Module

## Filament Resources

Create resources:

```bash
php artisan make:filament-resource Product
php artisan make:filament-resource Category
php artisan make:filament-resource Supplier
```

### Product Resource

Fields:

* TextInput name
* TextInput sku
* TextInput barcode
* Select category
* TextInput cost_price
* TextInput selling_price
* TextInput stock_quantity
* TextInput reorder_level

Enable:

* Table filters
* Soft delete
* Export

---

# PHASE 3 — Purchasing Module

Create:

```bash
php artisan make:filament-resource Purchase
```

Use:

* Repeater for purchase items
* Auto calculate totals
* After save:

  * Increase stock
  * Create inventory movement

---

# PHASE 4 — Sales & POS

## Sales Resource

Features:

* Dynamic product selector
* Stock validation
* Automatic stock deduction
* Payment method selection
* Status tracking

On save:

* Decrease stock
* Create movement log
* Generate invoice number

---

# PHASE 5 — Receipt & Invoice Generation

## Invoice Number Generator

Format:

```
INV-YYYYMMDD-XXXX
```

Use Service class:
`App\Services\InvoiceService`

---

## Generate PDF Invoice

Use barryvdh/dompdf:

```php
$pdf = Pdf::loadView('pdf.invoice', $data);
return $pdf->download('invoice.pdf');
```

Blade template:

```
resources/views/pdf/invoice.blade.php
```

Include:

* Logo
* Company info
* Items table
* Totals
* Payment details
* QR Code (optional)

---

## Printing

Options:

* Direct browser print
* Thermal receipt format (80mm width)
* ESC/POS integration (future phase)

---

# PHASE 6 — Reporting Engine

Create custom Filament Pages:

```bash
php artisan make:filament-page SalesReport
php artisan make:filament-page InventoryReport
```

## Sales Report

Filters:

* Date range
* Payment method
* User
* Product

Metrics:

* Total sales
* Total profit
* Outstanding payments

Charts:

* Daily sales line chart
* Top products bar chart

---

## Inventory Report

* Low stock alert
* Stock valuation
* Movement history

---

# PHASE 7 — Dashboard

Create widgets:

```bash
php artisan make:filament-widget StatsOverview
```

Widgets:

* Total Sales Today
* Total Revenue
* Low Stock Count
* Active Users
* Recent Sales

---

# PHASE 8 — Permissions Mapping

Map abilities:

| Role        | Permissions            |
| ----------- | ---------------------- |
| Super Admin | *                      |
| Admin       | Manage users + reports |
| Manager     | Inventory + reports    |
| Cashier     | Sales only             |
| Auditor     | View reports only      |

Apply:

```php
->visible(fn () => auth()->user()->can('create sale'))
```

---

# PHASE 9 — Advanced Features (Optional)

* Multi-branch support
* Multi-warehouse
* Tax configuration
* Discount system
* Refund system
* Expense tracking
* Customer accounts
* API endpoints for mobile app

---

# PHASE 10 — Testing Strategy

* Feature tests:

  * Stock deduction
  * Invoice generation
  * Permission enforcement
* Unit tests:

  * Services
  * Calculations

---

# 🔐 SECURITY BEST PRACTICES

* Enforce policies
* Prevent negative stock
* Use DB transactions
* Add activity logs for:

  * Price changes
  * Stock adjustment
  * Role updates
* Restrict direct DB access

---

# 🚀 DEPLOYMENT CHECKLIST

* Queue worker running
* Storage linked
* Health checks accessible
* Role seeding complete
* Default admin created
* Backup system enabled

---

# 📊 FUTURE SCALABILITY

* Event-driven inventory
* CQRS separation
* API-first architecture
* Microservice extraction for POS

---

# 🧠 AI AGENT EXECUTION ORDER

1. Install Laravel 12
2. Install Filament
3. Install Spatie packages
4. Configure RBAC
5. Create database schema
6. Generate Filament resources
7. Implement services
8. Implement stock logic
9. Implement PDF generation
10. Add reports
11. Add dashboard widgets
12. Write tests
13. Seed demo data

---

# END RESULT

A production-grade:

* Multi-role
* Fully audited
* Inventory-aware
* Invoice-generating
* Report-driven
* Health-monitored

Business Inventory System.
