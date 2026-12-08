<?php

namespace App\Repository\Admin\Api\Businesslogic\Order;

use App\Http\Resources\Admin\Order\OrderholdbyuuidResource;
use App\Http\Resources\Admin\Order\OrderholdCollection;
use App\Http\Resources\Admin\Order\ShoworderitemResource;
use App\Models\Admin\Customer\Customer;
use App\Models\Admin\Product\Product;
use App\Models\Admin\Salehold\Salehold;
use App\Models\Admin\Salehold\Saleholditem;
use App\Models\Admin\Sale\Sale;
use App\Models\Admin\Sale\Saleitem;
use App\Models\Admin\Settings\Generalsettings\Companysetting;
use App\Models\Admin\Settings\Otp\Otphistory;
use App\Models\Miscellaneous\Smshelper;
use App\Models\Miscellaneous\Trackmessagehelper;
use App\Notifications\Admin\Adminbellnotification;
use App\Repository\Admin\Api\Interfacelayer\Order\IAdminplaceorderApiRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Tzsk\Otp\Facades\Otp;

class AdminplaceorderApiRepository implements IAdminplaceorderApiRepository
{
    public function adminplaceorder($possetting)
    {
        $salesdetails = collect(json_decode((request()->salesdetails)))->toArray();
        $previoussale = null;

        if ($salesdetails['sales_uuid']) {
            $previoussale = Sale::where('uuid', $salesdetails['sales_uuid'])->first();
            // Check whether the sale is cancelled already
            if ($previoussale->salecancelmaster_id) {
                return [false, 'This Sale is Already Cancelled'];
            }
        }

        $tax_type = $possetting->tax_type;
        $cash = $online = $card = null;
        $redeemed = $current_credit_point = $credit_point = null;

        if (!$salesdetails['is_hold']) {
            if (isset($salesdetails['mode']) && $salesdetails['mode'] == 4) {

                if (isset($salesdetails['cash']) && $salesdetails['cash'] != '') {
                    $cash = $salesdetails['cash'];
                }
                if (isset($salesdetails['card']) && $salesdetails['card'] != '') {
                    $card = $salesdetails['card'];
                }
                if (isset($salesdetails['online']) && $salesdetails['online'] != '') {
                    $online = $salesdetails['online'];
                }

                if (isset($salesdetails['grandtotal']) && $salesdetails['grandtotal'] != '') {
                    if (($cash + $card + $online) != $salesdetails['grandtotal']) {
                        return [false, 'Enter the correct Spilt up of money received'];
                    }
                }
            }
        }

        $customer = Customer::where('uuid', $salesdetails['customer_uuid'])->first();
        if (!$customer && $salesdetails['customer_phone'] != '') {
            $customer = Customer::updateorCreate([
                'phone' => $salesdetails['customer_phone'],
            ], [
                'name' => $salesdetails['customer_name'],
            ]);
        }

        if (!$salesdetails['is_hold']) {
            if ($possetting->is_pointavailable && $customer) {
                if ($previoussale) {
                    $totalpoint = (int) ($salesdetails['grandtotal'] / $possetting->min_amount);
                    $credit_point = ($possetting->min_amount * $totalpoint) * (config('archive.point_percentage')[$possetting->point_percentage] / 100);
                    $credit_point = (int) $credit_point;
                    if ($previoussale->credited_point < $credit_point) {
                        $customer->credit_point += ((int) $credit_point - $previoussale->credited_point);
                        $customer->save();
                    } elseif ($previoussale->credited_point > $credit_point) {
                        $customer->credit_point -= ($previoussale->credited_point - (int) $credit_point);
                        $customer->save();
                    }

                    if ($salesdetails['redeemed'] > 0) {
                        $redeemed = $previoussale->redeemed + $salesdetails['redeemed'];
                    } else {
                        $redeemed = $salesdetails['redeemed'];
                    }
                    $customer->credit_point -= $salesdetails['redeemed'];
                    $customer->save();

                } else {
                    $totalpoint = (int) ($salesdetails['grandtotal'] / $possetting->min_amount);
                    $credit_point = ($possetting->min_amount * $totalpoint) * (config('archive.point_percentage')[$possetting->point_percentage] / 100);
                    $current_credit_point = $customer->credit_point;
                    $credit_point = (int) $credit_point;
                    $customer->credit_point += (int) $credit_point;
                    $customer->save();

                    if ($salesdetails['redeemed'] > 0) {
                        $redeemed = $salesdetails['redeemed'];
                        $customer->credit_point -= $salesdetails['redeemed'];
                        $customer->save();
                    }
                }

            }
            $companysetting = Companysetting::first();
            $sale = Sale::updateorCreate([
                'uuid' => $salesdetails['sales_uuid'],
            ], [
                'customer_id' => $customer ? $customer->id : null,
                'customer_name' => $customer ? $customer->name : null,
                'customer_phone' => $customer ? $customer->phone : null,
                'transaction_id' => isset($salesdetails['transaction_id']) && $salesdetails['transaction_id'] != '' ? $salesdetails['transaction_id'] : null,
                'discount' => isset($salesdetails['discount']) && $salesdetails['discount'] != '' ? $salesdetails['discount'] : null,
                'extra_charges' => isset($salesdetails['extra_charges']) && $salesdetails['extra_charges'] != '' ? $salesdetails['extra_charges'] : null,
                'received_amount' => isset($salesdetails['received_amount']) && $salesdetails['received_amount'] != '' ? $salesdetails['received_amount'] : null,
                'mode' => isset($salesdetails['mode']) && $salesdetails['mode'] != '' ? $salesdetails['mode'] : null,
                'redeemed' => $redeemed,
                'credited_point' => $credit_point,
                'current_credit_point' => $current_credit_point,
                'total_items' => sizeof($salesdetails['salesitem']),
            ]);

            //Delete Sale Item while Edit
            if ($sale->saleitem->count() > 0) {
                Log::info('testing');
                $saleitem_uuid = [];
                foreach ($salesdetails['salesitem'] as $key => $eachitem) {
                    $saleitem_uuid[$key] = $eachitem->saleitem_uuid && $eachitem->saleitem_uuid != '' && $eachitem->saleitem_uuid != null ? $eachitem->saleitem_uuid : '';
                }
                Log::info('Request Items');
                Log::info(json_encode($salesdetails['salesitem']));
                Log::info('Request Items Array');
                Log::info(json_encode($saleitem_uuid));

                $saleitem = Saleitem::where('sale_id', $sale->id)->whereNotIn('uuid', $saleitem_uuid)->get();

                //Reverting Stock to Product
                foreach ($saleitem as $key => $value) {
                    $product = Product::find($value->product_id);
                    $sale->stockcdable()
                        ->create([
                            'credit' => $value->quantity,
                            'debit' => 0,
                            'balance' => $product->stock + $value->quantity,
                            'c_or_d' => 'C',
                            'product_id' => $product->id,
                        ]);
                    $product->stock = $product->stock + $value->quantity;
                    $product->save();
                    $value->delete();
                }
            }

            foreach ($salesdetails['salesitem'] as $key => $value) {
                $product = Product::where('uuid', $value->product_uuid)->first();
                Log::info(json_encode($product));
                //Stock Updation in Product
                if ($value->saleitem_uuid && $value->saleitem_uuid != null && $value->saleitem_uuid != "null") {
                    $saleitem = Saleitem::where('uuid', $value->saleitem_uuid)->first();
                    if ($saleitem->quantity != $value->quantity) {
                        if ($saleitem->quantity > $value->quantity) {
                            $productquantity = ($saleitem->quantity - $value->quantity);
                            $product->stock = $product->stock + $productquantity;
                            $sale->stockcdable()
                                ->create([
                                    'credit' => $productquantity,
                                    'debit' => 0,
                                    'balance' => $product->stock,
                                    'c_or_d' => 'C',
                                    'product_id' => $product->id,
                                ]);
                        } else {
                            $productquantity = ($value->quantity - $saleitem->quantity);
                            $product->stock = $product->stock - $productquantity;
                            $sale->stockcdable()
                                ->create([
                                    'credit' => 0,
                                    'debit' => $productquantity,
                                    'balance' => $product->stock,
                                    'c_or_d' => 'D',
                                    'product_id' => $product->id,
                                ]);
                        }
                    }
                } else {
                    $productquantity = $value->quantity;
                    $product->stock = $product->stock - $value->quantity;
                    $sale->stockcdable()
                        ->create([
                            'credit' => 0,
                            'debit' => $productquantity,
                            'balance' => $product->stock,
                            'c_or_d' => 'D',
                            'product_id' => $product->id,
                        ]);
                }
                $product->save();

                // Create or update Sale Item
                switch ($tax_type) {
                    // No Tax
                    case 1:
                        Saleitem::updateorCreate([
                            'uuid' => $value->saleitem_uuid,
                            'sale_id' => $sale->id,
                        ], [
                            'product_id' => $product->id,
                            'productcategory_id' => $product->productcategory_id,
                            'product_name' => $product->name,
                            'purchaseprice' => $product->purchaseprice,
                            'sellingprice' => $product->sellingprice,
                            'price' => $product->sellingprice,
                            'quantity' => $value->quantity,
                            'returnable_quantity' => $value->quantity,
                            'total' => ($product->sellingprice * $value->quantity),
                            'grandtotal' => ($product->sellingprice * $value->quantity),
                        ]);
                        break;
                    // GST
                    case 2:
                        $sgst_amt = ($product->sgst / 100) * ($product->sellingprice * $value->quantity);
                        Log::info('SGST AMOUNT - ' . $sgst_amt);
                        $cgst_amt = ($product->cgst / 100) * ($product->sellingprice * $value->quantity);
                        $taxamt = $sgst_amt + $cgst_amt;
                        Saleitem::updateorCreate([
                            'uuid' => $value->saleitem_uuid,
                            'sale_id' => $sale->id,
                        ], [
                            'product_id' => $product->id,
                            'productcategory_id' => $product->productcategory_id,
                            'product_name' => $product->name,
                            'purchaseprice' => $product->purchaseprice,
                            'sellingprice' => $product->sellingprice,
                            'price' => $product->sellingprice,
                            'quantity' => $value->quantity,
                            'returnable_quantity' => $value->quantity,
                            'taxamt' => $taxamt,
                            'taxable' => $product->sellingprice * $value->quantity,
                            'cgst' => $product->cgst ? $product->cgst : null,
                            'cgstamt' => $cgst_amt,
                            'sgst' => $product->sgst ? $product->sgst : null,
                            'sgstamt' => $sgst_amt,
                            'total' => $product->sellingprice * $value->quantity,
                            'grandtotal' => ($product->sellingprice * $value->quantity) + $taxamt,
                        ]);
                        break;
                    // VAt
                    case 3:
                        $taxamt = $value->total - ($value->total * (100 / (100 + $product->vat)));
                        $taxable = $value->total - $taxamt;
                        $oneproducttax = $value->price - ($value->price * (100 / (100 + $product->vat)));
                        $price = $value->price - $oneproducttax;
                        Saleitem::updateorCreate([
                            'uuid' => $value->saleitem_uuid,
                            'sale_id' => $sale->id,
                        ], [
                            'product_id' => $product->id,
                            'productcategory_id' => $product->productcategory_id,
                            'product_name' => $product->name,
                            'purchaseprice' => $product->purchaseprice,
                            'sellingprice' => $product->sellingprice,
                            'price' => $price,
                            'quantity' => $value->quantity,
                            'returnable_quantity' => $value->quantity,
                            'taxamt' => $taxamt,
                            'taxable' => $taxable,
                            'vat' => $product->vat ? $product->vat : null,
                            'vatamt' => $taxamt,
                            'total' => $value->total,
                            'grandtotal' => $value->total,
                        ]);
                }
            }
            Log::info('Stock Updated and Item Created');
            // Update Sales Tax and Total Amount Details
            switch ($tax_type) {
                // No Tax
                case 1:
                    $saleitem = Saleitem::where('sale_id', $sale->id)->get();
                    $total = $saleitem->sum('total') + $sale->extra_charges - $sale->discount;
                    $sale->update([
                        'sub_total' => $saleitem->sum('total'),
                        'total' => $total,
                        'grandtotal' => $total,
                        'remaining_amount' => $sale->received_amount - $total,
                    ]);
                    break;
                // GST
                case 2:
                    $saleitem = Saleitem::where('sale_id', $sale->id)->get();

                    $taxable = $saleitem->sum('taxable');
                    $taxamt = $saleitem->sum('taxamt');
                    $total = $taxable + $sale->extra_charges - $sale->discount;
                    $grandtotal = $total + $taxamt;

                    $whole = floor($grandtotal);
                    $fraction = $grandtotal - $whole;
                    if ($fraction > 0.49) {
                        $roundoff = 1 - $fraction;
                        $round_offtype = 1;
                        $grandtotal = $whole + 1;
                    } else {
                        $roundoff = $fraction;
                        $round_offtype = 2;
                        $grandtotal = $whole;
                        Log::info('Grandtotal ------' . $grandtotal);
                    }

                    if ($sale->mode == 1) {
                        $cash = $grandtotal;
                    } elseif ($sale->mode == 2) {
                        $card = $grandtotal;
                    } elseif ($sale->mode == 3) {
                        $online = $grandtotal;
                    }

                    Log::info('Grandtotal after round off ------' . $grandtotal);
                    $sale->update([
                        'sub_total' => $taxable,
                        'grandtotal' => $grandtotal,
                        'remaining_amount' => $sale->received_amount - $grandtotal,
                        'roundoff' => $roundoff,
                        'round_offtype' => $round_offtype,
                        'total' => $total,
                        'taxamt' => $taxamt,
                        'taxableamt' => $taxable,
                        'cgst' => $saleitem->sum('cgstamt'),
                        'sgst' => $saleitem->sum('sgstamt'),
                        'cash' => $cash,
                        'card' => $card,
                        'online' => $online,
                    ]);
                    break;
                // VAt
                case 3:
                    $saleitem = Saleitem::where('sale_id', $sale->id)->get();
                    $taxable = $saleitem->sum('taxable');
                    $taxamt = $saleitem->sum('taxamt');
                    $total = $taxable + $sale->extra_charges - $sale->discount;
                    $grandtotal = $total + $taxamt;

                    $whole = floor($grandtotal);
                    $fraction = $grandtotal - $whole;
                    if ($fraction > 0.49) {
                        $roundoff = 1 - $fraction;
                        $round_offtype = 1;
                        $grandtotal = $whole + 1;
                    } else {
                        $roundoff = $fraction;
                        $round_offtype = 2;
                        $grandtotal = $whole;
                    }

                    if ($sale->mode == 1) {
                        $cash = $grandtotal;
                    } elseif ($sale->mode == 2) {
                        $card = $grandtotal;
                    } elseif ($sale->mode == 3) {
                        $online = $grandtotal;
                    }

                    $sale->update([
                        'sub_total' => $taxable,
                        'grandtotal' => $grandtotal,
                        'remaining_amount' => $sale->received_amount - $grandtotal,
                        'roundoff' => $roundoff,
                        'round_offtype' => $round_offtype,
                        'total' => $total,
                        'taxamt' => $taxamt,
                        'taxableamt' => $taxable,
                        'vat' => $saleitem->sum('vatamt'),
                    ]);
                    break;
            }
            Log::info('Sale Amount Updated');
            if ($previoussale) {
                if ($previoussale->grandtotal >= $sale->grandtotal) {
                    $balance = $previoussale->grandtotal - $sale->grandtotal;
                    $sale->amountcdable()
                        ->create([
                            'credit' => 0,
                            'debit' => $balance,
                            'balance' => $companysetting->balance - $balance,
                            'c_or_d' => 'D',
                        ]);
                    $companysetting->balance = $companysetting->balance - $balance;
                } else {
                    $balance = $sale->grandtotal - $previoussale->grandtotal;
                    $sale->amountcdable()
                        ->create([
                            'credit' => $balance,
                            'debit' => 0,
                            'balance' => $companysetting->balance + $balance,
                            'c_or_d' => 'C',
                        ]);
                    $companysetting->balance = $companysetting->balance + $balance;
                }
            } else {
                $sale->update([
                    'source_type' => isset($salesdetails['source_type']) && $salesdetails['source_type'] != '' ? $salesdetails['source_type'] : null,
                ]);
                $balance = $companysetting->balance + $sale->grandtotal;
                $sale->amountcdable()
                    ->create([
                        'credit' => $sale->grandtotal,
                        'debit' => 0,
                        'balance' => $balance,
                        'c_or_d' => 'C',
                    ]);
                $companysetting->balance = $balance;
            }

            $companysetting->save();

            Log::info('Amount CD Updated');

            if (isset($salesdetails['saleshold_uuid']) && $salesdetails['saleshold_uuid'] != '') {
                $salehold = Salehold::where('uuid', $salesdetails['saleshold_uuid'])->first();
                Saleholditem::where('salehold_id', $salehold->id)->delete();
                $salehold->delete();
            }
            Log::info('Completed');
            if ($salesdetails['sales_uuid']) {
                auth()->user()
                    ->notify(new Adminbellnotification([
                        'message' => 'Sale Updated successfully',
                        'type' => 'SALE',
                    ]));
                Trackmessagehelper::trackmessage(auth()->user(), $sale, 'saleupdate', session()->getId(), 'API', 'Sale Updated Successfully');
                $saleitem = Saleitem::where('sale_id', $sale->id)->get();
                return [true, [
                    'sale_details' => [
                        'uniqid' => $sale->uniqid ? $sale->uniqid : '',
                        'uuid' => $sale->uuid ? $sale->uuid : '',
                        'transaction_id' => $sale->transaction_id ? $sale->transaction_id : '',
                        'customer_uuid' => $sale->customer_id ? $sale->customer->uuid : '',
                        'customer_name' => $sale->customer_name ? $sale->customer_name : '',
                        'customer_phone' => $sale->customer_phone ? $sale->customer_phone : '',
                        'customer_email' => $sale->customer_id ? $sale->customer->email : '',
                        'total_items' => $sale->total_items ? $sale->total_items : 0,
                        'sub_total' => $sale->sub_total ? number_format((float) $sale->sub_total, 2, '.', '') : '',
                        'extra_charges' => $sale->extra_charges ? number_format((float) $sale->extra_charges, 2, '.', '') : '',
                        'discount' => $sale->discount ? number_format((float) $sale->discount, 2, '.', '') : '',
                        'total' => $sale->total ? number_format((float) $sale->total, 2, '.', '') : '',
                        'roundoff' => $sale->roundoff ? number_format((float) $sale->roundoff, 2, '.', '') : '',
                        'round_offtype' => $sale->round_offtype ? $sale->round_offtype : 0,
                        'received_amount' => $sale->received_amount ? number_format((float) $sale->received_amount, 2, '.', '') : '',
                        'remaining_amount' => $sale->remaining_amount ? number_format((float) $sale->remaining_amount, 2, '.', '') : '',
                        'grandtotal' => $sale->grandtotal ? number_format((float) $sale->grandtotal, 2, '.', '') : '',
                        'mode' => $sale->mode ? config('archive.mode')[$sale->mode] : '',
                        'cash' => $sale->cash ? number_format((float) $sale->cash, 2, '.', '') : '',
                        'card' => $sale->card ? number_format((float) $sale->card, 2, '.', '') : '',
                        'online' => $sale->online ? number_format((float) $sale->online, 2, '.', '') : '',
                        'cgst' => $sale->cgst ? number_format((float) $sale->cgst, 2, '.', '') : '',
                        'sgst' => $sale->sgst ? number_format((float) $sale->sgst, 2, '.', '') : '',
                        'vat' => $sale->vat ? number_format((float) $sale->vat, 2, '.', '') : '',
                        'taxamt' => $sale->taxamt ? number_format((float) $sale->taxamt, 2, '.', '') : '',
                        'taxableamt' => $sale->taxableamt ? number_format((float) $sale->taxableamt, 2, '.', '') : '',
                        'is_saleeditable' => ($sale->source_type == 4 || $sale->source_type == 5) ? false : true,
                        'is_cancelled' => $sale->salecancelmaster_id ? true : false,
                        'cancelled_reason' => $sale->salecancelmaster_id ? $sale->salecancelmaster->name : '',
                        'cancelled_note' => $sale->salecancelmaster_id ? $sale->cancelnote : '',
                        'cancelled_by' => $sale->salecancelmaster_id ? $sale->canceledby->name : '',
                        'cancelled_at' => $sale->salecancelmaster_id ? Carbon::parse($sale->canceled_at)->format('d/m/Y h:i A') : '',
                        'created_at' => $sale->created_at ? $sale->created_at->format('d/m/Y h:i A') : '',
                        'created_by' => $sale->source_type != 4 ? $sale->createdby?->name : $sale->customer_name,
                        'updated_at' => $sale->updated_id ? $sale->updated_at->format('d/m/Y h:i A') : '',
                        'updated_by' => $sale->updated_id ? $sale->updatedby?->name : '',
                        'orderlist' => ShoworderitemResource::collection($saleitem)]], 'Sale Updated successfully'];
            } else {
                auth()->user()
                    ->notify(new Adminbellnotification([
                        'message' => 'Sale Created successfully',
                        'type' => 'DASHBOARD',
                    ]));
                Trackmessagehelper::trackmessage(auth()->user(), $sale, 'salecreate', session()->getId(), 'API', 'Sale Created Successfully');
                $saleitem = Saleitem::where('sale_id', $sale->id)->get();
                Log::info('Here');
                return [true, [
                    'sale_details' => [
                        'uniqid' => $sale->uniqid ? $sale->uniqid : '',
                        'uuid' => $sale->uuid ? $sale->uuid : '',
                        'transaction_id' => $sale->transaction_id ? $sale->transaction_id : '',
                        'customer_uuid' => $sale->customer_id ? $sale->customer->uuid : '',
                        'customer_name' => $sale->customer_name ? $sale->customer_name : '',
                        'customer_phone' => $sale->customer_phone ? $sale->customer_phone : '',
                        'customer_email' => $sale->customer_id ? $sale->customer->email : '',
                        'total_items' => $sale->total_items ? $sale->total_items : 0,
                        'sub_total' => $sale->sub_total ? number_format((float) $sale->sub_total, 2, '.', '') : '',
                        'extra_charges' => $sale->extra_charges ? number_format((float) $sale->extra_charges, 2, '.', '') : '',
                        'discount' => $sale->discount ? number_format((float) $sale->discount, 2, '.', '') : '',
                        'total' => $sale->total ? number_format((float) $sale->total, 2, '.', '') : '',
                        'roundoff' => $sale->roundoff ? number_format((float) $sale->roundoff, 2, '.', '') : '',
                        'round_offtype' => $sale->round_offtype ? $sale->round_offtype : 0,
                        'received_amount' => $sale->received_amount ? number_format((float) $sale->received_amount, 2, '.', '') : '',
                        'remaining_amount' => $sale->remaining_amount ? number_format((float) $sale->remaining_amount, 2, '.', '') : '',
                        'grandtotal' => $sale->grandtotal ? number_format((float) $sale->grandtotal, 2, '.', '') : '',
                        'mode' => $sale->mode ? config('archive.mode')[$sale->mode] : '',
                        'cash' => $sale->cash ? number_format((float) $sale->cash, 2, '.', '') : '',
                        'card' => $sale->card ? number_format((float) $sale->card, 2, '.', '') : '',
                        'online' => $sale->online ? number_format((float) $sale->online, 2, '.', '') : '',
                        'cgst' => $sale->cgst ? number_format((float) $sale->cgst, 2, '.', '') : '',
                        'sgst' => $sale->sgst ? number_format((float) $sale->sgst, 2, '.', '') : '',
                        'vat' => $sale->vat ? number_format((float) $sale->vat, 2, '.', '') : '',
                        'taxamt' => $sale->taxamt ? number_format((float) $sale->taxamt, 2, '.', '') : '',
                        'taxableamt' => $sale->taxableamt ? number_format((float) $sale->taxableamt, 2, '.', '') : '',
                        'is_saleeditable' => ($sale->source_type == 4 || $sale->source_type == 5) ? false : true,
                        'is_cancelled' => $sale->salecancelmaster_id ? true : false,
                        'cancelled_reason' => $sale->salecancelmaster_id ? $sale->salecancelmaster->name : '',
                        'cancelled_note' => $sale->salecancelmaster_id ? $sale->cancelnote : '',
                        'cancelled_by' => $sale->salecancelmaster_id ? $sale->canceledby->name : '',
                        'cancelled_at' => $sale->salecancelmaster_id ? Carbon::parse($sale->canceled_at)->format('d/m/Y h:i A') : '',
                        'created_at' => $sale->created_at ? $sale->created_at->format('d/m/Y h:i A') : '',
                        'created_by' => $sale->source_type != 4 ? $sale->createdby?->name : $sale->customer_name,
                        'updated_at' => $sale->updated_id ? $sale->updated_at->format('d/m/Y h:i A') : '',
                        'updated_by' => $sale->updated_id ? $sale->updatedby?->name : '',
                        'orderlist' => ShoworderitemResource::collection($saleitem),
                    ],
                ],
                    'Order Placed Successfully'];
            }
        } else {

            if ($salesdetails['sales_uuid']) {
                return [false, "You can't able hold this order"];
            }

            $salehold = Salehold::updateorCreate([
                'uuid' => $salesdetails['saleshold_uuid'],
                'reference_id' => $salesdetails['reference_id'],
            ], [
                'customer_id' => $customer ? $customer->id : null,
                'customer_name' => $customer ? $customer->name : null,
                'customer_phone' => $customer ? $customer->phone : null,
                'source_type' => isset($salesdetails['source_type']) && $salesdetails['source_type'] != '' ? $salesdetails['source_type'] : null,
            ]);
            if ($salehold->saleholditem->count() > 0) {
                $saleholditem_uuid = collect($salesdetails['salesitem'])->pluck('saleitem_uuid')->toArray();
                Saleholditem::where('salehold_id', $salehold->id)->whereNotIn('uuid', $saleholditem_uuid)->delete();
            }
            foreach ($salesdetails['salesitem'] as $key => $value) {
                Log::info(json_encode($value));
                $product = Product::where('uuid', $value->product_uuid)->first();
                Saleholditem::updateorCreate([
                    'uuid' => $value->saleholditem_uuid,
                    'salehold_id' => $salehold->id,
                ], [
                    'product_id' => $product->id,
                    'quantity' => $value->quantity,
                ]);
            }
            auth()->user()
                ->notify(new Adminbellnotification([
                    'message' => 'Sale has been holded',
                    'type' => 'SALE HOLD',
                ]));
            Trackmessagehelper::trackmessage(auth()->user(), $salehold, 'salehold', session()->getId(), 'API', 'Sale Holded Successfully');
            return [true, null, 'Sale has been holded'];
        }
    }

