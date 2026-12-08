<?php

namespace App\Http\Controllers\Admin\Api\Order;

use App\Http\Controllers\Helper\BaseApiController;
use App\Http\Requests\Admin\Api\Redeem\AdminverifyredeempointotpApiRequest;
use App\Http\Requests\Admin\Api\Redeem\CustomerredeempointresendApiRequest;
use App\Http\Requests\Admin\Api\Redeem\RedeempointsendotpRequest;
use App\Http\Requests\Admin\Api\Sale\AdminupdateordertransactionidApiRequest;
use App\Http\Requests\Commonvalidation\Api\Common\UuidApiRequest;
use App\Repository\Admin\Api\Interfacelayer\Order\IAdminplaceorderApiRepository;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDOException;
use Validator;

class AdminplaceorderApiController extends BaseApiController
{

    public $placeorder;

    public function __construct(IAdminplaceorderApiRepository $placeorder)
    {
        $this->placeorder = $placeorder;
    }

    public function adminplaceorder(Request $request)
    {
        try {
            $requestdata = collect(json_decode(request()->salesdetails, true))->toArray();
            $possetting = App::make('possetting');
            Log::info('Request Sales');
            Log::info(json_encode($requestdata));
            Log::info('----------------------------------------------------------------');
            $reference_id = $possetting->is_hold && $possetting->is_holdreference ? true : false;
            $validator = Validator::make($requestdata, [
                'transaction_id' => 'nullable|string|min:3',
                'is_hold' => 'bail|nullable|boolean',
                'reference_id' => $reference_id ? 'bail|required_if:is_hold,true|nullable|string|min:3' : 'bail|nullable|string|min:3',
                'sales_uuid' => 'bail|nullable|max:50',
                'customer_uuid' => 'bail|nullable|max:50',
                "customer_name" => "bail|nullable|min:3|max:50",
                "customer_phone" => "bail|nullable|digits:10",
                'sub_total' => 'bail|required_if:is_hold,false|numeric|nullable',
                'discount' => 'bail|nullable|numeric',
                'extra_charges' => 'bail|numeric|nullable',
                'received_amount' => 'bail|required_if:is_hold,false|numeric|gte:grandtotal',
                'remaining_amount' => 'bail|nullable|numeric',
                'total' => 'bail|required_if:is_hold,false|numeric|nullable',
                'roundoff' => 'bail|nullable|numeric',
                'grandtotal' => 'bail|required_if:is_hold,false|numeric|nullable',
                'mode' => 'bail|required_if:is_hold,false|min:1|max:4|nullable',
                'cash' => 'nullable|max:99999999',
                'online' => 'nullable|max:99999999',
                'card' => 'nullable|max:99999999',
                'is_redeemed' => 'bail|nullable|boolean',
                'customer_point' => 'nullable|integer',
                'redeemed' => 'required_if:is_redeemed:is_redeemed,true|nullable|lte:grandtotal|lte:customer_point',
                'source_type' => 'bail|required|integer|min:1|max:5',
                'salesitem' => 'bail|required|array',

                'salesitem.*.saleitem_uuid' => 'bail|nullable|max:50',
                'salesitem.*.product_uuid' => 'bail|required|max:50',
                'salesitem.*.price' => 'bail|required_if:is_hold,false|numeric|nullable',
                'salesitem.*.quantity' => 'bail|required|numeric',
                'salesitem.*.total' => 'bail|required_if:is_hold,false|numeric|nullable',
            ], [
                'received_amount.required' => 'Enter Received Amount',
                'received_amount.numeric' => 'Received Amount must be a number',
                'received_amount.gte' => 'Received Amount must be greater than or equal to grandtotal',
                'salesitem.required' => 'Select a product',
                'mode.min' => 'Invalid Payment Method',
                'mode.max' => 'Invalid Payment Method',
                'salesitem.*.product_uuid.required' => 'Product uuid required',
                'salesitem.*.quantity.required' => 'Enter a quantity',
                'salesitem.*.price.required_if' => 'Enter a price',
                'salesitem.*.total.required_if' => 'Enter a total',
                'redeemed.required_if' => 'Enter Redeem Point',
                'redeemed.lte' => 'Redeem Point limit exceeds',
            ]);

            if ($validator->fails()) {
                DB::rollback();
                return response()->error([false, $validator->errors()->first()], 404);
            }
            return $this->callrepofuncion('placeorder', 'adminplaceorder', $possetting, true);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminplaceorder', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminplaceorder', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminplaceorder', $e->getMessage(), true, 404);
        }
    }

    public function adminholdorderlist()
    {
        try {
            return $this->callrepofuncion('placeorder', 'adminholdorderlist', null, false);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminholdorderlist', $e->getMessage(), false, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminholdorderlist', $e->getMessage(), false, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminholdorderlist', $e->getMessage(), false, 404);
        }
    }

    public function admingetholdorder(UuidApiRequest $request)
    {
        try {
            return $this->callrepofuncion('placeorder', 'admingetholdorder', null, false);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'admingetholdorder', $e->getMessage(), false, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'admingetholdorder', $e->getMessage(), false, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'admingetholdorder', $e->getMessage(), false, 404);
        }
    }

    public function admindeleteholdorder(UuidApiRequest $request)
    {
        try {
            return $this->callrepofuncion('placeorder', 'admindeleteholdorder', null, true);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'admindeleteholdorder', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'admindeleteholdorder', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'admindeleteholdorder', $e->getMessage(), true, 404);
        }
    }

    public function admindeleteholdorderitem(UuidApiRequest $request)
    {
        try {
            return $this->callrepofuncion('placeorder', 'admindeleteholdorderitem', null, true);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'admindeleteholdorderitem', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'admindeleteholdorderitem', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'admindeleteholdorderitem', $e->getMessage(), true, 404);
        }
    }

    public function admindeleteorderitem(UuidApiRequest $request)
    {
        try {
            return $this->callrepofuncion('placeorder', 'admindeleteorderitem', null, true);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'admindeleteorderitem', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'admindeleteorderitem', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'admindeleteorderitem', $e->getMessage(), true, 404);
        }
    }

    public function adminsendredeemotp(RedeempointsendotpRequest $request)
    {
        try {
            return $this->callrepofuncion('placeorder', 'adminsendredeemotp', null, true);
        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminsendredeemotp', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminsendredeemotp', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminsendredeemotp', $e->getMessage(), true, 404);
        }
    }

    public function adminverifyredeemotp(AdminverifyredeempointotpApiRequest $request)
    {
        try {
            return $this->callrepofuncion('placeorder', 'adminverifyredeemotp', null, true);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminverifyredeemotp', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminverifyredeemotp', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminverifyredeemotp', $e->getMessage(), true, 404);
        }
    }

    public function adminresendredeemotp(CustomerredeempointresendApiRequest $request)
    {
        try {
            return $this->callrepofuncion('placeorder', 'adminresendredeemotp', null, true);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminresendredeemotp', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminresendredeemotp', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminresendredeemotp', $e->getMessage(), true, 404);
        }
    }

    public function adminupdateordertransactionid(AdminupdateordertransactionidApiRequest $request)
    {
        try {
            return $this->callrepofuncion('placeorder', 'adminupdateordertransactionid', null, true);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminupdateordertransactionid', $e->getMessage(), true, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminupdateordertransactionid', $e->getMessage(), true, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminupdateordertransactionid', $e->getMessage(), true, 404);
        }
    }

}
