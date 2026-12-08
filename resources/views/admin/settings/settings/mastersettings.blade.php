<h5>{{ __('Master Setting') }}</h5>
<div class="pb-4 pt-2">
    <div class="row g-3 row-cols-1 row-cols-md-2">
        @can('Product Category Setting')
        <div class="col-md-2">
            <a href="{{ route('adminproductcategory') }}" class="text-decoration-none text-dark text-center">
                <div class="card shadow-sm bg-white">
                    <i class="bi bi-file-check" style="font-size: 2.4rem;"></i>
                    <div class="card-footer">
                        <div class="fw-b">{{ __('Product Category') }}</div>
                    </div>
                </div>
            </a>
        </div>
        @endcan


        @can('UOM Setting')
        <div class="col-md-2">
            <a href="{{ route('adminuom') }}" class="text-decoration-none text-dark text-center">
                <div class="card shadow-sm bg-white">
                    <i class="bi bi-rulers" style="font-size: 2.4rem;"></i>
                    <div class="card-footer">
                        <div class="fw-b">{{ __('UOM') }}</div>
                    </div>
                </div>
            </a>
        </div>
        @endcan


        @can('Expense Category Setting')
        <div class="col-md-2">
            <a href="{{ route('adminexpensecategory') }}" class="text-decoration-none text-dark text-center">
                <div class="card shadow-sm bg-white">
                    <i class="bi bi-cash-stack" style="font-size: 2.4rem;"></i>
                    <div class="card-footer">
                        <div class="fw-b">{{ __('Expense Category') }}</div>
                    </div>
                </div>
            </a>
        </div>
        @endcan


        @can('Sale Cancel Master Setting')
        <div class="col-md-2">
            <a href="{{ route('adminsalecancelmaster') }}" class="text-decoration-none text-dark text-center">
                <div class="card shadow-sm bg-white">
                    <i class="bi bi-bag-x-fill" style="font-size: 2.4rem;"></i>
                    <div class="card-footer">
                        <div class="fw-b">{{ __('Sale Cancel Master') }}</div>
                    </div>
                </div>
            </a>
        </div>
        @endcan
    </div>
</div>
