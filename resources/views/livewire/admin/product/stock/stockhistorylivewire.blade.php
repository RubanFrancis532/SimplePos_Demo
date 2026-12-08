<div>
    <div class="card shadow-sm">
        <div class="card-header text-white theme_bg_color">
            <div class="d-flex flex-row bd-highlight">
                <div class="flex-grow-1 bd-highlight mt-1"><span class="h5">PRODUCT DETAILS</span></div>
                <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('adminstockadjustment') }}"
                    role="button">{{ __('Back') }}</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableid" class="table table-striped table-hover w-100 text-center">
                    <thead
                        class="text-white table-{{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_name) : 'teal' }}">
                        <tr>
                            <td>
                                PRODUCT ID
                            </td>
                            <td>
                                PRODUCT NAME
                            </td>
                            <td>
                                SKU
                            </td>
                            <td>
                                PURCHASE PRICE
                            </td>
                            <td>
                                SELLING PRICE
                            </td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                {{ $product->uniqid }}
                            </td>
                            <td>
                                {{ $product->name }}
                            </td>
                            <td>
                                {{ $product->sku }}
                            </td>
                            <td>
                                {{ $product->purchaseprice }}
                            </td>
                            <td>
                                {{ $product->sellingprice }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <x-admin.layouts.admintableindex>

            <x-slot name="title">
                {{ __('STOCK HISTORY') }}
            </x-slot>

            <x-slot name="action">
            </x-slot>
            <div>
            </div>
            <x-slot name="tableheader">
                @include('helper.tablehelper.tableheader', [
                    'name' => __('S.NO'),
                    'type' => 'normal',
                    'sortname' => '',
                ])
                @include('helper.tablehelper.tableheader', [
                    'name' => __('CREDIT'),
                    'type' => 'normal',
                    'sortname' => '',
                ])
                @include('helper.tablehelper.tableheader', [
                    'name' => __('DEBIT'),
                    'type' => 'normal',
                    'sortname' => '',
                ])
                @include('helper.tablehelper.tableheader', [
                    'name' => __('BALANCE'),
                    'type' => 'normal',
                    'sortname' => '',
                ])
                @include('helper.tablehelper.tableheader', [
                    'name' => __('ADJUSTMENT'),
                    'type' => 'normal',
                    'sortname' => '',
                ])
                @include('helper.tablehelper.tableheader', [
                    'name' => __('DATE'),
                    'type' => 'normal',
                    'sortname' => '',
                ])
                @include('helper.tablehelper.tableheader', [
                    'name' => __('CREATED BY'),
                    'type' => 'normal',
                    'sortname' => '',
                ])
            </x-slot>

            <x-slot name="tablebody">
                @foreach ($this->stockhistory as $index => $eachstockhistory)
                    <tr class="{{ $eachstockhistory->c_or_d == 'C' ? 'table-success' : 'table-danger' }}">
                        <td class="text-center">{{ $this->stockhistory->firstItem() + $index }}</td>
                        <td class="text-center">{{ $eachstockhistory->credit }}</td>
                        <td class="text-center">{{ $eachstockhistory->debit }}</td>
                        <td class="text-center">{{ $eachstockhistory->balance }}</td>
                        <td class="text-center">{{ $eachstockhistory->is_adjustment }}</td>
                        <td class="text-center">{{ $eachstockhistory->created_at->format('d-m-Y h:i A') }}</td>
                        <td class="text-center">{{ $eachstockhistory->user->name }}</td>
                    </tr>
                @endforeach
            </x-slot>
            {{-- #d1e7dd --}}
            <x-slot name="tablerecordtotal">
                Showing {{ $this->stockhistory->firstItem() }} to {{ $this->stockhistory->lastItem() }} out of
                {{ $this->stockhistory->total() }}
                items
            </x-slot>

            <x-slot name="pagination">
                {{ $this->stockhistory->links() }}
            </x-slot>

        </x-admin.layouts.admintableindex>
    </div>
</div>
