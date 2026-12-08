<?php

namespace App\Http\Controllers\Admin\Web\Customer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CustomerController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:Customer');
    }


    public function customer(): view
    {
        return view('admin.customer.customer');
    }
}
