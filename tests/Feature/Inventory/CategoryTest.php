<?php



use App\Livewire\Inventory\CategoryIndex;
use App\Models\Category;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('admin can view category list', function () {
    $user = User::factory()->create()->assignRole('admin');

    Livewire::actingAs($user)
        ->test(CategoryIndex::class)
        ->assertOk();
});

test('cashier cannot view category list', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(CategoryIndex::class)
        ->assertForbidden();
});

test('admin can create a category', function () {
    $user = User::factory()->create()->assignRole('admin');

    Livewire::actingAs($user)
        ->test(CategoryIndex::class)
        ->call('openCreate')
        ->set('name', 'Electronics')
        ->set('description', 'Electronic goods')
        ->call('save')
        ->assertHasNoErrors();

    expect(Category::where('name', 'Electronics')->exists())->toBeTrue();
});

test('category name is required', function () {
    $user = User::factory()->create()->assignRole('admin');

    Livewire::actingAs($user)
        ->test(CategoryIndex::class)
        ->call('openCreate')
        ->set('name', '')
        ->call('save')
        ->assertHasErrors(['name' => 'required']);
});

test('admin can toggle category active status', function () {
    $user = User::factory()->create()->assignRole('admin');
    $category = Category::factory()->create(['is_active' => true]);

    Livewire::actingAs($user)
        ->test(CategoryIndex::class)
        ->call('toggleActive', $category->id);

    expect($category->fresh()->is_active)->toBeFalse();
});

test('search filters categories by name', function () {
    $user = User::factory()->create()->assignRole('admin');
    Category::factory()->create(['name' => 'Electronics']);
    Category::factory()->create(['name' => 'Clothing']);

    Livewire::actingAs($user)
        ->test(CategoryIndex::class)
        ->set('search', 'Electr')
        ->assertSee('Electronics')
        ->assertDontSee('Clothing');
});
