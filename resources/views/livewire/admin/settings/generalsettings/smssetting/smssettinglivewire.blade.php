<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('SMS SETTINGS') }}
        </x-slot>

        <x-slot name="action">
            <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('adminsettings') }}" role="button">{{ __('Back') }}</a>
            @can('Add SMS')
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
            @if (auth()->user()->can('Show SMS') && auth()->user()->can('Edit SMS'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show SMS') && auth()->user()->can('Edit SMS'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show SMS') && !auth()->user()->can('Edit SMS'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif
        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->smssetting as $index => $eachsmssetting)
            <tr>
                <td>{{ $this->smssetting->firstItem() + $index }}</td>
                <td>{{ $eachsmssetting->uniqid }}</td>
                <td class="text-start">{{ $eachsmssetting->provider_name }}</td>
                <td>{!! $eachsmssetting->is_default
                    ? '<span class="badge bg-success fs-6">Yes</span>'
                    : '<span class="badge bg-danger fs-6">No</span>' !!}
                </td>
                <td>{!! $eachsmssetting->active
                    ? '<span class="badge bg-success fs-6">Active</span>'
                    : '<span class="badge bg-danger fs-6">Inactive</span>' !!}
                </td>
                @if (auth()->user()->can('Show SMS') || auth()->user()->can('Edit SMS'))
                <td>
                    @can('Show SMS')
                    <button wire:click="show({{ $eachsmssetting->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                    @endcan

                    @can('Edit SMS')
                    <button wire:click="edit({{ $eachsmssetting->id }})" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></button>
                    @endcan
                </td>
                @endif
            </tr>
            @endforeach
        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->smssetting->firstItem() }} to {{ $this->smssetting->lastItem() }} out of
            {{ $this->smssetting->total() }} items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->smssetting->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>

    <!-- Create or Edit Modal -->
    @include('livewire.admin.settings.generalsettings.smssetting.createoredit')
    <!-- Show Modal -->
    @include('livewire.admin.settings.generalsettings.smssetting.show')
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')
</div>
