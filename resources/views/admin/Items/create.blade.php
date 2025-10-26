<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="smallModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-md" role="document" style="min-width: 700px">
        <div class="modal-content">
            <div class="modal-header" style="background: #F8F8F8 ; border-radius: 8px">
                <label class="modelTitle"> </label>


                <i class='bx bxs-x-square text-danger modal-close' data-bs-dismiss="modal" style="font-size: 25px ; cursor: pointer"></i>


            </div>
            <div class="modal-body" id="smallBody">

                <div class="container-fluid">

                    <form class="center" method="POST" action="{{ route('items-store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>{{ __('main.code') }} <span style="font-size: 14px ; color: red">*</span> </label>
                                    <input type="text" name="code" id="code"
                                           class="form-control @error('code') is-invalid @enderror"
                                           placeholder="{{ __('main.code') }}" autofocus  required/>
                                    @error('code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                    <input  name="id" id="id" type="hidden"/>

                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>sku </label>
                                    <input type="text" name="sku" id="sku"
                                           class="form-control @error('sku') is-invalid @enderror"
                                           placeholder="sku" autofocus required />

                                    @error('sku')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                            </div>

                        </div>
                        <div class="row" style="margin-top: 10px">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>{{ __('main.name') }} <span style="font-size: 14px ; color: red">*</span></label>
                                    <input type="text" name="name" id="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           placeholder="{{ __('main.name') }}" autofocus required/>
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 10px">
                            <div class="col-6" >
                                <div class="form-group">
                                    <label>{{ __('main.category') }} <span style="font-size: 14px ; color: red">*</span> </label>
                                    <select  name="category_id" id="category_id" @if(Config::get('app.locale')=='ar' ) dir="rtl" @endif
                                           class="form-control search @error('category_id') is-invalid @enderror" autofocus  required>
                                        <option value=""> {{__('main.choose')}} </option>
                                        @foreach($categories as $category)
                                            @if($category -> parent_id != 0)
                                            <option value="{{$category -> id}}"> {{$category -> name}} </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>{{ __('main.barcode') }} <span style="font-size: 14px ; color: red">*</span></label>
                                    <input type="text" name="barcode" id="barcode"
                                           class="form-control @error('barcode') is-invalid @enderror"
                                           placeholder="{{ __('main.barcode') }}" autofocus required readonly/>

                                    @error('barcode')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                            </div>
                        </div>

                        <div class="row" style="margin-top: 10px">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>{{ __('main.cost') }}  </label>
                                    <input type="number" step="any" name="cost" id="cost"
                                           class="form-control @error('cost') is-invalid @enderror"
                                           placeholder="{{ __('main.cost') }}" autofocus  required/>
                                    @error('cost')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror


                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>{{ __('main.price') }}  </label>
                                    <input type="number" step="any" name="price" id="price"
                                           class="form-control @error('price') is-invalid @enderror"
                                           placeholder="{{ __('main.price') }}" autofocus  required/>
                                    @error('price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror


                                </div>
                            </div>

                        </div>
                        <div class="row" style="margin-top: 10px">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>{{ __('main.details') }} </label>
                                    <textarea type="text" name="details" id="details"
                                           class="form-control @error('details') is-invalid @enderror"
                                              placeholder="{{__('main.details')}}" autofocus rows="2"> </textarea>
                                    @error('details')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                            </div>
                        </div>
                        <div >
                            <label for="img" class="col-form-label">{{ __('main.img') }}:</label>
                            <div class="row" style="display: flex; align-items: center;">
                                <div class="col-6">
                                    <div class="custom-file">

                                        <input class="form-control" type="file" id="flag" name="flag"
                                               accept="*">
                                    </div>
                                </div>
                                <div class="col-6 text-right">
                                    <img src="{{ asset('assets/img/picture.png') }}" id="img" width="80px"
                                         class="profile-img"/>
                                </div>
                            </div>
                        </div>


                        <div class="row" style="margin-top: 40px">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">{{ __('main.save_btn') }}</button>

                            </div>

                        </div>




                    </form>
                    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
                    <script>
                        function readURL(input) {
                            if (input.files && input.files[0]) {
                                var reader = new FileReader();

                                reader.onload = function (e) {
                                    $('#img').attr('src', e.target.result);

                                }
                                reader.readAsDataURL(input.files[0]);

                            }
                        }
                        $("#flag").change(function () {
                            readURL(this);
                        });
                    </script>


                </div>
            </div>
        </div>
    </div>
</div>
