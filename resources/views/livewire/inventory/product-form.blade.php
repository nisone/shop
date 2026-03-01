<div>
    <div class="flex items-center gap-3 mb-6">
        <flux:button variant="ghost" icon="arrow-left" href="{{ route('inventory.products') }}" wire:navigate />
        <flux:heading size="xl">{{ $product ? 'Edit Product' : 'Add Product' }}</flux:heading>
    </div>

    <div class="max-w-2xl space-y-6">
        <div class="grid grid-cols-2 gap-4">
            <flux:field class="col-span-2">
                <flux:label>Product Name <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
                <flux:input wire:model="name" placeholder="Product name" />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>SKU <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
                <flux:input wire:model="sku" placeholder="ELE-0001" class="font-mono" />
                <flux:error name="sku" />
            </flux:field>

            <flux:field>
                <flux:label>Unit</flux:label>
                <flux:select wire:model="unit">
                    <flux:select.option value="pcs">Pieces (pcs)</flux:select.option>
                    <flux:select.option value="kg">Kilogram (kg)</flux:select.option>
                    <flux:select.option value="ltr">Litre (ltr)</flux:select.option>
                    <flux:select.option value="box">Box</flux:select.option>
                    <flux:select.option value="pair">Pair</flux:select.option>
                    <flux:select.option value="m">Meter (m)</flux:select.option>
                </flux:select>
                <flux:error name="unit" />
            </flux:field>

            <flux:field>
                <flux:label>Category <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
                <flux:select wire:model="categoryId" placeholder="Select category">
                    @foreach ($this->categories as $category)
                        <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="categoryId" />
            </flux:field>

            <flux:field>
                <flux:label>Supplier</flux:label>
                <flux:select wire:model="supplierId" placeholder="Select supplier (optional)">
                    <flux:select.option value="">None</flux:select.option>
                    @foreach ($this->suppliers as $supplier)
                        <flux:select.option value="{{ $supplier->id }}">{{ $supplier->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="supplierId" />
            </flux:field>

            <flux:field>
                <flux:label>Cost Price <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
                <flux:input type="number" wire:model="costPrice" step="0.01" min="0" placeholder="0.00" />
                <flux:error name="costPrice" />
            </flux:field>

            <flux:field>
                <flux:label>Selling Price <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
                <flux:input type="number" wire:model="sellingPrice" step="0.01" min="0" placeholder="0.00" />
                <flux:error name="sellingPrice" />
            </flux:field>

            <flux:field>
                <flux:label>Stock Quantity</flux:label>
                <flux:input type="number" wire:model="stockQuantity" min="0" placeholder="0" />
                <flux:error name="stockQuantity" />
            </flux:field>

            <flux:field>
                <flux:label>Minimum Stock (Low-stock threshold)</flux:label>
                <flux:input type="number" wire:model="minimumStock" min="0" placeholder="5" />
                <flux:error name="minimumStock" />
            </flux:field>

            <flux:field class="col-span-2">
                <flux:label>Description</flux:label>
                <flux:textarea wire:model="description" placeholder="Optional product description" rows="3" />
                <flux:error name="description" />
            </flux:field>

            <flux:field>
                <flux:switch wire:model="isActive" label="Active" />
            </flux:field>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <flux:button variant="primary" wire:click="save" wire:loading.attr="disabled">
                <span wire:loading.remove>{{ $product ? 'Update Product' : 'Create Product' }}</span>
                <span wire:loading>Saving...</span>
            </flux:button>
            <flux:button variant="ghost" href="{{ route('inventory.products') }}" wire:navigate>Cancel</flux:button>
        </div>
    </div>
</div>
