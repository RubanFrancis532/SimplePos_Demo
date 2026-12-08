<div>
    <div class="card shadow-sm">
        <div class="card-header text-white theme_bg_color p-1">
            <div class="d-flex flex-row bd-highlight">
                <div class="flex-grow-1 bd-highlight mt-1"><span class="h5">{{ __('ITEM WISE REPORTS') }}</span>
                </div>
                <div class="bd-highlight d-flex gap-1">
                    <a class="btn btn-sm btn-secondary shadow float-end mx-1"href="{{ route('adminreports') }}"
                        role="button">{{ __('Back') }}</a>
                </div>
            </div>

        </div>
        <div class="card-body p-0">
            <div class="row g-3 align-items-center p-2">
                <div class="col-auto">
                    <label for="startdateid" class="col-form-label fw-bold fs-6"> {{ __('From Date') }} :
                    </label>

                </div>
                <div class="col-auto">
                    <input type="date" wire:model.live="from_date" class="form-control form-control-sm"
                        id="startdateid">
                </div>


                <div class="col-auto">
                    <label for="enddateid" class="col-form-label fw-bold fs-6">
                        {{ __('To Date ') }} : </label>
                </div>
                <div class="col-auto">
                    <input type="date" wire:model.live="to_date" class="form-control form-control-sm" id="enddateid">
                </div>

                <div class="col-auto">
                    <input type="text" wire:model.live="searchTerm" id="searchitem"
                        class="form-control form-control-sm" placeholder={{ __('Select Status') }}
                        aria-describedby="passwordHelpInline">
                </div>

                <div class="col-auto text-start mt-3">
                    <button wire:click="export" class="btn btn-sm btn-success fw-bold"> {{ __('Excel') }}
                        <i class="bi bi-arrow-down"></i></button>
                    <button wire:click="pdf" class="btn btn-sm btn-success fw-bold"> {{ __('PDF') }}
                        <i class="bi bi-arrow-down"></i></button>
                    <button wire:click="clear" class="btn btn-sm btn-secondary"> {{ __('Clear') }}</button>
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
            <div>
                @if ($productimage && $productimage->image)
                    <div class="text-center my-2 ">
                        <img src="{{ url('storage/' . $productimage->image) }}" class="border border-2 img-thumbnail"
                            alt="{{ $productimage->name }}" style="width: 100px;height:100px">
                    </div>
                @endif
            </div>
            <div class="table-responsive">
                <table id="itemwisereportreport_id" class="table text-center table-hover m-0 p-0">
                    <thead>
                        <tr
                            class="text-white table-{{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_name) : 'teal' }}">
                            <th>{{ __('S.NO') }}</th>
                            <th>{{ __('CATEGORY') }}</th>
                            <th>{{ __('ITEM NAME') }}</th>
                            <th>{{ __('QUANTITY') }}</th>
                            <th>{{ __('AMOUNT') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->itemwisereport as $key => $item)
                            <tr wire:click='showimage({{ $item->id }})'
                                class="{{ $selected_image_row == $item->uniqid ? 'table-primary' : '' }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->productcategory->name }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->saleitem->sum('quantity') }}</td>
                                <td>{{ $item->saleitem->sum('grandtotal') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-2">
                {!! $this->itemwisereport->links() !!}
            </div>
        </div>
    </div>
</div>
