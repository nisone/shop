<?php

namespace App\Livewire\Purchasing;

use App\Enums\PurchaseOrderStatus;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Services\InventoryService;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class PurchaseOrderForm extends Component
{
    public ?PurchaseOrder $purchaseOrder = null;

    public ?int $supplierId = null;

    public string $orderedAt = '';

    public string $notes = '';

    public string $status = 'draft';

    /** @var array<int, array{product_id: int|null, quantity: int, unit_cost: string, total_cost: string}> */
    public array $items = [];

    public function mount(?PurchaseOrder $purchaseOrder = null): void
    {
        if ($purchaseOrder && $purchaseOrder->exists) {
            $this->purchaseOrder = $purchaseOrder;
            $this->supplierId = $purchaseOrder->supplier_id;
            $this->orderedAt = $purchaseOrder->ordered_at?->format('Y-m-d') ?? '';
            $this->notes = $purchaseOrder->notes ?? '';
            $this->status = $purchaseOrder->status->value;
            $this->items = $purchaseOrder->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_cost' => (string) $item->unit_cost,
                'total_cost' => (string) $item->total_cost,
            ])->toArray();
        }

        if (empty($this->items)) {
            $this->addItem();
        }
    }

    public function addItem(): void
    {
        $this->items[] = ['product_id' => null, 'quantity' => 1, 'unit_cost' => '', 'total_cost' => '0.00'];
    }

    public function removeItem(int $index): void
    {
        array_splice($this->items, $index, 1);
    }

    public function updatedItems(mixed $value, ?string $key): void
    {
        if ($key === null) {
            // Whole array replaced — recalculate all line totals
            foreach ($this->items as $index => $item) {
                $qty = (int) ($item['quantity'] ?? 0);
                $cost = (float) ($item['unit_cost'] ?? 0);
                $this->items[$index]['total_cost'] = number_format($qty * $cost, 2, '.', '');
            }

            return;
        }

        // Recalculate line total when quantity or cost changes
        preg_match('/^(\d+)\.(quantity|unit_cost)$/', $key, $matches);

        if (! empty($matches)) {
            $index = (int) $matches[1];
            $qty = (int) ($this->items[$index]['quantity'] ?? 0);
            $cost = (float) ($this->items[$index]['unit_cost'] ?? 0);
            $this->items[$index]['total_cost'] = number_format($qty * $cost, 2, '.', '');
        }
    }

    #[Computed]
    public function totalAmount(): float
    {
        return array_sum(array_column($this->items, 'total_cost'));
    }

    #[Computed]
    public function suppliers(): \Illuminate\Database\Eloquent\Collection
    {
        return Supplier::query()->where('is_active', true)->orderBy('name')->get();
    }

    #[Computed]
    public function products(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::query()->where('is_active', true)->orderBy('name')->get();
    }

    public function save(): void
    {
        if ($this->purchaseOrder && $this->purchaseOrder->exists) {
            $this->authorize('update', $this->purchaseOrder);
        } else {
            $this->authorize('create', PurchaseOrder::class);
        }

        $this->validate([
            'supplierId' => ['nullable', 'exists:suppliers,id'],
            'orderedAt' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,ordered,received,cancelled'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use (&$po): void {
            $data = [
                'supplier_id' => $this->supplierId,
                'ordered_at' => $this->orderedAt ?: null,
                'notes' => $this->notes ?: null,
                'status' => $this->status,
                'total_amount' => $this->totalAmount,
                'user_id' => auth()->id(),
            ];

            if ($this->purchaseOrder && $this->purchaseOrder->exists) {
                $this->purchaseOrder->update($data);
                $this->purchaseOrder->items()->delete();
                $po = $this->purchaseOrder;
            } else {
                $data['invoice_number'] = app(InvoiceService::class)->generateInvoiceNumber('PO', PurchaseOrder::class);
                $po = PurchaseOrder::create($data);
            }

            foreach ($this->items as $item) {
                $po->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $item['total_cost'],
                ]);
            }
        });

        session()->flash('status', $this->purchaseOrder ? 'Purchase order updated.' : 'Purchase order created.');
        $this->redirect(route('purchasing.orders'), navigate: true);
    }

    public function receivePurchaseOrder(InventoryService $inventoryService): void
    {
        $this->authorize('receive', $this->purchaseOrder);

        try {
            $inventoryService->receiveStockFromPurchaseOrder($this->purchaseOrder, auth()->user());
        } catch (\RuntimeException $e) {
            $this->addError('receive', $e->getMessage());
            return;
        }

        session()->flash('status', 'Purchase order received and stock updated.');
        $this->redirect(route('purchasing.orders'), navigate: true);
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.purchasing.purchase-order-form')
            ->layout('layouts.app', ['title' => $this->purchaseOrder ? 'Edit Purchase Order' : 'New Purchase Order']);
    }
}
