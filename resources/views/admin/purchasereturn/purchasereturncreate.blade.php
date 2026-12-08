@extends('components.admin.layouts.adminapp')
@section('headSection')
@endsection

@section('adminnavbar')
<x-admin.layouts.adminnavbar modulename="{{ __('PURCHASE RETURN') }}" />
@endsection

@section('main-content')
<x-admin.layouts.adminbreadcrumb>
    <li class="breadcrumb-item"><a class="text-decoration-none" href="{{ route('adminpurchasereturn') }}">{{ __('Purchase Return') }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Create Purchase Return') }}</li>
</x-admin.layouts.adminbreadcrumb>
@if (auth()->user()->can('Purchase') && auth()->user()->can('Purchase Return'))
@include('admin.purchase.partial', [
'name' => 'adminpurchasereturn',
'col' => 'col-sm-6',
])
@endif
@livewire('admin.purchasereturn.createpurchasereturnlivewire', ['id' => $id])
@endsection
@section('footerSection')
@include('helper.sidenavhelper.sidenavactive', [
'type' => 1,
'nameone' => '#adminpurchase_sidenav',
])
@endsection