    public function adminholdorderlist()
    {
        return [true,
            new OrderholdCollection(Salehold::where('user_id', auth()->user()->id)
                    ->where(fn($q) =>
                        $q->where('uniqid', 'like', '%' . request('search') . '%')
                            ->orWhere('reference_id', 'like', '%' . request('search') . '%')
                            ->orWhere('customer_name', 'like', '%' . request('search') . '%')
                            ->orWhere('customer_phone', 'like', '%' . request('search') . '%')
                    )
                    ->latest()
                    ->paginate(10)),
            'adminholdorderlist'];
    }

    public function admingetholdorder()
    {
        return [true,
            OrderholdbyuuidResource::collection(Salehold::where('uuid', request('uuid'))->get()),
            'admingetholdorder'];
    }

    public function admindeleteholdorder()
    {
        $salehold = Salehold::where('uuid', request('uuid'))->first();
        Saleholditem::where('salehold_id', $salehold->id)->delete();
        auth()->user()
            ->notify(new Adminbellnotification([
                'message' => 'Sale deleted from hold list',
                'type' => 'SALE HOLD',
            ]));
        Trackmessagehelper::trackmessage(auth()->user(), $salehold, 'saleholddelete', session()->getId(), 'API', 'Sale Holded Deleted');
        $salehold->delete();
        return [true, null, 'Sale deleted from hold list'];
    }

