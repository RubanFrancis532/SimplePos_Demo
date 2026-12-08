<?php

namespace App\Livewire\Admin\Settings\User\Role;

use App\Livewire\Livewirehelper\Datatable\datatableLivewireTrait;
use App\Livewire\Livewirehelper\Miscellaneous\miscellaneousLivewireTrait;
use App\Models\Miscellaneous\Trackmessagehelper;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Rolelivewire extends Component
{

    use datatableLivewireTrait, miscellaneousLivewireTrait;

    public $formdata = [
        'name' => '',
        'active' => false,
        'note' => '',
    ];

    protected $listeners = ['formreset'];

    protected function rules(): array
    {
        return [
            'form.name' => 'required|min:2|max:20',
            'form.active' => 'nullable|boolean',
            'form.note' => 'nullable|min:5|max:255',
        ];
    }

    protected $messages = [
        'form.name.required' => 'The name cannot be empty.',
        'form.name.min' => 'The name field must be at least 2 characters.',
        'form.name.max' => 'The name field must not be greater than 20 characters.',
        'form.note.min' => 'The note field must be at least 5 characters.',
        'form.note.max' => 'The note field must not be greater than 255 characters.',
    ];

    public function mount(): void
    {
        $this->form = $this->formdata;
    }

    public function store()
    {
        $validatedData = $this->validate();

        $user = auth()->user();
        try {
            DB::beginTransaction();
            if ($this->model_id) {
                $role = Role::find($this->model_id);
                $role->update($validatedData['form']);
                Trackmessagehelper::trackmessage(auth()->user(), $role, 'role_createoredit', session()->getId(), 'WEB', 'Role Updated');
                $this->toaster('success', 'Role Setting Updated Successfully!!');
            } else {
                $role = Role::create($validatedData['form']);
                Trackmessagehelper::trackmessage(auth()->user(), $role, 'role_createoredit', session()->getId(), 'WEB', 'Role Created');
                $this->toaster('success', 'Role Setting Created Successfully!!');
            }
            DB::commit();
            $this->formreset();
            $this->dispatch('closemodal');
        } catch (Exception $e) {
            $this->exceptionerror($user, 'admin_roles_createoredit', 'error_one : ' . $e->getMessage());
        } catch (QueryException $e) {
            $this->exceptionerror($user, 'admin_roles_createoredit', 'error_two : ' . $e->getMessage());
        } catch (PDOException $e) {
            $this->exceptionerror($user, 'admin_roles_createoredit', 'error_three : ' . $e->getMessage());
        }
    }

    protected function databind($role_id, $type): void
    {
        $role = Role::find($role_id);

        if ($type == 'edit') {
            $this->form = $role->only('name', 'active', 'note');
            $this->form['active'] = ($this->form['active'] == 1) ? true : false;
            $this->model_id = $role_id;
        } else {
            $this->showdata = $role;
        }
    }

    #[Computed]
    public function role()
    {
        return Role::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->searchTerm . '%');
            })
            ->orderBy($this->sortColumnName, $this->sortDirection)
            ->paginate($this->paginationlength)
            ->onEachSide(1);
    }
    public function render()
    {
        return view('livewire.admin.settings.user.role.rolelivewire');
    }
}
