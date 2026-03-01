<?php



use App\Livewire\Inventory\ProductForm;
use App\Livewire\Inventory\ProductIndex;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('manager can view product list', function () {
    $user = User::factory()->create()->assignRole('manager');

    Livewire::actingAs($user)
        ->test(ProductIndex::class)
        ->assertOk();
});

test('cashier can view product list', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(ProductIndex::class)
        ->assertOk();
});

test('manager can create a product', function () {
    $user = User::factory()->create()->assignRole('manager');
    $category = Category::factory()->create();

    Livewire::actingAs($user)
        ->test(ProductForm::class)
        ->set('name', 'Test Product')
        ->set('sku', 'TST-0001')
        ->set('categoryId', $category->id)
        ->set('costPrice', '10.00')
        ->set('sellingPrice', '15.00')
        ->set('stockQuantity', 50)
        ->set('minimumStock', 5)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('inventory.products'));

    expect(Product::where('sku', 'TST-0001')->exists())->toBeTrue();
});

test('cashier cannot create a product', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(ProductForm::class)
        ->assertForbidden();
});

test('sku must be unique', function () {
    $user = User::factory()->create()->assignRole('admin');
    $category = Category::factory()->create();
    Product::factory()->create(['sku' => 'DUP-001', 'category_id' => $category->id]);

    Livewire::actingAs($user)
        ->test(ProductForm::class)
        ->set('name', 'Another Product')
        ->set('sku', 'DUP-001')
        ->set('categoryId', $category->id)
        ->set('costPrice', '5.00')
        ->set('sellingPrice', '8.00')
        ->call('save')
        ->assertHasErrors(['sku']);
});

test('product is low stock when stock at or below minimum', function () {
    $product = Product::factory()->create(['stock_quantity' => 3, 'minimum_stock' => 5]);

    expect($product->isLowStock())->toBeTrue();
});

test('product is not low stock when stock above minimum', function () {
    $product = Product::factory()->create(['stock_quantity' => 10, 'minimum_stock' => 5]);

    expect($product->isLowStock())->toBeFalse();
});
