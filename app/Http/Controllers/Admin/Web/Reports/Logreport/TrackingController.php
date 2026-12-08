<?php

namespace App\Http\Controllers\Admin\Web\Reports\Logreport;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tracking Logs Report');
    }
    public function tracking(): View
    {
        return view('admin.reports.logs.tracking');
    }
}
