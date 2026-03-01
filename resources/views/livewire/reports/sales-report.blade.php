<div>
    <flux:heading size="xl" class="mb-6">Sales Report</flux:heading>

    <div class="mb-6 grid grid-cols-1 gap-3 rounded-lg border border-zinc-200 p-4 sm:grid-cols-2 lg:grid-cols-4 dark:border-zinc-700">
        <flux:field>
            <flux:label>From</flux:label>
            <flux:input type="date" wire:model.live="dateFrom" />
        </flux:field>
        <flux:field>
            <flux:label>To</flux:label>
            <flux:input type="date" wire:model.live="dateTo" />
        </flux:field>
        <flux:field>
            <flux:label>Payment Method</flux:label>
            <flux:select wire:model.live="paymentMethod">
                <flux:select.option value="">All Methods</flux:select.option>
                @foreach ($this->paymentMethods() as $m)
                    <flux:select.option value="{{ $m->value }}">{{ $m->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        </flux:field>
        <flux:field>
            <flux:label>Group By</flux:label>
            <flux:select wire:model.live="groupBy">
                <flux:select.option value="day">Day</flux:select.option>
                <flux:select.option value="week">Week</flux:select.option>
                <flux:select.option value="month">Month</flux:select.option>
            </flux:select>
        </flux:field>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            <flux:text class="text-sm text-zinc-500">Total Revenue</flux:text>
            <p class="mt-1 text-2xl font-bold">{{ number_format($this->summary['total_revenue'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            <flux:text class="text-sm text-zinc-500">Transactions</flux:text>
            <p class="mt-1 text-2xl font-bold">{{ number_format($this->summary['transaction_count']) }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            <flux:text class="text-sm text-zinc-500">Average Sale</flux:text>
            <p class="mt-1 text-2xl font-bold">{{ number_format($this->summary['average_sale'], 2) }}</p>
        </div>
    </div>

    <flux:heading size="lg" class="mb-3">Breakdown</flux:heading>
    <flux:table>
        <flux:table.columns>
            <flux:table.column>Period</flux:table.column>
            <flux:table.column>Transactions</flux:table.column>
            <flux:table.column>Revenue</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->breakdown as $row)
                <flux:table.row wire:key="{{ $row->period }}">
                    <flux:table.cell class="font-mono">{{ $row->period }}</flux:table.cell>
                    <flux:table.cell>{{ number_format($row->transactions) }}</flux:table.cell>
                    <flux:table.cell class="font-semibold">{{ number_format($row->revenue, 2) }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="3" class="py-12 text-center text-zinc-400">No data for selected period.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
