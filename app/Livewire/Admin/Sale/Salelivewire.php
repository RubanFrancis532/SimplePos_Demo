<?php

namespace App\Livewire\Admin\Sale;

use App\Livewire\Livewirehelper\Datatable\datatableLivewireTrait;
use App\Livewire\Livewirehelper\Miscellaneous\miscellaneousLivewireTrait;
use App\Models\Admin\Sale\Sale;
use App\Models\Admin\Settings\Mastersettings\Salecancelmaster;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Salelivewire extends Component
{
    use datatableLivewireTrait, miscellaneousLivewireTrait;

    public $showdata, $salecancelmaster_id, $cancelnote, $cancelsaledata, $password;

    protected function rules(): array
    {

        return [
            'salecancelmaster_id' => 'required',
            'cancelnote' => 'required|min:3|max:255',
            'password' => 'required|min:8',
        ];
    }

    protected function databind($saleid, $type): void
    {
        $cancelsaledata = Sale::with('saleitem')->find($saleid);

        if ($type == 'edit') {
            $this->cancelsaledata = $cancelsaledata;
            $this->model_id = $saleid;
        } else {
            $this->showdata = $cancelsaledata;
        }
    }

    public function print($printid): void
    {
        $this->databind($printid, 'print');
        $this->dispatch('printmodal');
    }

    public function updatecancelsale(): void
    {
        $validatedData = $this->validate();
        try {

            DB::beginTransaction();
            if (Hash::check($this->password, auth()->user()->password)) {
                $this->cancelsaledata->update([
                    'salecancelmaster_id' => $validatedData['salecancelmaster_id'],
                    'cancelnote' => $validatedData['cancelnote'],
                    'canceled_at' => Carbon::now(),
                    'canceledby_id' => auth()->user()->id,
                ]);
                DB::commit();
                $this->formreset();
                $this->dispatch('closemodal');
                $this->toaster('success', 'Sale Cancelled');
            } else {
                $this->toaster('warning', 'Invalid Password');
            }

        } catch (Exception $e) {
            $this->exceptionerror(auth()->user(), 'admin_sales_cancelled', 'error_one : ' . $e->getMessage());
        } catch (QueryException $e) {
            $this->exceptionerror(auth()->user(), 'admin_sales_cancelled', 'error_two : ' . $e->getMessage());
        } catch (PDOException $e) {
            $this->exceptionerror(auth()->user(), 'admin_sales_cancelled', 'error_three : ' . $e->getMessage());
        }
    }

    public function formreset(): void
    {
        $this->resetValidation();
        $this->salecancelmaster_id = $this->cancelnote = $this->model_id = $this->password = null;
    }

    #[Computed]
    public function sale()
    {
        return Sale::query()
            ->where(function ($query) {
                $query->where('uniqid', 'like', '%' . $this->searchTerm . '%');
            })
            ->orderBy($this->sortColumnName, $this->sortDirection)
            ->paginate($this->paginationlength)
            ->onEachSide(1);
    }

    #[Computed]
    public function salecancelmasterlist()
    {
        return Salecancelmaster::where('active', true)->pluck('name', 'id');
    }

    public function render(): View
    {
        return view('livewire.admin.sale.salelivewire');
    }
}
