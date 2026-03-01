<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Purchase Orders</flux:heading>
        @can('create', App\Models\PurchaseOrder::class)
            <flux:button variant="primary" icon="plus" href="{{ route('purchasing.orders.create') }}" wire:navigate>New Purchase Order</flux:button>
        @endcan
    </div>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" class="mb-4">{{ session('status') }}</flux:callout>
    @endif

    <div class="flex flex-wrap gap-3 mb-4">
        <div class="flex-1 min-w-48">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search by PO# or supplier..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="status" placeholder="All Statuses" class="w-40">
            <flux:select.option value="">All Statuses</flux:select.option>
            @foreach ($this->statuses() as $s)
                <flux:select.option value="{{ $s->value }}">{{ $s->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>PO Number</flux:table.column>
            <flux:table.column>Supplier</flux:table.column>
            <flux:table.column>Items</flux:table.column>
            <flux:table.column>Total</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column>Date</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->purchaseOrders as $po)
                <flux:table.row wire:key="{{ $po->id }}">
                    <flux:table.cell class="font-mono font-medium">{{ $po->invoice_number }}</flux:table.cell>
                    <flux:table.cell>{{ $po->supplier?->name ?? 'N/A' }}</flux:table.cell>
                    <flux:table.cell>{{ $po->items_count }}</flux:table.cell>
                    <flux:table.cell>${{ number_format($po->total_amount, 2) }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge variant="{{ $po->status->color() }}" size="sm">{{ $po->status->label() }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $po->created_at->format('M d, Y') }}</flux:table.cell>
                    <flux:table.cell>
                        @can('update', $po)
                            <flux:button size="sm" variant="ghost" icon="pencil" href="{{ route('purchasing.orders.edit', $po) }}" wire:navigate />
                        @endcan
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="text-center text-zinc-500 py-8">No purchase orders found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->purchaseOrders->links() }}</div>
</div>
