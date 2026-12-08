<div>
    <div style="text-align:center;">
        <h3>Customer Sales Report</h3>
    </div>
    <table style="border: 1px solid; border-collapse: collapse; width:100%; font-size:10px;">
        <thead>
            <tr>
                <th style="border: 1px solid;">S.NO</th>
                <th style="border: 1px solid;">SALES ID</th>
                <th style="border: 1px solid;">ITEM</th>
                <th style="border: 1px solid;">PAYMENT MODE</th>
                <th style="border: 1px solid;">AMOUNT</th>
                <th style="border: 1px solid;">SOLD AT</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customerviewreport as $key => $item)
                <tr>
                    <td style="border: 1px solid;text-align:center;">{{ $key + 1 }}</td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->uniqid }}</td>
                    <td style="border: 1px solid;text-align:center;">
                        @foreach ($item->saleitem as $index => $eachsaleitem)
                            @if ($index == 0)
                                {{ $eachsaleitem->product->name }} - {{ $eachsaleitem->quantity }}
                            @else
                                , {{ $eachsaleitem->product->name }} - {{ $eachsaleitem->quantity }}
                            @endif
                        @endforeach
                    </td>
                    <td style="border: 1px solid;text-align:center;">
                        {{ $item->mode ? Config::get('archive.mode')[$item->mode] : '-' }}
                    </td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->grandtotal }} </td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->created_at->format('d-m-Y h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
