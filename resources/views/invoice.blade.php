<!doctype html>
<html><head><meta charset="utf-8"><style>body{font-family:sans-serif}td,th{padding:4px 8px;border-bottom:1px solid #ddd}</style></head>
<body>
<h1>Invoice {{ $invoice->number }}</h1>
<p>{{ $invoice->customer_name }} &middot; {{ $invoice->issued_at->toDateString() }}</p>
<table>
<tr><th>Item</th><th>Qty</th><th>Harga</th></tr>
@foreach ($invoice->items as $item)
<tr><td>{{ $item['description'] }}</td><td>{{ $item['qty'] }}</td><td>{{ number_format($item['price'], 0, ',', '.') }}</td></tr>
@endforeach
</table>
<p><strong>Total: {{ number_format(collect($invoice->items)->sum(fn ($i) => $i['qty'] * $i['price']), 0, ',', '.') }}</strong></p>
</body></html>
