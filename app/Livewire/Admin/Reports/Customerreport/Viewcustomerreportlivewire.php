<?php

namespace App\Livewire\Admin\Reports\Customerreport;

use App\Export\Admin\Reports\Customerreport\CustomerviewreportExport;
use App\Livewire\Livewirehelper\Report\reportLivewireTrait;
use App\Models\Admin\Sale\Sale;
use Carbon\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class Viewcustomerreportlivewire extends Component
{

    use reportLivewireTrait;

    public $customer;

    public function mount($customer)
    {
        $this->customer = $customer;
        $this->from_date = Carbon::now()->subDays(7)->format('Y-m-d');
        $this->to_date = Carbon::tomorrow()->format('Y-m-d');
    }

    public function export()
    {
        $customerviewreport = $this->query()->get();
        return Excel::download(new CustomerviewreportExport($customerviewreport), 'customersales.xls');
    }

    public function pdf()
    {
        $customerviewreport = $this->query()->get();
        $pdf = PDF::loadView('livewire.admin.reports.customerreport.viewcustomerreportpdf', compact('customerviewreport'))->output();
        return response()->streamDownload(fn() => print($pdf), "customersales_" . date('d-m-y') . ".pdf");
    }

    protected function query()
    {
        return Sale::where('customer_id', $this->customer->id)->whereBetween('created_at', [$this->from_date . " 00:00:00", $this->to_date . " 23:59:59"])
            ->orderBy($this->sortColumnName, $this->sortDirection);
    }

    #[Computed]
    protected function customersalereport()
    {
        return $this->query()
            ->paginate($this->paginationlength)
            ->onEachSide(1);
    }

    public function render()
    {
        return view('livewire.admin.reports.customerreport.viewcustomerreportlivewire');
    }
}
