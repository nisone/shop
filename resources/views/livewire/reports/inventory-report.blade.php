<div>
    <flux:heading size="xl" class="mb-6">Inventory Report</flux:heading>

    <div class="mb-6 flex flex-wrap gap-3 rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
        <flux:select wire:model.live="categoryId" class="w-48">
            <flux:select.option value="">All Categories</flux:select.option>
            @foreach ($this->categories as $cat)
                <flux:select.option value="{{ $cat->id }}">{{ $cat->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="supplierId" class="w-48">
            <flux:select.option value="">All Suppliers</flux:select.option>
            @foreach ($this->suppliers as $sup)
                <flux:select.option value="{{ $sup->id }}">{{ $sup->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <div class="flex items-center gap-2">
            <flux:switch wire:model.live="lowStockOnly" id="lowStockOnly" />
            <flux:label for="lowStockOnly">Low stock only</flux:label>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
            <flux:text class="text-sm text-zinc-500">Total SKUs</flux:text>
            <p class="mt-1 text-2xl font-bold">{{ $this->totals['total_skus'] }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
            <flux:text class="text-sm text-zinc-500">Stock Cost Value</flux:text>
            <p class="mt-1 text-2xl font-bold">{{ number_format($this->totals['total_stock_value'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
            <flux:text class="text-sm text-zinc-500">Retail Value</flux:text>
            <p class="mt-1 text-2xl font-bold">{{ number_format($this->totals['total_retail_value'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
            <flux:text class="text-sm text-zinc-500">Low Stock SKUs</flux:text>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $this->totals['low_stock_count'] }}</p>
        </div>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Product</flux:table.column>
            <flux:table.column>SKU</flux:table.column>
            <flux:table.column>Category</flux:table.column>
            <flux:table.column>Supplier</flux:table.column>
            <flux:table.column>Stock</flux:table.column>
            <flux:table.column>Min</flux:table.column>
            <flux:table.column>Cost</flux:table.column>
            <flux:table.column>Price</flux:table.column>
            <flux:table.column>Stock Value</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->products as $product)
                <flux:table.row wire:key="{{ $product->id }}">
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            {{ $product->name }}
                            @if ($product->isLowStock())
                                <flux:badge color="amber" size="sm">Low</flux:badge>
                            @endif
                        </div>
                    </flux:table.cell>
                    <flux:table.cell class="font-mono text-sm">{{ $product->sku }}</flux:table.cell>
                    <flux:table.cell>{{ $product->category->name }}</flux:table.cell>
                    <flux:table.cell>{{ $product->supplier?->name ?? '—' }}</flux:table.cell>
                    <flux:table.cell class="{{ $product->isLowStock() ? 'text-amber-600 font-semibold' : '' }}">
                        {{ $product->stock_quantity }} {{ $product->unit }}
                    </flux:table.cell>
                    <flux:table.cell class="text-zinc-500">{{ $product->minimum_stock }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($product->cost_price, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($product->selling_price, 2) }}</flux:table.cell>
                    <flux:table.cell class="font-semibold">{{ number_format($product->stock_quantity * $product->cost_price, 2) }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="9" class="py-12 text-center text-zinc-400">No products found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
