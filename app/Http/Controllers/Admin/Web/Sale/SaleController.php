<?php

namespace App\Http\Controllers\Admin\Web\Sale;

use App\Http\Controllers\Controller;
use App\Models\Admin\Sale\Sale;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Sale', ['only' => ['sale']]);
        $this->middleware('permission:Add Sale', ['only' => ['salecreateoredit']]);
        $this->middleware('permission:Sale Print', ['only' => ['print']]);
        $this->middleware('permission:Sale Return', ['only' => ['salereturn']]);
        $this->middleware('permission:Add Salereturn', ['only' => ['salereturncreate']]);
        $this->middleware('permission:Sale Hold', ['only' => ['salehold']]);
    }


    public function sale(): view
    {
        return view('admin.sale.sale');
    }

    public function salehold(): view
    {
        return view('admin.salehold.salehold');
    }

    public function salecreateoredit($type = null, $id = null): View
    {
        return view('admin.sale.salecreateoredit', compact('id', 'type'));
    }

    public function print($type, $id): View
    {
        return view(
            'admin.sale.print',
            [
                'sale' => Sale::with('saleitem')->find($id),
                'type' => $type,
            ]
        );
    }

    public function salereturn(): view
    {
        return view('admin.salereturn.salereturn ');
    }

    public function salereturncreate($id = null): View
    {
        return view('admin.salereturn.salereturncreate', compact('id'));
    }
}
