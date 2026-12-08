<?php

namespace App\Http\Controllers\Admin\Web\Reports\Categorywisereport;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CategorywisereportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Categorywise Report');
    }
    public function categorywisereport(): View
    {
        return view('admin.reports.categorywisereport.categorywisereport');
    }
}
