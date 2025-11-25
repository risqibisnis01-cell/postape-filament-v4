<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice {{ $record->reference_number }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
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
            border-bottom: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f8f8f8;
        }

        .totals {
            margin-top: 20px;
            float: right;
            width: 300px;
        }

        .totals-row {
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 10px;
        }

        .grand-total {
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #333;
            margin-top: 5px;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="company-info">
            <h1>{{ $record->company->name }}</h1>
            <p>Sales Invoice</p>
        </div>
        <div class="doc-info">
            <p><strong>Invoice #:</strong> {{ $record->reference_number }}</p>
            <p><strong>Date:</strong> {{ $record->order_date->format('d M, Y') }}</p>
        </div>
        <div class="clear"></div>
    </div>

    <div class="customer-info">
        <h3>Bill To:</h3>
        <p><strong>{{ $record->customer->name }}</strong><br>
            {{ $record->customer->address }}<br>
            {{ $record->customer->phone }}<br>
            Tax ID: {{ $record->customer->tax_number ?? 'N/A' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th style="text-align: center">Qty</th>
                <th style="text-align: right">Price</th>
                <th style="text-align: right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($record->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td style="text-align: center">{{ $item->quantity }}</td>
                    <td style="text-align: right">
                        {{ $record->company->currency_symbol }} &nbsp;{{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align: right">
                        {{ $record->company->currency_symbol }} &nbsp;{{ number_format($item->total_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-row">
            <span style="float:left">Subtotal:</span>
            <span style="float:right">{{ $record->company->currency_symbol }}
                &nbsp;{{ number_format($record->subtotal, 2) }}</span>
            <div class="clear"></div>
        </div>
        <div class="totals-row">
            <span style="float:left">Tax:</span>
            <span style="float:right">{{ $record->company->currency_symbol }}
                &nbsp;{{ number_format($record->tax_amount, 2) }}</span>
            <div class="clear"></div>
        </div>
        <div class="totals-row">
            <span style="float:left">Discount:</span>
            <span style="float:right">-{{ $record->company->currency_symbol }}
                &nbsp;{{ number_format($record->discount_amount, 2) }}</span>
            <div class="clear"></div>
        </div>
        <div class="totals-row grand-total">
            <span style="float:left">Grand Total:</span>
            <span style="float:right">{{ $record->company->currency_symbol }}
                &nbsp;{{ number_format($record->grand_total, 2) }}</span>
            <div class="clear"></div>
        </div>
    </div>
</body>

</html>
