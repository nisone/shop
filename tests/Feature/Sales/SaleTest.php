<?php



use App\Enums\SaleStatus;
use App\Livewire\Sales\SaleIndex;
use App\Livewire\Sales\SaleShow;
use App\Models\Sale;
use App\Models\User;
use Livewire\Livewire;
use Spatie\LaravelPdf\Facades\Pdf;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('cashier can view sales list', function () {
    $user = User::factory()->create()->assignRole('cashier');

    Livewire::actingAs($user)
        ->test(SaleIndex::class)
        ->assertOk();
});

test('auditor can view sales list', function () {
    $user = User::factory()->create()->assignRole('auditor');

    Livewire::actingAs($user)
        ->test(SaleIndex::class)
        ->assertOk();
});

test('cashier can view a sale', function () {
    $user = User::factory()->create()->assignRole('cashier');
    $sale = Sale::factory()->completed()->create(['user_id' => $user->id]);

    Livewire::actingAs($user)
        ->test(SaleShow::class, ['sale' => $sale])
        ->assertOk();
});

test('manager can refund a completed sale', function () {
    $user = User::factory()->create()->assignRole('manager');
    $sale = Sale::factory()->completed()->create();

    Livewire::actingAs($user)
        ->test(SaleShow::class, ['sale' => $sale])
        ->call('refundSale')
        ->assertHasNoErrors();

    expect($sale->fresh()->status)->toBe(SaleStatus::Refunded);
});

test('cashier cannot refund a sale', function () {
    $user = User::factory()->create()->assignRole('cashier');
    $sale = Sale::factory()->completed()->create();

    Livewire::actingAs($user)
        ->test(SaleShow::class, ['sale' => $sale])
        ->call('refundSale')
        ->assertForbidden();

    expect($sale->fresh()->status)->toBe(SaleStatus::Completed);
});

test('PDF download returns a download response', function () {
    Pdf::fake();

    $user = User::factory()->create()->assignRole('admin');
    $sale = Sale::factory()->completed()->create();

    Livewire::actingAs($user)
        ->test(SaleShow::class, ['sale' => $sale])
        ->call('downloadInvoice');

    Pdf::assertRespondedWithPdf(fn ($pdf) => $pdf->isDownload());
});

test('status filter returns only matching sales', function () {
    $user = User::factory()->create()->assignRole('admin');
    Sale::factory()->completed()->create(['invoice_number' => 'INV-COMP-001']);
    Sale::factory()->create(['status' => SaleStatus::Cancelled->value, 'invoice_number' => 'INV-CANC-001']);

    Livewire::actingAs($user)
        ->test(SaleIndex::class)
        ->set('status', SaleStatus::Completed->value)
        ->assertSee('INV-COMP-001')
        ->assertDontSee('INV-CANC-001');
});
