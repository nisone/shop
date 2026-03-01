<?php

namespace App\Livewire\Inventory;

use App\Models\Category;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public bool $isActive = true;

    public function mount(): void
    {
        $this->authorize('categories.viewAny');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->authorize('create', Category::class);
        $this->reset(['editingId', 'name', 'description', 'isActive']);
        $this->isActive = true;
        $this->showModal = true;
    }

    public function openEdit(Category $category): void
    {
        $this->authorize('update', $category);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
        $this->isActive = $category->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,'.($this->editingId ?? 'NULL')],
            'description' => ['nullable', 'string'],
        ]);

        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);
            $this->authorize('update', $category);
            $category->update(['name' => $this->name, 'description' => $this->description ?: null, 'is_active' => $this->isActive]);
        } else {
            $this->authorize('create', Category::class);
            Category::create(['name' => $this->name, 'description' => $this->description ?: null, 'is_active' => $this->isActive]);
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'description']);
        $this->isActive = true;
    }

    public function toggleActive(Category $category): void
    {
        $this->authorize('update', $category);
        $category->update(['is_active' => ! $category->is_active]);
    }

    public function delete(Category $category): void
    {
        $this->authorize('delete', $category);
        $category->delete();
    }

    #[Computed]
    public function categories(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Category::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->withCount('products')
            ->orderBy('name')
            ->paginate(15);
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.inventory.category-index')
            ->layout('layouts.app', ['title' => 'Categories']);
    }
}
