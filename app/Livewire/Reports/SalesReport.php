<?php

namespace App\Livewire\Reports;

use App\Enums\PaymentMethod;
use App\Enums\SaleStatus;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class SalesReport extends Component
{
    public string $dateFrom = '';

    public string $dateTo = '';

    public string $paymentMethod = '';

    public string $groupBy = 'day';

    public function mount(): void
    {
        $this->authorize('view', 'report');
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    #[Computed]
    public function summary(): array
    {
        $query = Sale::query()
            ->completed()
            ->when($this->dateFrom, fn ($q) => $q->whereDate('sold_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('sold_at', '<=', $this->dateTo))
            ->when($this->paymentMethod, fn ($q) => $q->where('payment_method', $this->paymentMethod));

        return [
            'total_revenue' => $query->sum('total_amount'),
            'transaction_count' => $query->count(),
            'average_sale' => $query->avg('total_amount') ?? 0,
        ];
    }

    #[Computed]
    public function breakdown(): \Illuminate\Support\Collection
    {
        $dateFormat = match ($this->groupBy) {
            'month' => '%Y-%m',
            'week' => '%Y-%W',
            default => '%Y-%m-%d',
        };

        return Sale::query()
            ->completed()
            ->when($this->dateFrom, fn ($q) => $q->whereDate('sold_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('sold_at', '<=', $this->dateTo))
            ->when($this->paymentMethod, fn ($q) => $q->where('payment_method', $this->paymentMethod))
            ->select(
                DB::raw("strftime('{$dateFormat}', sold_at) as period"),
                DB::raw('COUNT(*) as transactions'),
                DB::raw('SUM(total_amount) as revenue'),
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }

    public function paymentMethods(): array
    {
        return PaymentMethod::cases();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.reports.sales-report')
            ->layout('layouts.app', ['title' => 'Sales Report']);
    }
}
