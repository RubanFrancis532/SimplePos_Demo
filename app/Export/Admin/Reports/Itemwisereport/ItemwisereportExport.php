<?php

namespace App\Export\Admin\Reports\Itemwisereport;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemwisereportExport implements FromCollection, WithMapping, WithHeadings
{
    use Exportable;

    private $itemwisereport;

    public function __construct($itemwisereport)
    {
        $this->itemwisereport = $itemwisereport;
    }

    public function collection()
    {
        return $this->itemwisereport;
    }

    public function map($itemwisereport): array
    {
        return [
            $itemwisereport->productcategory->name,
            $itemwisereport->name,
            $itemwisereport->saleitem->sum('quantity'),
            $itemwisereport->saleitem->sum('grandtotal'),
        ];
    }

    public function headings(): array
    {
        return [['ITEMWISE REPORT'], [], [
            'CATEGORY',
            'ITEM NAME',
            'QUANTITY',
            'AMOUNT',
        ],
        ];
    }

}
