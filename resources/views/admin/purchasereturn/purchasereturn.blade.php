@extends('components.admin.layouts.adminapp')
@section('headSection')
@endsection

@section('adminnavbar')
<x-admin.layouts.adminnavbar modulename="{{ __('PURCHASE RETURN') }}" />
@endsection

@section('main-content')
<x-admin.layouts.adminbreadcrumb>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Purchase Return') }}</li>
</x-admin.layouts.adminbreadcrumb>
@if (auth()->user()->can('Purchase') && auth()->user()->can('Purchase Return'))
@include('admin.purchase.partial', [
'name' => 'adminpurchasereturn',
'col' => 'col-sm-6',
])
@endif
@livewire('admin.purchasereturn.purchasereturnlivewire')
@endsection
@section('footerSection')
@include('helper.sidenavhelper.sidenavactive', [
'type' => 1,
'nameone' => '#adminpurchase_sidenav',
])
@endsection
