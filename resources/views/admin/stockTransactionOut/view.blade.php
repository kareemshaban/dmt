<!DOCTYPE html>

@include('layouts.head')


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 9 , 'subSlag' => 93])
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
                            <span class="text-muted fw-light">{{__('main.accounting_department')}} /</span>
                            {{__('main.stock_out_view')}}
                        </h4>
                        <a href="{{route('stock_out_view-print' , $doc -> id)}}" target="_blank">
                            <button type="button" class="btn btn-primary" id="createButton" style="height: 45px"
                                    onclick="valdiateRequest()">
                                {{__('main.print')}}  <span class="tf-icons bx bx-printer"></span>&nbsp;
                            </button>
                        </a>


                    </div>



                    <!-- Responsive Table -->
                    <div class="card">
                        <h5 class="card-header">{{__('main.stock_out_view')}}</h5>
                        @include('flash-message')
                        <div class="card-content" style="padding-right: 20px ; padding-left: 20px ; padding-bottom: 20px">


                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.docNumber') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text" name="bill_number" id="bill_number"
                                                   class="form-control @error('bill_number') is-invalid @enderror"
                                                   placeholder="{{ __('main.docNumber') }}" autofocus
                                                   required readonly value="{{$doc -> bill_number}}"/>
                                            <input type="hidden" id="id" name="id" value="{{$doc -> id}}">
                                            @error('bill_number')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.date') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text"  name="date" id="date"
                                                   class="form-control  @error('date') is-invalid @enderror"
                                                   autofocus required readonly value="{{ \Carbon\Carbon::parse($doc -> date) -> format('d-m-Y') }}"/>
                                            @error('date')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.store') }} <span style="font-size: 14px ; color: red">*</span></label>
                                             <input type="text" class="form-control" id="store_id" name="store_id"
                                             readonly value="{{$doc -> store_name}}">

                                            @error('store_id')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>


                                    <div class="col-md-12 col-lg-12 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.notes') }} </label>
                                            <textarea type="text" name="notes" id="notes"
                                                      class="form-control @error('notes') is-invalid @enderror"
                                                      placeholder="{{__('main.notes')}}" autofocus rows="2" readonly> {{$doc -> notes}} </textarea>
                                            @error('notes')
                                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                            @enderror

                                        </div>
                                    </div>

                                </div>


                                    <div class="table-responsive mb-4  text-nowrap">
                                        <table class="table table-striped table-hover view_table">
                                            <thead>
                                            <tr class="text-nowrap">
                                                <th class="text-center" hidden="hidden">Details_id</th>
                                                <th class="text-center" hidden="hidden">Item_id</th>
                                                <th class="text-center"> {{__('main.item')}}</th>
                                                <th class="text-center"> {{__('main.out_qnt')}}</th>
                                                <th class="text-center"> {{__('main.notes')}}</th>
                                            </tr>
                                            </thead>
                                            <tbody id="bond-details">
                                               @foreach($details as $detail)
                                                   <tr data-item-index="{{$loop -> index}}">
                                                       <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="{{$detail -> id}}" /> </td>
                                                       <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="material_id[]" value="{{$detail -> material_id}}" />
                                                       </td>
                                                       <td class="text-center"> {{$detail -> material_name}}<small style="color:#888;">{{$detail -> material_code}}</small></td>

                                                       <td class="text-center">
                                                           <input type="number" step="any" class="form-control quantity" name="quantity[]" readonly id="quantity_' + i + '" min="1" value="{{$detail -> quantity}}" style="width: 120px; text-align: center; margin: auto" />
                                                       </td>
                                                       <td class="text-center"> <input type="text" step="text" class="form-control notes" readonly  name="dnotes[]" id="notes_' + i + '" value="{{$detail -> notes}}" style="width: 100%; margin: auto ; text-align: center;"  /> </td>
                                                   </tr>

                                               @endforeach




                                            </tbody>
                                        </table>
                                    </div>



                        </div>

                    </div>
                    <!--/ Responsive Table -->
                </div>
                <!-- / Content -->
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




@include('layouts.footer')


</body>
</html>
