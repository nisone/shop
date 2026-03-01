<?php

namespace App\Livewire\Inventory;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ProductForm extends Component
{
    public ?Product $product = null;

    public string $name = '';

    public string $sku = '';

    public string $description = '';

    public ?int $categoryId = null;

    public ?int $supplierId = null;

    public string $costPrice = '';

    public string $sellingPrice = '';

    public int $stockQuantity = 0;

    public int $minimumStock = 5;

    public string $unit = 'pcs';

    public bool $isActive = true;

    public function mount(?Product $product = null): void
    {
        if ($product && $product->exists) {
            $this->authorize('update', $product);
            $this->product = $product;
            $this->name = $product->name;
            $this->sku = $product->sku;
            $this->description = $product->description ?? '';
            $this->categoryId = $product->category_id;
            $this->supplierId = $product->supplier_id;
            $this->costPrice = (string) $product->cost_price;
            $this->sellingPrice = (string) $product->selling_price;
            $this->stockQuantity = $product->stock_quantity;
            $this->minimumStock = $product->minimum_stock;
            $this->unit = $product->unit;
            $this->isActive = $product->is_active;
        } else {
            $this->authorize('create', Product::class);
        }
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

    public function save(): void
    {
        if ($this->product && $this->product->exists) {
            $this->authorize('update', $this->product);
        } else {
            $this->authorize('create', Product::class);
        }

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku,'.($this->product?->id ?? 'NULL')],
            'description' => ['nullable', 'string'],
            'categoryId' => ['required', 'exists:categories,id'],
            'supplierId' => ['nullable', 'exists:suppliers,id'],
            'costPrice' => ['required', 'numeric', 'min:0'],
            'sellingPrice' => ['required', 'numeric', 'min:0'],
            'stockQuantity' => ['required', 'integer', 'min:0'],
            'minimumStock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
        ]);

        $data = [
            'name' => $this->name,
            'sku' => $this->sku,
            'description' => $this->description ?: null,
            'category_id' => $this->categoryId,
            'supplier_id' => $this->supplierId,
            'cost_price' => $this->costPrice,
            'selling_price' => $this->sellingPrice,
            'stock_quantity' => $this->stockQuantity,
            'minimum_stock' => $this->minimumStock,
            'unit' => $this->unit,
            'is_active' => $this->isActive,
        ];

        if ($this->product && $this->product->exists) {
            $this->product->update($data);
        } else {
            Product::create($data);
        }

        session()->flash('status', $this->product ? 'Product updated.' : 'Product created.');
        $this->redirect(route('inventory.products'), navigate: true);
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.inventory.product-form')
            ->layout('layouts.app', ['title' => $this->product ? 'Edit Product' : 'Add Product']);
    }
}
