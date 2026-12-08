<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SALE</title>
</head>

<body style="margin: auto;padding:auto;" onafterprint="myFunction()">
    <div style="margin-top:0;padding:2%;margin-bottom:0" id="printcontent">
        <div>
            <div style="text-align:center; font-size:20px;">
                <b>{{ App::make('companysetting') ? App::make('companysetting')->companyfullname : 'POS' }}</b>
            </div>

            @if (App::make('companysetting')?->gstno)
                <div>
                    <div>
                        {{ App::make('companysetting') ? App::make('companysetting')->address : '' }}.
                    </div>
                    <div>
                        @if (App::make('companysetting')?->gstno)
                            <div>
                                GST NO :
                                {{ App::make('companysetting') ? App::make('companysetting')->gstno : '' }}
                            </div>
                        @endif
                        <div>
                            Ph :
                            {{ App::make('companysetting') ? App::make('companysetting')->phone : '' }}
                            @if (App::make('companysetting')?->alternate_phone)
                                ,
                                {{ App::make('companysetting') ? App::make('companysetting')->alternate_phone : '' }}
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div style="text-align: center">
                    {{ App::make('companysetting') ? App::make('companysetting')->address : '' }}. <br>
                    Ph :
                    {{ App::make('companysetting') ? App::make('companysetting')->phone : '' }}
                    @if (App::make('companysetting')?->alternate_phone)
                        ,
                        {{ App::make('companysetting') ? App::make('companysetting')->alternate_phone : '' }}
                    @endif
                </div>
            @endif
            <div style="border-bottom: 1px dashed black;"></div>
            <div style="display:flex; justify-content:space-between;">
                <div><b>Bill No : </b> {{ $sale->uniqid }}</div>
                <div><b>Bill Date : </b> {{ $sale->created_at->format('d-m-Y h:i A') }}</div>
            </div>
            @if ($sale->customer_id)
                <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                    <div><b>Customer Name : </b> {{ $sale->customer_name }}</div>
                    <div><b>Customer Phone : </b>{{ $sale->customer_phone }}</div>
                </div>
            @endif
            {{-- <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                <div>Mode:
                    <b>{{ $sale->mode ? Config::get('archive.mode')[$sale->mode] : null }}</b>
                </div>
            </div> --}}
            <div style="border-bottom: 1px dashed black;"></div>
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <th
                            style="width: 55%; padding:3px 0px; font-size: 10px; text-align:left;border-bottom: 1px solid black;">
                            Item
                            Name</th>
                        @if (App::make('possetting')->tax_type == 2)
                            <th
                                style="width: 10%; padding:3px 0px; font-size: 10px; text-align:center;border-bottom: 1px solid black;">
                                GST
                            </th>
                        @elseif(App::make('possetting')->tax_type == 3)
                            VAT
                        @endif
                        <th
                            style="width: 10%; padding:3px 0px; font-size: 10px; text-align:center;border-bottom: 1px solid black;">
                            Qty
                        </th>
                        <th
                            style="width: 15%; padding:3px 0px; font-size: 10px; text-align:right;border-bottom: 1px solid black;">
                            Rate</th>
                        <th
                            style="width: 20%; padding:3px 0px; font-size: 10px; text-align:right;border-bottom: 1px solid black;">
                            Amount</th>
                    </tr>
                </thead>
                <tbody style="width: 100%;">
                    @foreach ($sale->saleitem as $eachsaleitem)
                        <tr style="width: 100%;">
                            <td style="width: 45%; font-size: 10px; text-align:left;">
                                {{ $eachsaleitem->product_name }}
                            </td>
                            @if (App::make('possetting')->tax_type == 2)
                                <td style="width: 10%; font-size: 10px; text-align:center;">
                                    {{ $eachsaleitem->cgst + $eachsaleitem->sgst }}
                                </td>
                            @elseif(App::make('possetting')->tax_type == 3)
                                <td style="width: 10%; font-size: 10px; text-align:center;">
                                    {{ $eachsaleitem->vat }} %
                                </td>
                            @endif

                            <td style="width: 10%; font-size: 10px; text-align:center;">
                                {{ $eachsaleitem->quantity }}
                            </td>
                            <td style="width: 15%; font-size: 10px; text-align:right;">
                                {{ $eachsaleitem->price }}
                            </td>
                            <td style="width: 20%; font-size: 10px; text-align:right;">
                                {{ $eachsaleitem->grandtotal }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td rowspan="4"
                            style="border-top:1.5px dashed black;border-bottom:1.5px dashed black; padding: 0; margin:0%; vertical-align:top; font-size: 10px;">
                            Qty : {{ $sale->saleitem->sum('quantity') }}
                        </td>
                        @if (App::make('possetting')->tax_type != 1)
                            <td style="border-top:1.5px dashed black;"></td>
                        @endif
                        <td colspan="2" style="border-top:1.5px dashed black;text-align:right;font-size:10px;">Extra
                            :</td>
                        <td style="border-top:1.5px dashed black;text-align:right;font-size:10px;">
                            {{ number_format($sale->extra_charges, 2) }}</td>
                    </tr>
                    <tr>
                        @if (App::make('possetting')->tax_type != 1)
                            <td></td>
                        @endif
                        <td colspan="2" style="text-align:right;font-size:10px;">Discount :</td>
                        <td style="text-align:right;font-size:10px;">
                            {{ number_format($sale->discount, 2) }}</td>
                    </tr>
                    <tr>
                        @if (App::make('possetting')->tax_type != 1)
                            <td></td>
                        @endif
                        <td colspan="2" style="text-align:right;font-size:10px;">Round Off :</td>
                        <td style="text-align:right;font-size:10px;">
                            {{ number_format($sale->roundoff, 2) }}</td>
                    </tr>
                    <tr style="border-bottom:1.5px dashed black;">
                        @if (App::make('possetting')->tax_type != 1)
                            <td style="border-bottom:1.5px dashed black;"></td>
                        @endif
                        <td colspan="2" style="border-bottom:1.5px dashed black;text-align:right;font-size:10px;">
                            Total Amt :</td>
                        <td style="border-bottom:1.5px dashed black;text-align:right;font-size:10px;">
                            {{ number_format($sale->grandtotal, 2) }}</td>
                    </tr>
                </tbody>
            </table>
            {{-- <div style="border-bottom: 1px solid black;"></div>
            <table style="width: 100%; border-collapse: collapse;">
                <tbody style="width: 100%;">
                    @if ($sale->discount || $sale->extra_charges)
                        <tr style="width: 100%; padding-top:1px;">
                            <td style="width: 50%; padding:0px 0px; font-size: 13px;text-align:left;">

                            </td>
                            <td style="width: 40%; padding:0px 0px; font-size: 13px;text-align:left;">
                                <b>Sub Total :</b>
                            </td>
                            <td style="width: 10%; padding:0px 0px; font-size: 13px;text-align:right;">
                                {{ number_format($sale->sub_total, 2) }}
                            </td>
                        </tr>
                    @endif
                    @if ($sale->extra_charges)
                        <tr style="width: 100%;">
                            <td style="width: 50%; padding:0px 0px; font-size: 13px;text-align:left;">

                            </td>
                            <td style="width: 40%; padding:0px 0px; font-size: 13px;text-align:left;">
                                <b>Extra Charges :</b>
                            </td>
                            <td style="width: 10%; padding:0px 0px; font-size: 13px;text-align:right;">
                                {{ number_format($sale->extra_charges, 2) }}
                            </td>
                        </tr>
                    @endif
                    @if ($sale->discount)
                        <tr style="width: 100%;">
                            <td style="width: 50%; padding:0px 0px; font-size: 13px;text-align:left;">

                            </td>
                            <td style="width: 40%; padding:0px 0px; font-size: 13px;text-align:left;">
                                <b>Discount :</b>
                            </td>
                            <td style="width: 10%; padding:0px 0px; font-size: 13px;text-align:right;">
                                {{ number_format($sale->discount, 2) }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <table
                style="width: 100%; border-collapse: collapse; margin-bottom:4px; padding-bottom:2px;">
                <tbody style="width: 100%;">
                    <tr style="width: 100%;">
                        <td
                            style="width: 50%; padding:0px 0px; font-size: 13px;text-align:left; margin-top:2px;">

                        </td>
                        <td
                            style="width: 40%; padding:0px 0px; font-size: 13px;text-align:right; margin-top:2px;">
                            <b style="margin-right:12px;">Total :</b>
                        </td>
                        <td
                            style="width: 10%; padding:0px 0px; font-size: 13px;text-align:right; margin-top:2px;">
                            {{ number_format($sale->grandtotal, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table> --}}
            <table style="width: 100%; border-bottom:1.5px dashed black;">
                <tr>
                    <td>
                        <b>Total Item{{ $sale->saleitem->count() > 1 ? 's' : '' }} :</b>
                        {{ $sale->saleitem->count() }}
                    </td>
                </tr>
            </table>
            <div>
                <table style="width: 100%;">
                    <tr>
                        <td>
                            Payment Mode
                            @if (App::make('possetting')->tax_type != 1)
                                <span>Inclusive of
                                    {{ App::make('possetting')->tax_type == 2 ? 'GST' : 'VAT' }}</span>
                                TAX
                            @endif
                        </td>
                        <td>
                            {{ $sale->mode ? config('archive.mode')[$sale->mode] : '' }}
                        </td>
                        <td class="text-end">
                            {{ number_format($sale->received_amount, 2) }}
                        </td>
                    </tr>

                </table>
            </div>
            @if (App::make('possetting')->tax_type == 2)
                <div>
                    <table class="w-100">
                        <thead>
                            <tr>
                                <th
                                    style="width: 70%; padding:3px 0px; font-size: 10px; text-align:left;border-bottom:1.5px dashed black;">
                                    GST Summary - Details :
                                </th>
                                <th
                                    style="width: 10%; padding:3px 0px; font-size: 10px; text-align:left; border-bottom:1.5px dashed black;">
                                </th>
                                <th
                                    style="width: 10%; padding:3px 0px; font-size: 10px; text-align:left; border-bottom:1.5px dashed black;">
                                </th>
                                <th
                                    style="width: 10%; padding:3px 0px; font-size: 10px; text-align:left; border-bottom:1.5px dashed black;">
                                </th>
                                <th
                                    style="width: 10%; padding:3px 0px; font-size: 10px; text-align:left; border-bottom:1.5px dashed black;">
                                </th>

                            </tr>
                        </thead>

                        <tbody>
                            <tr style="border-top:1.5px dashed black;border-bottom:1.5px dashed black;">
                                <td style="border-bottom:1.5px dashed black;">Perc
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    Taxable
                                </td>
                                <td style="border-bottom:1.5px dashed black;">SGST
                                </td>
                                <td style="border-bottom:1.5px dashed black;">CGST
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    Total
                                </td>
                            </tr>
                            @foreach ($sale->saleitem->unique('cgst') as $item)
                                <tr>
                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ $item->cgst + $item->sgst }}
                                    </td>
                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ number_format($sale->saleitem->where('cgst', $item->cgst)->sum('taxable'), 2) }}
                                    </td>
                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ number_format($sale->saleitem->where('sgst', $item->sgst)->sum('sgstamt'), 2) }}
                                    </td>
                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ number_format($sale->saleitem->where('cgst', $item->cgst)->sum('cgstamt'), 2) }}
                                    </td>
                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ number_format($sale->saleitem->where('cgst', $item->cgst)->sum('grandtotal'), 2) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr style="border-top:1.5px dashed black;border-bottom:1.5px dashed black;">
                                <td style="border-bottom:1.5px dashed black;">
                                    Total
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    {{ number_format($sale->taxableamt, 2) }}
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    {{ number_format($sale->sgst, 2) }}
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    {{ number_format($sale->cgst, 2) }}
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    {{ number_format($sale->grandtotal, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif

            @if (App::make('possetting')->tax_type == 3)
                <div>
                    <table class="w-100">
                        <thead>
                            <tr>
                                <th
                                    style="width: 80%; padding:3px 0px; font-size: 10px; text-align:left;border-bottom:1.5px dashed black;">
                                    VAT Summary - Details :
                                </th>
                                <th
                                    style="width: 10%; padding:3px 0px; font-size: 10px; text-align:left; border-bottom:1.5px dashed black;">
                                </th>
                                <th
                                    style="width: 10%; padding:3px 0px; font-size: 10px; text-align:left; border-bottom:1.5px dashed black;">
                                </th>
                                <th
                                    style="width: 10%; padding:3px 0px; font-size: 10px; text-align:left; border-bottom:1.5px dashed black;">
                                </th>

                            </tr>
                        </thead>

                        <tbody>
                            <tr style="border-top:1.5px dashed black;border-bottom:1.5px dashed black;">
                                <td style="border-bottom:1.5px dashed black;">Perc
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    Taxable
                                </td>
                                <td style="border-bottom:1.5px dashed black;">VAT
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    Total
                                </td>
                            </tr>
                            @foreach ($sale->saleitem->unique('vat') as $item)
                                <tr>
                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ $item->vat }}
                                    </td>
                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ number_format($sale->saleitem->where('vat', $item->vat)->sum('taxable'), 2) }}
                                    </td>
                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ number_format($sale->saleitem->where('vat', $item->vat)->sum('vatamt'), 2) }}
                                    </td>

                                    <td style="border-bottom:1.5px dashed black;">
                                        {{ number_format($sale->saleitem->where('vat', $item->vat)->sum('grandtotal'), 2) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr style="border-top:1.5px dashed black;border-bottom:1.5px dashed black;">
                                <td style="border-bottom:1.5px dashed black;">
                                    Total
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    {{ number_format($sale->taxableamt, 2) }}
                                </td>
                                <td style="border-bottom:1.5px dashed black;">
                                    {{ number_format($sale->vat, 2) }}
                                </td>

                                <td style="border-bottom:1.5px dashed black;">
                                    {{ number_format($sale->grandtotal, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif

            <div style="padding-top: 20px; text-align: center;">
                Thank you! Visit Again
            </div>
        </div>
    </div>

    @if ($type == 'sale')
        <script>
            const x = () => {
                window.print();
            };
            x();

            function myFunction() {
                var url = "{{ url('/') }}" + "/admin/sale";
                window.location.href = url;
            }
        </script>
    @else
        <script>
            const x = () => {
                window.print();
            };
            x();

            function myFunction() {
                var url = "{{ url('/') }}" + "/admin/salepos";
                window.location.href = url;
            }
        </script>
    @endif
</body>

</html>
