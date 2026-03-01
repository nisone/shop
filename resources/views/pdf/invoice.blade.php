<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 13px; color: #1a1a1a; background: #fff; }
    .page { padding: 32px; }
    .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; border-bottom: 2px solid #2563eb; padding-bottom: 20px; }
    .shop-name { font-size: 24px; font-weight: 700; color: #2563eb; }
    .shop-sub { font-size: 11px; color: #6b7280; margin-top: 2px; }
    .invoice-meta { text-align: right; }
    .invoice-title { font-size: 20px; font-weight: 700; text-transform: uppercase; color: #374151; }
    .meta-grid { display: flex; justify-content: space-between; margin-bottom: 28px; gap: 20px; }
    .meta-box { flex: 1; }
    .meta-label { font-size: 10px; text-transform: uppercase; color: #9ca3af; font-weight: 600; margin-bottom: 4px; }
    .meta-value { font-size: 13px; color: #111827; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    thead tr { background-color: #f3f4f6; }
    th { padding: 10px 12px; text-align: left; font-size: 11px; text-transform: uppercase; color: #6b7280; font-weight: 600; border-bottom: 1px solid #e5e7eb; }
    th.right, td.right { text-align: right; }
    td { padding: 10px 12px; border-bottom: 1px solid #f3f4f6; color: #374151; }
    tbody tr:last-child td { border-bottom: none; }
    .totals { display: flex; justify-content: flex-end; margin-bottom: 24px; }
    .totals-box { width: 260px; }
    .totals-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 13px; }
    .totals-row.grand-total { border-top: 2px solid #111827; margin-top: 6px; padding-top: 8px; font-weight: 700; font-size: 15px; }
    .footer { border-top: 1px solid #e5e7eb; padding-top: 16px; text-align: center; font-size: 11px; color: #9ca3af; }
</style>
</head>
<body>
<div class="page">
    <div class="header">
        <div>
            <div class="shop-name">{{ config('app.name') }}</div>
            <div class="shop-sub">Point of Sale &amp; Inventory System</div>
        </div>
        <div class="invoice-meta">
            <div class="invoice-title">Invoice</div>
            <div style="font-size:13px;color:#6b7280;margin-top:4px"># {{ $sale->invoice_number }}</div>
            <div style="font-size:13px;color:#6b7280">{{ $sale->sold_at->format('d M Y, H:i') }}</div>
        </div>
    </div>

    <div class="meta-grid">
        @if($sale->customer_name || $sale->customer_email)
        <div class="meta-box">
            <div class="meta-label">Bill To</div>
            @if($sale->customer_name)<div class="meta-value" style="font-weight:600">{{ $sale->customer_name }}</div>@endif
            @if($sale->customer_email)<div class="meta-value">{{ $sale->customer_email }}</div>@endif
        </div>
        @endif
        <div class="meta-box">
            <div class="meta-label">Cashier</div>
            <div class="meta-value">{{ $sale->user?->name ?? '—' }}</div>
        </div>
        <div class="meta-box">
            <div class="meta-label">Payment Method</div>
            <div class="meta-value">{{ $sale->payment_method->label() }}</div>
        </div>
        <div class="meta-box">
            <div class="meta-label">Status</div>
            <div class="meta-value">{{ $sale->status->label() }} / {{ $sale->payment_status->label() }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:40%">Product</th>
                <th class="right">Qty</th>
                <th class="right">Unit Price</th>
                <th class="right">Discount</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="right">{{ $item->quantity }}</td>
                <td class="right">{{ number_format($item->unit_price, 2) }}</td>
                <td class="right">{{ $item->discount_amount > 0 ? number_format($item->discount_amount, 2) : '—' }}</td>
                <td class="right">{{ number_format($item->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-box">
            @if($sale->discount_amount > 0)
            <div class="totals-row">
                <span>Subtotal</span>
                <span>{{ number_format($sale->total_amount + $sale->discount_amount, 2) }}</span>
            </div>
            <div class="totals-row" style="color:#16a34a">
                <span>Discount</span>
                <span>-{{ number_format($sale->discount_amount, 2) }}</span>
            </div>
            @endif
            <div class="totals-row grand-total">
                <span>Total</span>
                <span>{{ number_format($sale->total_amount, 2) }}</span>
            </div>
            @if($sale->amount_tendered)
            <div class="totals-row" style="color:#6b7280">
                <span>Tendered</span>
                <span>{{ number_format($sale->amount_tendered, 2) }}</span>
            </div>
            <div class="totals-row" style="color:#16a34a;font-weight:600">
                <span>Change</span>
                <span>{{ number_format($sale->amount_tendered - $sale->total_amount, 2) }}</span>
            </div>
            @endif
        </div>
    </div>

    @if($sale->notes)
    <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:6px;padding:12px 16px;margin-bottom:20px">
        <div style="font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;margin-bottom:4px">Notes</div>
        <div>{{ $sale->notes }}</div>
    </div>
    @endif

    <div class="footer">Thank you for your business! &bull; {{ config('app.name') }} &bull; {{ now()->format('Y') }}</div>
</div>
</body>
</html>
