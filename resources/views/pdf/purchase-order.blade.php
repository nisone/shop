<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 13px; color: #1a1a1a; background: #fff; }
    .page { padding: 32px; }
    .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; border-bottom: 2px solid #7c3aed; padding-bottom: 20px; }
    .shop-name { font-size: 24px; font-weight: 700; color: #7c3aed; }
    .shop-sub { font-size: 11px; color: #6b7280; margin-top: 2px; }
    .po-title { font-size: 20px; font-weight: 700; text-transform: uppercase; color: #374151; text-align: right; }
    .meta-grid { display: flex; justify-content: space-between; margin-bottom: 28px; gap: 20px; }
    .meta-box { flex: 1; }
    .meta-label { font-size: 10px; text-transform: uppercase; color: #9ca3af; font-weight: 600; margin-bottom: 4px; }
    .meta-value { font-size: 13px; color: #111827; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    thead tr { background-color: #f5f3ff; }
    th { padding: 10px 12px; text-align: left; font-size: 11px; text-transform: uppercase; color: #6d28d9; font-weight: 600; border-bottom: 1px solid #ede9fe; }
    th.right, td.right { text-align: right; }
    td { padding: 10px 12px; border-bottom: 1px solid #f3f4f6; color: #374151; }
    tbody tr:last-child td { border-bottom: none; }
    .totals { display: flex; justify-content: flex-end; margin-bottom: 24px; }
    .totals-box { width: 260px; }
    .totals-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 13px; }
    .totals-row.grand-total { border-top: 2px solid #111827; margin-top: 6px; padding-top: 8px; font-weight: 700; font-size: 15px; }
    .footer { border-top: 1px solid #e5e7eb; padding-top: 16px; text-align: center; font-size: 11px; color: #9ca3af; }
    .status-badge { display: inline-block; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600; background: #ede9fe; color: #6d28d9; }
</style>
</head>
<body>
<div class="page">
    <div class="header">
        <div>
            <div class="shop-name">{{ config('app.name') }}</div>
            <div class="shop-sub">Point of Sale &amp; Inventory System</div>
        </div>
        <div>
            <div class="po-title">Purchase Order</div>
            <div style="font-size:13px;color:#6b7280;margin-top:4px;text-align:right"># {{ $purchaseOrder->invoice_number }}</div>
        </div>
    </div>

    <div class="meta-grid">
        <div class="meta-box">
            <div class="meta-label">Supplier</div>
            @if($purchaseOrder->supplier)
                <div class="meta-value" style="font-weight:600">{{ $purchaseOrder->supplier->name }}</div>
                @if($purchaseOrder->supplier->contact_name)
                    <div class="meta-value">{{ $purchaseOrder->supplier->contact_name }}</div>
                @endif
                @if($purchaseOrder->supplier->email)
                    <div class="meta-value">{{ $purchaseOrder->supplier->email }}</div>
                @endif
                @if($purchaseOrder->supplier->phone)
                    <div class="meta-value">{{ $purchaseOrder->supplier->phone }}</div>
                @endif
            @else
                <div class="meta-value">—</div>
            @endif
        </div>
        <div class="meta-box">
            <div class="meta-label">Status</div>
            <div class="meta-value"><span class="status-badge">{{ $purchaseOrder->status->label() }}</span></div>
        </div>
        <div class="meta-box">
            <div class="meta-label">Ordered By</div>
            <div class="meta-value">{{ $purchaseOrder->user?->name ?? '—' }}</div>
        </div>
        <div class="meta-box">
            <div class="meta-label">Dates</div>
            @if($purchaseOrder->ordered_at)
                <div class="meta-value">Ordered: {{ $purchaseOrder->ordered_at->format('d M Y') }}</div>
            @endif
            @if($purchaseOrder->received_at)
                <div class="meta-value">Received: {{ $purchaseOrder->received_at->format('d M Y') }}</div>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:40%">Product</th>
                <th>SKU</th>
                <th class="right">Qty</th>
                <th class="right">Unit Cost</th>
                <th class="right">Total Cost</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchaseOrder->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td style="font-family:monospace;font-size:12px">{{ $item->product->sku }}</td>
                <td class="right">{{ $item->quantity }}</td>
                <td class="right">{{ number_format($item->unit_cost, 2) }}</td>
                <td class="right">{{ number_format($item->total_cost, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-box">
            <div class="totals-row grand-total">
                <span>Total Amount</span>
                <span>{{ number_format($purchaseOrder->total_amount, 2) }}</span>
            </div>
        </div>
    </div>

    @if($purchaseOrder->notes)
    <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:6px;padding:12px 16px;margin-bottom:20px">
        <div style="font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;margin-bottom:4px">Notes</div>
        <div>{{ $purchaseOrder->notes }}</div>
    </div>
    @endif

    <div class="footer">{{ config('app.name') }} &bull; Purchase Order &bull; Generated {{ now()->format('d M Y') }}</div>
</div>
</body>
</html>
