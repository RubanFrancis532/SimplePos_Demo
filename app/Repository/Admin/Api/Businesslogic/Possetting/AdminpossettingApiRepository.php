<?php

namespace App\Repository\Admin\Api\Businesslogic\Possetting;

use App\Models\Admin\Settings\Generalsettings\Companysetting;
use App\Models\Admin\Settings\Generalsettings\Themesetting;
use App\Models\Admin\Settings\Pos\Possetting;
use App\Models\Admin\Settings\Systemsettings\Currencymaster;
use App\Repository\Admin\Api\Interfacelayer\Possetting\IAdminpossettingApiRepository;
use App\Models\Admin\Sale\Sale;

class AdminpossettingApiRepository implements IAdminpossettingApiRepository
{
    public function adminpossetting()
    {
        $company = Companysetting::first();
        $data['companyfullname'] = $company->companyfullname ? $company->companyfullname : '';
        $data['companyshortname'] = $company->companyshortname ? $company->companyshortname : '';
        $data['phone'] = $company->phone ? $company->phone : '';
        $data['email'] = $company->email ? $company->email : '';
        $data['alternate_phone'] = $company->alternate_phone ? $company->alternate_phone : '';
        $data['gstno'] = $company->gstno ? $company->gstno : '';
        $data['panno'] = $company->panno ? $company->panno : '';
        $data['websitename'] = $company->websitename ? $company->websitename : '';
        $data['address'] = $company->address ? $company->address : '';
        $data['address'] = $company->address ? $company->address : '';
        $data['logo'] = $company->logo ? $company->logo : '';
        $data['theme_color'] = Themesetting::where('active', true)->where('is_default', true)->first()->theme_bg_color;

        $possetting = Possetting::first();
        $data['grid_layout'] = $possetting->theme ? $possetting->theme : '';
        $data['pos_position'] = $possetting->pos_position ? config('archive.pos_bill_position')[$possetting->pos_position] : '';
        $data['date_format'] = $possetting->date_format ? config('archive.date_format')[$possetting->date_format] : '';
        $data['time_type'] = $possetting->time_type ? config('archive.time_type')[$possetting->time_type] : '';
        $data['tax_type'] = $possetting->tax_type ? $possetting->tax_type : '';
        $data['is_hold'] = $possetting->is_hold ? true : false;
        $data['is_holdreference'] = $possetting->is_holdreference ? true : false;
        $data['carticon'] = $possetting->carticon ? $possetting->carticon : '';
        $data['show_printpreview'] = $possetting->show_printpreview ? true : false;
        $data['stockcheck'] = $possetting->stockcheck ? true : false;
        $data['showcarticon'] = $possetting->showcarticon ? true : false;
        $data['showvegnonveg'] = $possetting->showvegnonveg ? true : false;
        $data['is_partpaymentavailable'] = $possetting->is_partpaymentavailable ? true : false;
        $data['is_pointavailable'] = $possetting->is_pointavailable ? true : false;
        $data['is_paymentgateway_available'] =$possetting->is_paymentgateway_available;

        $currencymaster = Currencymaster::where('is_default', true)->first();
        $data['currency'] = $currencymaster->currency ? $currencymaster->currency : '';




        return [
            true,
            $data,
            'adminpossetting'
        ];
    }
}
