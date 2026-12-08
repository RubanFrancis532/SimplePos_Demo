<div>
    <x-admin.layouts.admintableindex>

        <x-slot name="title">
            {{ __('FAQ') }}
        </x-slot>

        <x-slot name="action">
            <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('adminsettings') }}" role="button">{{ __('Back') }}</a>
            @can('Add FAQ')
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
            'name' => __('QUESTION'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('ANSWER'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @include('helper.tablehelper.tableheader', [
            'name' => __('STATUS'),
            'type' => 'normal',
            'sortname' => '',
            ])

            @if (auth()->user()->can('Show FAQ') && auth()->user()->can('Edit FAQ'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('VIEW/EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(!auth()->user()->can('Show FAQ') && auth()->user()->can('Edit FAQ'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('EDIT'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @elseif(auth()->user()->can('Show FAQ') && !auth()->user()->can('Edit FAQ'))
            @include('helper.tablehelper.tableheader', [
            'name' => __('SHOW'),
            'type' => 'normal',
            'sortname' => '',
            ])
            @endif



        </x-slot>

        <x-slot name="tablebody">
            @foreach ($this->faq as $index => $eachfaq)
            <tr>
                <td>{{ $this->faq->firstItem() + $index }}</td>
                <td>{{ $eachfaq->uniqid }}</td>
                <td class="text-start">{!! substr($eachfaq->question, 0, 40) !!}</td>
                <td class="text-start">{!! $eachfaq->answer !!}</td>
                <td>{!! $eachfaq->active
                    ? '<span class="badge bg-success fs-6">Active</span>'
                    : '<span class="badge bg-danger fs-6">Inactive</span>' !!}
                </td>
                @if (auth()->user()->can('Show FAQ') || auth()->user()->can('Edit FAQ'))
                <td>
                    @can('Show FAQ')
                    <button wire:click="show({{ $eachfaq->id }})" class="btn btn-sm btn-success"><i class="bi bi-eye-fill"></i></button>
                    @endcan

                    @can('Edit FAQ')
                    <button wire:click="edit({{ $eachfaq->id }})" class="btn btn-sm btn-primary"><i class="bi bi-pencil-fill"></i></button>
                    @endcan
                </td>
                @endif
            </tr>
            @endforeach
        </x-slot>

        <x-slot name="tablerecordtotal">
            Showing {{ $this->faq->firstItem() }} to {{ $this->faq->lastItem() }} out of
            {{ $this->faq->total() }}
            items
        </x-slot>

        <x-slot name="pagination">
            {{ $this->faq->links() }}
        </x-slot>

    </x-admin.layouts.admintableindex>

    <!-- Create or Edit Modal -->
    @include('livewire.admin.settings.supportsettings.faq.createoredit')

    <!-- Show Modal -->
    @include('livewire.admin.settings.supportsettings.faq.show')

    <!-- Modal Action Helper -->
    @include('livewire.helper.livewiremodalhelper')

</div>
