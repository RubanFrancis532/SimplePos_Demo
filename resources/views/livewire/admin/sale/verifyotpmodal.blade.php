<div wire:ignore.self class="modal fade" id="verifyotpModal" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="verifyotpModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form wire:submit.prevent="verifyotp" enctype="multipart/form-data">
                <div class="modal-header text-white px-3 py-2"
                    style="background-color: {{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_bg_color) : 'teal' }};color:white">
                    <h5 class="modal-title" id="verifyotpModalLabel">
                        VERIFY OTP</h5>
                    @if ($showresendotpbtn)
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    @endif
                </div>
                <div class="modal-body bg-white">
                    <div class="alert alert-warning" role="alert">
                        <div class="fs-4 text-center">Enter the OTP.</div>
                    </div>
                    <div class="mt-2  text-center" id='timecontainer'>
                        <span id="timer" class="p-2 border shadow text-white rounded d-none"
                            style="background-color: {{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_bg_color) : 'teal' }};color:white"
                            wire:ignore></span>
                    </div>
                    @if ($this->form['customer_id'])
                        <div class="fs-5 fw-bold">
                            Redeem Point : {{ $form['redeemed'] }}
                        </div>
                    @endif
                    <div class="row g-3 justify-content-center mt-2">
                        <div class="col-md-4">
                            <label for="otpid" class="form-label">OTP</label>
                            <input wire:model.live="otp" type="number" step="1" class="form-control"
                                id="otpid">
                            @error('otp')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light px-2 py-1">
                    @if ($showresendotpbtn)
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    @endif
                    {{-- @elseif(App::make('possetting') &&
                        App::make('possetting')->is_pointavailable &&
                        $this->form['customer_id'] &&
                        $this->form['available_credit_point'] > 0 &&
                        $otp_sent == true) --}}
                    @if ($showresendotpbtn)
                        <button wire:click.prevent="resendotp" type="button" class="btn btn-success  rounded-3"
                            style="font-size:12px;">
                            {{ __('Resend OTP') }}
                        </button>
                    @endif
                    {{-- <button wire:click.prevent="enterotp" type="button" class="btn btn-success  rounded-3"
                        style="font-size:12px;">
                        {{ __('Verify OTP') }}
                    </button> --}}
                    {{-- @endif --}}
                    <button type="submit" class="btn btn-primary">
                        Verify
                        <span wire:loading.delay class="spinner-border spinner-border-sm" role="status"
                            aria-hidden="true">
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
