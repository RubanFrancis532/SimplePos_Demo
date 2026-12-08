<?php

namespace App\Http\Controllers\Admin\Web\Settings\Mastersetting;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SalecancelmasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('permission:Sale Cancel Master Setting');
    }
    public function salecancelmaster(): View
    {
        return view('admin.settings.mastersettings.salecancelmaster.salecancelmaster');
    }
}
