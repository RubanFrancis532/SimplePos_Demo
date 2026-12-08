<div wire:ignore.self class="modal fade" id="createoreditModal" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="createoreditModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form wire:submit.prevent="updatecancelsale" enctype="multipart/form-data">
                <div class="modal-header text-white theme_bg_color px-3 py-2">
                    <h5 class="modal-title" id="createoreditModalLabel">
                        CANCEL SALE </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body bg-white">
                    <div class="alert alert-warning" role="alert">
                        <div class="fw-bold fs-3 text-center"> <i class="bi bi-exclamation-triangle me-2"></i>Alert
                        </div>
                        <div class="fs-4 text-center">Are you sure? You want to cancel sale.</div>
                    </div>

                    <div class="row g-3 justify-content-center mt-2">
                        @include('helper.formhelper.form', [
                            'type' => 'select',
                            'fieldname' => 'salecancelmaster_id',
                            'labelname' => 'CANCEL REASON',
                            'labelidname' => 'salecancelmaster_id',
                            'option' => $this->salecancelmasterlist,
                            'default_option' => 'Select Cancel Reason',
                            'required' => true,
                            'readonly' => false,
                            'col' => 'col-md-6',
                        ])
                        @include('helper.formhelper.form', [
                            'type' => 'textarea',
                            'fieldname' => 'cancelnote',
                            'labelname' => 'NOTE',
                            'labelidname' => 'cancelnoteid',
                            'required' => true,
                            'readonly' => false,
                            'col' => 'col-md-6',
                        ])
                        @include('helper.formhelper.form', [
                            'type' => 'password',
                            'fieldname' => 'password',
                            'labelname' => 'PASSWORD',
                            'labelidname' => 'passwordid',
                            'required' => true,
                            'readonly' => false,
                            'col' => 'col-md-6',
                        ])

                    </div>
                </div>
                <div class="modal-footer bg-light px-2 py-1">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        Cancel Sale
                        <span wire:loading.delay class="spinner-border spinner-border-sm" role="status"
                            aria-hidden="true">
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
