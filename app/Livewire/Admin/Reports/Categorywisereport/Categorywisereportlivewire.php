<?php

namespace App\Livewire\Admin\Reports\Categorywisereport;

use App\Export\Admin\Reports\Categorywisereport\CategorywisereportExport;
use App\Livewire\Livewirehelper\Report\reportLivewireTrait;
use App\Models\Admin\Settings\Mastersettings\Productcategory;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class Categorywisereportlivewire extends Component
{

    use reportLivewireTrait;

    public function export()
    {
        $categorywisereport = $this->query()->get();
        return Excel::download(new CategorywisereportExport($categorywisereport, $this->from_date, $this->to_date), 'categorywisereport.xls');

    }

    public function pdf()
    {
        $categorywisereport = $this->query()->get();
        $from_date = $this->from_date;
        $to_date = $this->to_date;
        $pdf = PDF::loadView('livewire.admin.reports.categorywisereport.categorywisereportpdf', compact('categorywisereport', 'from_date', 'to_date'))->output();
        return response()->streamDownload(fn() => print($pdf), "categorywisereport_" . date('d-m-y') . ".pdf");
    }

    protected function query()
    {
        return Productcategory::where(fn($query) =>
            $query->where('uniqid', 'like', '%' . $this->searchTerm . '%')
                ->orWhere('name', 'like', '%' . $this->searchTerm . '%')
                ->orWhereHas('product', fn($q) => $q->where('name', 'like', '%' . $this->searchTerm . '%')))
            ->orderBy($this->sortColumnName, $this->sortDirection);
    }

    #[Computed]
    protected function categorywisereport()
    {
        return $this->query()
            ->paginate($this->paginationlength)
            ->onEachSide(1);
    }

    public function render()
    {
        return view('livewire.admin.reports.categorywisereport.categorywisereportlivewire');
    }
}
