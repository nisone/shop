<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Sales History</flux:heading>
        @can('sales.create')
            <flux:button href="{{ route('sales.pos') }}" wire:navigate icon="plus">New Sale</flux:button>
        @endcan
    </div>

    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Invoice # or customer…" icon="magnifying-glass" class="lg:col-span-2" />

        <flux:select wire:model.live="status" placeholder="All statuses">
            <flux:select.option value="">All Statuses</flux:select.option>
            @foreach (\App\Enums\SaleStatus::cases() as $s)
                <flux:select.option value="{{ $s->value }}">{{ $s->label() }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="paymentMethod" placeholder="All methods">
            <flux:select.option value="">All Methods</flux:select.option>
            @foreach (\App\Enums\PaymentMethod::cases() as $m)
                <flux:select.option value="{{ $m->value }}">{{ $m->label() }}</flux:select.option>
            @endforeach
        </flux:select>

        <div class="flex gap-2">
            <flux:input type="date" wire:model.live="dateFrom" />
            <flux:input type="date" wire:model.live="dateTo" />
        </div>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Invoice #</flux:table.column>
            <flux:table.column>Date</flux:table.column>
            <flux:table.column>Customer</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column>Payment</flux:table.column>
            <flux:table.column>Total</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->sales as $sale)
                <flux:table.row wire:key="{{ $sale->id }}">
                    <flux:table.cell class="font-mono text-sm font-medium">{{ $sale->invoice_number }}</flux:table.cell>
                    <flux:table.cell>{{ $sale->sold_at->format('d M Y H:i') }}</flux:table.cell>
                    <flux:table.cell>{{ $sale->customer_name ?? '—' }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="{{ $sale->status->color() }}" size="sm">{{ $sale->status->label() }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="zinc" size="sm">{{ $sale->payment_method->label() }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="font-semibold">{{ number_format($sale->total_amount, 2) }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button href="{{ route('sales.show', $sale) }}" wire:navigate size="sm" variant="ghost" icon="eye" />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="py-12 text-center text-zinc-400">No sales found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $this->sales->links() }}
    </div>
</div>
