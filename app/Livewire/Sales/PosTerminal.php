<?php

namespace App\Livewire\Sales;

use App\Enums\InventoryMovementType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SaleStatus;
use App\Models\Product;
use App\Models\Sale;
use App\Services\InventoryService;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use RuntimeException;

class PosTerminal extends Component
{
    public string $productSearch = '';

    /** @var array<int, array{product_id: int, name: string, sku: string, unit_price: float, quantity: int, line_total: float, max_stock: int}> */
    public array $cart = [];

    public string $paymentMethod = 'cash';

    public string $amountTendered = '';

    public float $discountAmount = 0;

    public string $customerName = '';

    public string $customerEmail = '';

    public ?int $completedSaleId = null;

    #[Computed]
    public function searchResults(): \Illuminate\Database\Eloquent\Collection
    {
        if (strlen($this->productSearch) < 2) {
            return Product::query()->whereRaw('0=1')->get();
        }

        return Product::query()
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->where(fn ($q) => $q->where('name', 'like', "%{$this->productSearch}%")
                ->orWhere('sku', 'like', "%{$this->productSearch}%"))
            ->limit(8)
            ->get();
    }

    public function addToCart(int $productId): void
    {
        $product = Product::findOrFail($productId);

        foreach ($this->cart as $index => $item) {
            if ($item['product_id'] === $productId) {
                $newQty = $item['quantity'] + 1;

                if ($newQty > $product->stock_quantity) {
                    $this->addError('cart', "Insufficient stock for {$product->name}.");

                    return;
                }

                $this->cart[$index]['quantity'] = $newQty;
                $this->cart[$index]['line_total'] = $newQty * $item['unit_price'];
                $this->productSearch = '';
                unset($this->searchResults);

                return;
            }
        }

        $this->cart[] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'unit_price' => (float) $product->selling_price,
            'quantity' => 1,
            'line_total' => (float) $product->selling_price,
            'max_stock' => $product->stock_quantity,
        ];

        $this->productSearch = '';
        unset($this->searchResults);
    }

    public function removeFromCart(int $index): void
    {
        array_splice($this->cart, $index, 1);
    }

    public function updateCartQuantity(int $index, int $qty): void
    {
        if ($qty < 1) {
            $this->removeFromCart($index);

            return;
        }

        if ($qty > $this->cart[$index]['max_stock']) {
            $this->addError('cart', 'Quantity exceeds available stock.');

            return;
        }

        $this->cart[$index]['quantity'] = $qty;
        $this->cart[$index]['line_total'] = $qty * $this->cart[$index]['unit_price'];
    }

    #[Computed]
    public function subtotal(): float
    {
        return array_sum(array_column($this->cart, 'line_total'));
    }

    #[Computed]
    public function total(): float
    {
        return max(0, $this->subtotal - $this->discountAmount);
    }

    #[Computed]
    public function changeDue(): float
    {
        $tendered = (float) $this->amountTendered;

        return max(0, $tendered - $this->total);
    }

    public function checkout(InventoryService $inventoryService, InvoiceService $invoiceService): void
    {
        $this->authorize('create', Sale::class);

        if (empty($this->cart)) {
            $this->addError('cart', 'Cart is empty.');

            return;
        }

        $this->validate([
            'paymentMethod' => ['required', 'in:cash,card,transfer,other'],
            'amountTendered' => ['nullable', 'numeric', 'min:0'],
            'discountAmount' => ['nullable', 'numeric', 'min:0'],
            'customerName' => ['nullable', 'string', 'max:255'],
            'customerEmail' => ['nullable', 'email', 'max:255'],
        ]);

        DB::transaction(function () use ($inventoryService, $invoiceService): void {
            $invoiceNumber = $invoiceService->generateInvoiceNumber('INV', Sale::class);
            $total = $this->total;

            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'status' => SaleStatus::Completed,
                'payment_method' => $this->paymentMethod,
                'payment_status' => PaymentStatus::Paid,
                'amount_tendered' => $this->amountTendered ?: $total,
                'discount_amount' => $this->discountAmount,
                'total_amount' => $total,
                'customer_name' => $this->customerName ?: null,
                'customer_email' => $this->customerEmail ?: null,
                'user_id' => auth()->id(),
                'sold_at' => now(),
            ]);

            foreach ($this->cart as $item) {
                $product = Product::findOrFail($item['product_id']);

                $sale->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_amount' => 0,
                    'total_price' => $item['line_total'],
                ]);

                $inventoryService->adjustStock(
                    product: $product,
                    quantityChange: -$item['quantity'],
                    type: InventoryMovementType::Sale,
                    reference: $sale,
                    notes: "Sale #{$sale->invoice_number}",
                    user: auth()->user(),
                );
            }

            $this->completedSaleId = $sale->id;
        });

        $this->reset(['cart', 'productSearch', 'paymentMethod', 'amountTendered', 'discountAmount', 'customerName', 'customerEmail']);
        $this->paymentMethod = 'cash';
        unset($this->searchResults, $this->subtotal, $this->total, $this->changeDue);
    }

    public function newSale(): void
    {
        $this->reset(['cart', 'productSearch', 'amountTendered', 'discountAmount', 'customerName', 'customerEmail', 'completedSaleId']);
        $this->paymentMethod = 'cash';
        unset($this->searchResults, $this->subtotal, $this->total, $this->changeDue);
    }

    public function paymentMethods(): array
    {
        return PaymentMethod::cases();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.sales.pos-terminal')
            ->layout('layouts.app', ['title' => 'POS Terminal']);
    }
}
