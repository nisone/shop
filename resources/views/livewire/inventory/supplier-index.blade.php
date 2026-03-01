<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Suppliers</flux:heading>
        @can('create', App\Models\Supplier::class)
            <flux:button variant="primary" icon="plus" wire:click="openCreate">Add Supplier</flux:button>
        @endcan
    </div>

    <div class="mb-4">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search by name or email..." icon="magnifying-glass" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column>Contact</flux:table.column>
            <flux:table.column>Email</flux:table.column>
            <flux:table.column>Phone</flux:table.column>
            <flux:table.column>Products</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->suppliers as $supplier)
                <flux:table.row wire:key="{{ $supplier->id }}">
                    <flux:table.cell class="font-medium">{{ $supplier->name }}</flux:table.cell>
                    <flux:table.cell>{{ $supplier->contact_name ?? '—' }}</flux:table.cell>
                    <flux:table.cell>{{ $supplier->email ?? '—' }}</flux:table.cell>
                    <flux:table.cell>{{ $supplier->phone ?? '—' }}</flux:table.cell>
                    <flux:table.cell>{{ $supplier->products_count }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge :variant="$supplier->is_active ? 'success' : 'danger'" size="sm">
                            {{ $supplier->is_active ? 'Active' : 'Inactive' }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            @can('update', $supplier)
                                <flux:button size="sm" variant="ghost" icon="pencil" wire:click="openEdit({{ $supplier->id }})" />
                                <flux:button size="sm" variant="ghost" :icon="$supplier->is_active ? 'eye-slash' : 'eye'" wire:click="toggleActive({{ $supplier->id }})" />
                            @endcan
                            @can('delete', $supplier)
                                <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $supplier->id }})" wire:confirm="Delete this supplier?" />
                            @endcan
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="text-center text-zinc-500 py-8">No suppliers found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->suppliers->links() }}</div>

    <flux:modal wire:model="showModal" class="md:w-[32rem]">
        <div class="space-y-4">
            <flux:heading>{{ $editingId ? 'Edit Supplier' : 'Add Supplier' }}</flux:heading>

            <div class="grid grid-cols-2 gap-4">
                <flux:field class="col-span-2">
                    <flux:label>Company Name <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
                    <flux:input wire:model="name" placeholder="Company name" />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label>Contact Person</flux:label>
                    <flux:input wire:model="contactName" placeholder="Full name" />
                    <flux:error name="contactName" />
                </flux:field>

                <flux:field>
                    <flux:label>Phone</flux:label>
                    <flux:input wire:model="phone" placeholder="+1-555-0000" />
                    <flux:error name="phone" />
                </flux:field>

                <flux:field>
                    <flux:label>Email</flux:label>
                    <flux:input type="email" wire:model="email" placeholder="contact@company.com" />
                    <flux:error name="email" />
                </flux:field>

                <flux:field>
                    <flux:switch wire:model="isActive" label="Active" />
                </flux:field>

                <flux:field class="col-span-2">
                    <flux:label>Address</flux:label>
                    <flux:textarea wire:model="address" placeholder="Full address" rows="2" />
                    <flux:error name="address" />
                </flux:field>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" x-on:click="$flux.modal('').close()">Cancel</flux:button>
                <flux:button variant="primary" wire:click="save">Save</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
