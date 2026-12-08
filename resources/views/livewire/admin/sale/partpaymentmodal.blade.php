<div wire:ignore.self class="modal fade" id="partpaymentModal" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="partpaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form wire:submit.prevent="storesale" enctype="multipart/form-data">
                <div class="modal-header text-white px-3 py-2"
                    style="background-color: {{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_bg_color) : 'teal' }}">
                    <h5 class="modal-title" id="partpaymentModalLabel">
                        PART PAYMENT </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body bg-white">
                    <div class="fs-5 fw-bold">
                        Grand Total : {{ $form['grandtotal'] }}
                    </div>
                    <div class="fs-5 fw-bold">
                        Received Amount : {{ $form['received_amount'] }}
                    </div>
                    <div class="fs-5 fw-bold">
                        Repaid Amount : {{ $form['remaining_amount'] }}
                    </div>
                    <div>
                        @error('form.part_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="row g-3 justify-content-center mt-2">
                        <div class="col-md-4">
                            <label for="cashid" class="form-label">CASH</label>
                            <input wire:model.live="form.cash" type="number" step=".01" class="form-control"
                                id="cashid">
                            @error('form.cash')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="cardid" class="form-label">CARD</label>
                            <input wire:model.live="form.card" type="number" step=".01" class="form-control"
                                id="cardid">
                            @error('form.card')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="onlineid" class="form-label">CARD</label>
                            <input wire:model.live="form.online" type="number" step=".01" class="form-control"
                                id="onlineid">
                            @error('form.online')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light px-2 py-1">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        Save
                        <span wire:loading.delay class="spinner-border spinner-border-sm" role="status"
                            aria-hidden="true">
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
