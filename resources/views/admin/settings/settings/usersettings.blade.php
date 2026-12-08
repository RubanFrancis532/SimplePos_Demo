<h5>{{ __('User Setting') }}</h5>
<div class="pb-4 pt-2">
    <div class="row g-3 row-cols-1 row-cols-md-2">
        @can('Add User Setting')
        <div class="col-md-2">
            <a href="{{ route('usercreateoredit') }}" class="text-decoration-none text-dark text-center">
                <div class="card shadow-sm bg-white">
                    <i class="bi bi-people" style="font-size: 2.4rem;"></i>
                    <div class="card-footer">
                        <div class="fw-b">{{ __('Add User') }} </div>
                    </div>
                </div>
            </a>
        </div>
        @endcan


        @can('Change Password Setting')
        <div class="col-md-2">
            <a href="{{ route('userchangepassword') }}" class="text-decoration-none text-dark text-center">
                <div class="card shadow-sm bg-white">
                    <i class="bi bi-key" style="font-size: 2.4rem;"></i>
                    <div class="card-footer">
                        <div class="fw-b">{{ __('Change Password') }} </div>
                    </div>
                </div>
            </a>
        </div>
        @endcan

        @can('Add Role Setting')
        <div class="col-md-2">
            <a href="{{ route('userrole') }}" class="text-decoration-none text-dark text-center">
                <div class="card shadow-sm bg-white">
                    <i class="bi bi-key" style="font-size: 2.4rem;"></i>
                    <div class="card-footer">
                        <div class="fw-b">{{ __('Add Role') }} </div>
                    </div>
                </div>
            </a>
        </div>
        @endcan


    </div>
</div>