    public function admindeleteholdorderitem()
    {
        Saleholditem::where('uuid', request('uuid'))->delete();

        return [true, null, 'admindeleteholdorderitem'];
    }

    public function admindeleteorderitem()
    {
        Saleitem::where('uuid', request('uuid'))->delete();

        return [true, null, 'admindeleteorderitem'];
    }

    public function adminsendredeemotp()
    {
        $customer = Customer::where('phone', request('phone'))->first();

        if ($customer) {
            $otp = Otp::digits(Config::get('archive.customerotp.digits'))
                ->expiry(Config::get('archive.customerotp.expiry'))
                ->generate(request('phone') . Config::get('archive.customerotp.randomid'));
            $customer->otp = $otp;
            $customer->save();
            Trackmessagehelper::trackmessage(auth()->user(), $customer, 'adminsendredeemotp', response()->apisessionid(), 'API', 'CUSTOMER REDEEM POINT OTP');
            Log::info("Phone Number " . request('phone') . " Customer Redeem Point otp = " . $otp);
            Otphistory::create(['panel' => 'ADMIN', 'details' => 'CUSTOMER REDEEM POINT OTP', 'phone' => request('phone'), 'otp' => $otp]);
            Smshelper::sms(request('phone'), $otp);
            return [true, [
                'expiryminutes' => Config::get('archive.customerotp.expiry'),
                'sysid' => $customer->sys_id],
                'Customer Redeem Point send otp'];
        } else {
            return [false, 'Phone Number deoes not match any customer'];
        }

    }

