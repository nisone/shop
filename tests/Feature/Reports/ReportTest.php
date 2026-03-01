<?php



use App\Livewire\Reports\InventoryReport;
use App\Livewire\Reports\SalesReport;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('auditor can view sales report', function () {
    $user = User::factory()->create()->assignRole('auditor');

    Livewire::actingAs($user)
        ->test(SalesReport::class)
        ->assertOk();
});

test('cashier cannot view sales report', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(SalesReport::class)
        ->assertForbidden();
});

test('sales report summary counts completed sales only', function () {
    $user = User::factory()->create()->assignRole('admin');
    Sale::factory()->completed()->create(['total_amount' => 100.00, 'sold_at' => now()]);
    Sale::factory()->completed()->create(['total_amount' => 200.00, 'sold_at' => now()]);
    Sale::factory()->create(['status' => 'cancelled', 'total_amount' => 999.00, 'sold_at' => now()]);

    $component = Livewire::actingAs($user)
        ->test(SalesReport::class)
        ->set('dateFrom', now()->startOfMonth()->format('Y-m-d'))
        ->set('dateTo', now()->format('Y-m-d'));

    $summary = $component->get('summary');
    expect((float) $summary['total_revenue'])->toBe(300.0);
    expect($summary['transaction_count'])->toBe(2);
});

test('manager can view inventory report', function () {
    $user = User::factory()->create()->assignRole('manager');

    Livewire::actingAs($user)
        ->test(InventoryReport::class)
        ->assertOk();
});

test('cashier cannot view inventory report', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(InventoryReport::class)
        ->assertForbidden();
});

test('inventory report low stock filter works', function () {
    $user = User::factory()->create()->assignRole('admin');
    Product::factory()->create(['name' => 'Low Stock Item', 'stock_quantity' => 2, 'minimum_stock' => 10]);
    Product::factory()->create(['name' => 'Well Stocked Item', 'stock_quantity' => 50, 'minimum_stock' => 10]);

    $component = Livewire::actingAs($user)
        ->test(InventoryReport::class)
        ->set('lowStockOnly', true);

    $products = $component->get('products');
    expect($products->pluck('name'))->toContain('Low Stock Item');
    expect($products->pluck('name'))->not->toContain('Well Stocked Item');
});

test('inventory totals calculate correctly', function () {
    $user = User::factory()->create()->assignRole('admin');
    Product::factory()->create(['stock_quantity' => 10, 'cost_price' => 5.00, 'selling_price' => 10.00, 'minimum_stock' => 20]);
    Product::factory()->create(['stock_quantity' => 5, 'cost_price' => 8.00, 'selling_price' => 15.00, 'minimum_stock' => 3]);

    $component = Livewire::actingAs($user)->test(InventoryReport::class);

    $totals = $component->get('totals');
    expect($totals['total_skus'])->toBe(2);
    expect((float) $totals['total_stock_value'])->toBe(90.0);
    expect((float) $totals['total_retail_value'])->toBe(175.0);
    expect($totals['low_stock_count'])->toBe(1);
});
