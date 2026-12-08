<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('PRODUCT CATEGORY') }}
        </x-slot>

        <x-slot name="action">
            <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('adminsettings') }}" role="button">{{ __('Back') }}</a>
            @can('Add Product Category')
            <button wire:click="create" type="button" class="btn btn-sm btn-primary shadow float-end mx-1" data-bs-toggle="modal" data-bs-target="#createoreditModal">
                {{ __('Create') }}
            </button>
            @endcan
        </x-slot>

        <x-slot name="tableheader">
            @include('helper.tablehelper.tableheader', [
            'name' => __('PRODUCT CATEGORY ID'),
            'type' => 'sortby',
            'sortname' => 'uniqid',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('PRODUCT CATEGORY NAME'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('STATUS'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @if (auth()->user()->can('Show Product Category') && auth()->user()->can('Edit Product Category'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show Product Category') && auth()->user()->can('Edit Product Category'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show Product Category') && !auth()->user()->can('Edit Product Category'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif
        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->productcategory as $index => $eachproductcategory)
            <tr>
                <td>{{ $eachproductcategory->uniqid }}</td>
                <td>{{ $eachproductcategory->name }}</td>
                <td>{!! $eachproductcategory->active
                    ? '<span class="badge bg-success fs-6">Active</span>'
                    : '<span class="badge bg-danger fs-6">Inactive</span>' !!}
                </td>
                @if (auth()->user()->can('Show Product Category') || auth()->user()->can('Edit Product Category'))
                <td>
                    @can('Show Product Category')
                    <button wire:click="show({{ $eachproductcategory->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                    @endcan

                    @can('Edit Product Category')
                    <button wire:click="edit({{ $eachproductcategory->id }})" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></button>
                    @endcan
                </td>
                @endif
            </tr>
            @endforeach
        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->productcategory->firstItem() }} to {{ $this->productcategory->lastItem() }} out of
            {{ $this->productcategory->total() }}
            items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->productcategory->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>

    <!-- Create or Edit Modal -->
    @include('livewire.admin.settings.mastersettings.productcategory.createoredit')

    <!-- Show Modal -->
    @include('livewire.admin.settings.mastersettings.productcategory.show')

    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')

</div>
