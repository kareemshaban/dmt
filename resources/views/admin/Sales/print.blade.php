<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $doc->bill_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        @page { margin: 40px 40px; }

        body {
            font-family: 'Open Sans', sans-serif;
            font-size: 12px;
            color: #000;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .logo img {
            height: 150px;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            margin: 0;
            font-size: 35px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .invoice-info {
            margin-top: 5px;
            text-align: right;
            font-size: 16px;
            line-height: 1.6;
        }

        .bill-to {
            margin-bottom: 15px;
        }

        .bill-to strong {
            display: inline-block;
            min-width: 50px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        thead th {
            background-color: #333;
            color: #fff;
            text-align: left;
            padding: 8px;
        }

        tbody td {
            border-bottom: 1px solid #ddd;
            padding: 8px;
        }

        tfoot td {
            border-top: 2px solid #000;
            padding: 8px;
        }

        .totals {
            width: 300px;
            margin-left: auto;
            margin-top: 15px;
            font-size: 12px;
        }

        .totals td {
            padding: 4px;
        }

        .totals td:first-child {
            text-align: right;
            font-weight: 600;
        }

        .footer {
            margin-top: 40px;
            font-size: 11px;
            line-height: 1.5;
        }

        .footer strong {
            display: inline-block;
            min-width: 100px;
        }

        .footer .stamp {
            margin-top: 10px;
        }

        .footer img {
            height: 60px;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important; /* For Chrome, Safari */
                print-color-adjust: exact !important; /* For Firefox */
            }

            thead th {
                background-color: #333 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact !important;
            }
        }

        .print-btn {
            background-color: #007bff; /* Primary blue */
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        }

        .print-btn:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .print-btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

    </style>
</head>
<body >
<!-- Header -->
<div class="header">
    <div class="logo">
        <img src="{{ asset('assets/img/dmt_logo.png') }}" alt="Logo">
    </div>

    <div class="invoice-title">
        <h1 >INVOICE</h1>
        <div class="invoice-info">
            <div><strong>#</strong> {{ $doc->bill_number }}</div>
            <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($doc->date)->format('M d, Y') }}</div>
            <div><strong>PO Number:</strong> {{ $doc->po_number ?? '-' }}</div>
            <div><strong>Balance Due:</strong> EGP {{ number_format($doc->net, 2) }}</div>
        </div>
    </div>
</div>

<!-- Bill To -->
<div class="bill-to">
    <strong style="font-size: 16px"> DMT STORES</strong><br>
    <strong style="font-size: 16px">Bill To:</strong> {{ $doc->client_name ?? '-' }}<br>
    <strong style="font-size: 16px">Phone Number:</strong> {{ $client->phone ?? '-' }}
</div>

<!-- Items Table -->
<table>
    <thead>
    <tr>
        <th style="width: 30%;">Item</th>
        <th style="width: 15%;">Serial Number</th>
        <th style="width: 15%;">Warranty</th>
        <th style="width: 10%;">Quantity</th>
        <th style="width: 15%;">Rate</th>
        <th style="width: 15%;">Amount</th>
    </tr>
    </thead>
    <tbody>
    @foreach($details as $item)
        <tr>
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->serial_number }}</td>
            <td>
                @if($details[0]->warranty == 0)
                    1 Month
                @elseif($details[0]->warranty == 1)
                    3 Months
                @elseif($details[0]->warranty == 2)
                    6 Months
                @elseif($details[0]->warranty == 3)
                    1 Years
                @elseif($details[0]->warranty == 4)
                    2 Years
                @elseif($details[0]->warranty == 5)
                    3 Years
                @endif
            </td>
            <td>{{ $item->quantity }}</td>
            <td>EGP {{ number_format($item->price, 2) }}</td>
            <td>EGP {{ number_format($item->total, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<!-- Totals -->
<table class="totals">
    <tr>
        <td>Total:</td>
        <td>EGP {{ number_format($doc->total, 2) }}</td>
    </tr>
    <tr>
        <td>Discount:</td>
        <td>EGP {{ number_format($doc->discount, 2) }}</td>
    </tr>
    <tr>
        <td>Shipping:</td>
        <td>EGP {{ number_format($doc->shipping, 2) }}</td>
    </tr>
    <tr>
        <td><strong>Balance Due:</strong></td>
        <td><strong>EGP {{ number_format($doc->net, 2) }}</strong></td>
    </tr>
</table>

<!-- Footer -->


<!-- Optional: a visible Print button for browsers -->
<div class="no-print" style="text-align:center; margin-top:30px;">
    <button onclick="window.print()" class="print-btn">
        🖨️ Print Invoice
    </button>
</div>
</body>
</html>
