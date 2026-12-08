<?php

namespace App\Http\Controllers\Admin\Web\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Purchase', ['only' => ['purchase']]);
        $this->middleware('permission:Add Purchase', ['only' => ['purchasecreateoredit']]);
        $this->middleware('permission:Purchase Return', ['only' => ['purchasereturn']]);
        $this->middleware('permission:Add Purchase Return', ['only' => ['purchasereturncreate']]);
    }




    public function purchase(): view
    {
        return view('admin.purchase.purchase');
    }

    public function purchasecreateoredit($id = null): View
    {
        return view('admin.purchase.purchasecreateoredit', compact('id'));
    }

    public function purchasereturn(): view
    {
        return view('admin.purchasereturn.purchasereturn ');
    }

    public function purchasereturncreate($id = null): View
    {
        return view('admin.purchasereturn.purchasereturncreate', compact('id'));
    }
}
