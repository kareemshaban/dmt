<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document" style="min-width: 700px">
        <div class="modal-content">
            <div class="modal-header" style="background: #F8F8F8; border-radius: 8px;">
                <label class="modelTitle fw-bold">{{ __('main.import_excel') }}</label>
                <i class='bx bxs-x-square text-danger modal-close' data-bs-dismiss="modal"
                   style="font-size: 25px; cursor: pointer"></i>
            </div>

            <div class="modal-body">
                <div class="container-fluid">

                    <form class="center" method="POST" action="{{ route('contact-import') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="fw-semibold">{{ __('main.upload_excel_file') }}</label>
                                    <input type="file" name="file" id="file"
                                           class="form-control @error('file') is-invalid @enderror"
                                           accept=".xlsx,.xls,.csv" required>
                                    @error('file')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row text-center mb-3">
                            <div class="col-12">
                                <a href="{{ asset('assets/samples/ContactInfo.xlsx') }}"
                                   class="btn btn-outline-success" download>
                                    <i class="bx bx-download"></i> {{ __('main.download_sample_file') }}
                                </a>
                            </div>
                        </div>

                        <div class="row text-center mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-upload"></i> {{ __('main.import_now') }}
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
