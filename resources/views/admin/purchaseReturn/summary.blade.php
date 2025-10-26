<!-- resources/views/partials/invoice-summary.blade.php -->
<div class="modal fade" id="invoiceSummaryModal" tabindex="-1" aria-labelledby="invoiceSummaryLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="invoiceSummaryLabel" style="color: white">{{ __('main.invoice_summary') }}</h5>
            </div>
            <div class="modal-body">
                <ul class="list-group">
                    <li class="list-group-item">
                        <strong>{{ __('main.docNumber') }}:</strong> {{ $purchase->bill_number }}
                    </li>
                    <li class="list-group-item">
                        <strong>{{ __('main.date') }}:</strong> {{ \Carbon\Carbon::parse($purchase->date) -> format('d-m-Y')  }}
                    </li>
                    <li class="list-group-item">
                        <strong>{{ __('main.supplier') }}:</strong> {{ $purchase->client_name }}
                    </li>
                    <li class="list-group-item">
                        <strong>{{ __('main.store') }}:</strong> {{ $purchase->store_name }}
                    </li>
                    {{-- Add more info if needed --}}
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('main.close') }}</button>
            </div>
        </div>
    </div>
</div>
