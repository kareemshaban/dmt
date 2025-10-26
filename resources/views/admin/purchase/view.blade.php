<!DOCTYPE html>
@include('layouts.head')

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        @include('layouts.sidebar', ['slag' => 17, 'subSlag' => 171])

        <div class="layout-page">
            @include('layouts.nav')

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Page Heading -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold">
                            <span class="text-muted fw-light">{{ __('main.purchase_department') }} /</span>
                            {{ __('main.view_purchase') }}
                        </h4>
                        <a href="{{route('purchase-print' , $invoice -> id)}}" target="_blank">
                            <button type="button" class="btn btn-primary" id="createButton" >
                                {{ __('main.print') }} <span class="tf-icons bx bx-save"></span>
                            </button>
                        </a>

                    </div>

                    <!-- Main Card -->
                    <div class="card">
                        <h5 class="card-header">{{ __('main.view_purchase') }}</h5>


                        <div class="card-body">


                                <!-- Basic Info -->
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('main.docNumber') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="bill_number" id="bill_number"
                                               class="form-control @error('bill_number') is-invalid @enderror"
                                               placeholder="{{ __('main.docNumber') }}" readonly required value="{{$invoice ->bill_number }}">
                                        @error('bill_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <input type="hidden" id="id" name="id" value="{{$invoice -> id}}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('main.date') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="date" id="date" value="{{\Carbon\Carbon::parse($invoice ->date ) -> format('d-m-Y')}}"
                                               class="form-control date @error('date') is-invalid @enderror" required readonly>
                                        @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('main.store') }} <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="store_id" name="store_id" value="{{$invoice -> store_name}}" readonly>
                                        @error('store_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('main.supplier') }} <span class="text-danger">*</span></label>
                                        <input type="text" id="supplier_id"  class="form-control" name="supplier_id" value="{{$invoice -> client_name}}" readonly>
                                        @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">{{ __('main.notes') }}</label>
                                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="2" readonly>{{$invoice -> notes}}</textarea>
                                        @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Product Search -->


                                <!-- Items Table -->
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover view_table">
                                        <thead class="table-light">
                                        <tr class="text-center">
                                            <th hidden>Details_id</th>
                                            <th hidden>Item_id</th>
                                            <th class="text-center">{{ __('main.item') }}</th>
                                            <th class="text-center">{{ __('main.serial_number') }}</th>

                                            <th class="text-center">{{ __('main.quantity') }}</th>
                                            <th class="text-center">{{ __('main.price') }}</th>
                                            <th class="text-center">{{ __('main.total') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody id="bond-details">
                                        @foreach($details as $detail)
                                            <tr data-item-index="{{$loop -> index}}">
                                                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="{{$detail -> id}}" /> </td>
                                                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="material_id[]" value="{{$detail -> material_id}}" />
                                                </td>
                                                <td class="text-center"> {{$detail -> material_name}} <small style="color:#888;">({{$detail -> material_code}})</small></td>
                                                <td class="text-center"> <input type="text" class="form-control" name="serial_number[]" value="{{$detail -> serial_number}}" readonly /> </td>
                                                <td class="text-center">
                                                    <input readonly type="number" step="any" class="form-control quantity" name="quantity[]" id="quantity_ . {{$loop -> index}}" min="1" value="{{$detail -> quantity}}" style="width: 120px; text-align: center; margin: auto " />
                                                </td>
                                                <td  class="text-center"> <input readonly type="number" step="any" class="form-control price" name="price[]" id="price_ . {{$loop -> index}}" value="{{$detail -> price}}" style="width: 120px; margin: auto ;text-align: center;" /> </td>
                                                <td class="text-center"> <input type="number" step="text" class="form-control total" readonly name="total[]" id="total_. {{$loop -> index}}" value="{{$detail -> total}}" style="width: 150px; margin: auto ; text-align: center;"  /> </td>
                                            </tr>

                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Totals -->
                                <div class="border-top border-bottom py-3 mb-4">
                                    <h5 class="card-header">{{ __('main.totals') }}</h5>
                                </div>

                            <div class="row" >
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label>{{ __('main.total_items_qnt') }} <span style="font-size: 14px ; color: red">*</span></label>
                                        <input type="text" name="total_items_qnt" id="total_items_qnt"
                                               class="form-control @error('total_items_qnt') is-invalid @enderror"
                                               placeholder="{{ __('main.total_items_qnt') }}" autofocus required readonly value="{{$invoice -> total_items_qnt}}"/>
                                        @error('total_items_qnt')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror

                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label>{{ __('main.total') }} <span style="font-size: 14px ; color: red">*</span></label>
                                        <input type="text" name="billTotal" id="billTotal"
                                               class="form-control @error('billTotal') is-invalid @enderror"
                                               placeholder="{{ __('main.total') }}" autofocus required readonly value="{{$invoice -> total}}"/>
                                        @error('billTotal')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror

                                    </div>
                                </div>



                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div style="display:  flex ; gap:15px">
                                        <div class="form-group">
                                            <label>{{ __('main.discount') }} </label>

                                            <input type="number" step="any" name="discount" id="discount"
                                                   class="form-control @error('discount') is-invalid @enderror"
                                                   placeholder="{{ __('main.discount') }}" autofocus readonly value="{{$invoice -> discount}}" />

                                        </div>
                                        <div class="form-group">
                                            <label>{{ __('main.discount_percent') }} % </label>

                                            <input type="number" step="any" name="discount_percent" id="discount_percent"
                                                   class="form-control @error('discount_percent') is-invalid @enderror"
                                                   placeholder="{{ __('main.discount_percent') }}" autofocus readonly value="{{$invoice -> discount_percent}}"  />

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
                                               placeholder="{{ __('main.net') }}" autofocus required readonly value="{{$invoice -> net}}"/>
                                        @error('net')
                                        <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                @include('layouts.footer_design')
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>

    <div class="layout-overlay layout-menu-toggle"></div>
</div>

@include('admin.purchase.alertModal')
@include('admin.purchase.deleteItemModal')
@include('layouts.footer')

<script >


    var items = [] ;
    var deleted_index = 0 ;
    $(document).ready(function() {

        items = @json($details);

        $('#product_search_input').on('input', function() {


            const query = $(this).val().trim();


            if (query.length < 2) {
                $('#autocomplete_results').hide().empty();
                return;
            }

            // Show loading state (optional)
            $('#autocomplete_results').html('<div style="padding:10px;">Searching...</div>').show();

            $.ajax({
                url: '/search-material', // Replace with your actual endpoint
                method: 'GET',
                data: {q: query },
                success: function (response) {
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
        $(document).on('click', '.autocomplete-item', function() {
            const name = $(this).text();
            const id = $(this).data('id');
            $('#product_search_input').val("");
            $('#autocomplete_results').hide().empty();
            if(items.filter(c=> c.material_id == id).length >  0){
                toastr.warning("هذا المنتج تم إضافته من قبل إلي الفاتورة يمكنك زيادة كميته إذا أردت");
                return ;

            }
            addItemToTable(id);

        });



    });

    function addItemToTable(id){
        $.ajax({
            type:'get',
            url:'material-show' + '/' + id ,
            dataType: 'json',
            success:function(response){
                console.log(response);
                var item = {
                    'details_id': 0 ,
                    'material_id': response['id'],
                    'code': response['code'],
                    'name': response['name'],
                    'quantity': 1 ,
                    'price': response['price'],
                    'total': response['price'],
                }
                items.push(item);

                if(response){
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
            html += '<tr data-item-index="' + i + '">\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="' + items[i]['details_id'] + '" /> </td>\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="material_id[]" value="' + items[i]['material_id'] + '" /> \
                </td>\
               <td class="text-center"> ' + items[i].name + ' <small style="color:#888;">(' + items[i].code + ')</small></td>\
               <td class="text-center">\
                <div style="display: inline-flex; align-items: center; gap: 5px; justify-content: center;">\
            <input type="number" step="any" class="form-control quantity" name="quantity[]" id="quantity_' + i + '" min="1" value="' + items[i]['quantity'] + '" style="width: 120px; text-align: center;" />\
        </div>\
        </td>\
                <td class="text-center"> <input type="number" step="any" class="form-control price" name="price[]" id="price_' + i + '" value="' + items[i]['price'] + '" style="width: 120px; margin: auto ;text-align: center;" /> </td>\
                <td class="text-center"> <input type="number" step="text" class="form-control total" readonly name="total[]" id="total_' + i + '" value="' + items[i]['total'] + '" style="width: 150px; margin: auto ; text-align: center;"  /> </td>\
                <td class="text-center"> <i class="bx bxs-trash text-danger deleteBtn" style="font-size: 25px; cursor: pointer" data-toggle="tooltip" data-placement="top" title="' + translatedText + '" data-id="' + i + '"></i> </td>\
            </tr>';
            total += Number(items[i]['total']);
        }
        console.log(total);

        body.innerHTML = html ;
        $('#billTotal').val(total);
        $('#discount').val(0);
        $('#net').val(total);


    }


    $(document).on('click', '.submit-btn', function(event) {
        $('#confirmtModal').modal("hide");
    });

    $(document).on('keyup change', 'input[name="quantity[]"]', function () {
        const $quantityInput = $(this);
        let enteredValue = parseFloat($quantityInput.val()) || 0;

        // Get the corresponding table row
        const $row = $quantityInput.closest('tr');
        const index = $row.data('item-index'); // Ensure <tr data-item-index="...">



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

        Swal.fire({
            title: 'حذف الصنف من الفاتورة',
            text: 'هل انت متأكد من حذف الصنف من تفاصيل الفاتورة ؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'نعم , متأكد',
            cancelButtonText: 'لا , تراجع'
        }).then((result) => {
            if (result.isConfirmed) {
                // Proceed with deletion or any other logic
                confirmDelete();
            }
        });

    });

    function confirmDelete(){
        console.log('clicked' , deleted_index);
        items.splice(deleted_index , 1);
        setItems();
    }


    function calcTotals(){
        let totalSum = 0;

        $('input[name="total[]"]').each(function () {
            const value = parseFloat($(this).val()) || 0;
            totalSum += value;
        });

        $('#billTotal').val(totalSum);
        var discount = Number($('#discount').val());

        $('#net').val(totalSum - discount);
    }

    $(document).on('change keyup', '#discount', function () {
        // Get bill total and discount
        let billTotal = parseFloat($('#billTotal').val()) || 0;
        let discount = parseFloat($(this).val()) || 0;

        // Calculate net
        let net = billTotal - discount;
        if (net < 0) net = 0; // Optional: prevent negative net

        // Set net value
        $('#net').val(net.toFixed(2)); // If it's an input
        // Or use: $('#netTotal').text(net.toFixed(2)); // if it's a <span>
    });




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

        if($('#supplier_id').val() == ""){
            msg =  'حقل المورد مطلوب';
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
            msg =  'يجب تحديد الكمية المشتراة من كل الأصناف ويجب ان تكون اكبر من 0'  ;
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

</script>
</body>
</html>
