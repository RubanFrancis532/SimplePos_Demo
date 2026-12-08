<div>
    <div class="card shadow-sm">
        <div class="card-header text-white theme_bg_color p-1">
            <div class="d-flex flex-row bd-highlight">
                <div class="flex-grow-1 bd-highlight mt-1"><span class="h5">{{ __('Customer Reports') }}</span>
                </div>
                <div class="bd-highlight d-flex gap-1">
                    <a class="btn btn-sm btn-secondary shadow float-end mx-1"href="{{ route('adminreports') }}"
                        role="button">{{ __('Back') }}</a>
                </div>
            </div>

        </div>
        <div class="card-body p-0">
            <div class="row g-1 align-items-center justify-content-end p-2">
                <div class="col-auto">
                    <input type="text" wire:model.live="searchTerm" id="searchitem"
                        class="form-control form-control-sm" placeholder={{ __('Search') }}
                        aria-describedby="passwordHelpInline">
                </div>

                <div class="col-auto text-start mt-1">
                    <button wire:click="export" class="btn btn-sm btn-success fw-bold">{{ __('Excel') }}
                        <i class="bi bi-arrow-down"></i></button>
                    <button wire:click="pdf" class="btn btn-sm btn-success fw-bold">{{ __('PDF') }}
                        <i class="bi bi-arrow-down"></i></button>
                    <button wire:click="clear" class="btn btn-sm btn-secondary">{{ __('Clear') }} </button>
                </div>

                <div class="col-auto">
                    <select wire:click="updatepagination" wire:model.live="paginationlength"
                        class="form-select form-select-sm ">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>


            <div class="table-responsive">
                <table id="customerreportreport_id" class="table text-center table-hover m-0 p-0">
                    <thead>
                        <tr
                            class="text-white table-{{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_name) : 'teal' }}">
                            <th>{{ __('S.NO') }}</th>
                            <th>{{ __('NAME') }}</th>
                            <th>{{ __('PHONE NUMBER') }}</th>
                            <th>{{ __('DUE AMOUNT') }}</th>
                            <th>{{ __('VIEW') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->customerreport as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->name }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->credit > 0 && $item->credit != null ? $item->credit : '-' }}
                                    {{ $item->credit > 0 && $item->credit != null? (App::make('currencymaster')? strtolower(App::make('currencymaster')->where('is_default', true)->first()->currency): ''): '' }}
                                </td>
                                <td>
                                    <a href="{{ route('viewcustomerreport', ['customer' => $item->id]) }}"
                                        class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-2">
                {!! $this->customerreport->links() !!}
            </div>
        </div>
    </div>
</div>
