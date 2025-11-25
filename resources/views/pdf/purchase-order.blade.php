<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Purchase Order {{ $record->reference_number }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .company-info {
            float: left;
        }

        .doc-info {
            float: right;
            text-align: right;
        }

        .clear {
            clear: both;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .totals {
            margin-top: 20px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="company-info">
            <h1>{{ $record->company->name }}</h1>
            <p>Purchase Order</p>
        </div>
        <div class="doc-info">
            <p><strong>PO #:</strong> {{ $record->reference_number }}</p>
            <p><strong>Date:</strong> {{ $record->order_date->format('d M, Y') }}</p>
            <p><strong>Status:</strong> {{ strtoupper($record->status->value) }}</p>
        </div>
        <div class="clear"></div>
    </div>

    <div class="supplier-info">
        <h3>To Supplier:</h3>
        <p><strong>{{ $record->supplier->name }}</strong><br>
            {{ $record->supplier->contact_person }}<br>
            {{ $record->supplier->email }}<br>
            {{ $record->supplier->phone }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th style="text-align: center">Qty</th>
                <th style="text-align: right">Unit Cost</th>
                <th style="text-align: right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($record->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->sku }}</td>
                    <td style="text-align: center">{{ $item->quantity }}</td>
                    <td style="text-align: right">
                        {{ $record->company->currency_symbol }}{{ number_format($item->unit_cost, 2) }}</td>
                    <td style="text-align: right">
                        {{ $record->company->currency_symbol }}{{ number_format($item->total_cost, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <h3>Total: {{ $record->company->currency_symbol }}{{ number_format($record->total_amount, 2) }}</h3>
    </div>

    @if ($record->note)
        <div style="margin-top: 40px; border-top: 1px solid #eee; padding-top: 10px;">
            <strong>Notes:</strong> <br>
            {{ $record->note }}
        </div>
    @endif
</body>

</html>
