<?php

namespace App\Livewire\Inventory;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ProductIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $categoryId = null;

    public bool $lowStockOnly = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatedLowStockOnly(): void
    {
        $this->resetPage();
    }

    public function delete(Product $product): void
    {
        $this->authorize('delete', $product);
        $product->delete();
    }

    public function toggleActive(Product $product): void
    {
        $this->authorize('update', $product);
        $product->update(['is_active' => ! $product->is_active]);
    }

    #[Computed]
    public function products(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Product::query()
            ->with(['category', 'supplier'])
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('sku', 'like', "%{$this->search}%"))
            ->when($this->categoryId, fn ($q) => $q->where('category_id', $this->categoryId))
            ->when($this->lowStockOnly, fn ($q) => $q->whereColumn('stock_quantity', '<=', 'minimum_stock'))
            ->orderBy('name')
            ->paginate(20);
    }

    #[Computed]
    public function categories(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::query()->where('is_active', true)->orderBy('name')->get();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.inventory.product-index')
            ->layout('layouts.app', ['title' => 'Products']);
    }
}
