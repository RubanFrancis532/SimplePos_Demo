@extends('components.admin.layouts.adminapp')
@section('headSection')
@endsection

@section('adminnavbar')
<x-admin.layouts.adminnavbar modulename="{{ __('REPORTS') }}" />
@endsection

@section('main-content')
<x-admin.layouts.adminbreadcrumb>
    <li class="breadcrumb-item active" aria-current="page">
        {{ __('Reports') }}
    </li>
</x-admin.layouts.adminbreadcrumb>

<div class="p-2">
    @if((auth()->user()->can('Login Logs Report') || auth()->user()->can('Tracking Logs Report')))
    @include('admin.reports.reports.logreports')
    @endif

    @if(auth()->user()->can('Customer Report'))
    @include('admin.reports.reports.customerreports')
    @endif

    @if((auth()->user()->can('Sales Report') || auth()->user()->can('Sale Items Report') || auth()->user()->can('Credit Debit Report')))
    @include('admin.reports.reports.salesreports')
    @endif


    @if(auth()->user()->can('Itemwise Report'))
    @include('admin.reports.reports.itemwisereports')
    @endif

    @if(auth()->user()->can('Categorywise Report'))
    @include('admin.reports.reports.categorywisereports')
    @endif

    {{-- @include('admin.reports.reports.duepaymentreports') --}}

    @if((auth()->user()->can('Purchase Report') || auth()->user()->can('Purchase Items Report')))

    @include('admin.reports.reports.purchasereports')
    @endif

    @if((auth()->user()->can('Inventory Reports') || auth()->user()->can('Current Stock Report')))
    @include('admin.reports.reports.inventoryreports')
    @endif

    @if(auth()->user()->can('Expense Report'))

    @include('admin.reports.reports.expensereports')
    @endif


</div>
@endsection
@section('footerSection')
@include('helper.sidenavhelper.sidenavactive', [
'type' => 1,
'nameone' => '#adminreports_sidenav',
])
@endsection
