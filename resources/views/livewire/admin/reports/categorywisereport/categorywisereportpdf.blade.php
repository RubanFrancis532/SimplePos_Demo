<div>
    <div style="text-align:center;">
        <h3>Categorywise Report</h3>
    </div>
    <table style="border: 1px solid; border-collapse: collapse; width:100%; font-size:10px;">
        <thead>
            <tr>
                <th style="border: 1px solid;">S.NO</th>
                <th style="border: 1px solid;">CATEGORY</th>
                <th style="border: 1px solid;">ITEMS</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categorywisereport as $key => $item)
                <tr>
                    <td style="border: 1px solid;text-align:center;">{{ $key + 1 }}</td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->name }}</td>
                    <td style="border: 1px solid;text-align:center;">
                        @foreach ($item->product as $index => $eachproduct)
                            @if ($index == 0)
                                {{ $eachproduct->name }} -
                                {{ $eachproduct->saleitem->whereBetween('created_at', [$from_date . ' 00:00:00', $to_date . ' 23:59:59'])->sum('quantity') }}
                            @else
                                , {{ $eachproduct->name }} -
                                {{ $eachproduct->saleitem->whereBetween('created_at', [$from_date . ' 00:00:00', $to_date . ' 23:59:59'])->sum('quantity') }}
                            @endif
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
