<?php

namespace App\Livewire\Purchasing;

use App\Enums\PurchaseOrderStatus;
use App\Models\PurchaseOrder;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseOrderIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public function mount(): void
    {
        $this->authorize('purchase-orders.viewAny');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function purchaseOrders(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return PurchaseOrder::query()
            ->with(['supplier', 'user'])
            ->withCount('items')
            ->when($this->search, fn ($q) => $q->where('invoice_number', 'like', "%{$this->search}%")
                ->orWhereHas('supplier', fn ($s) => $s->where('name', 'like', "%{$this->search}%")))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderByDesc('created_at')
            ->paginate(15);
    }

    public function statuses(): array
    {
        return PurchaseOrderStatus::cases();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.purchasing.purchase-order-index')
            ->layout('layouts.app', ['title' => 'Purchase Orders']);
    }
}
