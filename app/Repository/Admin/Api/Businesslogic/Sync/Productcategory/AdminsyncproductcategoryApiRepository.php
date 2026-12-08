<?php

namespace App\Repository\Admin\Api\Businesslogic\Sync\Productcategory;

use App\Models\Admin\Settings\Mastersettings\Productcategory;
use App\Models\Miscellaneous\Trackmessagehelper;
use App\Repository\Admin\Api\Interfacelayer\Sync\Productcategory\IAdminsyncproductcategoryApiRepository;

class AdminsyncproductcategoryApiRepository implements IAdminsyncproductcategoryApiRepository
{
    public function adminsyncproductcategory()
    {
        $snycproductcategory = collect(json_decode((request()->snycproductcategory)))->toArray();
        foreach ($snycproductcategory['productcategoryitem'] as $eachproductcategory) {
            $productcategory = Productcategory::updateorCreate(['uuid' => $eachproductcategory->uuid], [
                'name' => $eachproductcategory->name,
                'created_at' => Carbon::parse($eachproductcategory->created_at)->format('Y-m-d h:i:s'),
                'updated_at' => Carbon::parse($eachproductcategory->updated_at)->format('Y-m-d h:i:s'),
                'active' => $eachproductcategory->active,
            ]);
            Trackmessagehelper::trackmessage(auth()->user(), $productcategory, 'productcategorycreateorupdate', session()->getId(), 'API', 'Product Category Created Successfully');
        }
        return [true, null, 'Product Category Created Successfully'];
    }

    public function adminsyncproductcategorylist()
    {
        return [true, Productcategory::where('active', true)->select('uuid', 'name', 'created_at', 'updated_at', 'active')->get(), 'adminsyncproductcategorylist'];
    }
}
