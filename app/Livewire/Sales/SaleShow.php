<?php

namespace App\Livewire\Sales;

use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Services\InvoiceService;
use Livewire\Component;
use Spatie\LaravelPdf\PdfBuilder;

class SaleShow extends Component
{
    public Sale $sale;

    public function mount(Sale $sale): void
    {
        $this->authorize('view', $sale);
        $this->sale = $sale->load(['items.product', 'user']);
    }

    public function downloadInvoice(InvoiceService $invoiceService): PdfBuilder
    {
        $this->authorize('view', $this->sale);

        return $invoiceService->generateSalePdf($this->sale)
            ->name("invoice-{$this->sale->invoice_number}.pdf")
            ->download();
    }

    public function refundSale(): void
    {
        $this->authorize('refund', $this->sale);
        $this->sale->update(['status' => SaleStatus::Refunded]);
        $this->sale->refresh();
    }

    public function cancelSale(): void
    {
        $this->authorize('cancel', $this->sale);
        $this->sale->update(['status' => SaleStatus::Cancelled]);
        $this->sale->refresh();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.sales.sale-show')
            ->layout('layouts.app', ['title' => "Sale {$this->sale->invoice_number}"]);
    }
}
