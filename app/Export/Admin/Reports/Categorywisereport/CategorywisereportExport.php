<?php

namespace App\Export\Admin\Reports\Categorywisereport;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CategorywisereportExport implements FromCollection, WithMapping, WithHeadings
{
    use Exportable;

    private $categorywisereport, $from_date, $to_date;

    public function __construct($categorywisereport, $from_date, $to_date)
    {
        $this->categorywisereport = $categorywisereport;
        $this->from_date = $from_date;
        $this->to_date = $to_date;

    }

    public function collection()
    {
        return $this->categorywisereport;
    }

    public function map($categorywisereport): array
    {
        $item_data = '';
        foreach ($categorywisereport->product as $key => $item) {

            if ($key == 0) {
                $item_data .= $item->name . ' - ' . $item->saleitem->whereBetween('created_at', [$this->from_date . ' 00:00:00', $this->to_date . ' 23:59:59'])->sum('quantity');
            } elseif ($key > 0) {
                $item_data .= ', ' . $item->name . ' - ' . $item->saleitem->whereBetween('created_at', [$this->from_date . ' 00:00:00', $this->to_date . ' 23:59:59'])->sum('quantity');
            }

        }

        return [
            $categorywisereport->name,
            $item_data,
        ];
    }

    public function headings(): array
    {
        return [['ITEMWISE REPORT'], [], [
            'CATEGORY',
            'ITEMS',
        ],
        ];
    }

}
