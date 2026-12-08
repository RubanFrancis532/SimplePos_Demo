<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('GATEWAY SETTING') }}
        </x-slot>

        <x-slot name="action">
            <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('adminsettings') }}" role="button">{{ __('Back') }}</a>
            @can('Add Gateway')
            <button wire:click="create" type="button" class="btn btn-sm btn-primary shadow float-end mx-1" data-bs-toggle="modal" data-bs-target="#createoreditModal">
                {{ __('Create') }}
            </button>
            @endcan
        </x-slot>

        <x-slot name="tableheader">
            @include('helper.tablehelper.tableheader', [
            'name' => __('S.NO'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('UNIQID'),
            'type' => 'sortby',
            'sortname' => 'uniqid',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('NAME'),
            'type' => 'sortby',
            'sortname' => 'name',
            ])

            @include('helper.tablehelper.tableheader', [
            'name' => __('DEFAULT'),
            'type' => 'normal',
            'sortname' => '',
            ])

            @include('helper.tablehelper.tableheader', [
            'name' => __('STATUS'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @if (auth()->user()->can('Show Gateway') && auth()->user()->can('Edit Gateway'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show Gateway') && auth()->user()->can('Edit Gateway'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show Gateway') && !auth()->user()->can('Edit Gateway'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif
        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->gatewaysetting as $index => $eachgatewaysetting)
            <tr>
                <td>{{ $this->gatewaysetting->firstItem() + $index }}</td>
                <td>{{ $eachgatewaysetting->uniqid }}</td>
                <td class="text-start">{{ $eachgatewaysetting->gateway_name }}</td>
                <td>{!! $eachgatewaysetting->is_default
                    ? '<span class="badge bg-success fs-6">Yes</span>'
                    : '<span class="badge bg-danger fs-6">No</span>' !!}
                </td>
                <td>{!! $eachgatewaysetting->active
                    ? '<span class="badge bg-success fs-6">Active</span>'
                    : '<span class="badge bg-danger fs-6">Inactive</span>' !!}
                </td>
                @if (auth()->user()->can('Show Gateway') || auth()->user()->can('Edit Gateway'))
                <td>
                    @can('Show Gateway')
                    <button wire:click="show({{ $eachgatewaysetting->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                    @endcan

                    @can('Edit Gateway')
                    <button wire:click="edit({{ $eachgatewaysetting->id }})" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></button>
                    @endcan
                </td>
                @endif
            </tr>
            @endforeach
        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->gatewaysetting->firstItem() }} to {{ $this->gatewaysetting->lastItem() }} out of
            {{ $this->gatewaysetting->total() }}
            items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->gatewaysetting->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>

    <!-- Create or Edit Modal -->
    @include('livewire.admin.settings.generalsettings.gatewaysetting.createoredit')

    <!-- Show Modal -->
    @include('livewire.admin.settings.generalsettings.gatewaysetting.show')

    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')
</div>
