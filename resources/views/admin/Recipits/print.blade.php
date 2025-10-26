<!DOCTYPE html>
@php
    $isRTL = app()->getLocale() === 'ar';
@endphp
<html lang="{{ app()->getLocale() }}" dir="{{ $isRTL ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('main.payment') }} #{{ $payment->bill_number }}</title>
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

        .header,
        .footer {
            text-align: center;
        }

        .info {
            margin-top: 30px;
        }

        .info label {
            font-weight: bold;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-direction: {{ $isRTL ? 'row-reverse' : 'row' }};
        }

        .col {
            width: 48%;
        }

        textarea {
            width: 100%;
            min-height: 60px;
            resize: none;
            border: 1px solid #ccc;
            padding: 8px;
            background-color: #f9f9f9;
        }

        .readonly-input {
            display: block;
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
            color: #333;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h2>{{ __('main.payment_details') }}</h2>
    <h4>{{ __('main.docNumber') }}: {{ $payment->bill_number }}</h4>
    <p>{{ __('main.date') }}: {{ \Carbon\Carbon::parse($payment->date)->format('d-m-Y') }}</p>
</div>

<div class="info">

    <div class="row">
        <div class="col">
            <label>{{ __('main.supplier') }}</label>
            <div class="readonly-input">{{ $payment->supplier_name }}</div>
        </div>
        <div class="col">
            <label>{{ __('main.safe') }}</label>
            <div class="readonly-input">{{ $payment->safe_name }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <label>{{ __('main.amount') }}</label>
            <div class="readonly-input">{{ number_format($payment->amount, 2) }}</div>
        </div>
        <div class="col">
            <label>{{ __('main.payment_method') }}</label>
            <div class="readonly-input">
                @if($payment->payment_method == 0)
                    {{ __('main.payment_method0') }}
                @else
                    {{ __('main.payment_method1') }}
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col" style="width: 100%;">
            <label>{{ __('main.notes') }}</label>
            <textarea readonly>{{ $payment->notes }}</textarea>
        </div>
    </div>

</div>

<div class="footer no-print" style="margin-top: 30px;">
    <button onclick="window.print()" style="padding: 10px 20px;">🖨️ {{ __('main.print') }}</button>
</div>

</body>
</html>
