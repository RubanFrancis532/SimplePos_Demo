<h5>{{ __('Customer Reports') }}</h5>
<div class="pb-4 pt-2">
    <div class="row g-3 row-cols-1 row-cols-md-2">
        @can('Customer Report')
        <div class="col-md-2">
            <a href="{{ route('customerreport') }}" class="text-decoration-none text-dark text-center">
                <div class="card shadow-sm bg-white">
                    <i class="bi bi-box2" style="font-size: 2.4rem;"></i>
                    <div class="card-footer">
                        <div class="fw-b">{{ __('Customer Reports') }} </div>
                    </div>
                </div>
            </a>
        </div>
        @endcan
    </div>
</div>
