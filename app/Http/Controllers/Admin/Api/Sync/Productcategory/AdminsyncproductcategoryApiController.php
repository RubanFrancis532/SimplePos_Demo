<?php

namespace App\Http\Controllers\Admin\Api\Sync\Productcategory;

use App\Http\Controllers\Helper\BaseApiController;
use App\Repository\Admin\Api\Interfacelayer\Sync\Productcategory\IAdminsyncproductcategoryApiRepository;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDOException;
use Validator;

class AdminsyncproductcategoryApiController extends BaseApiController
{

    public $adminsyncproductcategoryapi;

    public function __construct(IAdminsyncproductcategoryApiRepository $adminsyncproductcategoryapi)
    {
        $this->adminsyncproductcategoryapi = $adminsyncproductcategoryapi;
    }

    public function adminsyncproductcategory(Request $request)
    {
        try {
            $requestdata = collect(json_decode(request()->snycproductcategory, true))->toArray();
            Log::info($requestdata);
            $validator = Validator::make($requestdata, [
                'productcategoryitem.*.uuid' => 'bail|required|max:50',
                'productcategoryitem.*.name' => 'bail|required|max:50',
                'productcategoryitem.*.created_at' => 'bail|required',
                'productcategoryitem.*.updated_at' => 'bail|required',
                'productcategoryitem.*.active' => 'bail|boolean',
            ], [
                'productcategoryitem.*.uuid.required' => 'Uuid required',
                'productcategoryitem.*.name.required' => 'Name required',
            ]);

            if ($validator->fails()) {
                DB::rollback();
                return response()->error([false, $validator->errors()->first()], 404);
            }
            return $this->callrepofuncion('adminsyncproductcategoryapi', 'adminsyncproductcategory', null, true);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminsyncproductcategory', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminsyncproductcategory', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminsyncproductcategory', $e->getMessage(), true, 404);
        }
    }

    public function adminsyncproductcategorylist()
    {
        try {
            return $this->callrepofuncion('adminsyncproductcategoryapi', 'adminsyncproductcategorylist', null, false);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminsyncproductcategorylist', $e->getMessage(), false, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminsyncproductcategorylist', $e->getMessage(), false, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminsyncproductcategorylist', $e->getMessage(), false, 404);
        }
    }

}
