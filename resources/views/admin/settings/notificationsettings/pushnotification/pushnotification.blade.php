@extends('components.admin.layouts.adminapp')
@section('headSection')
@endsection

@section('adminnavbar')
<x-admin.layouts.adminnavbar modulename="{{ __('SETTINGS') }}" />
@endsection

@section('main-content')
<x-admin.layouts.adminbreadcrumb>
    <li class="breadcrumb-item"><a class="text-decoration-none" href="{{ route('adminsettings') }}">{{ __('Settings') }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Push Notification') }}</li>
</x-admin.layouts.adminbreadcrumb>
@if (auth()->user()->can('Alert Setting') && auth()->user()->can('Push Notification Setting'))
@include('admin.settings.notificationsettings.partial', [
'name' => 'pushnotification',
'col' => 'col-sm-6',
])
@endif

@livewire('admin.settings.notificationsettings.pushnotification.pushnotificationlivewire')
@endsection
@section('footerSection')
@include('helper.sidenavhelper.sidenavactive', [
'type' => 1,
'nameone' => '#adminsettings_sidenav',
])
@endsection
