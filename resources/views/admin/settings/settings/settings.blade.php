@extends('components.admin.layouts.adminapp')
@section('headSection')
@endsection

@section('adminnavbar')
<x-admin.layouts.adminnavbar modulename="{{ __('SETTINGS') }}" />
@endsection

@section('main-content')
<x-admin.layouts.adminbreadcrumb>
    <li class="breadcrumb-item active" aria-current="page">
        {{ __('Settings') }}
    </li>
</x-admin.layouts.adminbreadcrumb>

<div class="p-2">

    @if (
    (auth()->user()->can('Product Category Setting') ||
    auth()->user()->can('UOM Setting') ||
    auth()->user()->can('Expense Category Setting') ||
    auth()->user()->can('Sale Cancel Master Setting')))

    @include('admin.settings.settings.mastersettings')

    @endif

    @if((auth()->user()->can('User Setting') ||
    auth()->user()->can('Change Password Setting') ||
    auth()->user()->can('Add Role Setting')))

    @include('admin.settings.settings.usersettings')

    @endif

    @if((auth()->user()->can('Company Setting') ||
    auth()->user()->can('Email Setting') ||
    auth()->user()->can('Gateway Setting') ||
    auth()->user()->can('SMS Setting')||
    auth()->user()->can('Theme Setting')||
    auth()->user()->can('FCM Setting')))
    @include('admin.settings.settings.generalsettings')
    @endif

    @if((auth()->user()->can('System Setting') || auth()->user()->can('Timezone Setting')))
    @include('admin.settings.settings.systemsettings')
    @endif

    @if((auth()->user()->can('POS Setting')))
    @include('admin.settings.settings.possettings')
    @endif

    @if((auth()->user()->can('Location') || auth()->user()->can('City Setting')))

    @include('admin.settings.settings.locationsettings')

    @endif

    @if((auth()->user()->can('FAQ Setting') || auth()->user()->can('Support Setting')))

    @include('admin.settings.settings.supportsettings')
    @endif

    @if((auth()->user()->can('Alert Setting') || auth()->user()->can('Push Notification Setting')))

    @include('admin.settings.settings.notificationsettings')
    @endif
</div>
@endsection
@section('footerSection')
@include('helper.sidenavhelper.sidenavactive', [
'type' => 1,
'nameone' => '#adminsettings_sidenav',
])
@endsection
