<div>
    <div class="card shadow-sm">
        <div class="card-header text-white theme_bg_color">
            <div class="d-flex flex-row bd-highlight">
                <div class="flex-grow-1 bd-highlight mt-1"><span class="h5">{{ __('PRODUCT') }}</span></div>
                <div class="bd-highlight">
                    @can('Add Product')
                    <button wire:click="create" type="button" class="btn btn-sm btn-primary shadow float-end mx-1" data-bs-toggle="modal" data-bs-target="#createoreditModal">
                        {{ __('Create') }}
                    </button>
                    @endcan
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="clearfix row">
                <div class="col-md-1">
                    <select wire:click="updatepagination" wire:model="paginationlength" class="form-select" aria-label="Default select example">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div class="col-md-8">
                    @if ($productimage && $productimage->image)
                    <div class="text-center my-2 ">
                        <img src="{{ url('storage/' . $productimage->image) }}" class="border border-2 img-thumbnail" alt="{{ $productimage->name }}" style="width: 100px;height:100px">
                    </div>
                    @endif

                </div>
                <div class="mb-2 col-md-3">
                    <input wire:model.live="searchTerm" type="text" class="form-control bg-white" placeholder="{{ __('Search...') }}">
                </div>
            </div>

            <div class="table-responsive">
                <table id="tableid" class="table table-striped table-hover w-100 text-center">
                    <thead class="text-white table-{{ App::make('themesetting') ? strtolower(App::make('themesetting')->theme_name) : 'teal' }}">
                        <tr>
                            @include('helper.tablehelper.tableheader', [
                            'name' => __('PRODUCT ID'),
                            'type' => 'sortby',
                            'sortname' => 'uniqid',
                            ])
                            @include('helper.tablehelper.tableheader', [
                            'name' => __('PRODUCT NAME'),
                            'type' => 'sortby',
                            'sortname' => 'name',
                            ])
                            @include('helper.tablehelper.tableheader', [
                            'name' => __('STOCK'),
                            'type' => 'normal',
                            'sortname' => '',
                            ])
                            @include('helper.tablehelper.tableheader', [
                            'name' => __('STATUS'),
                            'type' => 'normal',
                            'sortname' => '',
                            ])

                            @if (auth()->user()->can('Show Product') && auth()->user()->can('Edit Product'))
                            @include('helper.tablehelper.tableheader', [
                            'name' => __('VIEW/EDIT'),
                            'type' => 'normal',
                            'sortname' => '',
                            ])
                            @elseif(!auth()->user()->can('Show Product') && auth()->user()->can('Edit Product'))
                            @include('helper.tablehelper.tableheader', [
                            'name' => __('EDIT'),
                            'type' => 'normal',
                            'sortname' => '',
                            ])
                            @elseif(auth()->user()->can('Show Product') && !auth()->user()->can('Edit Product'))
                            @include('helper.tablehelper.tableheader', [
                            'name' => __('SHOW'),
                            'type' => 'normal',
                            'sortname' => '',
                            ])
                            @endif
                            @can('Show Barcode')
                            @include('helper.tablehelper.tableheader', [
                            'name' => __('BARCODE'),
                            'type' => 'normal',
                            'sortname' => '',
                            ])
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->product as $index => $eachproduct)
                        <tr class="{{ $selected_image_row == $eachproduct->uniqid ? 'table-primary' : '' }}" id="{{ $eachproduct->uniqid }}" wire:click='showimage({{ $eachproduct->id }})'>
                            <td>{{ $eachproduct->uniqid }}</td>
                            <td class="text-center">{{ $eachproduct->name }}</td>
                            <td class="text-center">{{ $eachproduct->stock }}</td>
                            <td>
                                @if ($eachproduct->active)
                                <span class="badge bg-success fs-6"> {{ __('Active') }}</span>
                                @else
                                <span class="badge bg-danger fs-6">{{ __('Inactive') }}</span>
                                @endif
                            </td>
                            @if (auth()->user()->can('Show Product') || auth()->user()->can('Edit Product'))
                            <td>
                                @can('Show Product')
                                <button wire:click="show({{ $eachproduct->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                                @endcan

                                @can('Edit Product')
                                <button wire:click="edit({{ $eachproduct->id }})" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></button>
                                @endcan
                            </td>
                            @endif
                            @can('Show Barcode')
                            <td>
                                <button wire:click="showbarcode({{ $eachproduct->id }})" class="btn btn-sm btn-secondary"><i class="bi bi-upc-scan"></i></button>
                            </td>
                            @endcan
                        </tr>
                        @endforeach
                    </tbody>
                </table>


                <div class="d-flex bd-highlight">
                    <div class="p-1 bd-highlight">Showing {{ $this->product->firstItem() }} to
                        {{ $this->product->lastItem() }} out of
                        {{ $this->product->total() }}
                        items</div>
                    <div class="ms-auto p-1 bd-highlight">{{ $this->product->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('PRODUCT') }}
    </x-slot>

    <x-slot name="action">

    </x-slot>

    <x-slot name="tablerecordtotal">

    </x-slot>

    <x-slot name="pagination">
        {{ $this->product->links() }}
    </x-slot>

    </x-admin.layouts.admintableindex> --}}

    <!-- Create or Edit Modal -->
    @include('livewire.admin.product.product.createoredit')

    <!-- Show Modal -->
    @include('livewire.admin.product.product.show')

    <!-- Show Barcode Modal -->
    @include('livewire.admin.product.product.showbarcode')

    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')
    <script>
        document.addEventListener('livewire:initialized', () => {

            Livewire.on('printbarcodemodal', () => {
                var myModal = new bootstrap.Modal(document.getElementById('printbarcodemodal'))
                myModal.show();
            });

            Livewire.on('printbarcode', (data) => {
                var url = "{{ url('/') }}" + "/admin/printbarcode/" + data.count + "/" + data.uniqid;
                window.open(url);
            });

        });

    </script>
</div>
