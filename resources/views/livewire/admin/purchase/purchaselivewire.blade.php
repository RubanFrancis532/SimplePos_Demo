<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('PURCHASE') }}
        </x-slot>

        <x-slot name="action">
            @can('Add Purchase')
            <a href="{{ route('purchasecreateoredit') }}" type="button" class="btn btn-sm btn-primary shadow float-end mx-1">
                {{ __('Create') }}
            </a>
            @endcan
        </x-slot>

        <x-slot name="tableheader">
            @include('helper.tablehelper.tableheader', [
            'name' => __('PURCHASE ID'),
            'type' => 'sortby',
            'sortname' => 'uniqid',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('SUPPLIER NAME'),
            'type' => 'sortby',
            'sortname' => 'supplier_name',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('SUPPLIER PHONE'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('TOTAL ITEMS'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('GRAND TOTAL'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @if (auth()->user()->can('Show Purchase') && auth()->user()->can('Edit Purchase'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show Purchase') && auth()->user()->can('Edit Purchase'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show Purchase') && !auth()->user()->can('Edit Purchase'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif
            @can('Purchase Return')
            @include('helper.tablehelper.tableheader', [
            'name' => __('PURCHASE RETURN'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endcan
        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->purchase as $index => $eachpurchase)
            <tr>
                <td>{{ $eachpurchase->uniqid }}</td>
                <td class="text-center">{{ $eachpurchase->supplier_name }}</td>
                <td class="text-start">{{ $eachpurchase->supplier_phone }}</td>
                <td class="text-start">{{ $eachpurchase->total_items }}</td>
                <td class="text-start">
                    {{ App::make('currencymaster') ? App::make('currencymaster')->currency : '₹' }}
                    {{ number_format($eachpurchase->grandtotal, 2) }}</td>
                @if (auth()->user()->can('Show Purchase') || auth()->user()->can('Edit Purchase'))
                <td>
                    @can('Show Purchase')
                    <button wire:click="show({{ $eachpurchase->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                    @endcan
                    @can('Edit Purchase')
                    <a href="{{ route('purchasecreateoredit', ['id' => $eachpurchase->id]) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></a>
                    @endcan
                </td>
                @endif
                @can('Add Purchase Return')
                <td>
                    @can('Add Purchase Return')
                    <a href="{{ route('purchasereturncreate', ['id' => $eachpurchase->id]) }}" class="btn btn-sm btn-secondary text-white"><i class="bi bi-box"></i></a>
                    @endcan
                </td>
                @endcan
            </tr>
            @endforeach
        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->purchase->firstItem() }} to {{ $this->purchase->lastItem() }} out of
            {{ $this->purchase->total() }}
            items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->purchase->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>


    <!-- Show Modal -->
    @include('livewire.admin.purchase.show')

    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')

</div>
