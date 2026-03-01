<div>
    <div class="mb-6 flex items-center gap-4">
        <flux:button href="{{ route('sales.index') }}" wire:navigate variant="ghost" icon="arrow-left" />
        <div class="flex-1">
            <flux:heading size="xl">{{ $sale->invoice_number }}</flux:heading>
            <flux:text class="text-zinc-500">{{ $sale->sold_at->format('d M Y, H:i') }}</flux:text>
        </div>
        <div class="flex items-center gap-2">
            <flux:badge color="{{ $sale->status->color() }}">{{ $sale->status->label() }}</flux:badge>
            <flux:badge color="{{ $sale->payment_status->color() }}">{{ $sale->payment_status->label() }}</flux:badge>
            <flux:button wire:click="downloadInvoice" icon="arrow-down-tray" variant="ghost">Download PDF</flux:button>
            @can('refund', $sale)
                <flux:button wire:click="refundSale" wire:confirm="Mark this sale as refunded?" variant="ghost" icon="arrow-uturn-left">Refund</flux:button>
            @endcan
            @can('cancel', $sale)
                <flux:button wire:click="cancelSale" wire:confirm="Cancel this sale?" variant="danger" icon="x-mark">Cancel</flux:button>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Sale Items --}}
        <div class="lg:col-span-2">
            <flux:heading size="lg" class="mb-3">Items</flux:heading>
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Product</flux:table.column>
                    <flux:table.column>Qty</flux:table.column>
                    <flux:table.column>Unit Price</flux:table.column>
                    <flux:table.column>Discount</flux:table.column>
                    <flux:table.column>Total</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($sale->items as $item)
                        <flux:table.row wire:key="{{ $item->id }}">
                            <flux:table.cell>{{ $item->product->name }}</flux:table.cell>
                            <flux:table.cell>{{ $item->quantity }}</flux:table.cell>
                            <flux:table.cell>{{ number_format($item->unit_price, 2) }}</flux:table.cell>
                            <flux:table.cell>{{ $item->discount_amount > 0 ? number_format($item->discount_amount, 2) : '—' }}</flux:table.cell>
                            <flux:table.cell class="font-semibold">{{ number_format($item->total_price, 2) }}</flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            @if ($sale->notes)
                <div class="mt-4 rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                    <flux:text class="text-sm font-medium text-zinc-600 dark:text-zinc-400">Notes</flux:text>
                    <flux:text class="mt-1">{{ $sale->notes }}</flux:text>
                </div>
            @endif
        </div>

        {{-- Sale Summary --}}
        <div class="space-y-4">
            <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <flux:heading size="lg" class="mb-3">Summary</flux:heading>
                <dl class="space-y-2">
                    @if ($sale->discount_amount > 0)
                        <div class="flex justify-between text-sm">
                            <dt class="text-zinc-500">Subtotal</dt>
                            <dd>{{ number_format($sale->total_amount + $sale->discount_amount, 2) }}</dd>
                        </div>
                        <div class="flex justify-between text-sm text-green-600">
                            <dt>Discount</dt>
                            <dd>-{{ number_format($sale->discount_amount, 2) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between border-t border-zinc-200 pt-2 font-semibold dark:border-zinc-700">
                        <dt>Total</dt>
                        <dd>{{ number_format($sale->total_amount, 2) }}</dd>
                    </div>
                    @if ($sale->amount_tendered)
                        <div class="flex justify-between text-sm">
                            <dt class="text-zinc-500">Tendered</dt>
                            <dd>{{ number_format($sale->amount_tendered, 2) }}</dd>
                        </div>
                        <div class="flex justify-between text-sm font-medium text-green-600">
                            <dt>Change</dt>
                            <dd>{{ number_format($sale->amount_tendered - $sale->total_amount, 2) }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <flux:heading size="sm" class="mb-3">Payment</flux:heading>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-zinc-500">Method</dt>
                        <dd>{{ $sale->payment_method->label() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-zinc-500">Status</dt>
                        <dd><flux:badge color="{{ $sale->payment_status->color() }}" size="sm">{{ $sale->payment_status->label() }}</flux:badge></dd>
                    </div>
                </dl>
            </div>

            @if ($sale->customer_name || $sale->customer_email)
                <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                    <flux:heading size="sm" class="mb-3">Customer</flux:heading>
                    <dl class="space-y-2 text-sm">
                        @if ($sale->customer_name)
                            <div class="flex justify-between">
                                <dt class="text-zinc-500">Name</dt>
                                <dd>{{ $sale->customer_name }}</dd>
                            </div>
                        @endif
                        @if ($sale->customer_email)
                            <div class="flex justify-between">
                                <dt class="text-zinc-500">Email</dt>
                                <dd>{{ $sale->customer_email }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <flux:heading size="sm" class="mb-3">Cashier</flux:heading>
                <flux:text class="text-sm">{{ $sale->user?->name ?? 'Unknown' }}</flux:text>
            </div>
        </div>
    </div>
</div>
