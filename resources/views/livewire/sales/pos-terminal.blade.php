<div>
    <flux:heading size="xl" class="mb-6">POS Terminal</flux:heading>

    @if ($completedSaleId)
        <flux:callout variant="success" icon="check-circle" class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <strong>Sale completed!</strong> Invoice recorded.
                </div>
                <div class="flex gap-2">
                    <flux:button size="sm" href="{{ route('sales.show', $completedSaleId) }}" wire:navigate>View Invoice</flux:button>
                    <flux:button size="sm" variant="primary" wire:click="newSale">New Sale</flux:button>
                </div>
            </div>
        </flux:callout>
    @endif

    @error('cart')
        <flux:callout variant="danger" icon="exclamation-circle" class="mb-4">{{ $message }}</flux:callout>
    @enderror

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Product Search + Cart --}}
        <div class="lg:col-span-2 space-y-4">
            <flux:field>
                <flux:label>Search Product</flux:label>
                <flux:input wire:model.live.debounce.200ms="productSearch" placeholder="Type product name or SKU..." icon="magnifying-glass" />
            </flux:field>

            @if ($this->searchResults->isNotEmpty())
                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                    @foreach ($this->searchResults as $product)
                        <button
                            wire:click="addToCart({{ $product->id }})"
                            wire:key="search-{{ $product->id }}"
                            class="w-full flex items-center justify-between px-4 py-2.5 hover:bg-zinc-50 dark:hover:bg-zinc-800 border-b last:border-b-0 border-zinc-100 dark:border-zinc-700 text-left"
                        >
                            <div>
                                <span class="font-medium text-sm">{{ $product->name }}</span>
                                <span class="text-zinc-400 text-xs ml-2">{{ $product->sku }}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-semibold text-sm">${{ number_format($product->selling_price, 2) }}</span>
                                <span class="text-zinc-400 text-xs ml-2">{{ $product->stock_quantity }} in stock</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Cart --}}
            <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                <div class="px-4 py-2 bg-zinc-50 dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700">
                    <flux:text class="font-semibold text-sm">Cart ({{ count($cart) }} items)</flux:text>
                </div>

                @forelse ($cart as $index => $item)
                    <div class="flex items-center gap-3 px-4 py-3 border-b border-zinc-100 dark:border-zinc-700 last:border-b-0" wire:key="cart-{{ $item['product_id'] }}">
                        <div class="flex-1">
                            <p class="font-medium text-sm">{{ $item['name'] }}</p>
                            <p class="text-zinc-400 text-xs">{{ $item['sku'] }} · ${{ number_format($item['unit_price'], 2) }} each</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <flux:button size="sm" variant="ghost" icon="minus" wire:click="updateCartQuantity({{ $index }}, {{ $item['quantity'] - 1 }})" />
                            <span class="w-8 text-center font-semibold text-sm">{{ $item['quantity'] }}</span>
                            <flux:button size="sm" variant="ghost" icon="plus" wire:click="updateCartQuantity({{ $index }}, {{ $item['quantity'] + 1 }})" />
                        </div>
                        <span class="w-20 text-right font-semibold text-sm">${{ number_format($item['line_total'], 2) }}</span>
                        <flux:button size="sm" variant="danger" icon="trash" wire:click="removeFromCart({{ $index }})" />
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-zinc-400 text-sm">
                        Search for products above to add them to the cart.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right: Checkout Panel --}}
        <div class="space-y-4">
            <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-4 space-y-4">
                <flux:heading>Order Summary</flux:heading>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Subtotal</span>
                        <span>${{ number_format($this->subtotal, 2) }}</span>
                    </div>
                    <flux:field>
                        <flux:label>Discount</flux:label>
                        <flux:input type="number" step="0.01" min="0" wire:model.live="discountAmount" placeholder="0.00" />
                    </flux:field>
                    <div class="flex justify-between font-bold text-base border-t border-zinc-200 dark:border-zinc-700 pt-2">
                        <span>Total</span>
                        <span>${{ number_format($this->total, 2) }}</span>
                    </div>
                </div>

                <flux:separator />

                <flux:field>
                    <flux:label>Payment Method</flux:label>
                    <flux:select wire:model="paymentMethod">
                        @foreach ($this->paymentMethods() as $method)
                            <flux:select.option value="{{ $method->value }}">{{ $method->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>
                </flux:field>

                @if ($paymentMethod === 'cash')
                    <flux:field>
                        <flux:label>Amount Tendered</flux:label>
                        <flux:input type="number" step="0.01" min="0" wire:model.live="amountTendered" placeholder="0.00" />
                    </flux:field>

                    @if ((float) $amountTendered > 0)
                        <div class="flex justify-between text-sm font-semibold text-green-600">
                            <span>Change Due</span>
                            <span>${{ number_format($this->changeDue, 2) }}</span>
                        </div>
                    @endif
                @endif

                <flux:separator />

                <flux:field>
                    <flux:label>Customer Name (optional)</flux:label>
                    <flux:input wire:model="customerName" placeholder="Walk-in customer" />
                </flux:field>

                <flux:button
                    variant="primary"
                    class="w-full"
                    wire:click="checkout"
                    wire:loading.attr="disabled"
                    :disabled="empty($cart)"
                >
                    <span wire:loading.remove wire:target="checkout">Complete Sale</span>
                    <span wire:loading wire:target="checkout">Processing...</span>
                </flux:button>
            </div>
        </div>
    </div>
</div>
