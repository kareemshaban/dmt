<!DOCTYPE html>

@include('layouts.head')


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 14 , 'subSlag' => 142])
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
                            <span class="text-muted fw-light">{{__('main.reports_department')}} /</span> {{__('main.stock_movement_report')}}
                        </h4>
                        @if($type == 0)
                            <span class="badge bg-warning">{{__('main.report_type0')}}</span>
                        @elseif($type == 1)
                            <span class="badge bg-success">{{__('main.report_type1')}}</span>
                        @endif


                    </div>



                    <!-- Responsive Table -->
                    <div class="card">
                        <h5 class="card-header">{{__('main.stock_movement_report')}}
                        </h5>
                        @include('flash-message')
                        <div class="table-responsive  text-nowrap ">
                            <table class="table table-striped table-hover view_table">
                                <thead>
                                <th class="text-center"> # </th>
                                <th class="text-center"> {{ __('main.store') }} </th>
                                <th class="text-center"> {{ __('main.item') }} </th>
                                 <th class="text-center"> {{ __('main.opening_balance') }} </th>
                                <th class="text-center"> {{ __('main.quantity_in') }} </th>
                                <th class="text-center"> {{ __('main.quantity_out') }} </th>
                                <th class="text-center"> {{ __('main.balance') }} </th>

                                </thead>
                                <tbody>


                                @foreach ( $stock as $doc )
                                    <tr >
                                        <td class="text-center"> {{ $loop -> index + 1}} </td>
                                        <td class="text-center"> {{ $doc -> storeName	 }} </td>

                                        <td class="text-center"> {{ $doc -> itemName	 }} </td>
                                        <td class="text-center text-success" style="font-size: 18px ; font-weight: bold ;"> {{$doc -> opening_quantity}} </td>
                                        <td class="text-center text-success" style="font-size: 18px ; font-weight: bold ;"> {{$doc -> quantity_in}} </td>
                                        <td class="text-center text-danger" style="font-size: 18px ; font-weight: bold ;"> {{$doc -> quantity_out}} </td>

                                        <td  style="font-size: 18px ; font-weight: bold ;" class="text-center @if(($doc -> balance + $doc -> opening_quantity)> 0)  text-success @else text-danger @endif">
                                             {{$doc -> balance + $doc -> opening_quantity}}

                                        </td>
                                    </tr>



                                @endforeach

                                </tbody>

                                        <tfoot>
                                    <tr>
                                        <th class="text-center" colspan="3" style="font-size: 18px ; font-weight: bold ;">{{ __('main.total') }}</th>
                                        <th class="text-center text-success" id="total-opening" style="font-size: 18px ; font-weight: bold ;"></th>
                                        <th class="text-center text-success" id="total-in" style="font-size: 18px ; font-weight: bold ;"></th>
                                        <th class="text-center text-danger" id="total-out" style="font-size: 18px ; font-weight: bold ;"></th>
                                        <th class="text-center" id="total-balance" style="font-size: 18px ; font-weight: bold ;"></th>
                                    </tr>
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

<script>
    $(document).ready(function() {
        var table = $('.view_table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy',
            'excel',
            {
                extend: 'print',
                text: 'طباعة',
                exportOptions: {
                    columns: ':visible',
                    footer: true
                },
                customize: function (win) {
                    var body = $(win.document.body);
                    body.find('h1, .page-title, .header-title').hide();
                    body.prepend('<h2 style="text-align:center; margin-bottom:20px;">تقرير مخزون المواد الخام</h2>');
                    $(win.document.body).css('direction', 'rtl');
                    var table = $(win.document.body).find('table');
                    var originalFooter = $('.view_table').find('tfoot').clone();
                    table.append(originalFooter);
                    table
                        .addClass('display')
                        .css('direction', 'rtl')
                        .css('text-align', 'right');
                    table.find('thead th, tfoot th')
                        .css('text-align', 'center')
                        .css('font-weight', 'bold');
                }
            }
        ],
        responsive: true,
        paging: false,
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'
        },
        drawCallback: function () {
            calculateTotals(this.api());
        }
    });
    });

    function calculateTotals(api) {
        let totalOpening = 0;
        let totalIn = 0;
        let totalOut = 0;
        let totalBalance = 0;

        api.rows({ search: 'applied' }).every(function () {
            var data = this.data();
            let opening = parseFloat($(data[3]).text() || data[3]) || 0;
            let inQty = parseFloat($(data[4]).text() || data[4]) || 0;
            let outQty = parseFloat($(data[5]).text() || data[5]) || 0;
            let balance = parseFloat($(data[6]).text() || data[6]) || 0;

            totalOpening += opening;
            totalIn += inQty;
            totalOut += outQty;
            totalBalance += balance;
        });

        $('#total-opening').text(totalOpening.toFixed(2));
        $('#total-in').text(totalIn.toFixed(2));
        $('#total-out').text(totalOut.toFixed(2));
        $('#total-balance')
            .text(totalBalance.toFixed(2))
            .removeClass('text-success text-danger')
            .addClass(totalBalance >= 0 ? 'text-success' : 'text-danger');
    }
</script>
</body>
</html>
