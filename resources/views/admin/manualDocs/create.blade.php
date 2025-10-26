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

                    <form class="center" method="POST" action="{{ route('store-manualDoc') }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>{{ __('main.docNumber') }} <span style="font-size: 14px ; color: red">*</span></label>
                                    <input type="text" name="bill_number" id="bill_number"
                                           class="form-control @error('bill_number') is-invalid @enderror"
                                           placeholder="{{ __('main.docNumber') }}" autofocus required readonly/>
                                    @error('bill_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                                <input type="hidden" id="id" name="id">
                            </div>

                            <div class="col-6">
                                    <div class="form-group">
                                        <label>{{ __('main.date') }} </label>
                                        <input type="text"  name="date" id="date"
                                               class="form-control date @error('date') is-invalid @enderror"
                                               placeholder="0" autofocus required/>
                                        @error('date')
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
                                    <label>{{ __('main.document_type') }} <span style="font-size: 14px ; color: red">*</span> </label>
                                    <select  name="document_type" id="document_type" @if(Config::get('app.locale')=='ar' ) dir="rtl" @endif
                                             class="form-control  @error('document_type') is-invalid @enderror"
                                             autofocus  required>
                                        <option value=""> {{__('main.select')}}</option>
                                        <option value="client_to_safe"> {{__('main.client_to_safe')}} </option>
                                        <option value="safe_to_client"> {{__('main.safe_to_client')}} </option>


                                    </select>
                                    @error('document_type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-6">
                                <div class="form-group">
                                    <label>{{ __('main.amount') }}  <span style="font-size: 14px ; color: red">*</span>  </label>
                                    <input type="number" step="any" name="amount" id="amount"
                                           class="form-control @error('amount') is-invalid @enderror"
                                           placeholder="0" autofocus required/>
                                    @error('amount')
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
                                    <label>{{ __('main.debitor') }} <span style="font-size: 14px ; color: red">*</span> </label>
                                    <select  name="debitor_id" id="debitor_id" @if(Config::get('app.locale')=='ar' ) dir="rtl" @endif
                                             class="form-control   @error('debitor_id') is-invalid @enderror"
                                             autofocus  required>
                                        <option value=""> {{__('main.select')}}</option>


                                    </select>
                                    @error('debitor_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                            </div>

                              <div class="col-6">
                                <div class="form-group">
                                    <label>{{ __('main.creditor') }} <span style="font-size: 14px ; color: red">*</span> </label>
                                    <select  name="creditor_id" id="creditor_id" @if(Config::get('app.locale')=='ar' ) dir="rtl" @endif
                                             class="form-control   @error('creditor_id') is-invalid @enderror"
                                             autofocus  required>
                                        <option value=""> {{__('main.select')}}</option>


                                    </select>
                                    @error('creditor_id')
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
                                    <label>{{ __('main.notes') }} </label>
                                    <textarea type="text" name="notes" id="notes"
                                              class="form-control @error('notes') is-invalid @enderror"
                                              placeholder="{{__('main.notes')}}" autofocus rows="2"> </textarea>
                                    @error('notes')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                            </div>
                        </div>


                        <div class="row" style="margin-top: 40px">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">{{ __('main.save_btn') }}</button>

                            </div>

                        </div>




                    </form>


                    <script>

                        document.addEventListener('DOMContentLoaded', function () {
                                // Initialize Choices.js on both selects

                               choicesInstances['debitor_id'] = new Choices('#debitor_id', {
                                    removeItemButton: true,
                                    placeholderValue: 'Select...',
                                    shouldSort: false
                                });

                                choicesInstances['creditor_id'] = new Choices('#creditor_id', {
                                    removeItemButton: true,
                                    placeholderValue: 'Select...',
                                    shouldSort: false
                                });



                                $('#document_type').on('change', function () {
                                    var selectedValue = $(this).val();
                                    let safes = @json($safes);
                                    let clients = @json($clients);
                                    let suppliers = @json($suppliers);

                                    function updateChoices(instance, items) {
                                        if (!instance) {
                                            console.warn('Choices instance not found');
                                            return;
                                        }
                                        // Clear current options
                                        instance.clearChoices();

                                        instance.setChoiceByValue(''); // Reset to placeholder

                                        // Add new options
                                        instance.setChoices(
                                            items.map(item => ({
                                                value: item.id,
                                                label: item.name
                                            })),
                                            'value',
                                            'label',
                                            true // replaceChoices
                                        );
                                    }

                                    if (selectedValue === 'client_to_safe') {
                                        // Client is creditor, Safe is debitor
                                        updateChoices(choicesInstances['debitor_id'], safes);
                                        updateChoices(choicesInstances['creditor_id'], clients);
                                    } else if (selectedValue === 'safe_to_client') {
                                        // Safe is creditor, Client is debitor
                                        updateChoices(choicesInstances['debitor_id'], suppliers);
                                        updateChoices(choicesInstances['creditor_id'], safes);
                                    } else {
                                        // Clear both if no valid type selected
                                        choicesInstances['debitor_id'].clearChoices();
                                        choicesInstances['creditor_id'].clearChoices();
                                    }
                                });
                            });


                   </script>


                </div>
            </div>
        </div>
    </div>
</div>
