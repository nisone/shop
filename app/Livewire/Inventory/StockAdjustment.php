<?php

namespace App\Livewire\Inventory;

use App\Enums\InventoryMovementType;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class StockAdjustment extends Component
{
    public ?int $productId = null;

    public function mount(): void
    {
        $this->authorize('inventory.adjust');
    }

    public int $quantityChange = 0;

    public string $notes = '';

    public string $search = '';

    #[Computed]
    public function products(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('sku', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->limit(20)
            ->get();
    }

    public function submit(InventoryService $inventoryService): void
    {
        $this->authorize('inventory.adjust');

        $this->validate([
            'productId' => ['required', 'exists:products,id'],
            'quantityChange' => ['required', 'integer', 'not_in:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $product = Product::findOrFail($this->productId);

        try {
            DB::transaction(function () use ($product, $inventoryService): void {
                $inventoryService->adjustStock(
                    product: $product,
                    quantityChange: $this->quantityChange,
                    type: InventoryMovementType::Adjustment,
                    notes: $this->notes ?: null,
                    user: auth()->user(),
                );
            });
        } catch (\RuntimeException $e) {
            $this->addError('quantityChange', $e->getMessage());
            return;
        }

        session()->flash('status', "Stock adjusted for {$product->name}. New quantity: ".($product->stock_quantity + $this->quantityChange));
        $this->reset(['productId', 'quantityChange', 'notes', 'search']);
        unset($this->products);
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.inventory.stock-adjustment')
            ->layout('layouts.app', ['title' => 'Stock Adjustment']);
    }
}
