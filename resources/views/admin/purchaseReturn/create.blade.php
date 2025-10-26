<!DOCTYPE html>
@include('layouts.head')

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        @include('layouts.sidebar', ['slag' => 17, 'subSlag' => 172])

        <div class="layout-page">
            @include('layouts.nav')

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Page Heading -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold">
                            <span class="text-muted fw-light">{{ __('main.purchase_department') }} /</span>
                            {{ __('main.create_purchase_return') }}
                        </h4>
                        <button type="button" class="btn btn-primary" id="createButton" onclick="valdiateRequest()">
                            {{ __('main.save_btn') }} <span class="tf-icons bx bx-save"></span>
                        </button>
                    </div>

                    <!-- Main Card -->
                    <div class="card">
                        <h5 class="card-header">{{ __('main.create_purchase_return') }}
                            <span class="badge bg-warning"  style="cursor: pointer" onclick="toggleInvoiceSummary()">  {{$purchase -> bill_number}}</span>
                        </h5>
                        @include('flash-message')

                        <div class="card-body">
                            <form method="POST" action="{{ route('return-purchase-store') }}" enctype="multipart/form-data" id="MealForm">
                                @csrf

                                <!-- Basic Info -->
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('main.docNumber') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="bill_number" id="bill_number"
                                               class="form-control @error('bill_number') is-invalid @enderror"
                                               placeholder="{{ __('main.docNumber') }}" readonly required>
                                        @error('bill_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <input type="hidden" value="{{$purchase -> id}}" id="purchase_id" name="purchase_id">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('main.date') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="date" id="date"
                                               class="form-control date @error('date') is-invalid @enderror" required>
                                        @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('main.store') }} <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text"  readonly value="{{$purchase -> store_name}}" >
                                        <input class="form-control" type="hidden" id="store_id" name="store_id" readonly value="{{$purchase -> store_id}}" >

                                        @error('store_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('main.supplier') }} <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text"  readonly value="{{$purchase -> client_name}}" >
                                        <input class="form-control" type="hidden" id="supplier_id" name="supplier_id" readonly value="{{$purchase -> supplier_id}}" >
                                        @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">{{ __('main.notes') }}</label>
                                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="2"></textarea>
                                        @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Items Table -->
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover view_table">
                                        <thead class="table-light">
                                        <tr class="text-center">
                                            <th hidden>Details_id</th>
                                            <th hidden>Item_id</th>
                                            <th class="text-center">{{ __('main.item') }}</th>
                                            <th class="text-center">{{ __('main.quantity') }}</th>
                                            <th class="text-center">{{ __('main.returned_quantity') }}</th>
                                            <th class="text-center">{{ __('main.price') }}</th>
                                            <th class="text-center">{{ __('main.total') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody id="bond-details">
                                          @foreach($purchaseDetails as $detail)
                                              <tr data-item-index="{{$loop -> index}}">
                                                  <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="0" /> </td>
                                                  <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="material_id[]" value="{{$detail -> material_id}}" />
                                                  </td>
                                                  <td class="text-center"> {{$detail -> material_name}} <small style="color:#888;">({{$detail -> material_code}})</small></td>
                                                  <td class="text-center">
                                                      <input type="number" step="any" class="form-control" readonly name="original_quantity[]" id="original_quantity_ . {{$loop -> index}}" min="1" value="{{$detail -> quantity}}" style="width: 120px; text-align: center; margin: auto " />
                                                  </td>
                                                  <td class="text-center">
                                                      <input type="number" step="any" class="form-control quantity" name="returnedQuantity[]" id="returnedQuantity . {{$loop -> index}}" min="0"  max="{{$detail -> quantity - $detail ->returnedQuantity}}" value="0" style="width: 120px; text-align: center; margin: auto " />
                                                  </td>
                                                  <td class="text-center"> <input type="number" readonly step="any" class="form-control price" name="price[]" id="price_ . {{$loop -> index}}" value="{{$detail -> price}}" style="width: 120px; margin: auto ;text-align: center;" /> </td>
                                                  <td class="text-center"> <input type="number" step="text" class="form-control total" readonly name="total[]" id="total_. {{$loop -> index}}" value="0" style="width: 150px; margin: auto ; text-align: center;"  /> </td>
                                              </tr>

                                          @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Totals -->
                                <div class="border-top border-bottom py-3 mb-4">
                                    <h5 class="card-header">{{ __('main.totals') }}</h5>
                                </div>

                                <div class="row g-3">

                                    <div class="col-lg-4 col-md-6">
                                        <label class="form-label">{{ __('main.total_returned') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="net" id="net" class="form-control" readonly required>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @include('layouts.footer_design')
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>

    <!-- Invoice Summary Modal -->
  @include('admin.purchaseReturn.summary')



    <div class="layout-overlay layout-menu-toggle"></div>
</div>

@include('admin.purchaseReturn.alertModal')
@include('admin.purchaseReturn.deleteItemModal')
@include('layouts.footer')

<script >


    var items = [] ;
    var deleted_index = 0 ;
    $(document).ready(function() {

        items = @json($purchaseDetails);

        $.ajax({
            type:'get',
            url:'/return-purchase-code',
            dataType: 'json',

            success:function(code){

                $("#bill_number").val(code);
            }
        });

    });



    $(document).on('click', '.submit-btn', function(event) {
        $('#confirmtModal').modal("hide");
    });


    $(document).on('keyup change', 'input[name="returnedQuantity[]"]', function () {
        const $quantityInput = $(this);
        let enteredValue = parseFloat($quantityInput.val()) || 0;

        // Get the corresponding table row
        const $row = $quantityInput.closest('tr');
        const index = $row.data('item-index'); // Ensure <tr data-item-index="...">

        // Get max quantity (original - already returned)
        const maxQty = parseFloat($row.find('input[name="original_quantity[]"]').val()) || 0;

        // Validate upper bound
        if (enteredValue > maxQty) {
            enteredValue = maxQty;
            $quantityInput.val(maxQty);
            toastr.warning(`الكمية المرتجعة لا يمكن أن تتجاوز الكمية الأصلية (${maxQty})`);
        }

        // Validate lower bound
        if (enteredValue < 1) {
            enteredValue = 1;
            $quantityInput.val(1);
        }

        // ✅ Update the items array
        if (typeof items[index] !== 'undefined') {
            items[index]['returnedQuantity'] = enteredValue;

            const price = parseFloat($row.find('input[name="price[]"]').val()) || 0;
            const total = enteredValue * price;

            items[index]['total'] = total;
            $row.find('input[name="total[]"]').val(total.toFixed(2));

            console.log(`Item ${index} quantity updated to:`, enteredValue);
        } else {
            console.warn('Invalid index for quantity update:', index);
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


        $('#net').val(totalSum);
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
      //  console.log(items);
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


        const hasAtLeastOneQuantity = items.some(item => item.returnedQuantity && parseFloat(item.returnedQuantity) > 0);
        if( !hasAtLeastOneQuantity){
            msg =  'يجب تحديد الكمية المرتجعة من صنف واحد علي الأقل ويجب ان تكون اكبر من 0'  ;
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


    function toggleInvoiceSummary() {


        // Show the modal
        const summaryModal = new bootstrap.Modal(document.getElementById('invoiceSummaryModal'));
        summaryModal.show();
    }

</script>
</body>
</html>
