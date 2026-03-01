<?php



use App\Enums\SaleStatus;
use App\Livewire\Sales\PosTerminal;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('cashier can access POS terminal', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(PosTerminal::class)
        ->assertOk();
});

test('adding a product to cart increases quantity', function () {
    $user = User::factory()->create()->assignRole('cashier');
    $product = Product::factory()->create(['stock_quantity' => 10, 'selling_price' => 25.00]);

    $component = Livewire::actingAs($user)->test(PosTerminal::class);
    $component->call('addToCart', $product->id);
    $component->call('addToCart', $product->id);

    $cartItem = collect($component->get('cart'))->firstWhere('product_id', $product->id);
    expect($cartItem['quantity'])->toBe(2);
});

test('cannot add more items than available stock', function () {
    $user = User::factory()->create()->assignRole('cashier');
    $product = Product::factory()->create(['stock_quantity' => 2]);

    $component = Livewire::actingAs($user)->test(PosTerminal::class);
    $component->call('addToCart', $product->id);
    $component->call('addToCart', $product->id);
    $component->call('addToCart', $product->id);

    $cartItem = collect($component->get('cart'))->firstWhere('product_id', $product->id);
    expect($cartItem['quantity'])->toBe(2);
});

test('checkout creates sale, deducts stock, and generates invoice number', function () {
    $user = User::factory()->create()->assignRole('cashier');
    $product = Product::factory()->create(['stock_quantity' => 10, 'selling_price' => 20.00]);

    Livewire::actingAs($user)
        ->test(PosTerminal::class)
        ->call('addToCart', $product->id)
        ->set('paymentMethod', 'cash')
        ->set('amountTendered', '50.00')
        ->call('checkout')
        ->assertHasNoErrors();

    expect(Sale::count())->toBe(1);
    $sale = Sale::first();
    expect($sale->status)->toBe(SaleStatus::Completed);
    expect($sale->invoice_number)->toStartWith('INV-');
    expect($sale->items()->count())->toBe(1);

    expect($product->fresh()->stock_quantity)->toBe(9);

    $movement = InventoryMovement::where('product_id', $product->id)->first();
    expect($movement)->not->toBeNull();
    expect($movement->quantity_change)->toBe(-1);
});

test('cart is cleared after successful checkout', function () {
    $user = User::factory()->create()->assignRole('cashier');
    $product = Product::factory()->create(['stock_quantity' => 5, 'selling_price' => 10.00]);

    $component = Livewire::actingAs($user)
        ->test(PosTerminal::class)
        ->call('addToCart', $product->id)
        ->set('paymentMethod', 'cash')
        ->set('amountTendered', '20.00')
        ->call('checkout');

    expect($component->get('cart'))->toBeEmpty();
});

test('checkout is blocked when cart is empty', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(PosTerminal::class)
        ->set('paymentMethod', 'cash')
        ->set('amountTendered', '20.00')
        ->call('checkout')
        ->assertHasErrors();

    expect(Sale::count())->toBe(0);
});
