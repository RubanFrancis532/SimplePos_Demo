@extends('components.admin.layouts.adminapp')
@section('headSection')
@endsection

@section('adminnavbar')
<x-admin.layouts.adminnavbar modulename="{{ __('STOCK ADJUSTMENT') }}" />
@endsection

@section('main-content')
<x-admin.layouts.adminbreadcrumb>
    @can('Product')
    <li class="breadcrumb-item">
        <a class="text-decoration-none" href="{{ route('adminproduct') }}">{{ __('Product') }}</a>
    </li>
    @endcan
    <li class="breadcrumb-item active" aria-current="page">{{ __('Stock Adjustment') }}</li>
</x-admin.layouts.adminbreadcrumb>

@if (auth()->user()->can('Product') && auth()->user()->can('Stock Adjustment'))

@include('admin.product.partial', [
'name' => 'adminstockadjustment',
'col' => 'col-sm-6',
])
@endif
@livewire('admin.product.stock.stockadjustmentlivewire')
@endsection

@section('footerSection')
@include('helper.sidenavhelper.sidenavactive', [
'type' => 1,
'nameone' => '#adminproduct_sidenav',
])
@endsection
