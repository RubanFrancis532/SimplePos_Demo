<?php

namespace App\Http\Controllers\Admin\Web\Reports\Itemwisereport;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ItemwisereportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Itemwise Report');
    }
    public function itemwisereport(): View
    {
        return view('admin.reports.itemwisereport.itemwisereport');
    }
}
