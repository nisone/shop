<?php

namespace App\Services;

use App\Models\PurchaseOrder;
use App\Models\Sale;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\PdfBuilder;

class InvoiceService
{
    /**
     * Generate a unique sequential invoice number.
     * Format: {PREFIX}-YYYYMMDD-XXXX (e.g. INV-20260301-0001)
     */
    public function generateInvoiceNumber(string $prefix, string $modelClass): string
    {
        $today = now()->format('Ymd');

        $count = $modelClass::query()
            ->whereDate('created_at', today())
            ->lockForUpdate()
            ->count();

        $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return "{$prefix}-{$today}-{$sequence}";
    }

    /**
     * Generate a PDF for a sale invoice.
     */
    public function generateSalePdf(Sale $sale): PdfBuilder
    {
        $sale->loadMissing(['items.product', 'user']);

        return Pdf::view('pdf.invoice', ['sale' => $sale])
            ->format('a4');
    }

    /**
     * Generate a PDF for a purchase order.
     */
    public function generatePurchaseOrderPdf(PurchaseOrder $purchaseOrder): PdfBuilder
    {
        $purchaseOrder->loadMissing(['items.product', 'supplier', 'user']);

        return Pdf::view('pdf.purchase-order', ['purchaseOrder' => $purchaseOrder])
            ->format('a4');
    }
}
