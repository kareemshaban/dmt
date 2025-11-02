<!DOCTYPE html>

@include('layouts.head')


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 8 , 'subSlag' => 81])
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
                            <span class="text-muted fw-light">{{__('main.accounting_department')}} /</span> {{__('main.sales_edit')}}
                        </h4>

                        <button type="button" class="btn btn-primary" id="createButton" style="height: 45px"
                                onclick="valdiateRequest()">
                            {{__('main.save_btn')}}  <span class="tf-icons bx bx-save"></span>&nbsp;
                        </button>

                    </div>



                    <!-- Responsive Table -->
                    <div class="card">
                        <h5 class="card-header">{{__('main.sales_edit')}}</h5>
                        @include('flash-message')
                        <div class="card-content" style="padding-right: 20px ; padding-left: 20px ; padding-bottom: 20px">
                            <form class="center" method="POST" action="{{ route('sales_update') }}"
                                  enctype="multipart/form-data" id="MealForm">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.docNumber') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text" name="bill_number" id="bill_number"
                                                   class="form-control @error('bill_number') is-invalid @enderror"
                                                   placeholder="{{ __('main.docNumber') }}" autofocus required readonly
                                            value="{{$doc -> bill_number}}"/>
                                            @error('bill_number')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                          <input type="hidden" id="id" name="id" value="{{$doc -> id}}" />
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.date') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text"  name="date" id="date"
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

                                    <div class="col-md-4 col-lg-4 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.store') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <select  name="store_id" id="store_id" @if(Config::get('app.locale')=='ar' )
                                                dir="rtl" @endif
                                                     class="form-control search @error('store_id') is-invalid @enderror"  required>
                                                <option value=""> {{__('main.select')}} </option>
                                                @foreach($stores as $store)
                                                    <option value="{{$store -> id}}" @if($store -> id == $doc -> store_id) selected @endif> {{$store -> name  }} </option>

                                                @endforeach

                                            </select>

                                            @error('store_id')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                    <div class="col-md-4 col-lg-4 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.client') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <select  name="client_id" id="client_id" @if(Config::get('app.locale')=='ar' )
                                                dir="rtl" @endif
                                                     class="form-control search @error('client_id') is-invalid @enderror"  required>
                                                <option value=""> {{__('main.select')}} </option>
                                                @foreach($clients as $client)
                                                    <option value="{{$client -> id}}" @if($client -> id == $doc -> client_id) selected @endif> {{$client -> name  }} </option>

                                                @endforeach

                                            </select>

                                            @error('client_id')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.client_phone') }} </label>
                                            <input name="client_phone" id="client_phone" class="form-control @error('client_phone') is-invalid @enderror"
                                                   placeholder="+201XXXXXXXXX" style="direction: ltr" value="{{$client -> phone}}">
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-lg-12 col-sm-12" style="margin-top: 10px">
                                        <div class="form-group">
                                            <label>{{ __('main.notes') }} </label>
                                            <textarea type="text" name="notes" id="notes"
                                                      class="form-control @error('notes') is-invalid @enderror"
                                                      placeholder="{{__('main.notes')}}" autofocus rows="2"> {{$doc -> notes}} </textarea>
                                            @error('notes')
                                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                            @enderror

                                        </div>
                                    </div>

                                </div>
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
                                <div class="row">
                                    <div class="table-responsive  text-nowrap">
                                        <table class="table table-striped table-hover view_table">
                                            <thead>
                                            <tr class="text-nowrap">
                                                <th class="text-center" hidden="hidden">Details_id</th>
                                                <th class="text-center" hidden="hidden">Item_id</th>
                                                <th class="text-center"> {{__('main.item')}}</th>
                                                <th class="text-center">{{ __('main.serial_number') }}</th>
                                                <th class="text-center">{{ __('main.warranty') }}</th>
                                                <th class="text-center"> {{__('main.quantity')}}</th>
                                                <th class="text-center"> {{__('main.price')}}</th>
                                                <th class="text-center"> {{__('main.total')}}</th>
                                                <th class="text-center"> {{__('main.actions')}}</th>
                                            </tr>
                                            </thead>
                                            <tbody id="bond-details">
                                            @foreach($details as  $item)
                                            <tr data-item-index="{{$loop -> index}}">
                                                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="{{$item -> id}}" /> </td>
                                                <td class="text-center" hidden="hidden">
                                                    <input type="hidden" class="form-control" name="item_id[]" value="{{$item -> item_id}}" />
                                                </td>
                                                <td class="text-center">{{$item -> item_code}} -- {{$item -> item_name}}</td>

                                                <td class="text-center">
                                                    <input type="text" class="form-control" name="serial_number[]" value="{{$item -> serial_number}}" />
                                                </td>
                                                <td class="text-center">
                                                    <select class="form-control" name="warranty[]">
                                                        <option value="0" @if($item -> warranty == 0) selected   @endif> {{__('main.1_month')}} </option>
                                                        <option value="1" @if($item -> warranty == 1) selected   @endif> {{__('main.3_months')}} </option>
                                                        <option value="2" @if($item -> warranty == 2) selected   @endif> {{__('main.6_months')}} </option>
                                                        <option value="3" @if($item -> warranty == 3) selected   @endif> {{__('main.1_year')}} </option>
                                                        <option value="4" @if($item -> warranty == 4) selected   @endif> {{__('main.2_years')}} </option>
                                                        <option value="5" @if($item -> warranty == 5) selected   @endif> {{__('main.3_years')}} </option>

                                                    </select>
                                                </td>

                                                <td hidden="hidden">   <input type="number" step="any" readonly class="form-control" name="available_quantity[]" value="{{$item -> available_quantity}}" />  </td>

                                                <td class="text-center"> <input type="number" step="any" class="form-control quantity" name="quantity[]" id="{{"quantity_" . $loop -> index}}" min="1" max="{{$item -> available_quantity}}"  value="{{$item -> quantity}}" /> </td>


                                                <td class="text-center"> <input type="number" step="any" class="form-control price" name="price[]" id="{{"price_" . $loop -> index}}" value="{{$item -> price}}" /> </td>

                                                <td class="text-center"> <input type="number" step="any" class="form-control total" readonly name="total[]" id="{{"total_" . $loop -> index}}" value="{{$item -> total}}" /> </td>
                                                <td class="text-center"> <i class="bx bxs-trash text-danger deleteBtn" style="font-size: 25px; cursor: pointer" data-toggle="tooltip" data-placement="top" title="{{__('main.delete_action')}}" data-id="' + i + '"></i> </td>
                                            </tr>
                                            @endforeach


                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                                <div style="  border-top: solid 3px #eee; margin: 15px auto;border-bottom: solid 3px #eee;">
                                    <h5 class="card-header">{{__('main.totals')}}</h5>

                                </div>

                                  <div class="row" >
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label>{{ __('main.total_items_qnt') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text" name="total_items_qnt" id="total_items_qnt"
                                                   class="form-control @error('total_items_qnt') is-invalid @enderror"
                                                   placeholder="{{ __('main.total_items_qnt') }}" autofocus required readonly value="{{$doc -> total_items_qnt}}"/>
                                            @error('total_items_qnt')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>


                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label>{{ __('main.total') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text" name="billTotal" id="billTotal"
                                                   class="form-control @error('billTotal') is-invalid @enderror"
                                                   placeholder="{{ __('main.total') }}" autofocus required readonly value="{{$doc -> total}}"/>
                                            @error('billTotal')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                      <div class="col-lg-4 col-md-4 col-sm-12">
                                          <div class="form-group">
                                              <label>{{ __('main.shipping') }} </label>
                                              <input type="number" step="any" name="shipping" id="shipping"
                                                     class="form-control @error('shipping') is-invalid @enderror"
                                                     placeholder="{{ __('main.shipping') }}" autofocus required value="{{$doc -> shipping}}"/>
                                              @error('shipping')
                                              <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                              @enderror

                                          </div>
                                      </div>



                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div style="display:  flex ; gap:15px ; width: 100%">
                                        <div class="form-group" style="width: 50%;">
                                            <label>{{ __('main.discount') }} </label>

                                                <input type="number" step="any" name="discount" id="discount"
                                                   class="form-control @error('discount') is-invalid @enderror"
                                                   placeholder="{{ __('main.discount') }}" autofocus value="{{$doc -> discount}}" />

                                        </div>
                                         <div class="form-group" style="width: 50%;">
                                            <label>{{ __('main.discount_percent') }} % </label>

                                                   <input type="number" step="any" name="discount_percent" id="discount_percent"
                                                   class="form-control @error('discount_percent') is-invalid @enderror"
                                                   placeholder="{{ __('main.discount_percent') }}" autofocus value="{{$doc -> discount_percent}}"  />

                                            </div>

                                            @error('discount')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label>{{ __('main.net') }} <span style="font-size: 14px ; color: red">*</span></label>
                                            <input type="text" name="net" id="net"
                                                   class="form-control @error('net') is-invalid @enderror"
                                                   placeholder="{{ __('main.net') }}" autofocus required readonly value="{{$doc -> net}}"/>
                                            @error('net')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                </div>




                            </form>

                        </div>

                    </div>
                    <!--/ Responsive Table -->
                </div>
                <!-- / Content -->
                 @include('admin.Sales.items')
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

@include('admin.Sales.alertModal')
@include('admin.Sales.deleteItemModal')
@include('layouts.footer')

<script>
    const warrantyTranslations = {!! json_encode([
        '1_month'     => __('main.1_month'),
        '3_months'  => __('main.3_months'),
        '6_months'  => __('main.6_months'),
        '1_year'      => __('main.1_year'),
        '2_years'   => __('main.2_years'),
        '3_years'   => __('main.3_years'),
    ], JSON_UNESCAPED_UNICODE) !!};
</script>

<script type="text/javascript">
    var items = [] ;
    var deleted_index = 0 ;
    $(document).ready(function() {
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

        items = @json($details);


  $('#product_search_input').on('input', function () {

               const store = $('#store_id').val();
                if (!store) {
                    toastr.warning("يجب اختيار مخزن قبل البحث عن الأصناف");
                    return;
                }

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
                    data: {q: query , store: store},
                    success: function (response) {
                        console.log(response);
                        // Expecting: response = array of product objects
                        if (response.length > 0) {
                            let html = '';
                            response.forEach(product => {
                                html += `<div class="autocomplete-item" style="padding: 10px; cursor: pointer; border-bottom: 1px solid #eee;" data-id="${product.id}" data-store="${product.store_id}">
                                    ${product.name} <small style="color:#888;">(${product.sku})</small>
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

        $(document).on('click', '.autocomplete-item', function () {
            const name = $(this).text();
            const id = $(this).data('id');
             const store = $(this).data('store');
            $('#product_search_input').val("");
            $('#autocomplete_results').hide().empty();
            if (items.filter(c => c.item_id == id).length > 0) {
                toastr.warning("هذا المنتج تم إضافته من قبل إلي الفاتورة يمكنك زيادة كميته إذا أردت");
                return;

            }
              var allSameMeal = items.every(c => c.store_id == store);
                if (!allSameMeal) {
                    toastr.warning(" جميع الأصناف يجب أن تكون من نفس المخزن");

                    return;
                }





            addItemToTable(id , store);

        });


        $('#client_id').on('change', function() {
            let clientId = $(this).val();
            $.ajax({
                type:'get',
                url:'/suppliers-show' + '/' + clientId,
                dataType: 'json',

                success:function(client){
                    console.log(client);
                    $('#client_phone').val(client.phone);

                },
                error: function (err){
                    $('#client_phone').val("");
                }
            });




        });


    });

   function addItemToTable(id , store) {
        console.log('/items-show' + '/' + id + '/' + store);
        $.ajax({
            type: 'get',
            url: '/items-show' + '/' + id + '/' + store ,
            dataType: 'json',
            success: function (response) {
                console.log(response);
                var item = {
                    'details_id': 0,
                    'store_id': response['store_id'],
                    'item_id': response['id'],
                    'code': response['code'],
                    'sku': response['sku'],
                    'availableQnt': response['total_quantity'],
                    'name': response['name'],
                    'price': response['price'],
                    'quantity': 1,
                    'total': response['price'],
                    'serial_number':'' ,
                    'warranty': 0
                }
                items.push(item);

                console.log(items);

                if (response) {
                    setItems();
                }

            }
        });


    }
    function setItems(){

        var body = document.getElementById('bond-details');
        var html = '' ;
        var translatedText = "{{ __('main.delete_action') }}";
        let index = 0 ;
        let total = 0 ;
        for (let i = 0; i < items.length; i++) {
            index = i + 1;
            let warrantyOptions = [
                '1_month',
                '3_months',
                '6_months',
                '1_year',
                '2_years',
                '3_years'
            ];

            let warrantySelect = '<select class="form-control" name="warranty[]">';
            warrantyOptions.forEach((opt, index) => {
                // Select if stored warranty matches the numeric index
                let selected = (Number(items[i]['warranty']) === index) ? 'selected' : '';
                // Use translation text
                let label = warrantyTranslations[opt] ?? opt;
                warrantySelect += `<option value="${index}" ${selected}>${label}</option>`;
            });
            warrantySelect += '</select>';


            html += '<tr data-item-index="' + i + '">\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="' + items[i]['details_id'] + '" /> </td>\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="item_id[]" value="' + items[i]['item_id'] + '" /> \
                 <input type="hidden" class="form-control" name="item_store_id[]" value="' + items[i]['store_id'] + '" />  \
                </td>\
                <td class="text-center">' + items[i]['sku'] + '--' + items[i]['name'] + '</td>\
                 <td class="text-center">\
                  <input type="text" class="form-control" name="serial_number[]" value="' + (items[i]['serial_number'] ?? '') + '" />\
                 </td>\
                 <td class="text-center">' + warrantySelect + '</td>\
                <td class="text-center" hidden="hidden"> <input type="number" step="any" readonly class="form-control" name="available_quantity[]" value="' + items[i]['availableQnt'] + '" /> </td>\
                <td class="text-center"> <input type="number" step="any" class="form-control quantity" name="quantity[]" id="quantity_' + i + '" min="1" max="' + items[i]['availableQnt'] + '" value="' + items[i]['quantity'] + '" /> </td>\
                <td class="text-center"> <input type="number" step="any" class="form-control price" name="price[]" id="price_' + i + '" value="' + items[i]['price'] + '" /> </td>\
                <td class="text-center"> <input type="number" step="any" class="form-control total" readonly name="total[]" id="total_' + i + '" value="' + items[i]['total'] + '" /> </td>\
                <td class="text-center"> <i class="bx bxs-trash text-danger deleteBtn" style="font-size: 25px; cursor: pointer" data-toggle="tooltip" data-placement="top" title="' + translatedText + '" data-id="' + i + '"></i> </td>\
            </tr>';
            total += Number(items[i]['total']);
        }
       console.log(total);

        body.innerHTML = html ;
        $('#billTotal').val(total);
        $('#discount').val(0);
        $('#net').val(total);
        $('#shipping').val(0);

    }

    function valdiateRequest(){
        var msg = '' ;
        if($('#bill_number').val() == ""){
            msg =  'حقل رقم المستند مطلوب' ;
            toastr.warning(msg);
            return;
        }

        if($('#store_id').val() == ""){
            msg =  'حقل المخزن مطلوب ' ;
            toastr.warning(msg);
            return;
        }

        if($('#client_id').val() == ""){
            msg =  'حقل العميل مطلوب';
            toastr.warning(msg);
            return;
        }

        if( items.length ==  0){
            msg =  'يجب إضافة أصناف إلي تفاصيل الصنف' ;
            toastr.warning(msg);
            return;
        }


        const allQuantitiesValid = items.every(item => item.quantity && parseFloat(item.quantity) > 0);

        if( !allQuantitiesValid){
            msg =  'يجب تحديد الكمية المباعة من كل الأصناف ويجب ان تكون اكبر من 0'  ;
            toastr.warning(msg);
            return;
        }



            $('#MealForm').submit();
    }
    function showalert(msg){

        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                $('#confirmModal').modal("show");
                $(" #msg").html( msg.replace(/\n/g, "<br>") );
                $(".modal-body #post").hide();
                $(".modal-body #agree_btn").show();
            },
            complete: function() {
                $('#loader').hide();
            },
            error: function(jqXHR, testStatus, error) {
                console.log(error);
                alert("Page " + href + " cannot open. Error:" + error);
                $('#loader').hide();
            },
            timeout: 8000
        })

    }
    $(document).on('click', '.submit-btn', function(event) {
        $('#confirmtModal').modal("hide");
    });


      $(document).on('keyup change', 'input[name="quantity[]"]', function () {
        const $quantityInput = $(this);
        let enteredValue = parseFloat($quantityInput.val()) || 0;

        // Get the corresponding table row
        const $row = $quantityInput.closest('tr');
        const maxAvailable = parseFloat($row.find('input[name="available_quantity[]"]').val());
        const index = $row.data('item-index'); // Ensure <tr data-item-index="...">

        // Validation: not more than available
        if (enteredValue > maxAvailable) {
            enteredValue = maxAvailable;
            $quantityInput.val(maxAvailable);
            showalert('عفوا لا يمكن ان تتخطي الكمية المباعة الكمية المتاحة في المخزن');
        }

        // Validation: not less than 1
        if (enteredValue < 1) {
            enteredValue = 1;
            $quantityInput.val(1);
        }

        // ✅ Update the items array
        if (typeof items[index] !== 'undefined') {
            items[index]['quantity'] = enteredValue;

            // Get the unit price

            const price = parseFloat($row.find('input[name="price[]"]').val()) || 0;

            // Calculate total
            const total = enteredValue * price;
            items[index]['total'] = total;
            $row.find('input[name="total[]"]').val(total.toFixed(2));


            console.log(`Item ${index} quantity updated to:`, enteredValue);

        } else {
            console.warn('Invalid index for quantity update:', index);
        }

     calcTotals();
    });



    $(document).on('keyup change', 'input[name="price[]"]', function () {
        const $quantityInput = $(this);
        let enteredValue = parseFloat($quantityInput.val()) || 0;

        // Get the corresponding table row
        const $row = $quantityInput.closest('tr');

        const index = $row.data('item-index'); // Make sure data-item-index is set in your <tr>

        // ✅ Update the items array
        if (typeof items[index] !== 'undefined') {
            items[index]['price'] = enteredValue;
            console.log(`Item ${index} price updated to:`, enteredValue);

            const quantity = parseFloat($row.find('input[name="quantity[]"]').val()) || 0;

            const total = enteredValue * quantity;
            items[index]['total'] = total;
            $row.find('input[name="total[]"]').val(total.toFixed(2));



        } else {
            console.warn('Invalid index for price update:', index);
        }

        calcTotals();
    });


    $(document).on('click','.deleteBtn',function () {
         deleted_index = $(this).data('id')
        console.log(deleted_index);
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                $('#deleteItemModal').modal("show");
            },
            complete: function() {
                $('#loader').hide();
            },
            error: function(jqXHR, testStatus, error) {
                console.log(error);
                alert("Page " + href + " cannot open. Error:" + error);
                $('#loader').hide();
            },
            timeout: 8000
        })

    });
    $(document).on('click', '.btnConfirmDelete', function(event) {
        confirmDelete();
    });
    $(document).on('click', '.cancel-modal', function(event) {
        $('#deleteItemModal').modal("hide");
        deleted_index = 0 ;
    });
    function confirmDelete(){
        console.log('clicked' , deleted_index);
        items.splice(deleted_index , 1);
        $('#deleteItemModal').modal("hide");
        setItems();
    }

    $(document).on('click', '.agree_btn', function(event) {
        $('#confirmModal').modal("hide");
    });

    function calcTotals(){
        let totalSum = 0;

        $('input[name="total[]"]').each(function () {
            const value = parseFloat($(this).val()) || 0;
            totalSum += value;
        });

        $('#billTotal').val(totalSum);

        let shipping = parseFloat($('#shipping').val()) || 0;

        var discount = Number($('#discount').val());

        $('#net').val(totalSum + shipping - discount);
    }

  $(document).on('change keyup', '#discount', function () {
    // Get bill total and discount
    let billTotal = parseFloat($('#billTotal').val()) || 0;
    let discount = parseFloat($(this).val()) || 0;

      let shipping = parseFloat($('#shipping').val()) || 0;


    // Calculate net total
      let net = billTotal + shipping - discount;
    if (net < 0) net = 0;

    // Set net value
    $('#net').val(net.toFixed(2));

    // Calculate and display discount percentage
    let discountPercent = 0;
    if (billTotal > 0) {
        discountPercent = (discount / billTotal) * 100;
    }

    $('#discount_percent').val(discountPercent.toFixed(2));
});

$(document).on('change keyup', '#discount_percent', function () {
    // Get bill total and discount percent
    let billTotal = parseFloat($('#billTotal').val()) || 0;
    let discountPercent = parseFloat($(this).val()) || 0;
    let shipping = parseFloat($('#shipping').val()) || 0;

    // Clamp discount percent between 0 and 100
    if (discountPercent < 0) discountPercent = 0;
    if (discountPercent > 100) discountPercent = 100;

    // Calculate discount amount and net
    let discount = (discountPercent / 100) * billTotal;
    let net = billTotal + shipping - discount;

    // Set values
    $('#discount').val(discount.toFixed(2));
    $('#net').val(net.toFixed(2));
});

$(document).on('change keyup', '#shipping', function () {
        // Get bill total and discount
        let billTotal = parseFloat($('#billTotal').val()) || 0;
        let discount = parseFloat($('#discount').val()) || 0;
        let shipping = parseFloat($(this).val()) || 0;

        // Calculate net total
        let net = billTotal + shipping - discount;
        if (net < 0) net = 0;

        // Set net value
        $('#net').val(net.toFixed(2));

        // Calculate and display discount percentage
        let discountPercent = 0;
        if (billTotal > 0) {
            discountPercent = (discount / billTotal) * 100;
        }

        $('#discount_percent').val(discountPercent.toFixed(2));
    });

</script>
</body>
</html>
