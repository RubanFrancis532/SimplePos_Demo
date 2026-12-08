@extends('components.admin.layouts.adminapp')
@section('headSection')
@endsection

@section('adminnavbar')
<x-admin.layouts.adminnavbar modulename="{{ __('GENERAL SETTINGS') }}" />
@endsection

@section('main-content')
<x-admin.layouts.adminbreadcrumb>
    <li class="breadcrumb-item"><a class="text-decoration-none" href="{{ route('adminsettings') }}">{{ __('Settings') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Gateway Setting') }}</li>
</x-admin.layouts.adminbreadcrumb>

@if (
(auth()->user()->can('Company Setting') &&
auth()->user()->can('Email Setting') &&
auth()->user()->can('Gateway Setting') &&
auth()->user()->can('SMS Setting') &&
auth()->user()->can('FCM Setting') &&
auth()->user()->can('Theme Setting')) ||
(auth()->user()->can('Company Setting') && auth()->user()->can('Email Setting')) ||
(auth()->user()->can('Company Setting') && auth()->user()->can('Gateway Setting')) ||
(auth()->user()->can('Company Setting') && auth()->user()->can('SMS Setting')) ||
(auth()->user()->can('Company Setting') && auth()->user()->can('FCM Setting')) ||
(auth()->user()->can('Company Setting') && auth()->user()->can('Theme Setting')) ||
(auth()->user()->can('Email Setting') && auth()->user()->can('Gateway Setting')) ||
(auth()->user()->can('Email Setting') && auth()->user()->can('SMS Setting')) ||
(auth()->user()->can('Email Setting') && auth()->user()->can('FCM Setting')) ||
(auth()->user()->can('Email Setting') && auth()->user()->can('Theme Setting')) ||
(auth()->user()->can('Gateway Setting') && auth()->user()->can('SMS Setting')) ||
(auth()->user()->can('Gateway Setting') && auth()->user()->can('FCM Setting')) ||
(auth()->user()->can('Gateway Setting') && auth()->user()->can('Theme Setting')) ||
(auth()->user()->can('SMS Setting') && auth()->user()->can('FCM Setting')) ||
(auth()->user()->can('SMS Setting') && auth()->user()->can('Theme Setting')) ||
(auth()->user()->can('FCM Setting') && auth()->user()->can('Theme Setting')))
@include('admin.settings.generalsettings.partial', ['name' => 'gateway', 'col' => 'col-sm-12'])
@endif
@livewire('admin.settings.generalsettings.gatewaysetting.gatewaysettinglivewire')
@endsection
@section('footerSection')
@include('helper.sidenavhelper.sidenavactive', [
'type' => 1,
'nameone' => '#adminsettings_sidenav',
])
@endsection
