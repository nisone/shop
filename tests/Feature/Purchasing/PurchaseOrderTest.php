<?php



use App\Enums\PurchaseOrderStatus;
use App\Livewire\Purchasing\PurchaseOrderForm;
use App\Livewire\Purchasing\PurchaseOrderIndex;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('manager can view purchase orders', function () {
    $user = User::factory()->create()->assignRole('manager');

    Livewire::actingAs($user)
        ->test(PurchaseOrderIndex::class)
        ->assertOk();
});

test('cashier cannot view purchase orders', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(PurchaseOrderIndex::class)
        ->assertForbidden();
});

test('manager can create a purchase order with items', function () {
    $user = User::factory()->create()->assignRole('manager');
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 0]);

    Livewire::actingAs($user)
        ->test(PurchaseOrderForm::class)
        ->set('supplierId', $supplier->id)
        ->set('status', PurchaseOrderStatus::Draft->value)
        ->set('items', [
            ['product_id' => $product->id, 'quantity' => 10, 'unit_cost' => '5.00'],
        ])
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('purchasing.orders'));

    expect(PurchaseOrder::count())->toBe(1);
    expect(PurchaseOrderItem::count())->toBe(1);
});

test('receiving a purchase order increases stock', function () {
    $user = User::factory()->create()->assignRole('admin');
    $product = Product::factory()->create(['stock_quantity' => 0]);
    $po = PurchaseOrder::factory()->ordered()->create(['user_id' => $user->id]);
    PurchaseOrderItem::factory()->create([
        'purchase_order_id' => $po->id,
        'product_id' => $product->id,
        'quantity' => 20,
        'unit_cost' => 5.00,
        'total_cost' => 100.00,
    ]);

    Livewire::actingAs($user)
        ->test(PurchaseOrderForm::class, ['purchaseOrder' => $po])
        ->call('receivePurchaseOrder')
        ->assertHasNoErrors();

    expect($product->fresh()->stock_quantity)->toBe(20);
    expect($po->fresh()->status)->toBe(PurchaseOrderStatus::Received);
});

test('cannot receive a draft purchase order', function () {
    $user = User::factory()->create()->assignRole('admin');
    $po = PurchaseOrder::factory()->create(['status' => PurchaseOrderStatus::Draft->value]);

    Livewire::actingAs($user)
        ->test(PurchaseOrderForm::class, ['purchaseOrder' => $po])
        ->call('receivePurchaseOrder')
        ->assertForbidden();

    expect($po->fresh()->status)->toBe(PurchaseOrderStatus::Draft);
});

test('cannot receive an already received purchase order', function () {
    $user = User::factory()->create()->assignRole('admin');
    $po = PurchaseOrder::factory()->received()->create();

    Livewire::actingAs($user)
        ->test(PurchaseOrderForm::class, ['purchaseOrder' => $po])
        ->call('receivePurchaseOrder')
        ->assertForbidden();
});
