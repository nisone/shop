<?php

namespace App\Livewire\Reports;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Livewire\Attributes\Computed;
use Livewire\Component;

class InventoryReport extends Component
{
    public ?int $categoryId = null;

    public ?int $supplierId = null;

    public bool $lowStockOnly = false;

    public function mount(): void
    {
        $this->authorize('view', 'report');
    }

    #[Computed]
    public function products(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::query()
            ->with(['category', 'supplier'])
            ->when($this->categoryId, fn ($q) => $q->where('category_id', $this->categoryId))
            ->when($this->supplierId, fn ($q) => $q->where('supplier_id', $this->supplierId))
            ->when($this->lowStockOnly, fn ($q) => $q->whereColumn('stock_quantity', '<=', 'minimum_stock'))
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function totals(): array
    {
        $products = $this->products;

        return [
            'total_skus' => $products->count(),
            'total_stock_value' => $products->sum(fn ($p) => $p->stock_quantity * $p->cost_price),
            'total_retail_value' => $products->sum(fn ($p) => $p->stock_quantity * $p->selling_price),
            'low_stock_count' => $products->filter(fn ($p) => $p->isLowStock())->count(),
        ];
    }

    #[Computed]
    public function categories(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::query()->where('is_active', true)->orderBy('name')->get();
    }

    #[Computed]
    public function suppliers(): \Illuminate\Database\Eloquent\Collection
    {
        return Supplier::query()->where('is_active', true)->orderBy('name')->get();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.reports.inventory-report')
            ->layout('layouts.app', ['title' => 'Inventory Report']);
    }
}
