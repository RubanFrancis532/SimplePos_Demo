<?php

namespace App\Repository\Admin\Api\Businesslogic\Order;

use App\Http\Resources\Admin\Order\OrderhistoryCollection;
use App\Http\Resources\Admin\Order\ShoworderResource;
use App\Models\Admin\Sale\Sale;
use App\Models\Admin\Settings\Mastersettings\Salecancelmaster;
use App\Models\Miscellaneous\Trackmessagehelper;
use App\Repository\Admin\Api\Interfacelayer\Order\IOrderhistoryApiRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class OrderhistoryApiRepository implements IOrderhistoryApiRepository
{
    public function individualhistory()
    {

        return [true,
            new OrderhistoryCollection(Sale::where('user_id', auth()->user()->id)
                    ->where(fn($q) =>
                        $q->where('uniqid', 'like', '%' . request('search') . '%')
                            ->orWhereHas('customer', fn($q) => $q->where('name', 'like', '%' . request('search') . '%'))
                            ->orWhereHas('customer', fn($q) => $q->where('phone', 'like', '%' . request('search') . '%'))
                    )
                    ->latest()
                    ->paginate(10)),
            'individualhistory'];
    }

    public function adminoverallorderhistory()
    {
        return [true,
            new OrderhistoryCollection(Sale::where(fn($q) =>
                $q->where('uniqid', 'like', '%' . request('search') . '%')
                    ->orWhereHas('customer', fn($q) => $q->where('name', 'like', '%' . request('search') . '%'))
                    ->orWhereHas('customer', fn($q) => $q->where('phone', 'like', '%' . request('search') . '%'))
            )
                    ->latest()
                    ->paginate(10)),
            'adminoverallorderhistory'];
    }

    public function showorderbyuuid()
    {
        return [true,
            ShoworderResource::collection(Sale::where('uuid', request('uuid'))->get()),
            'showorderbyuuid'];
    }

    public function salecancel()
    {
        if (Hash::check(request('password'), auth()->user()->password)) {
            $sale = Sale::where('uuid', request('sale_uuid'))->update([
                'salecancelmaster_id' => Salecancelmaster::where('uuid', request('salecancelmaster_uuid'))->first()->id,
                'cancelnote' => request('cancelnote'),
                'canceled_at' => Carbon::now(),
                'canceledby_id' => auth()->user()->id,
            ]);
            Trackmessagehelper::trackmessage(auth()->user(), Sale::where('uuid', request('sale_uuid'))->first(), 'salecancel', session()->getId(), 'API', 'Sale Cancelled Successfully');
            return [true, null, 'Sale Cancelled'];
        } else {
            return [false, 'Invalid Password'];
        }
    }

    public function salecancelmasterlist()
    {
        return [true, Salecancelmaster::where('active', true)->select('uuid', 'name')->get(), 'Salecancelmaster List'];
    }

}
