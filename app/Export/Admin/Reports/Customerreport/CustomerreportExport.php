<?php

namespace App\Export\Admin\Reports\Customerreport;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomerreportExport implements FromCollection, WithMapping, WithHeadings
{
    use Exportable;

    private $customerreport;

    public function __construct($customerreport)
    {
        $this->customerreport = $customerreport;
    }

    public function collection()
    {
        return $this->customerreport;
    }

    public function map($customerreport): array
    {
        return [
            $customerreport->uniqid,
            $customerreport->name,
            $customerreport->phone,
            $customerreport->credit > 0 && $customerreport->credit != null ? $customerreport->credit : '-',
        ];
    }

    public function headings(): array
    {
        return [['CUSTOMER REPORT'], [], [
            'CUSTOMER ID',
            'CUSTOME NAME',
            'MOBILE NUMBER',
            'DUE AMOUNT',
        ],
        ];
    }

}
