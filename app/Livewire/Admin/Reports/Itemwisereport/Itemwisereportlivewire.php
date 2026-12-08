<?php

namespace App\Livewire\Admin\Reports\Itemwisereport;

use App\Export\Admin\Reports\Itemwisereport\ItemwisereportExport;
use App\Livewire\Livewirehelper\Report\reportLivewireTrait;
use App\Models\Admin\Product\Product;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class Itemwisereportlivewire extends Component
{

    use reportLivewireTrait;
    public $productimage, $selected_image_row;

    public function export()
    {
        $itemwisereport = $this->query()->get();
        return Excel::download(new ItemwisereportExport($itemwisereport), 'itemwisereport.xls');

    }

    public function pdf()
    {
        $itemwisereport = $this->query()->get();
        $pdf = PDF::loadView('livewire.admin.reports.itemwisereport.itemwisereportpdf', compact('itemwisereport'))->output();
        return response()->streamDownload(fn() => print($pdf), "itemwisereport_" . date('d-m-y') . ".pdf");
    }

    protected function query()
    {
        return Product::whereHas('saleitem', fn(Builder $q) => $q->whereBetween('created_at', [$this->from_date . " 00:00:00", $this->to_date . " 23:59:59"])->orderBy($this->sortColumnName, $this->sortDirection))
            ->where(fn($query) =>
                $query->where('uniqid', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('name', 'like', '%' . $this->searchTerm . '%')
                    ->orWhereHas('productcategory', fn($q) => $q->where('name', 'like', '%' . $this->searchTerm . '%')));
    }

    public function showimage($productid)
    {
        $this->productimage = Product::find($productid);
        $this->selected_image_row = $this->productimage->uniqid;
    }

    #[Computed]
    protected function itemwisereport()
    {
        return $this->query()
            ->paginate($this->paginationlength)
            ->onEachSide(1);
    }

    public function render()
    {
        return view('livewire.admin.reports.itemwisereport.itemwisereportlivewire');
    }
}
