<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UserIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showRoleModal = false;

    public ?int $editingUserId = null;

    /** @var list<string> */
    public array $selectedRoles = [];

    public function mount(): void
    {
        $this->authorize('users.viewAny');
    }

    public function openRoleEditor(User $user): void
    {
        $this->authorize('users.update-roles');
        $this->editingUserId = $user->id;
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
        $this->showRoleModal = true;
    }

    public function updateRoles(): void
    {
        $this->authorize('users.update-roles');

        $user = User::findOrFail($this->editingUserId);
        $oldRoles = $user->roles->pluck('name')->implode(', ');
        $user->syncRoles($this->selectedRoles);
        $newRoles = implode(', ', $this->selectedRoles);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($user)
            ->withProperties(['old_roles' => $oldRoles, 'new_roles' => $newRoles])
            ->log("Roles updated: [{$oldRoles}] → [{$newRoles}]");

        $this->showRoleModal = false;
        $this->reset(['editingUserId', 'selectedRoles']);
    }

    #[Computed]
    public function users(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return User::query()
            ->with('roles')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(20);
    }

    #[Computed]
    public function availableRoles(): \Illuminate\Database\Eloquent\Collection
    {
        return Role::query()->orderBy('name')->get();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.user-index')
            ->layout('layouts.app', ['title' => 'User Management']);
    }
}
