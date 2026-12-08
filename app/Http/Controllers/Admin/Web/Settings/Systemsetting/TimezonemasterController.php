<?php

namespace App\Http\Controllers\Admin\Web\Settings\Systemsetting;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TimezonemasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Timezone Setting');
    }
    public function timezonemaster(): View
    {
        return view('admin.settings.systemsettings.timezonemaster.timezonemaster');
    }
}
