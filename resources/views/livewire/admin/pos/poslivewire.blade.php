<div class="">
    <div class="d-flex border border-secondary"
        style="background-color: {{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_bg_color) : 'teal' }}">
        <div class="p-2">
            <a href="{{ route('admindashboard') }}" role="button" class="navbar-brand mb-0 h1 text-white">
                {{ App::make('companysetting') ? App::make('companysetting')->companyfullname : 'POS' }}
            </a>
        </div>

        <div class="ms-auto m-2 me-3">
            <div class="d-flex align-items-center gap-3">
                @if ($this->form['customer_id'])
                    <div class="text-white fw-bold col-md-4">
                        Current Available Point: {{ $this->form['available_credit_point'] }}
                    </div>
                    @if ($sale && $sale->credited_point)
                        <div class="text-white fw-bold col-md-4">
                            Credited Point: {{ $this->form['credited_point'] }}
                        </div>
                    @endif
                    @if ($sale && $sale->redeemed > 0)
                        <div class="text-white fw-bold col-md-4">
                            Redeemed Point: {{ $this->form['redeemed_already'] }}
                        </div>
                    @endif
                @endif
                @if (App::make('possetting') &&
                        App::make('possetting')->is_pointavailable &&
                        $this->form['customer_id'] &&
                        $this->form['available_credit_point'] > 0 &&
                        $otp_sent == false)
                    <button wire:click.prevent="redeem" type="button" class="btn btn-success  rounded-3"
                        style="font-size:12px;">
                        {{ __('Redeem') }}
                    </button>
                @elseif(App::make('possetting') &&
                        App::make('possetting')->is_pointavailable &&
                        $this->form['customer_id'] &&
                        $this->form['available_credit_point'] > 0 &&
                        $otp_sent == true &&
                        $showresendotpbtn == true)
                    <button wire:click.prevent="resendotp" type="button" class="btn btn-success  rounded-3"
                        style="font-size:12px;">
                        {{ __('Resend') }}
                    </button>
                    <button wire:click.prevent="enterotp" type="button" class="btn btn-success  rounded-3"
                        style="font-size:12px;">
                        {{ __('Verify') }}
                    </button>
                @endif
                <div class="position-relative">
                    <span><i class="bi bi-cart fs-5 text-white"></i></span>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $form['total_items'] }}
                    </span>
                </div>
                <div class="px-2 text-white fs-6 fw-bold" wire:ignore>
                    <span id="date" wire:ignore></span>
                    <span id="time" wire:ignore></span>
                </div>
                <div class="d-flex badge bg-success text-dark text-wrap rounded justify-content-between align-items-center"
                    style="width: 110px">
                    <div class="">
                        <i class="bi bi-person-circle text-light me-2 fs-5"></i>
                    </div>
                    <div class="text-white">
                        {{ auth()->user()->name }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            @if (App::make('possetting')->pos_position == 1)
                <div class="order-2 order-md-1 col-md-4 mt-1">
                    @include('livewire.admin.pos.posbilllivewire')
                </div>
                <div class="order-1 order-md-2 col-md-8 mt-1">
                    @include('livewire.admin.pos.positemlivewire')
                </div>
            @else
                <div class="order-1 order-md-2 col-md-4 mt-1">
                    @include('livewire.admin.pos.posbilllivewire')
                </div>
                <div class="order-2 order-md-1 col-md-8 mt-1">
                    @include('livewire.admin.pos.positemlivewire')
                </div>
            @endif
        </div>
    </div>

    {{-- Print --}}
    @include('livewire.admin.sale.print', [
        'type' => 'pos',
    ])


    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')
    @include('livewire.admin.sale.holdsalemodal')
    @include('livewire.admin.sale.partpaymentmodal')
    @include('livewire.admin.sale.redeemmodal')
    @include('livewire.admin.sale.verifyotpmodal')
    <script>
        document.addEventListener('livewire:initialized', () => {

            Livewire.on('holdsalemodal', () => {
                var myModal = new bootstrap.Modal(document.getElementById('holdsaleModal'))
                myModal.show();
            });

            Livewire.on('partpaymentmodal', () => {
                var myModal = new bootstrap.Modal(document.getElementById('partpaymentModal'))
                myModal.show();
            });
            Livewire.on('closepartpaymentmodal', () => {
                var modal = bootstrap.Modal.getInstance(document.getElementById(
                    'partpaymentModal'))
                modal.hide();
            });
            Livewire.on('redeemmodal', () => {
                var myModal = new bootstrap.Modal(document.getElementById('redeemModal'))
                myModal.show();
            });
            Livewire.on('closeredeemmodal', () => {
                var modal = bootstrap.Modal.getInstance(document.getElementById(
                    'redeemModal'))
                modal.hide();
            });

            Livewire.on('verifyotpmodal', () => {
                var myModal = new bootstrap.Modal(document.getElementById('verifyotpModal'))
                myModal.show();

                startTimer();

                setTimeout(function() {
                    endtimer();
                }, {{ config('archive.customerotp')['expiry'] }} * 60000);


            });
            Livewire.on('closeverifyotpmodal', () => {
                var modal = bootstrap.Modal.getInstance(document.getElementById(
                    'verifyotpModal'))
                modal.hide();
            });

            Livewire.on('otpresended', () => {
                startTimer();

                setTimeout(function() {
                    endtimer();
                }, {{ config('archive.customerotp')['expiry'] }} * 60000);
            });
        });

        function startTimer() {
            display = document.getElementById("timer");
            var timer = 60 * {{ config('archive.customerotp')['expiry'] }},
                minutes, seconds;
            settimer = setInterval(function() {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                // display.textContent = minutes + ":" + seconds;
                display.innerHTML = minutes + "m " + seconds + "s";
                display.classList.remove("d-none");
                if (--timer < 0) {
                    timer = 60 * {{ config('archive.customerotp')['expiry'] }};
                }
            }, 1000);
        }

        function endtimer() {
            clearInterval(settimer);
            hide = document.getElementById("timer");
            hide.classList.add("d-none");
            Livewire.dispatch('showresendotp');
        }

        document.getElementById('customerphone').addEventListener('keydown', function(e) {
            if (e.which === 38 || e.which === 40) {
                e.preventDefault();
            }
        });
    </script>
    <script type="text/javascript">
        document.addEventListener('livewire:init', () => {
            Livewire.on('printmodal', () => {
                var myModal = new bootstrap.Modal(document.getElementById('printmodal'))
                myModal.show();
            });
        });

        // TIME
        function myClock() {
            setTimeout(function() {
                const d = new Date();
                const n = d.toLocaleTimeString();
                document.getElementById("time").innerHTML = n;
                myClock();
            }, 1000)
        }
        myClock();

        // DATE
        const date = new Date();
        let day = date.getDate();
        let month = date.getMonth() + 1;
        let year = date.getFullYear();
        let currentDate = `${day}-${month}-${year}`;
        document.getElementById("date").innerHTML = currentDate;
    </script>

</div>
