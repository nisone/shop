<div>
    <flux:heading size="xl" class="mb-6">Stock Adjustment</flux:heading>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" class="mb-4">{{ session('status') }}</flux:callout>
    @endif

    <div class="max-w-lg space-y-5">
        <flux:field>
            <flux:label>Search Product</flux:label>
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Type to search by name or SKU..." icon="magnifying-glass" />
        </flux:field>

        @if ($this->products->isNotEmpty())
            <flux:field>
                <flux:label>Select Product <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
                <flux:select wire:model="productId" placeholder="Select a product">
                    @foreach ($this->products as $product)
                        <flux:select.option value="{{ $product->id }}">
                            {{ $product->name }} ({{ $product->sku }}) — Stock: {{ $product->stock_quantity }} {{ $product->unit }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="productId" />
            </flux:field>
        @endif

        <flux:field>
            <flux:label>Quantity Change <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
            <flux:input type="number" wire:model="quantityChange" placeholder="Use positive to add, negative to deduct (e.g. -5)" />
            <flux:description>Enter a positive number to add stock, or negative to deduct (e.g., -10).</flux:description>
            <flux:error name="quantityChange" />
        </flux:field>

        <flux:field>
            <flux:label>Notes</flux:label>
            <flux:textarea wire:model="notes" placeholder="Reason for adjustment (optional)" rows="2" />
            <flux:error name="notes" />
        </flux:field>

        <flux:button variant="primary" wire:click="submit" wire:loading.attr="disabled">
            <span wire:loading.remove>Apply Adjustment</span>
            <span wire:loading>Applying...</span>
        </flux:button>
    </div>
</div>
