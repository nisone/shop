<?php

namespace App\Livewire\Inventory;

use App\Models\Supplier;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class SupplierIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $contactName = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public bool $isActive = true;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->authorize('create', Supplier::class);
        $this->reset(['editingId', 'name', 'contactName', 'email', 'phone', 'address']);
        $this->isActive = true;
        $this->showModal = true;
    }

    public function openEdit(Supplier $supplier): void
    {
        $this->authorize('update', $supplier);
        $this->editingId = $supplier->id;
        $this->name = $supplier->name;
        $this->contactName = $supplier->contact_name ?? '';
        $this->email = $supplier->email ?? '';
        $this->phone = $supplier->phone ?? '';
        $this->address = $supplier->address ?? '';
        $this->isActive = $supplier->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'contactName' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ]);

        $data = [
            'name' => $this->name,
            'contact_name' => $this->contactName ?: null,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'address' => $this->address ?: null,
            'is_active' => $this->isActive,
        ];

        if ($this->editingId) {
            $supplier = Supplier::findOrFail($this->editingId);
            $this->authorize('update', $supplier);
            $supplier->update($data);
        } else {
            $this->authorize('create', Supplier::class);
            Supplier::create($data);
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'contactName', 'email', 'phone', 'address']);
        $this->isActive = true;
    }

    public function toggleActive(Supplier $supplier): void
    {
        $this->authorize('update', $supplier);
        $supplier->update(['is_active' => ! $supplier->is_active]);
    }

    public function delete(Supplier $supplier): void
    {
        $this->authorize('delete', $supplier);
        $supplier->delete();
    }

    #[Computed]
    public function suppliers(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Supplier::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%"))
            ->withCount('products')
            ->orderBy('name')
            ->paginate(15);
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.inventory.supplier-index')
            ->layout('layouts.app', ['title' => 'Suppliers']);
    }
}
