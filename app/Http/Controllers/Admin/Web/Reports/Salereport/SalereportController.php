<?php

namespace App\Http\Controllers\Admin\Web\Reports\Salereport;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SalereportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Sales Report', ['only' => ['salesreport']]);
        $this->middleware('permission:Show Sales Report', ['only' => ['saleitemsreport']]);
    }
    public function salesreport(): View
    {
        return view('admin.reports.salereport.salesreport');
    }

    public function saleitemsreport(): View
    {
        return view('admin.reports.salereport.saleitemsreport');
    }
}
