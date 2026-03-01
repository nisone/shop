<?php

use App\Livewire\Admin\UserIndex;
use App\Livewire\Dashboard;
use App\Livewire\Inventory\CategoryIndex;
use App\Livewire\Inventory\ProductForm;
use App\Livewire\Inventory\ProductIndex;
use App\Livewire\Inventory\StockAdjustment;
use App\Livewire\Inventory\SupplierIndex;
use App\Livewire\Purchasing\PurchaseOrderForm;
use App\Livewire\Purchasing\PurchaseOrderIndex;
use App\Livewire\Reports\InventoryReport;
use App\Livewire\Reports\SalesReport;
use App\Livewire\Sales\PosTerminal;
use App\Livewire\Sales\SaleIndex;
use App\Livewire\Sales\SaleShow;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    // Inventory
    Route::get('inventory/categories', CategoryIndex::class)->name('inventory.categories');
    Route::get('inventory/suppliers', SupplierIndex::class)->name('inventory.suppliers');
    Route::get('inventory/products', ProductIndex::class)->name('inventory.products');
    Route::get('inventory/products/create', ProductForm::class)->name('inventory.products.create');
    Route::get('inventory/products/{product}/edit', ProductForm::class)->name('inventory.products.edit');
    Route::get('inventory/stock-adjustment', StockAdjustment::class)->name('inventory.stock-adjustment');

    // Purchasing
    Route::get('purchasing/purchase-orders', PurchaseOrderIndex::class)->name('purchasing.orders');
    Route::get('purchasing/purchase-orders/create', PurchaseOrderForm::class)->name('purchasing.orders.create');
    Route::get('purchasing/purchase-orders/{purchaseOrder}/edit', PurchaseOrderForm::class)->name('purchasing.orders.edit');

    // Sales
    Route::get('sales/pos', PosTerminal::class)->name('sales.pos');
    Route::get('sales', SaleIndex::class)->name('sales.index');
    Route::get('sales/{sale}', SaleShow::class)->name('sales.show');

    // Reports
    Route::get('reports/sales', SalesReport::class)->name('reports.sales');
    Route::get('reports/inventory', InventoryReport::class)->name('reports.inventory');

    // Admin
    Route::get('admin/users', UserIndex::class)->name('admin.users');
});
