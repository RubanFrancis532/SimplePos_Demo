<div>
    <div style="text-align:center;">
        <h3>Customer Report</h3>
    </div>
    <table style="border: 1px solid; border-collapse: collapse; width:100%; font-size:10px;">
        <thead>
            <tr>
                <th style="border: 1px solid;">S.NO</th>
                <th style="border: 1px solid;">CUSTOMER ID</th>
                <th style="border: 1px solid;">CUSTOMER NAME</th>
                <th style="border: 1px solid;">MOBILE NUMBER</th>
                <th style="border: 1px solid;">DUE AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customerreport as $key => $item)
                <tr>
                    <td style="border: 1px solid;text-align:center;">{{ $key + 1 }}</td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->uniqid }}</td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->name }}</td>
                    <td style="border: 1px solid;text-align:center;">{{ $item->phone }}</td>
                    </td>
                    <td style="border: 1px solid;text-align:center;">
                        {{ $item->credit > 0 || $item->credit != null ? $item->credit : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
