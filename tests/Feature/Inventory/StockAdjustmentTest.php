<?php



use App\Enums\InventoryMovementType;
use App\Livewire\Inventory\StockAdjustment;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('manager can access stock adjustment', function () {
    $user = User::factory()->create()->assignRole('manager');

    Livewire::actingAs($user)
        ->test(StockAdjustment::class)
        ->assertOk();
});

test('cashier cannot access stock adjustment', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(StockAdjustment::class)
        ->assertForbidden();
});

test('positive adjustment increases stock and creates movement', function () {
    $user = User::factory()->create()->assignRole('admin');
    $product = Product::factory()->create(['stock_quantity' => 10]);

    Livewire::actingAs($user)
        ->test(StockAdjustment::class)
        ->set('productId', $product->id)
        ->set('quantityChange', 5)
        ->set('notes', 'Restocked')
        ->call('submit')
        ->assertHasNoErrors();

    expect($product->fresh()->stock_quantity)->toBe(15);

    $movement = InventoryMovement::where('product_id', $product->id)->first();
    expect($movement)->not->toBeNull();
    expect($movement->quantity_change)->toBe(5);
    expect($movement->quantity_before)->toBe(10);
    expect($movement->quantity_after)->toBe(15);
    expect($movement->type)->toBe(InventoryMovementType::Adjustment);
});

test('negative adjustment decreases stock', function () {
    $user = User::factory()->create()->assignRole('admin');
    $product = Product::factory()->create(['stock_quantity' => 20]);

    Livewire::actingAs($user)
        ->test(StockAdjustment::class)
        ->set('productId', $product->id)
        ->set('quantityChange', -5)
        ->set('notes', 'Damaged goods removed')
        ->call('submit')
        ->assertHasNoErrors();

    expect($product->fresh()->stock_quantity)->toBe(15);
});

test('adjustment that would make stock negative is blocked', function () {
    $user = User::factory()->create()->assignRole('admin');
    $product = Product::factory()->create(['stock_quantity' => 3]);

    Livewire::actingAs($user)
        ->test(StockAdjustment::class)
        ->set('productId', $product->id)
        ->set('quantityChange', -10)
        ->call('submit')
        ->assertHasErrors();

    expect($product->fresh()->stock_quantity)->toBe(3);
});
