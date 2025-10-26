<!DOCTYPE html>
@php
    $isRTL = app()->getLocale() === 'ar';
@endphp

<html lang="{{ app()->getLocale() }}" dir="{{ $isRTL ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{__('main.return_purchase')}} #{{ $invoice->bill_number }}</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 40px;
            color: #333;
            direction: {{ $isRTL ? 'rtl' : 'ltr' }};
            text-align: {{ $isRTL ? 'right' : 'left' }};
        }

        h2, h4 {
            margin-bottom: 0;
        }

        .invoice-header,
        .invoice-footer {
            text-align: center;
        }

        .info-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            margin-bottom: 20px;
            flex-direction: {{ $isRTL ? 'row-reverse' : 'row' }};
        }

        .info-box {
            width: 48%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        .totals {
            display: flex;
            margin-top: 20px;
            justify-content: {{ $isRTL ? 'flex-start' : 'flex-end' }};

        }

        .totals table {
            width: 300px;
            border: none;
        }

        .totals td {
            padding: 5px;
            text-align: right;
        }

        .notes {
            margin-top: 20px;
        }

        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }
        }


        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

    </style>
</head>
<body>

<div class="invoice-header">
    <h2>{{ __('main.return_purchase') }}</h2>
    <h4>{{ __('main.docNumber') }}: {{ $invoice->bill_number }}</h4>
    <p>{{ __('main.date') }}: {{ \Carbon\Carbon::parse($invoice->date)->format('d-m-Y') }}</p>
</div>

<div class="info-grid">
    <div class="info-box">
        <strong>{{ __('main.supplier') }}:</strong> {{ $invoice->client_name }}<br>
        <strong>{{ __('main.store') }}:</strong> {{ $invoice->store_name }}
    </div>

    <div class="info-box" style="text-align:right;">
        <strong>{{ __('main.notes') }}:</strong><br>
        <p>{{ $invoice->notes }}</p>
    </div>
</div>

<table>
    <thead>
    <tr>
        <th>{{ __('main.item') }}</th>
        <th>{{ __('main.returned_quantity') }}</th>
        <th>{{ __('main.price') }}</th>
        <th>{{ __('main.total') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($details as $detail)
        <tr>
            <td>{{ $detail->material_name }} ({{ $detail->material_code }})</td>
            <td>{{ $detail->quantity }}</td>
            <td>{{ number_format($detail->price, 2) }}</td>
            <td>{{ number_format($detail->total, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="totals">
    <table>
        <tr>
            <td><strong>{{ __('main.total_returned') }}:</strong></td>
            <td>{{ number_format($invoice->net, 2) }}</td>
        </tr>
    </table>
</div>

<div class="invoice-footer no-print">
    <button onclick="window.print()" style="padding:10px 20px;">🖨️ {{ __('main.print') }}</button>
</div>

</body>
</html>
