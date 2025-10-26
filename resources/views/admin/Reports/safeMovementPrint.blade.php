<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('main.safe_movement_report') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 20px;
            color: #000;
                direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }};
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }

        h1, h4 {
            margin-bottom: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px 10px;
            text-align: center;
        }

        .text-success {
            color: green;
        }

        .text-danger {
            color: red;
        }

        .text-muted {
            color: #777;
        }

        .bold {
            font-weight: bold;
        }

        .header {
            margin-bottom: 10px;
        }

        .badge {
            display: inline-block;
            background-color: #cce5ff;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .print-button {
    background-color: #007bff;
    border: none;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.print-button:hover {
    background-color: #0056b3;
}

.print-button:active {
    background-color: #004494;
}

.print-button .icon {
    font-size: 18px;
    display: inline-block;
}

  @media print {
        .no-print {
            display: none;
        }
    }

    </style>
</head>
<body >

    <div class="header" style="text-align: center">
        <h1>{{ __('main.safe_movement_report') }}</h1>
        <h4>{{ __('main.safe') }}: {{ $safe->name ?? __('main.unknown_client') }}</h4>
        @if($fromDate && $toDate)
            <p><span class="badge">{{ __('main.period') }}: {{ \Carbon\Carbon::parse($fromDate)->format('Y-m-d') }} - {{ \Carbon\Carbon::parse($toDate)->format('Y-m-d') }}</span></p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>{{ __('main.balance_type') }}</th>
                <th>{{ __('main.sCredit') }}</th>
                <th>{{ __('main.sDebit') }}</th>
                <th>{{ __('main.net_balance') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ __('main.opening_balance') }}</td>
                <td class="text-success">{{ number_format($account->opening_balance >= 0 ? $account->opening_balance : 0, 2) }}</td>
                <td class="text-danger">{{ number_format($account->opening_balance < 0 ? abs($account->opening_balance) : 0, 2) }}</td>
                <td class="{{ $account->opening_balance > 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($account->opening_balance ?? 0, 2) }}
                </td>
            </tr>
            <tr>
                <td>{{ __('main.current_balance') }}</td>
                <td class="text-success">{{ number_format($account->income, 2) }}</td>
                <td class="text-danger">{{ number_format($account->outcome, 2) }}</td>
                <td class="{{ $account->balance > 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($account->balance, 2) }}
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="bold">
                <td>{{ __('main.total') }}</td>
                <td class="text-success">
                    {{ number_format(($account->opening_balance >= 0 ? $account->opening_balance : 0) + $account->income, 2) }}
                </td>
                <td class="text-danger">
                    {{ number_format(($account->opening_balance < 0 ? abs($account->opening_balance) : 0) + $account->outcome, 2) }}
                </td>
                <td>
                    {{ number_format($account->opening_balance + $account->balance, 2) }}
                </td>
            </tr>
        </tfoot>
    </table>

    <br>

    <h4>{{ __('main.period_balance') }}</h4>

                              <table >
                                <thead>
                                <th class="text-center"> # </th>
                                <th class="text-center"> {{ __('main.docType') }} </th>
                                <th class="text-center"> {{ __('main.from_to') }} </th>
                                <th class="text-center"> {{ __('main.date') }} </th>
                                <th class="text-center"> {{ __('main.docNumber') }} </th>
                                <th class="text-center"> {{ __('main.sDebit') }} </th>
                                <th class="text-center"> {{ __('main.sCredit') }} </th>
                                <th class="text-center"> {{ __('main.balance') }} </th>

                                </thead>
                                <tbody>

                                @foreach ( $data as $doc )
                                    <tr >
                                        <td class="text-center"> {{ $loop -> index + 1}} </td>
                                        <td class="text-center">
                                                <span @if ($doc -> type == 5 || $doc -> type == 10 ) class="text-danger"
                                                      @else class="text-success" @endif>
                                                    @if($doc -> type == 5)
                                                        {{__('main.sDoc5')}}
                                                    @elseif($doc -> type == 10)
                                                        {{__('main.sDoc10')}}
                                                    @elseif($doc -> type == 6)
                                                        {{__('main.sDoc6')}}
                                                    @elseif($doc -> type == 11)
                                                        {{__('main.sDoc11')}}

                                                    @endif
                                                </span>
                                        </td>
                                        <td class="text-center"> {{ $doc -> client	 }} </td>
                                        <td class="text-center"> {{ \Carbon\Carbon::parse($doc -> docDate) ->format('Y-m-d')  }} </td>
                                        <td class="text-center"> {{ $doc -> docNumber	 }} </td>
                                        <td class="text-center text-success" style="font-size: 18px ; font-weight: bold ;"> {{  ($doc -> type == 6 || $doc -> type == 11  )  ? number_format($doc -> amount , 2) : number_format(0 , 2) }} </td>
                                        <td class="text-center text-danger" style="font-size: 18px ; font-weight: bold ;"> {{  ($doc -> type == 5 || $doc -> type == 10 || $doc -> type == 4)  ?  number_format($doc -> amount , 2) : number_format(0 , 2) }} </td>

                                        <td  style="font-size: 18px ; font-weight: bold ;" class="text-center @if($doc -> type == 5 || $doc -> type == 10 )  text-danger @else text-success @endif"> {{  ($doc -> type == 5 || $doc -> type == 10 )  ?  number_format(-1 * $doc->amount, 2) :  number_format($doc -> amount , 2)}} </td>
                                    </tr>



                                @endforeach


                                </tbody>
                                <tfoot>
                                <tr>
                                    <th class="text-center" style="font-size: 18px ; font-weight: bold" colspan="5">{{__('main.total')}}</th>
                                    <th class="text-center text-success" style="font-size: 18px ; font-weight: bold"> {{number_format($totalDebit , 2 )}} </th>
                                    <th class="text-center text-danger" style="font-size: 18px ; font-weight: bold"> {{number_format($totalCredit , 2 )}}</th>
<th class="text-center {{ $netBalance > 0 ? 'text-success' : 'text-danger' }}" style="font-size: 18px; font-weight: bold;">
    {{ number_format($netBalance, 2) }}
</th>                                </tr>
                                </tfoot>

                            </table>

       <div class="no-print" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" class="print-button">
        <span class="icon">🖨️</span> {{ __('main.print') }}
    </button>
</div>

</body>
</html>
