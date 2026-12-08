<?php

namespace App\Livewire\Admin\Reports\Customerreport;

use App\Export\Admin\Reports\Customerreport\CustomerreportExport;
use App\Livewire\Livewirehelper\Report\reportLivewireTrait;
use App\Models\Admin\Customer\Customer;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class Customerreportlivewire extends Component
{

    use reportLivewireTrait;

    public function export()
    {
        $customerreport = $this->query()->get();
        return Excel::download(new CustomerreportExport($customerreport), 'customerreport.xls');
    }

    public function pdf()
    {
        $customerreport = $this->query()->get();
        $pdf = PDF::loadView('livewire.admin.reports.customerreport.customerreportpdf', compact('customerreport'))->output();
        return response()->streamDownload(fn() => print($pdf), "customerreport_" . date('d-m-y') . ".pdf");
    }

    protected function query()
    {
        return Customer::where(fn($query) =>
            $query->where('uniqid', 'like', '%' . $this->searchTerm . '%')
                ->orWhere('name', 'like', '%' . $this->searchTerm . '%')
                ->orWhere('phone', 'like', '%' . $this->searchTerm . '%'))
            ->orderBy($this->sortColumnName, $this->sortDirection);
    }

    #[Computed]
    protected function customerreport()
    {
        return $this->query()
            ->paginate($this->paginationlength)
            ->onEachSide(1);
    }

    public function render()
    {
        return view('livewire.admin.reports.customerreport.customerreportlivewire');
    }
}
