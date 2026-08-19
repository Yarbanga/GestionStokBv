<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        .header { text-align: center; margin-bottom: 20px; }
        .company { font-size: 18px; font-weight: bold; }
        .meta { margin-bottom: 16px; }
        .meta table { width: 100%; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th, table.items td { border-bottom: 1px solid #e5e7eb; padding: 6px 4px; text-align: left; }
        table.items th { background: #f3f4f6; }
        .text-right { text-align: right; }
        .totals { width: 260px; margin-left: auto; margin-top: 14px; }
        .totals td { padding: 3px 4px; }
        .totals .grand { font-weight: bold; font-size: 14px; border-top: 1px solid #1f2937; }
        .footer { margin-top: 30px; font-size: 10px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">{{ \App\Models\Setting::get('company_name', config('app.name')) }}</div>
        <div>{{ \App\Models\Setting::get('company_address', '') }}</div>
        <div>{{ \App\Models\Setting::get('company_phone', '') }}</div>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td><strong>Facture N°</strong> {{ $sale->invoice_number }}</td>
                <td class="text-right"><strong>Date</strong> {{ $sale->sale_date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td colspan="2"><strong>Client :</strong> {{ $sale->customer->name ?? 'Client de passage' }}</td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Qté</th>
                <th>Prix</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->unit === 'bag' ? 'sac(s)' : 'kg' }}</td>
                    <td>{{ number_format($item->unit_price, 0, ',', ' ') }} F</td>
                    <td class="text-right">{{ number_format($item->total, 0, ',', ' ') }} F</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Sous-total</td><td class="text-right">{{ number_format($sale->subtotal, 0, ',', ' ') }} F</td></tr>
        @if ($sale->discount > 0)
        <tr><td>Remise</td><td class="text-right">-{{ number_format($sale->discount, 0, ',', ' ') }} F</td></tr>
        @endif
        <tr class="grand"><td>TOTAL</td><td class="text-right">{{ number_format($sale->total, 0, ',', ' ') }} F</td></tr>
        <tr><td>Payé</td><td class="text-right">{{ number_format($sale->amount_paid, 0, ',', ' ') }} F</td></tr>
        <tr><td>Reste à payer</td><td class="text-right">{{ number_format($sale->amount_due, 0, ',', ' ') }} F</td></tr>
    </table>

    <div class="footer">Merci de votre confiance.</div>
</body>
</html>
