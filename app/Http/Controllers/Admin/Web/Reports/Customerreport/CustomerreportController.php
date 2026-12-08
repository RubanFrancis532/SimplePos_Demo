<?php

namespace App\Http\Controllers\Admin\Web\Reports\Customerreport;

use App\Http\Controllers\Controller;
use App\Models\Admin\Customer\Customer;
use Illuminate\View\View;

class CustomerreportController extends Controller
{
    public function customerreport(): View
    {
        return view('admin.reports.customerreport.customerreport');
    }

    public function viewcustomerreport(Customer $customer): View
    {
        return view('admin.reports.customerreport.viewcustomerreport', compact('customer'));
    }

}
