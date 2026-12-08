<?php

namespace App\Http\Controllers\Admin\Web\Reports\Duepaymentreport;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DuepaymentreportController extends Controller
{
    public function duepaymentreport(): View
    {
        return view('admin.reports.duepaymentreport.duepaymentreport');
    }

}
