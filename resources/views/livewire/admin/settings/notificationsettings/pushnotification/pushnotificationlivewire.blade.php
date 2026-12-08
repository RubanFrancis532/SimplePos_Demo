<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('PUSH NOTIFICATION') }}
        </x-slot>

        <x-slot name="action">
            <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('adminsettings') }}" role="button">{{ __('Back') }}</a>
            @can('Add Push Notification')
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
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('STATUS'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @if (auth()->user()->can('Show Push Notification') && auth()->user()->can('Edit Push Notification'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show Push Notification') && auth()->user()->can('Edit Push Notification'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show Push Notification') && !auth()->user()->can('Edit Push Notification'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif
        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->pushnotification as $index => $eachpushnotification)
            <tr>
                <td>{{ $this->pushnotification->firstItem() + $index }}</td>
                <td>{{ $eachpushnotification->uniqid }}</td>
                <td class="text-center">{{ $eachpushnotification->name }}</td>
                <td>{!! $eachpushnotification->active
                    ? '<span class="badge bg-success fs-6">Active</span>'
                    : '<span class="badge bg-danger fs-6">Inactive</span>' !!}
                </td>
                @if (auth()->user()->can('Show Push Notification') || auth()->user()->can('Edit Push Notification'))
                <td>

                    @can('Show Push Notification')
                    <button wire:click="show({{ $eachpushnotification->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                    @endcan

                    @can('Edit Push Notification')
                    <button wire:click="edit({{ $eachpushnotification->id }})" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></button>
                    @endcan
                </td>
                @endif
            </tr>
            @endforeach
        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->pushnotification->firstItem() }} to {{ $this->pushnotification->lastItem() }} out of
            {{ $this->pushnotification->total() }}
            items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->pushnotification->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>

    <!-- Create or Edit Modal -->
    @include('livewire.admin.settings.notificationsettings.pushnotification.createoredit')

    <!-- Show Modal -->
    @include('livewire.admin.settings.notificationsettings.pushnotification.show')

    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')
</div>
