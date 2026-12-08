<div class="card">
    <div class="card-header text-white theme_bg_color">
        PERMISSION
        <a class="btn btn-sm btn-secondary shadow float-end mx-1" href="{{ route('userrole') }}" role="button">Back</a>
    </div>
    <div class="card-body">
        <div class="col-md-6 d-flex gap-4 my-1">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="permission" wire:model.live="selectallstatus">
                <label class="form-check-label" for="permission">
                    Select All
                </label>
            </div>
            @foreach ($this->permission->where('permissionsheading', 'dashboard')->chunk(4) as $chunk)
            @foreach ($chunk as $value)
            <div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                    <label class="form-check-label" for="permission{{ $value->id }}">
                        {{ $value->name }}
                    </label>
                </div>
            </div>
            @endforeach
            @endforeach
        </div>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                HEADER NAV
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'header_nav')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SIDE NAV
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'side_nav')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SUPPLIER
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'supplier')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                PRODUCT
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'products')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                STOCK ADJUSTMENT
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'stockadjustment')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>


        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SALE
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'sale')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>


        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SALE HOLD
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'salehold')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SALE RETURN
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'salereturn')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                PURCHASE
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'purchase')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                PURCHASE RETURN
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'purchasereturn')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>



        <div class="card">
            <div class="card-header text-white theme_bg_color">
                EXPENSE
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'expense')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>


        <div class="card">
            <div class="card-header text-white theme_bg_color">
                CUSTOMER
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'customers')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                REPORTS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'reports')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>


        <div class="card">
            <div class="card-header text-white theme_bg_color">
                PRODUCT CATEGORY SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'productcategory_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>


        <div class="card">
            <div class="card-header text-white theme_bg_color">
                UOM SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'uom_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>


        <div class="card">
            <div class="card-header text-white theme_bg_color">
                EXPENSE CATEGORY SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'epxpensecategory_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SALE CANCEL MASTER SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'salecancelmaster_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>


        <div class="card">
            <div class="card-header text-white theme_bg_color">
                USER SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'user_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                ROLE SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'role_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                EMAIL SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'email_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                GATEWAY SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'gateway_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SMS SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'sms_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                THEME SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'theme_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                FCM SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'fcm_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>


        <div class="card">
            <div class="card-header text-white theme_bg_color">
                CURRENCY SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'currency_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                TIMEZONE SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'timezone_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                STATE SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'state_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                CITY SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'city_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                FAQ SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'city_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                SUPPORT SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'support_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                ALERT SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'alert_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="card">
            <div class="card-header text-white theme_bg_color">
                PUSH NOTIFICATION SETTINGS
            </div>
            <div class="card-body">
                @foreach ($this->permission->where('permissionsheading', 'pushnotification_settings')->chunk(4) as $chunk)
                <div class="row">
                    @foreach ($chunk as $value)
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="permission{{ $value->id }}" wire:click="markpermission({{ $value->id }})" {{ $role->hasPermissionTo($value->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission{{ $value->id }}">
                                {{ $value->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <br>
    </div>
</div>
