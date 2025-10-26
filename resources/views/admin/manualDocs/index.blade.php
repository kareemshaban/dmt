<!DOCTYPE html>

@include('layouts.head')


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 13 , 'subSlag' => 131])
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
                            <span class="text-muted fw-light">{{__('main.accounting_department')}} /</span> {{__('main.manual_docs')}}
                        </h4>
                        @can('page-access', [17, 'edit'])
                        <button type="button" class="btn btn-primary"  id="createButton" style="height: 45px">
                            {{__('main.add_new')}}  <span class="tf-icons bx bx-plus"></span>&nbsp;
                        </button>
                        @endcan

                    </div>



                    <!-- Responsive Table -->
                    <div class="card">
                        <h5 class="card-header">{{__('main.manual_docs')}}</h5>
                        @include('flash-message')
                        <div class="table-responsive  text-nowrap">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr class="text-nowrap">
                                    <th class="text-center">#</th>
                                    <th class="text-center"> {{__('main.docNumber')}}</th>
                                    <th class="text-center">{{__('main.date')}}</th>
                                    <th class="text-center">{{__('main.document_type')}}</th>
                                    <th class="text-center">{{__('main.debitor')}}</th>
                                    <th class="text-center">{{__('main.creditor')}}</th>
                                    <th class="text-center">{{__('main.amount')}}</th>
                                    <th class="text-center">{{__('main.doc_state')}}</th>
                                    <th class="text-center">{{__('main.actions')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($docs as $doc)
                                    <tr>
                                        <th scope="row" class="text-center">{{$loop -> index +1}}</th>
                                        <td class="text-center">{{$doc -> bill_number}}</td>
                                        <td class="text-center">{{\Carbon\Carbon::parse($doc -> date) -> format('d-m-Y')  }}</td>
                                        <td class="text-center">
                                           @if($doc -> document_type == "client_to_safe")
                                                <span class="badge bg-warning">{{__('main.client_to_safe')}}</span>
                                            @elseif($doc -> document_type == "safe_to_client")
                                                <span class="badge bg-success">{{__('main.safe_to_client')}}</span>
                                            @endif

                                        </td>
                                        <td class="text-center">
                                            (  @if($doc -> document_type == "client_to_safe")
                                                <span class="badge bg-danger">{{__('main.safe')}}</span>
                                            @elseif($doc -> document_type == "safe_to_client")
                                                <span class="badge bg-danger">{{__('main.cliebt')}}</span>
                                            @endif )
                                            <br>
                                            {{$doc -> debitor_name}}
                                        </td>
                                        <td class="text-center">
                                              ( @if($doc -> document_type == "client_to_safe")
                                                <span class="badge bg-success">{{__('main.client')}}</span>
                                            @elseif($doc -> document_type == "safe_to_client")
                                                <span class="badge bg-success">{{__('main.safe')}}</span>
                                            @endif )
                                            <br>
                                            {{$doc -> creditor_name}}

                                        </td>
                                        <td class="text-center">{{$doc -> amount}}</td>
                                        <td class="text-center">

                                            @if($doc -> state == 0)
                                                <span class="badge bg-warning">{{__('main.doc_state0')}}</span>
                                            @elseif($doc -> state == 1)
                                                <span class="badge bg-success">{{__('main.doc_state1')}}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">

                                                <div style="display: flex ; gap: 10px ; justify-content: center ">
                                                    @if($doc -> state == 0)
                                                        @can('page-access', [17, 'edit'])
                                                        <i class='bx bxs-edit-alt text-success editBtn' data-toggle="tooltip" data-placement="top" title="{{__('main.edit_action')}}"
                                                           id="{{$doc -> id}}" style="font-size: 25px ; cursor: pointer"></i>
                                                        <i class='bx bxs-trash text-danger deleteBtn' data-toggle="tooltip" data-placement="top" title="{{__('main.delete_action')}}"
                                                           id="{{$doc -> id}}" style="font-size: 25px ; cursor: pointer"></i>
                                                        <i class='bx bxs-cloud-upload text-primary postBtn' data-toggle="tooltip" data-placement="top" title="{{__('main.post_doc_action')}}"
                                                           data-id="{{$doc -> id}}" style="font-size: 25px ; cursor: pointer"></i>

                                                    @endcan
                                                        @else

                                                        <i class='bx bxs-show text-primary viewBtn' data-toggle="tooltip" data-placement="top" title="{{__('main.view_action')}}"
                                                           data-id="{{$doc -> id}}" style="font-size: 25px ; cursor: pointer"></i>
                                                        <a href="{{ route('manualDoc_print', $doc->id) }}" target="_blank">
                                                            <i class='bx bx-printer text-primary' data-toggle="tooltip" data-placement="top" title="{{__('main.print_action')}}"
                                                               style="font-size: 25px ; cursor: pointer"></i>
                                                          </a>

                                                         <i class='bx bx-x text-danger unPostBtn' data-toggle="tooltip" data-placement="top" title="{{__('main.unpost_action')}}"
                                                           data-id="{{$doc -> id}}" style="font-size: 25px ; cursor: pointer"> </i>
                                                    @endif


                                                </div>

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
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

@include('admin.manualDocs.create')
@include('admin.manualDocs.view')
@include('admin.manualDocs.deleteModal')
@include('layouts.footer')
<script type="text/javascript">
    var id = 0 ;

      let safes = @json($safes);
      let clients = @json($clients);
      let suppliers = @json($suppliers);


    $(document).on('click', '#createButton', function (event) {
        console.log('clicked');
        id = 0;
        event.preventDefault();
        let href = $(this).attr('data-attr');

        $.ajax({
            type:'get',
            url:'/manualDoc-getCode',
            dataType: 'json',
            success:function(code){
                $.ajax({
                    url: href,
                    beforeSend: function () {
                        $('#loader').show();
                    },
                    // return the result
                    success: function (result) {
                        $('#createModal').modal("show");
                        $(".modal-body #id").val(0);
                        $(".modal-body #bill_number").val(code);
                        $(".modal-body #document_type").val("");
                        $(".modal-body #creditor_id").val("");
                        $(".modal-body #amount").val("0");
                        $(".modal-body #debitor_id").val("0");
                        $(".modal-body #notes").val("");

                        var translatedText = "{{ __('main.newData') }}";
                        $(".modelTitle").html(translatedText);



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

        });

    });
    $(document).on('click', '.editBtn', function(event) {
        let id = event.currentTarget.id ;
        console.log(id);
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            type:'get',
            url:'/getManualDoc' + '/' + id,
            dataType: 'json',

            success:function(response){
                console.log(response);
                if(response){
                    let href = $(this).attr('data-attr');
                    $.ajax({
                        url: href,
                        beforeSend: function() {
                            $('#loader').show();
                        },
                        // return the result
                        success: function(result) {

                            var date = new Date(response.date);
                            var day = date.getDate(),
                                month = date.getMonth() + 1,
                                year = date.getFullYear();

                            month = (month < 10 ? "0" : "") + month;
                            day = (day < 10 ? "0" : "") + day;
                            var start_date = year + "-" + month + "-" + day ;

                            $('#createModal').modal("show");
                            $(".modal-body #bill_number").val( response.bill_number );
                            $(".modal-body #date").val( start_date );
                            $(".modal-body #document_type").val( response.document_type );
                            $(".modal-body #amount").val( response.amount );
                            $(".modal-body #notes").val( response.notes );
                            $(".modal-body #id").val(response.id);




                                    function updateChoices(instance, items) {
                                        if (!instance) {
                                            console.warn('Choices instance not found');
                                            return;
                                        }
                                        // Clear current options
                                        instance.clearChoices();

                                        // Add new options
                                        instance.setChoices(
                                            items.map(item => ({
                                                value: item.id.toString(),
                                                label: item.name
                                            })),
                                            'value',
                                            'label',
                                            true // replaceChoices
                                        );
                                    }

                                    if (response.document_type === 'client_to_safe') {
                                        // Client is creditor, Safe is debitor
                                        updateChoices(choicesInstances['debitor_id'], safes);
                                        updateChoices(choicesInstances['creditor_id'], clients);
                                    } else if (response.document_type === 'safe_to_client') {
                                        // Safe is creditor, Client is debitor
                                        updateChoices(choicesInstances['debitor_id'], suppliers);
                                        updateChoices(choicesInstances['creditor_id'], safes);
                                    } else {
                                        // Clear both if no valid type selected
                                        choicesInstances['debitor_id'].clearChoices();
                                        choicesInstances['creditor_id'].clearChoices();
                                    }


                                    setTimeout(() => {
                                        const debitor_id = response.debitor_id?.toString();
                                        const creditor_id = response.creditor_id?.toString();

                                        const debitorSelect = choicesInstances['debitor_id'];
                                        const creditorSelect = choicesInstances['creditor_id'];

                                        // Optional: log available values
                                        console.log('debitor choices:', debitorSelect._store.choices.map(c => c.value));
                                        console.log('Trying to select debitor_id:', debitor_id);

                                        if (debitor_id) debitorSelect.setChoiceByValue(debitor_id);
                                        if (creditor_id) creditorSelect.setChoiceByValue(creditor_id);
                                    }, 100);


                            var translatedText = "{{ __('main.editData') }}";
                            $(".modelTitle").html(translatedText);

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
                } else {

                }
            }
        });
    });
    $(document).on('click', '.viewBtn', function(event) {
        let id = $(this).data('id') ;
        console.log(id);
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            type:'get',
            url:'/getManualDoc' + '/' + id,
            dataType: 'json',

            success:function(response){
                console.log(response);
                if(response){
                    let href = $(this).attr('data-attr');
                    $.ajax({
                        url: href,
                        beforeSend: function() {
                            $('#loader').show();
                        },
                        // return the result
                        success: function(result) {

                            var date = new Date(response.date);
                            var day = date.getDate(),
                                month = date.getMonth() + 1,
                                year = date.getFullYear();

                            month = (month < 10 ? "0" : "") + month;
                            day = (day < 10 ? "0" : "") + day;
                            var start_date = year + "-" + month + "-" + day ;

                            console.log('Document Type:', clients);

                                    // Clear existing options










                            $('#viewModal').modal("show");

                        if (response.document_type === 'client_to_safe') {
    // Client is creditor, Safe is debitor

                                    const debitorSelect = document.querySelector('#viewModal #debitor_id');
                                    const creditorSelect = document.querySelector('#viewModal #creditor_id');

                                    // Clear old options
                                    debitorSelect.innerHTML = '<option value="">Select a debitor</option>';
                                    creditorSelect.innerHTML = '<option value="">Select a creditor</option>';

                                    safes.forEach(safe => {
                                        const option = document.createElement('option');
                                        option.value = safe.id;
                                        option.textContent = safe.name;
                                        debitorSelect.appendChild(option);
                                    });

                                    clients.forEach(client => {
                                        const option = document.createElement('option');
                                        option.value = client.id;
                                        option.textContent = client.name;
                                        creditorSelect.appendChild(option);
                                    });

                                } else if (response.document_type === 'safe_to_client') {
                                    // Safe is creditor, Client is debitor

                                    const debitorSelect = document.querySelector('#viewModal #debitor_id');
                                    const creditorSelect = document.querySelector('#viewModal #creditor_id');

                                    // Clear old options
                                    debitorSelect.innerHTML = '<option value="">Select a debitor</option>';
                                    creditorSelect.innerHTML = '<option value="">Select a creditor</option>';

                                    suppliers.forEach(supplier => {
                                        const option = document.createElement('option');
                                        option.value = supplier.id;
                                        option.textContent = supplier.name;
                                        debitorSelect.appendChild(option);
                                    });

                                    safes.forEach(safe => {
                                        const option = document.createElement('option');
                                        option.value = safe.id;
                                        option.textContent = safe.name;
                                        creditorSelect.appendChild(option);
                                    });
                                }



                            $(".modal-body #bill_number").val( response.bill_number );
                            $(".modal-body #date").val( start_date );
                            $(".modal-body #document_type").val( response.document_type );
                            $(".modal-body #debitor_id").val( response.debitor_id );
                            $(".modal-body #amount").val( response.amount );
                            $(".modal-body #creditor_id").val( response.creditor_id );
                            $(".modal-body #notes").val( response.notes );
                            $(".modal-body #id").val(response.id);
                            var translatedText = "{{ __('main.view_data') }}";
                            $(".modelTitle").html(translatedText);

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
                } else {

                }
            }
        });
    });
    $(document).on('click', '.deleteBtn', function(event) {
        id = event.currentTarget.id ;
        console.log(id);
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                $('#deleteModal').modal("show");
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
    $(document).on('click', '.postBtn', function(event) {
        let docId = $(this).data('id');
        Swal.fire({
            title: 'ترحيل و إقفال المستند',
            text: 'هل انت متأكد من ترحيل و إقفال المستند ؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'نعم , متأكد',
            cancelButtonText: 'لا , تراجع'
        }).then((result) => {
            if (result.isConfirmed) {
                // Proceed with deletion or any other logic
                postDoc(docId);
            }
        });

    });

      $(document).on('click', '.unPostBtn', function(event) {

           let docId = $(this).data('id');
        Swal.fire({
            title: 'إلغاء ترحيل المستند ',
            text: 'هل انت متأكد من إلغاء ترحيل المستند ؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'نعم , متأكد',
            cancelButtonText: 'لا , تراجع'
        }).then((result) => {
            if (result.isConfirmed) {
                // Proceed with deletion or any other logic
                unpostDoc(docId);
            }
        });

    });

     function unpostDoc(id){

        let url = "{{ route('manualDoc-unpost', ':id') }}";
        url = url.replace(':id', id);
        document.location.href=url;
    }

    $(document).on('click', '.btnConfirmDelete', function(event) {

        confirmDelete(id);
    });
    $(document).on('click', '.cancel-modal', function(event) {
        $('#deleteModal').modal("hide");
        console.log()
        id = 0 ;
    });

    function confirmDelete(id){
        let url = "{{ route('deleteManualDoc', ':id') }}";
        url = url.replace(':id', id);
        document.location.href=url;
    }

    function postDoc(id){

        let url = "{{ route('manualDoc_post', ':id') }}";
        url = url.replace(':id', id);
        document.location.href=url;

    }

</script>
</body>
</html>
