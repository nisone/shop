<?php

namespace App\Livewire\Sales;

use App\Enums\PaymentMethod;
use App\Enums\SaleStatus;
use App\Models\Sale;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class SaleIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public string $paymentMethod = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public function updatedSearch(): void { $this->resetPage(); }

    public function updatedStatus(): void { $this->resetPage(); }

    public function updatedPaymentMethod(): void { $this->resetPage(); }

    public function updatedDateFrom(): void { $this->resetPage(); }

    public function updatedDateTo(): void { $this->resetPage(); }

    #[Computed]
    public function sales(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Sale::query()
            ->with(['user'])
            ->withCount('items')
            ->when($this->search, fn ($q) => $q->where('invoice_number', 'like', "%{$this->search}%")
                ->orWhere('customer_name', 'like', "%{$this->search}%"))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->paymentMethod, fn ($q) => $q->where('payment_method', $this->paymentMethod))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('sold_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('sold_at', '<=', $this->dateTo))
            ->orderByDesc('sold_at')
            ->paginate(20);
    }

    public function statuses(): array
    {
        return SaleStatus::cases();
    }

    public function paymentMethods(): array
    {
        return PaymentMethod::cases();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.sales.sale-index')
            ->layout('layouts.app', ['title' => 'Sales History']);
    }
}
