<?php

namespace App\Export\Admin\Reports\Customerreport;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomerviewreportExport implements FromCollection, WithMapping, WithHeadings
{
    use Exportable;

    private $customerviewreport;

    public function __construct($customerviewreport)
    {
        $this->customerviewreport = $customerviewreport;
    }

    public function collection()
    {
        return $this->customerviewreport;
    }

    public function map($customerviewreport): array
    {
        $item_data = '';
        foreach ($customerviewreport->saleitem as $key => $item) {

            if ($key == 0) {
                $item_data .= $item->product->name . ' - ' . $item->quantity;
            } elseif ($key > 0) {
                $item_data .= ', ' . $item->product->name . ' - ' . $item->quantity;
            }

        }
        return [
            $customerviewreport->uniqid,
            $item_data,
            $customerviewreport->mode ? config('archive.mode')[$customerviewreport->mode] : '-',
            $customerviewreport->grandtotal,
            $customerviewreport->created_at->format('d-m-Y h:i A'),
        ];
    }

    public function headings(): array
    {
        return [['CUSTOMER SALES REPORT'], [], [
            'SALE ID',
            'ITEM',
            'PAYMENT MODE',
            'AMOUNT',
            'SOLD AT',
        ],
        ];
    }

}
