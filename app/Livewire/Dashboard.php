<?php

namespace App\Livewire;

use App\Enums\SaleStatus;
use App\Models\Product;
use App\Models\Sale;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Dashboard extends Component
{
    #[Computed]
    public function todaySalesCount(): int
    {
        return Sale::query()->completed()->today()->count();
    }

    #[Computed]
    public function todayRevenue(): float
    {
        return (float) Sale::query()->completed()->today()->sum('total_amount');
    }

    #[Computed]
    public function monthlyRevenue(): float
    {
        return (float) Sale::query()
            ->completed()
            ->whereMonth('sold_at', now()->month)
            ->whereYear('sold_at', now()->year)
            ->sum('total_amount');
    }

    #[Computed]
    public function lowStockCount(): int
    {
        return Product::query()
            ->where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->count();
    }

    #[Computed]
    public function recentSales(): \Illuminate\Database\Eloquent\Collection
    {
        return Sale::query()
            ->with('user')
            ->orderByDesc('sold_at')
            ->limit(5)
            ->get();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.dashboard')
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
