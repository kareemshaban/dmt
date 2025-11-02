<!DOCTYPE html >

@include('layouts.head')


<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Menu -->

        @include('layouts.sidebar' , ['slag' => 16 , 'subSlag' => 162])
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
                            <span class="text-muted fw-light">{{__('main.whatsapp_department')}} /</span> {{__('main.messages')}}
                        </h4>

                        <button type="button" class="btn btn-primary" id="createButton" style="height: 45px" onclick="valdiateForm()">
                            {{__('main.send_btn')}} <span class="tf-icons bx bx-save"></span>
                        </button>


                    </div>



                    <!-- Responsive Table -->
                    <div class="card">
                        <h5 class="card-header">{{__('main.messages')}}</h5>
                        @include('flash-message')

                        <form class="center" method="POST" action="{{ route('sendBulk') }}"
                              enctype="multipart/form-data" id="product-form">
                            @csrf
                            <div class="container-fluid" style="padding-bottom: 30px;">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12" style="margin-top: 10px;" >
                                        <div class="form-group">
                                            <label>{{ __('main.message') }} <span style="color: red ; font-size: 14px" > * </span> </label>
                                            <textarea  class="form-control @error('message') is-invalid @enderror"
                                                      id="message" name="message" required > </textarea>
                                            @error('message')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror


                                        </div>
                                    </div>
                                </div>

                            </div>

                        </form>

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

    <div id="loadingOverlay" style="
position: fixed;
top:0;left:0;width:100%;height:100%;
background: rgba(0,0,0,0.4);
display:none;
z-index:9999;
text-align:center;
color:white;
padding-top:20%;
font-size:22px;
">
        <div class="spinner-border" role="status"></div>
        <br>
        Sending... Please wait
    </div>
</div>

@include('layouts.footer')
<script type="text/javascript">



    function valdiateForm() {
        let form = $('#product-form');
        let formData = new FormData(form[0]);

        $("#createButton").prop("disabled", true).html("Sending...");
        $("#loadingOverlay").show();

        $.ajax({
            url: form.attr('action'),
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $("#loadingOverlay").hide();
                $("#createButton").prop("disabled", false).html("Send");

                Swal.fire({
                    icon: 'success',
                    title: 'Done!',
                    text: 'Message sent successfully'
                });

                form[0].reset();
            },
            error: function (xhr) {
                $("#loadingOverlay").hide();
                $("#createButton").prop("disabled", false).html("Send");

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: xhr.responseJSON?.message ?? "Something went wrong"
                });
            }
        });
    }




</script>
</body>
</html>
