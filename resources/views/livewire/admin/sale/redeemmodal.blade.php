<div wire:ignore.self class="modal fade" id="redeemModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="redeemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form wire:submit.prevent="updateredeempoint" enctype="multipart/form-data">
                <div class="modal-header text-white px-3 py-2"
                    style="background-color: {{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_bg_color) : 'teal' }};color:white">
                    <h5 class="modal-title" id="redeemModalLabel">
                        REDEEM POINT </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body bg-white">
                    <div class="alert alert-warning" role="alert">
                        <div class="fw-bold fs-3 text-center"> <i class="bi bi-exclamation-triangle me-2"></i>Alert
                        </div>
                        <div class="fs-4 text-center">Are you sure? You want to Redeem Point.</div>
                    </div>
                    @if ($this->form['customer_id'])
                        <div class="fs-5 fw-bold">
                            Grand Total : {{ $form['grandtotal'] }}
                        </div>
                        <div class="fs-5 fw-bold">
                            Current Available Point : {{ $form['available_credit_point'] }}
                        </div>
                    @endif
                    <div class="row g-3 justify-content-center mt-2">
                        <div class="col-md-4">
                            <label for="redeemedid" class="form-label">REDEEM POINT</label>
                            <input wire:model.live="form.redeemed" type="number" step="1" class="form-control"
                                id="redeemedid">
                            @error('form.redeemed')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light px-2 py-1">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        Send Otp
                        <span wire:loading.delay class="spinner-border spinner-border-sm" role="status"
                            aria-hidden="true">
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
