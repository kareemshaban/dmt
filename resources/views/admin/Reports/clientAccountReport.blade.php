<!DOCTYPE html>

@include('layouts.head')


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 14 , 'subSlag' => 141])
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
            <!-- Navbar -->

            @include('layouts.nav')

            <!-- / Navbar -->

            <!-- Content wrapper -->
            <div class="content-wrapper">
                <!-- Content -->

                <div class="container-xxl flex-grow-1 container-p-y">
                    <div style="display: flex ; justify-content: space-between ; align-items: center">
                        <h4 class="fw-bold py-3 mb-4">
                            <span class="text-muted fw-light">{{__('main.reports_department')}} /</span> {{__('main.client_account_report')}}

                            <span class="badge bg-success">{{__('main.report_type1')}}</span>
                        </h4>

                             <form class="center" method="POST" action="{{ route('client_account_print') }}"
                                    enctype="multipart/form-data" id="MealForm" target="_blank">
                                    @csrf
                                    <input type="hidden" name="client_id" value="{{ $client -> id }}">
                                    <input type="hidden" name="from_date" value="{{ $from_date }}">
                                    <input type="hidden" name="to_date" value="{{ $to_date }}">
                                    <input type="hidden" name="type" value="{{ $type }}">

                                    <button type="submit" class="btn btn-primary" id="printButton" >
                                        {{ __('main.print') }} <span class="tf-icons bx bx-printer"></span>
                                    </button>

                            </form>


                    </div>



                    <!-- Responsive Table -->
                    <div class="card">

                        @include('flash-message')

                          <!-- Summary Table: Opening & Before Period Balances -->
                    <div class="card mb-4">
                        <h5 class="card-header">
                             <!-- Client Info -->
                                <div class="mb-4">
                                    <h4 class="fw-bold">
                                        <span class="text-muted fw-light">{{ __('main.client') }}: </span> {{ $client->name ?? __('main.unknown_client') }}
                                    </h4>
                                </div>

                        </h5>
                        <div class="table-responsive text-nowrap">
                            <table class="table table-bordered mb-0 text-center view_table">
                                <thead>
                                    <tr>
                                        <th class="text-center">{{ __('main.balance_type') }}</th>
                                        <th class="text-center">{{ __('main.credit') }}</th>
                                        <th class="text-center">{{ __('main.debit') }}</th>
                                        <th class="text-center">{{ __('main.net_balance') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center "> {{ __('main.opening_balance') }}</td>
                                        <td class="text-center text-success">{{ number_format($account -> opening_balance_credit ?? 0, 2) }}</td>
                                        <td class="text-center text-danger">{{ number_format($account -> opening_balance_debit ?? 0, 2) }}</td>
                                        <td  class="text-center  @if(($account -> opening_balance_credit ?? 0) - ($account -> opening_balance_debit ?? 0) > 0) text-success @else text-danger @endif">
                                            {{ number_format(($account -> opening_balance_credit ?? 0) - ($account -> opening_balance_debit ?? 0), 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">{{ __('main.before_period_balance') }}</td>
                                        <td class="text-center text-success">{{ number_format($before['credit'] ?? 0, 2) }}</td>
                                        <td class="text-center text-danger">{{ number_format($before['debit'] ?? 0, 2) }}</td>
                                        <td class="text-center @if(($before['credit'] ?? 0) - ($before['debit'] ?? 0) < 0) text-success @else text-danger @endif">
                                            {{ number_format(($before['credit'] ?? 0) - ($before['debit'] ?? 0), 2) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                         <h5 class="card-header">{{ __('main.period_balance') }}
                            @if($from_date != "" && $to_date != "")
                                <span class="badge bg-info mx-2">
                                    {{__('main.period')}} : {{ \Carbon\Carbon::parse($from_date)->format('Y-m-d') }} - {{ \Carbon\Carbon::parse($to_date)->format('Y-m-d') }}
                                </span>
                            @endif
                        </h5>
                        <div class="table-responsive  text-nowrap">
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
                                                <span @if ($doc -> type == 6 || $doc -> type == 7 || $doc -> type == 8) class="badge bg-success"
                                                      @else class="badge bg-danger" @endif>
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
                        </div>


                    </div>


                    </div>
                    <!--/ Responsive Table -->


                </div>
                <!-- / Content -->

                @include('layouts.footer')
                <!-- Footer -->
                @include('layouts.footer_design')
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
</div>


</body>
</html>
