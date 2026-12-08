<div>
    <div style="text-align:center;">
        <h3>Itemwise Report</h3>
    </div>
    <table style="border: 1px solid; border-collapse: collapse; width:100%; font-size:10px;">
        <thead>
            <tr>
                <th style="border: 1px solid;">S.NO</th>
                <th style="border: 1px solid;">CATEGORY</th>
                <th style="border: 1px solid;">ITEM NAME</th>
                <th style="border: 1px solid;">QUANTITY</th>
                <th style="border: 1px solid;">AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($itemwisereport as $key => $item)
                <tr>
                    <td style="border: 1px solid;text-align:center;">{{ $key + 1 }}</td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->productcategory->name }}</td>
                    <td style="border: 1px solid;text-align:center;">
                        {{ $item->name }}
                    </td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->saleitem->sum('quantity') }} </td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->saleitem->sum('grandtotal') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
