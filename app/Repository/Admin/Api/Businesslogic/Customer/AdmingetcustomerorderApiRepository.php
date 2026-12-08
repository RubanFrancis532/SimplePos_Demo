<?php

namespace App\Repository\Admin\Api\Businesslogic\Customer;

use App\Http\Resources\Admin\Customer\CustomerorderhistoryCollection;
use App\Models\Admin\Customer\Customer;
use App\Models\Admin\Sale\Sale;
use App\Repository\Admin\Api\Interfacelayer\Customer\IAdmingetcustomerorderApiRepository;
use Illuminate\Database\Eloquent\Builder;

class AdmingetcustomerorderApiRepository implements IAdmingetcustomerorderApiRepository
{
    public function admingetcustomerorder()
    {
        $customer = Customer::where('uuid', request()->uuid)->first();
        $data = [
            'uuid' => $customer->uuid ? $customer->uuid : '',
            'uniqid' => $customer->uniqid ? $customer->uniqid : '',
            'name' => $customer->name ? $customer->name : '',
            'phone' => $customer->phone ? $customer->phone : '',
            'email' => $customer->email ? $customer->email : '',
            'total_sale' => $customer->sale->count() ? $customer->sale->count() : 0,
            'credit_point' => $customer->credit_point ? $customer->credit_point : 0,
            'total_saleamount' => $customer->sale->sum('grandtotal') ? number_format((float) ($customer->sale->sum('grandtotal')), 2, '.', '') : '',
        ];
        return [
            true,
            [
                'customer_detail' => $data,
                'customer_sales' => new CustomerorderhistoryCollection(Sale::whereHas('customer', fn(Builder $q) =>
                    $q->where('uuid', request()->uuid))
                        ->where(fn($q) =>
                            $q->where('uniqid', 'like', '%' . request('search') . '%'))
                        ->latest()
                        ->paginate(10)),
            ],
            'Customer Orders'];
    }
}
