<!DOCTYPE html>

@include('layouts.head')


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 14 , 'subSlag' => 143])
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
                            <span class="text-muted fw-light">{{__('main.reports_department')}} /</span> {{__('main.safe_movement_report')}}
                        </h4>
   <form class="center" method="POST" action="{{ route('safeMovementPrint') }}"
                                    enctype="multipart/form-data" id="MealForm" target="_blank">
                                    @csrf
                                    <input type="hidden" name="safe_id" value="{{ $safe -> id }}">
                                    <input type="hidden" name="fromDate" value="{{ $fromDate }}">
                                    <input type="hidden" name="toDate" value="{{ $toDate }}">
                                    <input type="hidden" name="type" value="{{ $type }}">
                                    <input type="hidden" name="isSearchByDate" value="{{ $isSearchByDate }}">

                                    <button type="submit" class="btn btn-primary" id="printButton" >
                                        {{ __('main.print') }} <span class="tf-icons bx bx-printer"></span>
                                    </button>

                            </form>

                    </div>


                       <div class="card mb-4">
                        <h5 class="card-header">
                             <!-- Client Info -->
                                <div class="mb-4">
                                    <h4 class="fw-bold">
                                        <span class="text-muted fw-light">{{ __('main.safe') }}: </span> {{ $safe->name ?? __('main.unknown_client') }}
                                    </h4>
                                </div>

                        </h5>
                        <div class="table-responsive text-nowrap">
                            <table class="table table-bordered mb-0 text-center view_table">
                                <thead>
                                    <tr>
                                        <th class="text-center">{{ __('main.balance_type') }}</th>
                                       <th class="text-center">{{ __('main.sCredit') }}</th>
                                        <th class="text-center">{{ __('main.sDebit') }}</th>
                                        <th class="text-center">{{ __('main.net_balance') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center "> {{ __('main.opening_balance') }}</td>
                                        <td class="text-center text-success">{{ number_format($account -> opening_balance >= 0 ? $account -> opening_balance : 0, 2) }}</td>
                                        <td class="text-center text-danger">{{ number_format($account -> opening_balance < 0 ? :  0, 2) }}</td>
                                        <td  class="text-center  @if($account -> opening_balance  > 0) text-success @else text-danger @endif">
                                            {{ number_format($account -> opening_balance ?? 0, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center "> {{ __('main.current_balance') }}</td>
                                        <td class="text-center text-success">{{ number_format($account -> income  , 2) }}</td>
                                        <td class="text-center text-danger">{{ number_format($account -> outcome  , 2) }}</td>
                                        <td  class="text-center  @if($account -> balance  > 0) text-success @else text-danger @endif">
                                            {{ number_format($account -> balance , 2) }}
                                        </td>
                                    </tr>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-center" style="font-size: 18px ; font-weight: bold">{{ __('main.total') }}</th>
                                        <th class="text-center text-success" style="font-size: 18px ; font-weight: bold">
                                            {{ number_format(($account -> opening_balance >= 0 ? $account -> opening_balance : 0) + $account -> income , 2) }}
                                        </th>
                                        <th class="text-center text-danger" style="font-size: 18px ; font-weight: bold">
                                            {{ number_format(($account -> opening_balance < 0 ? :  0) + $account -> outcome , 2) }}
                                        </th>
                                        <th class="text-center" style="font-size: 18px ; font-weight: bold">
                                            {{ number_format($account -> opening_balance + $account -> balance , 2) }}
                                        </th>
                                    </tr>
                            </table>
                        </div>
                    </div>



                    <!-- Responsive Table -->
                    <div class="card">
                           <h5 class="card-header">{{ __('main.period_balance') }}
                            @if($fromDate != "" && $toDate != "")
                                <span class="badge bg-info mx-2">
                                    {{__('main.period')}} : {{ \Carbon\Carbon::parse($fromDate)->format('Y-m-d') }} - {{ \Carbon\Carbon::parse($toDate)->format('Y-m-d') }}
                                </span>
                            @endif
                        </h5>
                        @include('flash-message')
                        <div class="table-responsive  text-nowrap">
                            <table class="table table-striped table-hover view_table">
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
                                                <span @if ($doc -> type == 5 || $doc -> type == 10 ) class="badge bg-danger"
                                                      @else class="badge bg-success" @endif>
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
