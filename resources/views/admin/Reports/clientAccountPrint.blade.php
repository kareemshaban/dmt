<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('main.client_account_report') }}</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }};
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
    }

    h2, h4 {
        margin-bottom: 5px;
    }

    .badge {
        display: inline-block;
        padding: 4px 8px;
        background: #f0ad4e;
        color: white;
        border-radius: 4px;
        font-size: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }

    th, td {
        border: 1px solid #333;
        padding: 8px;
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

    @media print {
        .no-print {
            display: none;
        }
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

</style>

</head>
<body >

    <div style="text-align: center">

        <h2>{{ __('main.client_account_report') }}</h2>

        <p>
            <strong>{{ __('main.client') }}:</strong> {{ $client->name ?? __('main.unknown_client') }} <br><br>
            <strong>{{ __('main.print_date') }}:</strong> {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}


        </p>

        @if($from_date && $to_date)
            <p>
                <strong>{{ __('main.period') }}:</strong>
                {{ \Carbon\Carbon::parse($from_date)->format('Y-m-d') }} - {{ \Carbon\Carbon::parse($to_date)->format('Y-m-d') }}
            </p>
        @endif
    </div>

    <!-- Opening and Before Period Balances -->
    <table>
        <thead>
            <tr>
                <th>{{ __('main.balance_type') }}</th>
                <th>{{ __('main.credit') }}</th>
                <th>{{ __('main.debit') }}</th>
                <th>{{ __('main.net_balance') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ __('main.opening_balance') }}</td>
                <td class="text-success">{{ number_format($account->opening_balance_credit ?? 0, 2) }}</td>
                <td class="text-danger">{{ number_format($account->opening_balance_debit ?? 0, 2) }}</td>
                <td class="@if(($account->opening_balance_credit ?? 0) - ($account->opening_balance_debit ?? 0) > 0) text-success @else text-danger @endif">
                    {{ number_format(($account->opening_balance_credit ?? 0) - ($account->opening_balance_debit ?? 0), 2) }}
                </td>
            </tr>
            <tr>
                <td>{{ __('main.before_period_balance') }}</td>
                <td class="text-success">{{ number_format($before['credit'] ?? 0, 2) }}</td>
                <td class="text-danger">{{ number_format($before['debit'] ?? 0, 2) }}</td>
                <td class="@if(($before['credit'] ?? 0) - ($before['debit'] ?? 0) < 0) text-success @else text-danger @endif">
                    {{ number_format(($before['credit'] ?? 0) - ($before['debit'] ?? 0), 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Period Balance -->
        <?php
                                        $credit = 0 ;
                                        $debit = 0 ;
                                        $balance = 0 ;

                                        ?>
                            <table class="table table-striped table-hover view_table">
                                <thead>
                                <th class="text-center"> # </th>
                                <th class="text-center"> {{ __('main.docType') }} </th>
                                <th class="text-center"> {{ __('main.date') }} </th>
                                <th class="text-center"> {{ __('main.docNumber') }} </th>
                                <th class="text-center"> {{ __('main.credit') }} </th>
                                <th class="text-center"> {{ __('main.debit') }} </th>
                                <th class="text-center"> {{ __('main.balance') }} </th>

                                </thead>
                                <tbody>



                                @foreach ( $data as $doc )
                                    <tr >
                                        <td class="text-center"> {{ $loop -> index + 1}} </td>
                                        <td class="text-center">
                                                <span @if ($doc -> type == 6 || $doc -> type == 7 || $doc -> type == 8) class=" text-success"
                                                      @else class=" text-danger" @endif>
                                                     @if($doc -> type == 6)
                                                        {{__('main.sDoc6')}}
                                                    @elseif($doc -> type == 7)
                                                        {{__('main.sDoc7')}}
                                                    @elseif($doc -> type == 8)
                                                        {{__('main.sDoc8')}}
                                                    @elseif($doc -> type == 5)
                                                        {{__('main.sDoc5')}}
                                                    @elseif($doc -> type == 3)
                                                        {{__('main.sDoc3')}}
                                                    @elseif($doc -> type == 9)
                                                        {{__('main.sDoc9')}}
                                                    @endif
                                                </span>
                                        </td>
                                        <td class="text-center">

                                                {{ \Carbon\Carbon::parse($doc->docDate)->format('Y-m-d') }}

                                        </td>
                                        <td class="text-center"> {{ $doc -> docNumber	 }} </td>
                                        <td class="text-center text-success" style="font-size: 18px ; font-weight: bold ;"> {{  ($doc -> type == 6 || $doc -> type == 7 || $doc -> type == 8 )  ? number_format($doc -> amount , 2) : number_format(0 , 2)    }} </td>
                                        <td class="text-center text-danger" style="font-size: 18px ; font-weight: bold ;"> {{  ($doc -> type == 3 || $doc -> type == 5 || $doc -> type == 9)  ?  number_format($doc -> amount , 2)  : number_format(0 , 2)}} </td>

                                        <td  style="font-size: 18px ; font-weight: bold ;" class="text-center @if($doc -> type == 6 || $doc -> type == 7 || $doc -> type == 8)  text-success @else text-danger @endif"> {{  ($doc -> type == 6 || $doc -> type == 7 || $doc -> type == 8)  ? number_format($doc -> amount , 2 ) : number_format(-1 * $doc -> amount , 2) }} </td>
                                    </tr>
                                    <?php
                                      $credit += ($doc -> type == 6 || $doc -> type == 7 || $doc -> type == 8 )  ? $doc -> amount : 0 ;
                                      $debit += ($doc -> type == 3 || $doc -> type == 5 || $doc -> type == 9 )  ? $doc -> amount : 0 ;
                                      $balance +=  ($doc -> type == 6 || $doc -> type == 7 || $doc -> type == 8)  ? ($doc -> amount ) : (-1 * $doc -> amount ) ;



                                    ?>



                                @endforeach



                                </tbody>
                                <tfoot>
                                <tr>
                                    <th class="text-center" style="font-size: 18px ; font-weight: bold" colspan="4">{{__('main.total')}}</th>
                                    <th class="text-center text-success" style="font-size: 18px ; font-weight: bold"> {{number_format($credit , 2) }} </th>
                                    <th class="text-center text-danger" style="font-size: 18px ; font-weight: bold"> {{ number_format($debit , 2)}} </th>
                                    <th class="text-center " style="font-size: 18px ; font-weight: bold"> {{ number_format($balance , 2)}}</th>
                                </tr>
                                </tfoot>
                            </table>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" class="print-button">
        <span class="icon">🖨️</span> {{ __('main.print') }}
    </button>
</div>

</body>
</html>
