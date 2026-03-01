<div>
    <flux:heading size="xl" class="mb-6">Dashboard</flux:heading>

    <div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 text-blue-600 dark:bg-blue-900/30">
                    <flux:icon name="shopping-cart" class="h-5 w-5" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500">Today's Sales</flux:text>
                    <p class="text-2xl font-bold">{{ $this->todaySalesCount }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 text-green-600 dark:bg-green-900/30">
                    <flux:icon name="currency-dollar" class="h-5 w-5" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500">Today's Revenue</flux:text>
                    <p class="text-2xl font-bold">{{ number_format($this->todayRevenue, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 text-purple-600 dark:bg-purple-900/30">
                    <flux:icon name="chart-bar" class="h-5 w-5" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500">Monthly Revenue</flux:text>
                    <p class="text-2xl font-bold">{{ number_format($this->monthlyRevenue, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-amber-600 dark:bg-amber-900/30">
                    <flux:icon name="exclamation-triangle" class="h-5 w-5" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500">Low Stock Items</flux:text>
                    <p class="text-2xl font-bold {{ $this->lowStockCount > 0 ? 'text-amber-600' : '' }}">{{ $this->lowStockCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <flux:heading size="lg" class="mb-3">Recent Sales</flux:heading>
    <flux:table>
        <flux:table.columns>
            <flux:table.column>Invoice #</flux:table.column>
            <flux:table.column>Date</flux:table.column>
            <flux:table.column>Cashier</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column>Total</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->recentSales as $sale)
                <flux:table.row wire:key="{{ $sale->id }}">
                    <flux:table.cell>
                        <a href="{{ route('sales.show', $sale) }}" wire:navigate class="font-mono text-sm font-medium hover:underline">{{ $sale->invoice_number }}</a>
                    </flux:table.cell>
                    <flux:table.cell>{{ $sale->sold_at->format('d M Y H:i') }}</flux:table.cell>
                    <flux:table.cell>{{ $sale->user?->name ?? '—' }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="{{ $sale->status->color() }}" size="sm">{{ $sale->status->label() }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="font-semibold">{{ number_format($sale->total_amount, 2) }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="py-8 text-center text-zinc-400">No sales yet.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    @if ($this->lowStockCount > 0)
        <div class="mt-6">
            <flux:callout color="warning" icon="exclamation-triangle">
                <flux:callout.heading>Low Stock Alert</flux:callout.heading>
                <flux:callout.text>
                    {{ $this->lowStockCount }} product(s) are at or below minimum stock level.
                    <a href="{{ route('reports.inventory') }}" wire:navigate class="underline">View inventory report</a>
                </flux:callout.text>
            </flux:callout>
        </div>
    @endif
</div>
