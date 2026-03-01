<?php



use App\Livewire\Admin\UserIndex;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('admin can view user management', function () {
    $user = User::factory()->create()->assignRole('admin');

    Livewire::actingAs($user)
        ->test(UserIndex::class)
        ->assertOk();
});

test('cashier cannot view user management', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(UserIndex::class)
        ->assertForbidden();
});

test('admin can open role editor for a user', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $target = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($admin)
        ->test(UserIndex::class)
        ->call('openRoleEditor', $target->id)
        ->assertSet('editingUserId', $target->id)
        ->assertSet('showRoleModal', true);
});

test('admin can update user roles', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $target = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($admin)
        ->test(UserIndex::class)
        ->call('openRoleEditor', $target->id)
        ->set('selectedRoles', ['manager'])
        ->call('updateRoles');

    expect($target->fresh()->hasRole('manager'))->toBeTrue();
    expect($target->fresh()->hasRole('cashier'))->toBeFalse();
});

test('role update is logged in activity log', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $target = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($admin)
        ->test(UserIndex::class)
        ->call('openRoleEditor', $target->id)
        ->set('selectedRoles', ['manager'])
        ->call('updateRoles');

    $activity = Activity::where('subject_type', User::class)
        ->where('subject_id', $target->id)
        ->first();

    expect($activity)->not->toBeNull();
    expect($activity->description)->toContain('Roles updated');
});

test('manager cannot update user roles', function () {
    $manager = User::factory()->create()->assignRole('manager');
    $target = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($manager)
        ->test(UserIndex::class)
        ->assertForbidden();
});

test('search filters users by name', function () {
    $admin = User::factory()->create(['name' => 'Admin User'])->assignRole('admin');
    User::factory()->create(['name' => 'John Smith'])->assignRole('cashier');
    User::factory()->create(['name' => 'Jane Doe'])->assignRole('cashier');

    Livewire::actingAs($admin)
        ->test(UserIndex::class)
        ->set('search', 'John')
        ->assertSee('John Smith')
        ->assertDontSee('Jane Doe');
});
