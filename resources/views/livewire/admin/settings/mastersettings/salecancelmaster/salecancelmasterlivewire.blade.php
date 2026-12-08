<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('SALE CANCEL MASTER') }}
        </x-slot>

        <x-slot name="action">
            <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('adminsettings') }}" role="button">{{ __('Back') }}</a>
            @can('Add Sale Cancel Master')
            <button wire:click="create" type="button" class="btn btn-sm btn-primary shadow float-end mx-1" data-bs-toggle="modal" data-bs-target="#createoreditModal">
                {{ __('Create') }}
            </button>
            @endcan
        </x-slot>

        <x-slot name="tableheader">
            @include('helper.tablehelper.tableheader', [
            'name' => __('SALE CANCEL MASTER ID'),
            'type' => 'sortby',
            'sortname' => 'uniqid',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('SALE CANCEL MASTER NAME'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('STATUS'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @if (auth()->user()->can('Show Sale Cancel Master') && auth()->user()->can('Edit Sale Cancel Master'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show Sale Cancel Master') && auth()->user()->can('Edit Sale Cancel Master'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show Sale Cancel Master') && !auth()->user()->can('Edit Sale Cancel Master'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif
        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->salecancelmaster as $index => $eachsalecancelmaster)
            <tr>
                <td>{{ $eachsalecancelmaster->uniqid }}</td>
                <td>{{ $eachsalecancelmaster->name }}</td>
                <td>{!! $eachsalecancelmaster->active
                    ? '<span class="badge bg-success fs-6">Active</span>'
                    : '<span class="badge bg-danger fs-6">Inactive</span>' !!}
                </td>
                @if (auth()->user()->can('Show Sale Cancel Master') || auth()->user()->can('Edit Sale Cancel Master'))
                <td>
                    @can('Show Sale Cancel Master')
                    <button wire:click="show({{ $eachsalecancelmaster->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                    @endcan

                    @can('Edit Sale Cancel Master')
                    <button wire:click="edit({{ $eachsalecancelmaster->id }})" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></button>
                    @endcan
                </td>
                @endif
            </tr>
            @endforeach
        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->salecancelmaster->firstItem() }} to {{ $this->salecancelmaster->lastItem() }} out of
            {{ $this->salecancelmaster->total() }}
            items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->salecancelmaster->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>

    <!-- Create or Edit Modal -->
    @include('livewire.admin.settings.mastersettings.salecancelmaster.createoredit')

    <!-- Show Modal -->
    @include('livewire.admin.settings.mastersettings.salecancelmaster.show')

    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')

</div>
