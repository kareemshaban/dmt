<!DOCTYPE html>
@php
    $isRTL = app()->getLocale() === 'ar';
@endphp

<html lang="{{ app()->getLocale() }}" dir="{{ $isRTL ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('main.process_view') }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #000;
            background: #fff;
            margin: 20px;
              direction: {{ $isRTL ? 'rtl' : 'ltr' }};
            text-align: {{ $isRTL ? 'right' : 'left' }};
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .section-title {
            margin-top: 30px;
            font-size: 18px;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
        }

        .info-table,
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .info-table td {
            padding: 6px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        .note-box {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #888;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<h2>{{ __('main.process_view') }}</h2>

<table class="info-table">
    <tr>
        <td><strong>{{ __('main.docNumber') }}:</strong> {{ $doc->doc_number }}</td>
        <td><strong>{{ __('main.date') }}:</strong> {{ \Carbon\Carbon::parse($doc -> date) -> format('Y-m-d') }}</td>
    </tr>
    <tr>
        <td><strong>{{ __('main.stock_out_number') }}:</strong> {{ $doc->stock_out }}</td>
        <td><strong>{{ __('main.store') }}:</strong> {{ $doc->store_name }}</td>
    </tr>
</table>

<div class="note-box">
    <strong>{{ __('main.notes') }}:</strong><br>
    {{ $doc->notes }}
</div>

<div class="section-title">{{ __('main.consumed_materials') }}</div>
<table class="data-table">
    <thead>
        <tr>
            <th>{{ __('main.material') }}</th>
            <th>{{ __('main.quantity') }}</th>
            <th>{{ __('main.price') }}</th>
            <th>{{ __('main.total') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($docMaterials as $mat)
            <tr>
                <td>{{ $mat->material_name }} <small>({{ $mat->material_code }})</small></td>
                <td>{{ $mat->quantity }}</td>
                <td>{{ $mat->price }}</td>
                <td>{{ $mat->total }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="section-title">{{ __('main.produced_items') }}</div>
<table class="data-table">
    <thead>
        <tr>
            <th>{{ __('main.item') }}</th>
            <th>{{ __('main.product_qnt') }}</th>
            <th>{{ __('main.notes') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($docItems as $item)
            <tr>
                <td>{{ $item->item_name }} <small>({{ $item->item_code }})</small></td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->notes }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="section-title">{{ __('main.totals') }}</div>
<table class="info-table">
    <tr>
        <td><strong>{{ __('main.total_materials_amount') }}:</strong> {{ $doc->total_materials_amount }}</td>
        <td><strong>{{ __('main.other_cost_amount') }}:</strong> {{ $doc->other_cost_amount }}</td>
        <td><strong>{{ __('main.total_items_amount') }}:</strong> {{ $doc->total_items_amount }}</td>
    </tr>
</table>

<div class="no-print" style="margin-top: 20px; text-align: center;">
    <button onclick="window.print()">{{ __('main.print') }}</button>
</div>

</body>
</html>
