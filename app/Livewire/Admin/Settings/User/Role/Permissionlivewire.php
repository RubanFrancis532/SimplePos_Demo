<?php

namespace App\Livewire\Admin\Settings\User\Role;

use Livewire\Attributes\Computed;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class Permissionlivewire extends Component
{

    public $role;
    public $selectallstatus = false;

    public function mount($id): void
    {
        $this->role = Role::find($id);
        $this->getselectallcheckbox();

    }

    public function getselectallcheckbox()
    {
        $permission = Permission::all();
        $assigned_permission = $this->role->permissions;
        $this->checkbox = [
            'side_nav' => !empty(array_diff($permission->where('permissionsheading', 'side_nav')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'side_nav')->pluck('id')->toArray())) ? false : true,
            'supplier' => !empty(array_diff($permission->where('permissionsheading', 'supplier')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'supplier')->pluck('id')->toArray())) ? false : true,
            'product' => !empty(array_diff($permission->where('permissionsheading', 'product')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'product')->pluck('id')->toArray())) ? false : true,
            'stockadjustment' => !empty(array_diff($permission->where('permissionsheading', 'stockadjustment')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'stockadjustment')->pluck('id')->toArray())) ? false : true,

            'sale' => !empty(array_diff($permission->where('permissionsheading', 'sale')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'sale')->pluck('id')->toArray())) ? false : true,
            'salehold' => !empty(array_diff($permission->where('permissionsheading', 'salehold')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'salehold')->pluck('id')->toArray())) ? false : true,
            'salereturn' => !empty(array_diff($permission->where('permissionsheading', 'salereturn')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'salereturn')->pluck('id')->toArray())) ? false : true,
            'purchase' => !empty(array_diff($permission->where('permissionsheading', 'purchase')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'purchase')->pluck('id')->toArray())) ? false : true,
            'purchasereturn' => !empty(array_diff($permission->where('permissionsheading', 'purchasereturn')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'purchasereturn')->pluck('id')->toArray())) ? false : true,

            'expense' => !empty(array_diff($permission->where('permissionsheading', 'expense')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'expense')->pluck('id')->toArray())) ? false : true,
            'customers' => !empty(array_diff($permission->where('permissionsheading', 'customers')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'customers')->pluck('id')->toArray())) ? false : true,
            'reports' => !empty(array_diff($permission->where('permissionsheading', 'reports')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'reports')->pluck('id')->toArray())) ? false : true,
            'settings' => !empty(array_diff($permission->where('permissionsheading', 'settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'settings')->pluck('id')->toArray())) ? false : true,
            'productcategory_settings' => !empty(array_diff($permission->where('permissionsheading', 'productcategory_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'productcategory_settings')->pluck('id')->toArray())) ? false : true,
            'uom_settings' => !empty(array_diff($permission->where('permissionsheading', 'uom_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'uom_settings')->pluck('id')->toArray())) ? false : true,
            'expensecategory_settings' => !empty(array_diff($permission->where('permissionsheading', 'expensecategory_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'expensecategory_settings')->pluck('id')->toArray())) ? false : true,
            'salecancelmaster_settings' => !empty(array_diff($permission->where('permissionsheading', 'salecancelmaster_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'salecancelmaster_settings')->pluck('id')->toArray())) ? false : true,
            'user_settings' => !empty(array_diff($permission->where('permissionsheading', 'user_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'user_settings')->pluck('id')->toArray())) ? false : true,
            'role_settings' => !empty(array_diff($permission->where('permissionsheading', 'role_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'role_settings')->pluck('id')->toArray())) ? false : true,
            'email_settings' => !empty(array_diff($permission->where('permissionsheading', 'email_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'email_settings')->pluck('id')->toArray())) ? false : true,
            'gateway_settings' => !empty(array_diff($permission->where('permissionsheading', 'gateway_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'gateway_settings')->pluck('id')->toArray())) ? false : true,
            'sms_settings' => !empty(array_diff($permission->where('permissionsheading', 'sms_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'sms_settings')->pluck('id')->toArray())) ? false : true,
            'theme_settings' => !empty(array_diff($permission->where('permissionsheading', 'theme_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'theme_settings')->pluck('id')->toArray())) ? false : true,
            'fcm_settings' => !empty(array_diff($permission->where('permissionsheading', 'fcm_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'fcm_settings')->pluck('id')->toArray())) ? false : true,
            'currency_settings' => !empty(array_diff($permission->where('permissionsheading', 'currency_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'currency_settings')->pluck('id')->toArray())) ? false : true,
            'timezone_settings' => !empty(array_diff($permission->where('permissionsheading', 'timezone_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'timezone_settings')->pluck('id')->toArray())) ? false : true,
            'state_settings' => !empty(array_diff($permission->where('permissionsheading', 'state_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'state_settings')->pluck('id')->toArray())) ? false : true,
            'city_settings' => !empty(array_diff($permission->where('permissionsheading', 'city_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'city_settings')->pluck('id')->toArray())) ? false : true,
            'faq_settings' => !empty(array_diff($permission->where('permissionsheading', 'faq_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'faq_settings')->pluck('id')->toArray())) ? false : true,
            'support_settings' => !empty(array_diff($permission->where('permissionsheading', 'support_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'support_settings')->pluck('id')->toArray())) ? false : true,
            'alert_settings' => !empty(array_diff($permission->where('permissionsheading', 'alert_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'alert_settings')->pluck('id')->toArray())) ? false : true,
            'pushnotification_settings' => !empty(array_diff($permission->where('permissionsheading', 'pushnotification_settings')->pluck('id')->toArray(), $assigned_permission->where('permissionsheading', 'pushnotification_settings')->pluck('id')->toArray())) ? false : true,

        ];

        $filtered_checkbox = collect($this->checkbox)->filter(function ($item, $key) {
            return $item == false;
        })->toArray();
        if (!empty($filtered_checkbox)) {
            $this->selectallstatus = false;
        } else {
            $this->selectallstatus = true;
        }
    }

    public function markpermission($permissionid): void
    {
        if ($this->role->hasPermissionTo($permissionid)) {
            $this->role->revokePermissionTo($permissionid);
            $this->selectallstatus = false;
            $this->toaster('error', 'Permission Revoked!!');
        } else {
            $this->role->givePermissionTo($permissionid);
            $this->toaster('success', 'Permission Granted!!');
        }
        $this->getselectallcheckbox();
    }

    public function updatingSelectallstatus(): void
    {
        if ($this->selectallstatus) {
            $this->role->syncPermissions([]);
            $this->toaster('error', 'All Permission Revoked!!');
            $this->selectallstatus = false;

        } else {
            $this->role->syncPermissions(Permission::pluck('id'));
            $this->toaster('success', 'All Permission Granted!!');
            $this->selectallstatus = true;
        }
    }

    public function selectmenupermissions($permissionsheading): void
    {
        $permissions = Permission::where('permissionsheading', $permissionsheading)->pluck('id');
        $assigned_permission = $this->role->permissions->where('permissionsheading', $permissionsheading)->pluck('id');

        $not_assignedpermission = array_diff($permissions->toArray(), $assigned_permission->toArray());
        if (!empty($not_assignedpermission)) {
            $selected_permission = $not_assignedpermission;
        } else {
            $selected_permission = $permissions;
        }
        collect($selected_permission)->each(function ($item, $key) use ($permissionsheading) {
            if ($this->checkbox[$permissionsheading] == true) {
                $this->role->givePermissionTo($item);
            } else {
                $this->role->revokePermissionTo($item);
            }

        });
        $this->getselectallcheckbox();
        $this->toaster('info', 'Permission Changed!!');
    }

    protected function toaster($type, $message): void
    {
        $this->dispatch('alert',
            ['type' => $type, 'message' => $message]);
    }

    #[Computed]
    public function permission()
    {
        return Permission::get();
    }
    public function render()
    {
        return view('livewire.admin.settings.user.role.permissionlivewire');
    }
}
