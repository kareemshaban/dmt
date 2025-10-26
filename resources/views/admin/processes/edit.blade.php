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
                                class="text-muted fw-light">{{__('main.processes_department')}} /</span> {{__('main.process_edit')}}
                        </h4>

                        <button type="button" class="btn btn-primary" id="createButton" style="height: 45px"
                                onclick="valdiateRequest()">
                            {{__('main.save_btn')}} <span class="tf-icons bx bx-save"></span>&nbsp;
                        </button>

                    </div>


                    <!-- Responsive Table -->
                    <div class="card">
                        <h5 class="card-header">{{__('main.process_edit')}}</h5>
                        @include('flash-message')
                        <div class="card-content"
                             style="padding-right: 20px ; padding-left: 20px ; padding-bottom: 20px">
                            <form class="center" method="POST" action="{{ route('process_update') }}"
                                  enctype="multipart/form-data" id="MealForm">
                                @csrf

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
                                                   class="form-control date @error('date') is-invalid @enderror"
                                                   autofocus required value="{{$doc -> date}}"/>
                                                   <input type="hidden" value="{{$doc -> date}}" id="setDate">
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
                                            <select name="stock_transaction_out_id" id="stock_transaction_out_id" @if(Config::get('app.locale')=='ar' )
                                                dir="rtl" @endif
                                                    class="form-control search @error('store_id') is-invalid @enderror"
                                                    required>
                                                <option value=""> {{__('main.select')}} </option>
                                                @foreach($stockDocs as $sdoc)
                                                    <option value="{{$sdoc -> id}}"
                                                        @if ($doc -> stock_transaction_out_id == $sdoc -> id) selected @endif>
                                                        {{$sdoc -> bill_number  }} </option>

                                                @endforeach

                                            </select>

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
                                            <select name="store_id" id="store_id" @if(Config::get('app.locale')=='ar' )
                                                dir="rtl" @endif
                                                    class="form-control search @error('store_id') is-invalid @enderror"
                                                    required>
                                                <option value=""> {{__('main.select')}} </option>
                                                @foreach($stores as $store)
                                                    <option value="{{$store -> id}}" @if ($store -> id == $doc -> store_id)
                                                       selected
                                                    @endif> {{$store -> name  }} </option>

                                                @endforeach

                                            </select>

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
                                                      placeholder="{{__('main.notes')}}" autofocus rows="2"> {{$doc -> notes}}</textarea>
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
                                                          <input type="number" readonly step="any" class="form-control quantity" name="mquantity[]" id="mquantity_{{$loop -> index}}" min="1" value="{{$docMaterial -> quantity}}" style="width: 120px; text-align: center; margin: auto" />
                                                        </td>
                                                        <td class="text-center">
                                                         <input type="number" step="any" class="form-control mprice" name="mprice[]" id="mprice_{{$loop -> index}}" min="1" value="{{$docMaterial -> price}}" style="width: 120px; text-align: center; margin: auto" />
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
                                        <div class=" p-3 border rounded" id="item_search_autocomplete">
                                            <div class="position-relative">
                                                <i class="bx bxs-barcode text-primary position-absolute"
                                                   style="top: 50%; left: 10px; transform: translateY(-50%); font-size: 35px;"></i>
                                                <input type="text" id="product_search_input"
                                                       placeholder="{{__('main.search_product')}}"
                                                       class="form-control ps-5">
                                                <div id="autocomplete_results"
                                                     class="position-absolute w-100 bg-white border border-top-0 z-index-1000 "
                                                     style="max-height: 200px; overflow-y: auto; display: none">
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
                                                    <th class="text-center"> {{__('main.product_qnt')}}</th>
                                                    <th class="text-center"> {{__('main.notes')}}</th>
                                                    <th class="text-center"> {{__('main.actions')}}</th>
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
                                                        <input type="number" step="any" class="form-control quantity" name="quantity[]" id="quantity_{{$loop -> index}}" min="1" value="{{$docItem -> quantity}}" style="width: 120px; text-align: center; margin: auto" />
                                                        </td>
                                                        <td class="text-center"> <input type="text" step="text" class="form-control notes"  name="dnotes[]" id="notes_{{$loop -> index}}" value="{{$docItem -> notes}}" style="width: 100%; margin: auto ; text-align: center;"  /> </td>
                                                        <td class="text-center"> <i class="bx bxs-trash text-danger deleteBtn" style="font-size: 25px; cursor: pointer" data-toggle="tooltip" data-placement="top" title="{{__('main.delete_action')}}" data-id="{{$loop -> index}}"></i> </td>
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
                                        value="{{$doc -> total_materials_amount}}" >
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <label class="form-label">{{ __('main.other_cost_amount') }}</label>
                                        <input type="number" step="any" name="other_cost_amount" id="other_cost_amount" class="form-control"
                                        value="{{$doc -> other_cost_amount}}">
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <label class="form-label">{{ __('main.total_items_amount') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="total_items_amount" id="total_items_amount" class="form-control" readonly required
                                        value="{{  $doc -> total_items_amount}}" >
                                    </div>
                                </div>







                            </form>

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

<script type="text/javascript">
    var items = [];
    var materials = [];
    var deleted_index = 0;
    $(document).ready(function () {

        items = @json($docItems);
        materials = @json($docMaterials);

        const datePicker = flatpickr(".date", {
            dateFormat: "d-m-Y",
            defaultDate: new Date() // shows today's date initially
        });

        var dateStr = $('#setDate').val();
        var dateOnly = dateStr.split(" ")[0];

        console.log(dateOnly);
        var parts = dateOnly.split('-');    // ["12", "07", "2025"]

        console.log(parts);

// Rearranged to "2025-07-12"
        var formatted = `${parts[2]}-${parts[1]}-${parts[0]}`;

        console.log(formatted);

        datePicker.setDate(formatted);

        $('#product_search_input').on('input', function () {

                const query = $(this).val().trim();


                if (query.length < 2) {
                    $('#autocomplete_results').hide().empty();
                    return;
                }

                // Show loading state (optional)
                $('#autocomplete_results').html('<div style="padding:10px;">Searching...</div>').show();

                $.ajax({
                    url: '/search-item', // Replace with your actual endpoint
                    method: 'GET',
                    data: {q: query},
                    success: function (response) {
                        console.log(response);
                        // Expecting: response = array of product objects
                        if (response.length > 0) {
                            let html = '';
                            response.forEach(product => {
                                html += `<div class="autocomplete-item" style="padding: 10px; cursor: pointer; border-bottom: 1px solid #eee;" data-id="${product.id}">
                                    ${product.name} <small style="color:#888;">(${product.code})</small>
                                 </div>`;
                            });
                            $('#autocomplete_results').html(html).show();
                        } else {
                            $('#autocomplete_results').html('<div style="padding:10px;">No products found.</div>').show();
                        }
                    },
                    error: function () {
                        console.log('error');
                        $('#autocomplete_results').html('<div style="padding:10px;color:red;">Error searching products.</div>').show();
                    }
                });


        });

        // Handle clicking a result
        $(document).on('click', '.autocomplete-item', function () {
            const name = $(this).text();
            const id = $(this).data('id');
            $('#product_search_input').val("");
            $('#autocomplete_results').hide().empty();
            if (items.filter(c => c.item_id == id).length > 0) {
                toastr.warning("هذا المنتج تم إضافته من قبل إلي الفاتورة يمكنك زيادة كميته إذا أردت");
                return;

            }

            if (items.filter(c => c.item_id == id).length == 0 && items.length > 0) {
                toastr.warning("لا يمكن ان يحتوي مستند التصنيع علي أكثر من منتج تام");
                return;

            }



            addItemToTable(id);

        });




        $('#stock_transaction_out_id').on('change', function () {
            var selectedValue = $(this).val();

            $.ajax({
                type: 'get',
                url: '/stock_out_materials' + '/' + selectedValue,
                dataType: 'json',

                success: function (response) {
                    var body = document.getElementById('material-details');
                    var html = '';
                    let index = 0;
                    let total = 0;
                    materials = response ;
                    for (let i = 0; i < response.length; i++) {
                        index = i + 1;
                        html += '<tr data-item-index="' + i + '">\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="' + response[i]['id'] + '" /> </td>\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="material_id[]" value="' + response[i]['material_id'] + '" /> \
                </td>\
               <td class="text-center"> ' + response[i].material_name + ' <small style="color:#888;">(' + response[i].material_code + ')</small></td>\
               <td class="text-center">\
                <input type="number" readonly step="any" class="form-control quantity" name="mquantity[]" id="quantity_' + i + '" min="1" value="' + response[i]['quantity'] + '" style="width: 120px; text-align: center; margin: auto" />\
                </td>\
                <td class="text-center">\
                <input type="number" step="any" class="form-control mprice" name="mprice[]" id="mprice_' + i + '" min="1" value="' + response[i]['price'] + '" style="width: 120px; text-align: center; margin: auto" />\
                </td>\
                <td class="text-center"> <input type="text" step="text" class="form-control mTotal" readonly  name="mTotal[]" id="mTotal_' + i + '" value="' + Number(response[i]['quantity']) * Number(response[i]['price']) + '" style="width: 150px; margin: auto ; text-align: center;"  /> </td>\
            </tr>';

                        total += Number(response[i]['quantity']) * Number(response[i]['price']) ;

                    }



                    $('#total_materials_amount').val(total.toFixed(2));
                    body.innerHTML = html;
                }
            });

        });

    });

    function addItemToTable(id) {
        $.ajax({
            type: 'get',
            url: '/items-show' + '/' + id ,
            dataType: 'json',
            success: function (response) {
                console.log(response);
                var item = {
                    'details_id': 0,
                    'store_id': response['store_id'],
                    'item_id': response['id'],
                    'code': response['code'],
                    'availableQnt': response['total_quantity'],
                    'name': response['name'],
                    'quantity': 1,
                    'notes': "",
                }
                items.push(item);

                if (response) {
                    setItems();
                }

            }
        });


    }

    function setItems() {

        var body = document.getElementById('bond-details');
        var html = '';
        var translatedText = "{{ __('main.delete_action') }}";
        let index = 0;
        let total = 0;
        let totalQnt = 0 ;
        for (let i = 0; i < items.length; i++) {
            index = i + 1;
            html += '<tr data-item-index="' + i + '">\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="' + items[i]['details_id'] + '" /> </td>\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="item_id[]" value="' + items[i]['item_id'] + '" /> \
                </td>\
               <td class="text-center"> ' + items[i].name + ' <small style="color:#888;">(' + items[i].code + ')</small></td>\
               <td class="text-center">\
                <input type="number" step="any" class="form-control quantity" name="quantity[]" id="quantity_' + i + '" min="1" value="' + items[i]['quantity'] + '" style="width: 120px; text-align: center; margin: auto" />\
                </td>\
                <td class="text-center"> <input type="text" step="text" class="form-control notes"  name="dnotes[]" id="notes_' + i + '" value="' + items[i]['notes'] + '" style="width: 100%; margin: auto ; text-align: center;"  /> </td>\
                <td class="text-center"> <i class="bx bxs-trash text-danger deleteBtn" style="font-size: 25px; cursor: pointer" data-toggle="tooltip" data-placement="top" title="' + translatedText + '" data-id="' + i + '"></i> </td>\
            </tr>';

            totalQnt += items[i]['quantity']  ;
        }

        body.innerHTML = html;

        let totalmaterialCost =   parseFloat($('#total_materials_amount').val()) || 0;
        let other_cost_amount = parseFloat($('#other_cost_amount').val()) || 0 ;


        let cost = 0 ;
        if(totalQnt > 0)
        cost = (totalmaterialCost + other_cost_amount ) / totalQnt ;

        $('#total_items_amount').val(cost.toFixed(2));


    }


    function valdiateRequest() {
        var msg = '';
        if ($('#doc_number').val() == "") {
            msg = 'حقل رقم المستند مطلوب';
            toastr.warning(msg);
            return;
        }

         if ($('#stock_transaction_out_id').val() == "") {
            msg = 'حقل مستند الصرف المخزني مطلوب ';
            toastr.warning(msg);
            return;
        }
        if ($('#store_id').val() == "") {
            msg = 'حقل المخزن مطلوب ';
            toastr.warning(msg);
            return;
        }

        if (items.length == 0) {
            msg = 'يجب إضافة منتجات إلي تفاصيل عملية التصنيع';
            toastr.warning(msg);
            return;
        }

        const allQuantitiesValid = items.every(item => item.quantity && parseFloat(item.quantity) > 0);

        if (!allQuantitiesValid) {
            msg = 'يجب تحديد الكمية المصنعة من كل المنتجات ويجب ان تكون اكبر من 0';
            toastr.warning(msg);
            return;
        }

        $('#MealForm').submit();
    }

    function showalert(msg, agree = 0) {

        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function () {
                $('#loader').show();
            },
            // return the result
            success: function (result) {
                $('#confirmModal').modal("show");
                $(" #msg").html(msg.replace(/\n/g, "<br>"));
                if (agree == 1) {
                    $(".modal-body #post").hide();
                    $(".modal-body #agree_btn").show();
                } else {
                    $(".modal-body #post").show();
                    $(".modal-body #agree_btn").hide();
                }

            },
            complete: function () {
                $('#loader').hide();
            },
            error: function (jqXHR, testStatus, error) {
                console.log(error);
                alert("Page " + href + " cannot open. Error:" + error);
                $('#loader').hide();
            },
            timeout: 8000
        })

    }

    $(document).on('click', '.submit-btn', function (event) {
        $('#confirmtModal').modal("hide");
    });

    $(document).on('click', '.agree_btn', function (event) {
        $('#confirmModal').modal("hide");
    });

    $(document).on('click', '.post', function (event) {
        $('#confirmModal').modal("hide");
    });



     $(document).on('keyup change', '#other_cost_amount', function () {
        const $other_cost_inp = $(this);
        let other_cost_amount = parseFloat($other_cost_inp.val()) || 0;

        let totalmaterialCost =   parseFloat($('#total_materials_amount').val()) || 0;

        let totalQnt = 0 ;

        $('#bond-details input[name="quantity[]"], .bond-details input[name="quantity[]"]').each(function () {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    totalQnt += val;
                }
            });


        let cost = (totalmaterialCost + other_cost_amount ) / totalQnt ;



        $('#total_items_amount').val(cost.toFixed(2));

    });


    $(document).on('keyup change', 'input[name="mprice[]"]', function () {
        const $priceInput = $(this);
        let enteredValue = parseFloat($priceInput.val()) || 0;

        // Get the corresponding table row
        const $row = $priceInput.closest('tr');
        const index = $row.data('item-index'); // Make sure data-item-index is set in your <tr>



        // Validation: not less than 1
        if (enteredValue < 1) {
            enteredValue = 1;
            $priceInput.val(1);
        }
             // here mTotal
            const quantity = parseFloat($row.find('input[name="mquantity[]"]').val()) || 0;
            const total = quantity * enteredValue;

            $row.find('input[name="mTotal[]"]').val(total.toFixed(2));
            let materialTotal = 0 ;
        $('input[name="mTotal[]"]').each(function () {
            materialTotal += parseFloat($(this).val()) || 0;
        });

        $('#total_materials_amount').val(materialTotal.toFixed(2));

    });




    $(document).on('keyup change', 'input[name="quantity[]"]', function () {
        const $quantityInput = $(this);
        let enteredValue = parseFloat($quantityInput.val()) || 0;

        // Get the corresponding table row
        const $row = $quantityInput.closest('tr');
        const index = $row.data('item-index'); // Make sure data-item-index is set in your <tr>


        // Validation: not less than 1
        if (enteredValue < 1) {
            enteredValue = 1;
            $quantityInput.val(1);
        }

        // ✅ Update the items array
        if (typeof items[index] !== 'undefined') {
            items[index]['quantity'] = enteredValue;
            console.log(`Item ${index} quantity updated to:`, enteredValue);
        } else {
            console.warn('Invalid index for quantity update:', index);
        }


     //update the cost

       let totalQnt = enteredValue ;

        let totalmaterialCost =   parseFloat($('#total_materials_amount').val()) || 0;
        let other_cost_amount = parseFloat($('#other_cost_amount').val()) || 0 ;

        let cost = (totalmaterialCost + other_cost_amount ) / totalQnt ;

        $('#total_items_amount').val(cost.toFixed(2));



    });


    $(document).on('keyup change', 'input[name="notes[]"]', function () {
        const $quantityInput = $(this);
        let enteredValue = parseFloat($quantityInput.val()) || 0;

        // Get the corresponding table row
        const $row = $quantityInput.closest('tr');

        const index = $row.data('item-index'); // Make sure data-item-index is set in your <tr>


        // ✅ Update the items array
        if (typeof items[index] !== 'undefined') {
            items[index]['notes'] = enteredValue;
            console.log(`Item ${index} weight updated to:`, enteredValue);
        } else {
            console.warn('Invalid index for weight update:', index);
        }
    });


    $(document).on('click', '.deleteBtn', function () {
        deleted_index = $(this).data('id')
        console.log(deleted_index);
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function () {
                $('#loader').show();
            },
            // return the result
            success: function (result) {
                $('#deleteItemModal').modal("show");
            },
            complete: function () {
                $('#loader').hide();
            },
            error: function (jqXHR, testStatus, error) {
                console.log(error);
                alert("Page " + href + " cannot open. Error:" + error);
                $('#loader').hide();
            },
            timeout: 8000
        })

    });
    $(document).on('click', '.btnConfirmDelete', function (event) {
        confirmDelete();
    });
    $(document).on('click', '.cancel-modal', function (event) {
        $('#deleteItemModal').modal("hide");
        deleted_index = 0;
    });

    function confirmDelete() {
        console.log('clicked', deleted_index);
        items.splice(deleted_index, 1);
        $('#deleteItemModal').modal("hide");
        setItems();
    }


    document.addEventListener('DOMContentLoaded', function () {
        const table = document.querySelector('.view_table');

        table.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                const inputs = table.querySelectorAll('input:not([type="hidden"]):not([readonly])');
                const currentIndex = Array.from(inputs).indexOf(e.target);

                if (currentIndex > -1 && currentIndex < inputs.length - 1) {
                    e.preventDefault(); // prevent form submit
                    inputs[currentIndex + 1].focus();
                }
            }
        });
    });
</script>
</body>
</html>
