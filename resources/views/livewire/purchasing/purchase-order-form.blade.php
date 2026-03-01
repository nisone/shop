<div>
    <div class="flex items-center gap-3 mb-6">
        <flux:button variant="ghost" icon="arrow-left" href="{{ route('purchasing.orders') }}" wire:navigate />
        <flux:heading size="xl">{{ $purchaseOrder ? 'Edit Purchase Order' : 'New Purchase Order' }}</flux:heading>
    </div>

    <div class="max-w-4xl space-y-6">
        <div class="grid grid-cols-2 gap-4">
            <flux:field>
                <flux:label>Supplier</flux:label>
                <flux:select wire:model="supplierId" placeholder="Select supplier">
                    <flux:select.option value="">None</flux:select.option>
                    @foreach ($this->suppliers as $supplier)
                        <flux:select.option value="{{ $supplier->id }}">{{ $supplier->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="supplierId" />
            </flux:field>

            <flux:field>
                <flux:label>Order Date</flux:label>
                <flux:input type="date" wire:model="orderedAt" />
                <flux:error name="orderedAt" />
            </flux:field>

            <flux:field>
                <flux:label>Status</flux:label>
                <flux:select wire:model="status">
                    <flux:select.option value="draft">Draft</flux:select.option>
                    <flux:select.option value="ordered">Ordered</flux:select.option>
                </flux:select>
            </flux:field>

            <flux:field class="col-span-2">
                <flux:label>Notes</flux:label>
                <flux:textarea wire:model="notes" rows="2" placeholder="Optional notes" />
            </flux:field>
        </div>

        {{-- Line Items --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <flux:heading size="lg">Items</flux:heading>
                <flux:button size="sm" icon="plus" wire:click="addItem">Add Item</flux:button>
            </div>

            <div class="space-y-3">
                @foreach ($items as $index => $item)
                    <div class="grid grid-cols-12 gap-3 items-end" wire:key="{{ $index }}">
                        <div class="col-span-5">
                            <flux:field>
                                @if ($index === 0)<flux:label>Product</flux:label>@endif
                                <flux:select wire:model.live="items.{{ $index }}.product_id" placeholder="Select product">
                                    @foreach ($this->products as $product)
                                        <flux:select.option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</flux:select.option>
                                    @endforeach
                                </flux:select>
                                <flux:error name="items.{{ $index }}.product_id" />
                            </flux:field>
                        </div>
                        <div class="col-span-2">
                            <flux:field>
                                @if ($index === 0)<flux:label>Qty</flux:label>@endif
                                <flux:input type="number" wire:model.live="items.{{ $index }}.quantity" min="1" />
                                <flux:error name="items.{{ $index }}.quantity" />
                            </flux:field>
                        </div>
                        <div class="col-span-2">
                            <flux:field>
                                @if ($index === 0)<flux:label>Unit Cost</flux:label>@endif
                                <flux:input type="number" step="0.01" wire:model.live="items.{{ $index }}.unit_cost" min="0" />
                                <flux:error name="items.{{ $index }}.unit_cost" />
                            </flux:field>
                        </div>
                        <div class="col-span-2">
                            <flux:field>
                                @if ($index === 0)<flux:label>Total</flux:label>@endif
                                <flux:input value="${{ number_format($item['total_cost'] ?? 0, 2) }}" readonly class="bg-zinc-50 dark:bg-zinc-800" />
                            </flux:field>
                        </div>
                        <div class="col-span-1 flex justify-end">
                            <flux:button variant="danger" icon="trash" size="sm" wire:click="removeItem({{ $index }})" />
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                <div class="text-right">
                    <flux:text class="text-sm text-zinc-500">Order Total</flux:text>
                    <flux:heading size="xl">${{ number_format($this->totalAmount, 2) }}</flux:heading>
                </div>
            </div>
        </div>

        {{-- Receive stock button for ordered POs --}}
        @if ($purchaseOrder && $purchaseOrder->status->value === 'ordered')
            @can('receive', $purchaseOrder)
                <flux:callout variant="info" icon="information-circle">
                    This order is ready to receive. Receiving will update stock for all items.
                    <div class="mt-2">
                        <flux:button variant="primary" wire:click="receivePurchaseOrder" wire:confirm="Receive this purchase order and update stock?">
                            Receive Stock
                        </flux:button>
                    </div>
                </flux:callout>
            @endcan
        @endif

        <div class="flex items-center gap-3">
            <flux:button variant="primary" wire:click="save" wire:loading.attr="disabled">
                <span wire:loading.remove>{{ $purchaseOrder ? 'Update Order' : 'Create Order' }}</span>
                <span wire:loading>Saving...</span>
            </flux:button>
            <flux:button variant="ghost" href="{{ route('purchasing.orders') }}" wire:navigate>Cancel</flux:button>
        </div>
    </div>
</div>