    public function adminverifyredeemotp()
    {
        $customer = Customer::where('phone', request('phone'))
            ->where('sys_id', request('sysid'))
            ->first();
        if ($customer->otp != request('otp')) {
            return [false, 'InCorrect OTP'];
        }
        $customer->otp = null;
        $customer->save();
        return [true, null, 'OTP Verified Successfully'];
    }

    public function adminresendredeemotp()
    {
        $customer = Customer::where('phone', request('phone'))->first();
        if ($customer) {
            $otp = Otp::digits(Config::get('archive.customerotp.digits'))
                ->expiry(Config::get('archive.customerotp.expiry'))
                ->generate(request('phone') . Config::get('archive.customerotp.randomid'));
            $customer->otp = $otp;
            $customer->save();
            Trackmessagehelper::trackmessage(auth()->user(), $customer, 'adminsendredeemresendotp', response()->apisessionid(), 'API', 'CUSTOMER REDEEM POINT OTP Resend');
            Log::info("Phone Number " . request('phone') . " Customer Redeem Point Resend otp = " . $otp);
            Otphistory::create(['panel' => 'ADMIN', 'details' => 'CUSTOMER REDEEM POINT Resend OTP', 'phone' => request('phone'), 'otp' => $otp]);
            Smshelper::sms(request('phone'), $otp);
            return [true, [
                'expiryminutes' => Config::get('archive.customerotp.expiry'),
                'sysid' => $customer->sys_id],
                'Customer Redeem Point resend otp'];
        } else {
            return [false, 'Invalid Customer Phone Number'];
        }
    }

    public function adminupdateordertransactionid()
    {
        $sale = Sale::where('uuid', request('sale_uuid'))->first();

        $sale->update([
            'transaction_id' => request('transaction_id'),
        ]);
        Trackmessagehelper::trackmessage(auth()->user(), $sale, 'adminupdateordertransactionid', session()->getId(), 'API', 'Sale Transaction ID Updated');

        return [true, null, 'Transaction ID Updated Successfully'];
    }
}
