<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            ROLE
        </x-slot>

        <x-slot name="action">
            <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('adminsettings') }}" role="button">{{ __('Back') }}</a>

            @can('Add Role')
            <button wire:click="create" type="button" class="btn btn-sm btn-primary shadow float-end mx-1" data-bs-toggle="modal" data-bs-target="#createoreditModal">
                Create
            </button>
            @endcan

        </x-slot>

        <x-slot name="tableheader">
            @include('helper.tablehelper.tableheader', [
            'name' => 'S.NO',
            'type' => 'normal',
            'sortname' => '',
            ])

            @include('helper.tablehelper.tableheader', [
            'name' => 'NAME',
            'type' => 'sortby',
            'sortname' => 'name',
            ])

            @include('helper.tablehelper.tableheader', [
            'name' => 'PERMISSION',
            'type' => 'normal',
            'sortname' => 'name',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => 'ACTIVE',
            'type' => 'normal',
            'sortname' => '',
            ])
            @if (auth()->user()->can('Show Role') && auth()->user()->can('Edit Role'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show Role') && auth()->user()->can('Edit Role'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show Role') && !auth()->user()->can('Edit Role'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif
        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->role as $index => $eachrole)
            <tr>
                <td>{{ $this->role->firstItem() + $index }}</td>
                <td class="text-start">{{ $eachrole->name }}</td>

                <td class="text-center">
                    <a href="{{ route('permission', ['id' => $eachrole->id]) }}" class="btn btn-sm btn-dark">Permission</a>
                </td>

                <td>{!! $eachrole->active
                    ? '<span class="badge bg-success fs-6">Yes</span>'
                    : '<span class="badge bg-danger fs-6">No</span>' !!}
                </td>
                @if (auth()->user()->can('Show Role') || auth()->user()->can('Edit Role'))
                <td>
                    @can('Show Role')
                    <button wire:click="show({{ $eachrole->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                    @endcan

                    @can('Edit Role')
                    <button wire:click="edit({{ $eachrole->id }})" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></button>
                    @endcan
                </td>
                @endif
            </tr>
            @endforeach
        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->role->firstItem() }} to {{ $this->role->lastItem() }} out of
            {{ $this->role->total() }} items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->role->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>

    <!-- Create or Edit Modal -->
    @include('livewire.admin.settings.user.role.createoredit')


    <!-- Show Modal -->
    @include('livewire.admin.settings.user.role.show')

    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')

</div>
