<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Products</flux:heading>
        @can('create', App\Models\Product::class)
            <flux:button variant="primary" icon="plus" href="{{ route('inventory.products.create') }}" wire:navigate>Add Product</flux:button>
        @endcan
    </div>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" class="mb-4">{{ session('status') }}</flux:callout>
    @endif

    <div class="flex flex-wrap gap-3 mb-4">
        <div class="flex-1 min-w-48">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search by name or SKU..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="categoryId" placeholder="All Categories" class="w-48">
            <flux:select.option value="">All Categories</flux:select.option>
            @foreach ($this->categories as $cat)
                <flux:select.option value="{{ $cat->id }}">{{ $cat->name }}</flux:select.option>
            @endforeach
        </flux:select>
        <div class="flex items-center gap-2">
            <flux:checkbox wire:model.live="lowStockOnly" id="low-stock" />
            <label for="low-stock" class="text-sm text-zinc-700 dark:text-zinc-300 cursor-pointer">Low Stock Only</label>
        </div>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Product</flux:table.column>
            <flux:table.column>SKU</flux:table.column>
            <flux:table.column>Category</flux:table.column>
            <flux:table.column>Cost</flux:table.column>
            <flux:table.column>Price</flux:table.column>
            <flux:table.column>Stock</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->products as $product)
                <flux:table.row wire:key="{{ $product->id }}">
                    <flux:table.cell class="font-medium">{{ $product->name }}</flux:table.cell>
                    <flux:table.cell class="font-mono text-sm">{{ $product->sku }}</flux:table.cell>
                    <flux:table.cell>{{ $product->category?->name ?? '—' }}</flux:table.cell>
                    <flux:table.cell>${{ number_format($product->cost_price, 2) }}</flux:table.cell>
                    <flux:table.cell>${{ number_format($product->selling_price, 2) }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-1">
                            <span class="{{ $product->isLowStock() ? 'text-red-600 font-semibold' : '' }}">
                                {{ $product->stock_quantity }} {{ $product->unit }}
                            </span>
                            @if ($product->isLowStock())
                                <flux:badge variant="danger" size="sm">Low</flux:badge>
                            @endif
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge :variant="$product->is_active ? 'success' : 'zinc'" size="sm">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            @can('update', $product)
                                <flux:button size="sm" variant="ghost" icon="pencil" href="{{ route('inventory.products.edit', $product) }}" wire:navigate />
                                <flux:button size="sm" variant="ghost" :icon="$product->is_active ? 'eye-slash' : 'eye'" wire:click="toggleActive({{ $product->id }})" />
                            @endcan
                            @can('delete', $product)
                                <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $product->id }})" wire:confirm="Delete this product?" />
                            @endcan
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="8" class="text-center text-zinc-500 py-8">No products found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->products->links() }}</div>
</div>
