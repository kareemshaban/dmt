<!DOCTYPE html>

@include('layouts.head')
<style>
    /* Improve tab visibility */
    .nav-tabs .nav-link {
        color: #555;
        background-color: #f1f1f1;
        border: 1px solid #dee2e6;
        margin-right: 5px;
        border-bottom: none;
        border-top-left-radius: 5px;
        border-top-right-radius: 5px;
        transition: all 0.2s;
    }

    .nav-tabs .nav-link.active {
        background-color: #ffffff;
        color: #0d6efd;
        font-weight: bold;
        border-color: #dee2e6 #dee2e6 #ffffff; /* remove bottom border */
    }


</style>


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 18 , 'subSlag' => 181])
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
                            <span
                                class="text-muted fw-light">{{__('main.processes_department')}} /</span> {{__('main.process_view')}}
                        </h4>

                           <a href="{{route('process_print' , $doc -> id)}}" target="_blank">
                            <button type="button" class="btn btn-primary" id="createButton" >
                                {{ __('main.print') }} <span class="tf-icons bx bx-save"></span>
                            </button>
                        </a>

                    </div>


                    <!-- Responsive Table -->
                    <div class="card">
                        <h5 class="card-header">{{__('main.process_view')}}</h5>
                        @include('flash-message')
                        <div class="card-content"
                             style="padding-right: 20px ; padding-left: 20px ; padding-bottom: 20px">


                                <div class="row">
                                    <input type="hidden" name="id" id="id" value="{{$doc -> id}}" />



                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.docNumber') }} <span
                                                    style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text" name="doc_number" id="doc_number"
                                                   class="form-control @error('doc_number') is-invalid @enderror"
                                                   placeholder="{{ __('main.docNumber') }}" autofocus required
                                                   readonly value="{{$doc -> doc_number}}"/>
                                            @error('doc_number')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.date') }} <span
                                                    style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text" name="date" id="date"
                                                   class="form-control @error('date') is-invalid @enderror"
                                                   autofocus required value="{{$doc -> date}}" readonly/>

                                            @error('date')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.stock_out_number') }} <span
                                                    style="font-size: 14px ; color: red">*</span></label>
                                                    <input class="form-control" id="stock_out_id" name="stock_out_id"
                                                    value="{{$doc -> stock_out}}" readonly />


                                            @error('store_id')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.store') }} <span
                                                    style="font-size: 14px ; color: red">*</span></label>
                                        <input class="form-control" id="store_id" name="store_id"
                                                    value="{{$doc -> store_name}}" readonly/>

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
                                                      placeholder="{{__('main.notes')}}" autofocus rows="2" readonly> {{$doc -> notes}}</textarea>
                                            @error('notes')
                                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                            @enderror

                                        </div>
                                    </div>

                                </div>

                                <ul class="nav nav-tabs mt-3" id="processTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active"
                                                id="materials-tab"
                                                data-bs-toggle="tab"
                                                data-bs-target="#materials"
                                                type="button"
                                                role="tab"
                                                aria-controls="materials"
                                                aria-selected="true">
                                            📦 {{ __('main.consumed_materials') }}
                                        </button>
                                    </li>

                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link"
                                                id="items-tab"
                                                data-bs-toggle="tab"
                                                data-bs-target="#items"
                                                type="button"
                                                role="tab"
                                                aria-controls="items"
                                                aria-selected="false">
                                            🛠️ {{ __('main.produced_items') }}
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="processTabsContent">
                                    <div class="tab-pane fade show active"
                                         id="materials"
                                         role="tabpanel"
                                         aria-labelledby="materials-tab">

                                        <div class="table-responsive mb-4  text-nowrap">
                                            <table class="table table-striped table-hover view_table">
                                                <thead>
                                                <tr class="text-nowrap">
                                                    <th class="text-center" hidden="hidden">Details_id</th>
                                                    <th class="text-center" hidden="hidden">material_id</th>
                                                    <th class="text-center"> {{__('main.material')}}</th>
                                                    <th class="text-center"> {{__('main.quantity')}}</th>
                                                    <th class="text-center"> {{__('main.price')}}</th>
                                                    <th class="text-center"> {{__('main.total')}}</th>
                                                </tr>
                                                </thead>
                                                <tbody id="material-details">
                                                    @foreach ($docMaterials as $docMaterial)
                                                      <tr data-item-index="{{$loop -> index}}">
                                                        <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="{{$docMaterial -> id}}" /> </td>
                                                        <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="material_id[]" value="{{$docMaterial -> material_id}}" /></td>
                                                        <td class="text-center"> {{$docMaterial -> material_name}} <small style="color:#888;">( {{$docMaterial -> material_code}} )</small></td>
                                                        <td class="text-center">
                                                          <input type="number" readonly step="any" class="form-control quantity" name="mquantity[]" id="mquantity_{{$loop -> index}}" min="1" value="{{$docMaterial -> quantity}}" readonly style="width: 120px; text-align: center; margin: auto" />
                                                        </td>
                                                        <td class="text-center">
                                                         <input type="number" step="any" class="form-control mprice" name="mprice[]" id="mprice_{{$loop -> index}}" min="1" value="{{$docMaterial -> price}}" readonly style="width: 120px; text-align: center; margin: auto" />
                                                         </td>
                                                         <td class="text-center"> <input type="text" step="text" class="form-control mTotal" readonly  name="mTotal[]" id="mTotal_{{$loop -> index}}" value="{{$docMaterial -> total}}" style="width: 150px; margin: auto ; text-align: center;"  /> </td>
                                                     </tr>


                                                    @endforeach


                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                    <div class="tab-pane fade"
                                         id="items"
                                         role="tabpanel"
                                         aria-labelledby="items-tab">



                                        <div class="table-responsive mb-4  text-nowrap">
                                            <table class="table table-striped table-hover view_table">
                                                <thead>
                                                <tr class="text-nowrap">
                                                    <th class="text-center" hidden="hidden">Details_id</th>
                                                    <th class="text-center" hidden="hidden">Item_id</th>
                                                    <th class="text-center"> {{__('main.item')}}</th>
                                                    <th class="text-center"> {{__('main.product_qnt')}}</th>
                                                    <th class="text-center"> {{__('main.notes')}}</th>
                                                </tr>
                                                </thead>
                                                <tbody id="bond-details">
                                                    @foreach ($docItems as $docItem )

                                                      <tr data-item-index="{{$loop -> index}}">
                                                        <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="{{$docItem -> id}}" /> </td>
                                                        <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="item_id[]" value="{{$docItem -> item_id}}" />
                                                        </td>
                                                    <td class="text-center"> {{$docItem -> item_name}} <small style="color:#888;">({{$docItem -> item_code}})</small></td>
                                                    <td class="text-center">
                                                        <input type="number" step="any" class="form-control quantity" readonly name="quantity[]" id="quantity_{{$loop -> index}}" min="1" value="{{$docItem -> quantity}}" style="width: 120px; text-align: center; margin: auto" />
                                                        </td>
                                                        <td class="text-center"> <input type="text" step="text" readonly class="form-control notes"  name="dnotes[]" id="notes_{{$loop -> index}}" value="{{$docItem -> notes}}" style="width: 100%; margin: auto ; text-align: center;"  /> </td>
                                                    </tr>

                                                    @endforeach


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-top border-bottom py-3 mb-4">
                                    <h5 class="card-header">{{ __('main.totals') }}</h5>
                                </div>

                                <div class="row g-3">
                                    <div class="col-lg-4 col-md-6">
                                        <label class="form-label">{{ __('main.total_materials_amount') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="total_materials_amount" id="total_materials_amount" class="form-control" readonly required
                                        value="{{$doc -> total_materials_amount}}" readonly>
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <label class="form-label">{{ __('main.other_cost_amount') }}</label>
                                        <input type="number" step="any" name="other_cost_amount" id="other_cost_amount" class="form-control"
                                        value="{{$doc -> other_cost_amount}}" readonly>
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <label class="form-label">{{ __('main.total_items_amount') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="total_items_amount" id="total_items_amount" class="form-control" readonly required
                                        value="{{  $doc -> total_items_amount}}" readonly>
                                    </div>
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

@include('admin.processes.alertModal')
@include('admin.processes.deleteModal')
@include('admin.processes.deleteItemModal')


@include('layouts.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
