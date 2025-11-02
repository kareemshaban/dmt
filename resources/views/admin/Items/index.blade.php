<!DOCTYPE html>

@include('layouts.head')


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 4 , 'subSlag' => 44])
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
                            <span class="text-muted fw-light">{{__('main.product_department')}} /</span> {{__('main.product_list')}}
                        </h4>
                        @can('page-access', [4, 'edit'])
                            <div style="display: flex ; gap: 10px">
                                <button type="button" class="btn btn-warning"  id="importButton" style="height: 45px">
                                    {{__('main.import_excel')}}  <span class="bx bx-spreadsheet"></span>&nbsp;
                                </button>
                                <button type="button" class="btn btn-primary"  id="createButton" style="height: 45px">
                                    {{__('main.add_new')}}  <span class="tf-icons bx bx-plus"></span>&nbsp;
                                </button>
                            </div>
                        @endcan

                    </div>



                    <!-- Responsive Table -->
                    <div class="card">
                        <h5 class="card-header">{{__('main.products')}}</h5>
                        @include('flash-message')
                        <div class="table-responsive  text-nowrap">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr class="text-nowrap">
                                    <th class="text-center">#</th>
                                    <th class="text-center"> {{__('main.code')}}</th>
                                    <th class="text-center">SKU</th>
                                    <th class="text-center">{{__('main.name')}}</th>
                                    <th class="text-center">{{__('main.category')}}</th>
                                    <th class="text-center">{{__('main.cost')}}</th>
                                    <th class="text-center">{{__('main.price')}}</th>
                                    <th class="text-center">{{__('main.actions')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <th scope="row" class="text-center">

                                            <img
                                                src="{{ Str::startsWith($item->img, ['http://', 'https://']) ? $item->img : asset('images/items/' . $item->img) }}"
                                                width="50"
                                                height="40"
                                                style="border-radius: 50%" />
                                        </th>
                                        <td class="text-center">{{$item -> code}}</td>
                                        <td class="text-center">{{$item -> sku}}</td>
                                        <td class="text-center">{{$item -> name}}</td>
                                        <td class="text-center">{{$item -> category}}</td>
                                        <td class="text-center">{{$item -> cost}}</td>
                                        <td class="text-center">{{$item -> price}}</td>
                                        <td class="text-center">
                                            @can('page-access', [4, 'edit'])
                                                <div style="display: flex ; gap: 10px ; justify-content: center ">
                                                    <i class='bx bxs-edit-alt text-success editBtn' data-toggle="tooltip" data-placement="top" title="{{__('main.edit_action')}}"
                                                       id="{{$item -> id}}" style="font-size: 25px ; cursor: pointer"></i>
                                                    <i class='bx bxs-trash text-danger deleteBtn' data-toggle="tooltip" data-placement="top" title="{{__('main.delete_action')}}"
                                                       id="{{$item -> id}}" style="font-size: 25px ; cursor: pointer"></i>
                                                    <a href="{{ route('items.print-barcode', $item->id) }}" target="_blank" hidden="hidden">
                                                       <i class='bx bxs-barcode text-primary' data-toggle="tooltip" data-placement="top" title="{{__('main.print_barcode')}}"
                                                       style="font-size: 25px ; cursor: pointer"></i>
                                                    </a>
                                                </div>
                                            @endcan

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

@include('admin.Items.create')
@include('admin.Items.deleteModal')
@include('admin.Items.excelImport')

@include('layouts.footer')
<script type="text/javascript">
    var id = 0 ;
    $(document).on('click', '#createButton', function (event) {
        console.log('clicked');
        id = 0;
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            type:'get',
            url:'/item-code',
            dataType: 'json',

            success:function(res){

                $.ajax({
                    url: href,
                    beforeSend: function () {
                        $('#loader').show();
                    },
                    // return the result
                    success: function (result) {
                        $('#createModal').modal("show");
                        $(".modal-body #id").val(0);
                        $(".modal-body #code").val(res.code);
                        $(".modal-body #sku").val("");
                        $(".modal-body #name").val("");
                        $(".modal-body #cost").val("0");
                        $(".modal-body #price").val("0");
                        $(".modal-body #barcode").val(res.barcode);
                        $(".modal-body #category_id").val("0");
                        $(".modal-body #details").val("");
                        $(".modal-body #img").attr('src', '{{ asset('assets/img/picture.png') }}');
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

    $(document).on('click', '#importButton', function(event) {

        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                $('#importModal').modal("show");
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

    $(document).on('click', '.editBtn', function(event) {
        let id = event.currentTarget.id ;
        console.log(id);
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            type:'get',
            url:'/items-show' + '/' + id,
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
                            $('#createModal').modal("show");
                            if(response.img != ''){
                                var img =  '/../images/items/' + response.img ;
                                $(".modal-body #img").attr('src' , img );
                            } else {
                                $(".modal-body #img").attr('src', '{{ asset('assets/img/picture.png') }}');
                            }
                            $(".modal-body #code").val( response.code );
                            $(".modal-body #name").val( response.name );
                            $(".modal-body #details").val( response.details );
                            $(".modal-body #cost").val(response.cost);
                            $(".modal-body #price").val(response.price);
                            $(".modal-body #barcode").val(response.barcode);

                            const parentId = response.category_id;
                            const parentSelect = choicesInstances['category_id'];
                            parentSelect.setChoiceByValue(parentId.toString());
                            $(".modal-body #id").val(response.id);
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
    $(document).on('click', '.btnConfirmDelete', function(event) {

        confirmDelete(id);
    });
    $(document).on('click', '.cancel-modal', function(event) {
        $('#deleteModal').modal("hide");
        console.log()
        id = 0 ;
    });

    function confirmDelete(id){
        let url = "{{ route('items-delete', ':id') }}";
        url = url.replace(':id', id);
        document.location.href=url;
    }

</script>
</body>
</html>
