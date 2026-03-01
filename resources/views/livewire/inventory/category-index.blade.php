<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Categories</flux:heading>
        @can('create', App\Models\Category::class)
            <flux:button variant="primary" icon="plus" wire:click="openCreate">Add Category</flux:button>
        @endcan
    </div>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" class="mb-4">{{ session('status') }}</flux:callout>
    @endif

    <div class="mb-4">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search categories..." icon="magnifying-glass" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column>Description</flux:table.column>
            <flux:table.column>Products</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->categories as $category)
                <flux:table.row wire:key="{{ $category->id }}">
                    <flux:table.cell class="font-medium">{{ $category->name }}</flux:table.cell>
                    <flux:table.cell>{{ $category->description ?? '—' }}</flux:table.cell>
                    <flux:table.cell>{{ $category->products_count }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge :variant="$category->is_active ? 'success' : 'danger'" size="sm">
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            @can('update', $category)
                                <flux:button size="sm" variant="ghost" icon="pencil" wire:click="openEdit({{ $category->id }})" />
                                <flux:button size="sm" variant="ghost" :icon="$category->is_active ? 'eye-slash' : 'eye'" wire:click="toggleActive({{ $category->id }})" />
                            @endcan
                            @can('delete', $category)
                                <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $category->id }})" wire:confirm="Delete this category?" />
                            @endcan
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-zinc-500 py-8">No categories found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $this->categories->links() }}
    </div>

    <flux:modal wire:model="showModal" class="md:w-96">
        <div class="space-y-4">
            <flux:heading>{{ $editingId ? 'Edit Category' : 'Add Category' }}</flux:heading>

            <flux:field>
                <flux:label>Name <flux:badge size="sm" variant="info">Required</flux:badge></flux:label>
                <flux:input wire:model="name" placeholder="Category name" />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>Description</flux:label>
                <flux:textarea wire:model="description" placeholder="Optional description" rows="2" />
                <flux:error name="description" />
            </flux:field>

            <flux:field>
                <flux:switch wire:model="isActive" label="Active" />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" x-on:click="$flux.modal('').close()">Cancel</flux:button>
                <flux:button variant="primary" wire:click="save">Save</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
