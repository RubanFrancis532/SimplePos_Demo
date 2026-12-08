<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('SALE') }}
        </x-slot>

        <x-slot name="action">
            @can('Add Sale')
            <a href="{{ route('salecreateoredit') }}" type="button" class="btn btn-sm btn-primary shadow float-end mx-1">
                {{ __('Create') }}
            </a>
            @endcan
        </x-slot>

        <x-slot name="tableheader">
            @include('helper.tablehelper.tableheader', [
            'name' => __('SALE ID'),
            'type' => 'sortby',
            'sortname' => 'uniqid',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('CUSTOMER NAME'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('CUSTOMER PHONE'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('TOTAL PRODUCTS'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('PAYMENT MODE'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('GRAND TOTAL'),
            'type' => 'normal',
            'sortname' => '',
            ])


            @if (auth()->user()->can('Show Sale') && auth()->user()->can('Edit Sale'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show Sale') && auth()->user()->can('Edit Sale'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show Sale') && !auth()->user()->can('Edit Sale'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif
            @can('Sale Print')
            @include('helper.tablehelper.tableheader', [
            'name' => __('PRINT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endcan
            @can('Sale Return')
            @include('helper.tablehelper.tableheader', [
            'name' => __('SALE RETURN'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endcan
            @can('Sale Cancel')
            @include('helper.tablehelper.tableheader', [
            'name' => __('SALE CANCEL'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endcan
        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->sale as $index => $eachsale)
            <tr>
                <td>{{ $eachsale->uniqid }}</td>
                <td class="text-center">{{ $eachsale->customer_name ? $eachsale->customer_name : '-' }}</td>
                <td class="text-center">{{ $eachsale->customer_phone ? $eachsale->customer_phone : '-' }}</td>
                <td class="text-center">{{ $eachsale->total_items }}</td>
                <td class="text-center">{{ $eachsale->mode ? Config::get('archive.mode')[$eachsale->mode] : null }}
                </td>
                <td class="text-center">
                    {{ App::make('currencymaster') ? App::make('currencymaster')->currency : '₹' }}
                    {{ number_format($eachsale->grandtotal, 2) }}</td>
                @if (auth()->user()->can('Show Sale') || auth()->user()->can('Edit Sale'))
                <td>
                    @can('Show Sale')
                    <button wire:click="show({{ $eachsale->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill "></i></button>
                    @endcan
                    @can('Edit Sale')
                    <a href="{{ route('salecreateoredit', ['type' => 'sale', 'id' => $eachsale->id]) }}" class="btn btn-sm btn-primary {{ $eachsale->salecancelmaster_id ? 'disabled' : '' }}"><i class="bi bi-pencil-fill"></i></a>
                    @endcan
                </td>
                @endif
                @can('Sale Print')
                <td>
                    <button wire:click="print({{ $eachsale->id }})" class="btn btn-sm btn-warning {{ $eachsale->salecancelmaster_id ? 'disabled' : '' }}"><i class="bi bi-printer"></i></button>
                </td>
                @endcan
                @can('Sale Return')
                <td>
                    <a href="{{ route('salereturncreate', ['id' => $eachsale->id]) }}" class="btn btn-sm btn-secondary text-white {{ $eachsale->salecancelmaster_id ? 'disabled' : '' }}"><i class="bi bi-box"></i></a>
                </td>
                @endcan
                @can('Sale Cancel')
                <td>
                    @if (!$eachsale->salecancelmaster_id)
                    <button wire:click="edit({{ $eachsale->id }})" class="btn btn-sm btn-danger text-white"><i class="bi bi-x-circle-fill"></i></button>
                    @else
                    <span class="badge bg-danger fs-6">Cancelled</span>
                    @endif

                </td>
                @endcan
            </tr>
            @endforeach

        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->sale->firstItem() }} to {{ $this->sale->lastItem() }} out of
            {{ $this->sale->total() }}
            items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->sale->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>


    <!-- Show Modal -->
    @include('livewire.admin.sale.show')

    <!--Print -->
    @include('livewire.admin.sale.print', [
    'type' => 'sale',
    ])

    <!--Sale Cancel -->
    @include('livewire.admin.sale.cancelsale')


    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')
    <script type="text/javascript">
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('printmodal', () => {
                var myModal = new bootstrap.Modal(document.getElementById('printmodal'))
                myModal.show();
            });
        });

    </script>
</div>
