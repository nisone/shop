<div>
    <flux:heading size="xl" class="mb-6">User Management</flux:heading>

    <div class="mb-4">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search by name or email…" icon="magnifying-glass" class="max-w-xs" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>User</flux:table.column>
            <flux:table.column>Roles</flux:table.column>
            <flux:table.column>Joined</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->users as $user)
                <flux:table.row wire:key="{{ $user->id }}">
                    <flux:table.cell>
                        <div>
                            <p class="font-medium">{{ $user->name }}</p>
                            <p class="text-sm text-zinc-500">{{ $user->email }}</p>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex flex-wrap gap-1">
                            @forelse ($user->roles as $role)
                                <flux:badge color="blue" size="sm">{{ $role->name }}</flux:badge>
                            @empty
                                <span class="text-sm text-zinc-400">No roles</span>
                            @endforelse
                        </div>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $user->created_at->format('d M Y') }}</flux:table.cell>
                    <flux:table.cell>
                        @can('users.update-roles')
                            <flux:button wire:click="openRoleEditor({{ $user->id }})" size="sm" variant="ghost" icon="pencil">Edit Roles</flux:button>
                        @endcan
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="4" class="py-12 text-center text-zinc-400">No users found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $this->users->links() }}
    </div>

    <flux:modal wire:model="showRoleModal" class="max-w-sm">
        <flux:heading>Edit Roles</flux:heading>
        <flux:text class="mt-1 mb-4 text-zinc-500">Select the roles for this user.</flux:text>

        <div class="space-y-2">
            @foreach ($this->availableRoles as $role)
                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-zinc-200 p-3 hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">
                    <flux:checkbox wire:model="selectedRoles" value="{{ $role->name }}" />
                    <span class="font-medium">{{ $role->name }}</span>
                </label>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <flux:modal.close>
                <flux:button variant="ghost">Cancel</flux:button>
            </flux:modal.close>
            <flux:button wire:click="updateRoles" variant="primary">Save Roles</flux:button>
        </div>
    </flux:modal>
</div>
