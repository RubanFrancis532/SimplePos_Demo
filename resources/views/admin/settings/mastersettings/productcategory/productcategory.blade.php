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
    <li class="breadcrumb-item active" aria-current="page">{{ __('Product Category') }}</li>
</x-admin.layouts.adminbreadcrumb>


@if (
(auth()->user()->can('Product Category Setting') &&
auth()->user()->can('UOM Setting') &&
auth()->user()->can('Expense Category Setting') &&
auth()->user()->can('Sale Cancel Master Setting')) ||
(auth()->user()->can('Product Category Setting') && auth()->user()->can('Expense Category Setting')) ||
(auth()->user()->can('Expense Category Setting') && auth()->user()->can('Sale Cancel Master Setting')) ||
(auth()->user()->can('Product Category Setting') && auth()->user()->can('Sale Cancel Master Setting')) ||
(auth()->user()->can('Product Category Setting') && auth()->user()->can('UOM Setting')) ||
(auth()->user()->can('Expense Category Setting') && auth()->user()->can('UOM Setting')) ||
(auth()->user()->can('Sale Cancel Master Setting') && auth()->user()->can('UOM Setting')))
@include('admin.settings.mastersettings.partial', [
'name' => 'adminproductcategory',
'col' => 'col-sm-8',
])
@endif
@livewire('admin.settings.mastersettings.productcategory.productcategorylivewire')
@endsection
@section('footerSection')
@include('helper.sidenavhelper.sidenavactive', [
'type' => 1,
'nameone' => '#adminsettings_sidenav',
])
@endsection
