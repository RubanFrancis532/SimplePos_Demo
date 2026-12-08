<div class="{{ $col }} mx-auto mb-1">
    <nav class="nav nav-pills flex-column flex-sm-row shadow-sm rounded-pill bg-white">
        @can('Add User Setting')
        <a class="flex-sm-fill text-sm-center nav-link rounded-pill {{ $name == 'adduser' ? 'active' : '' }}" aria-current="page" href="{{ route('usercreateoredit') }}">{{ __('Add User') }}</a>
        @endcan
        @can('Change Password Setting')
        <a class="flex-sm-fill text-sm-center nav-link rounded-pill {{ $name == 'changepassword' ? 'active' : '' }}" href="{{ route('userchangepassword') }}">{{ __('Change Password') }}</a>
        @endcan
        @can('Add Role Setting')
        <a class="flex-sm-fill text-sm-center nav-link rounded-pill {{ $name == 'userrole' ? 'active' : '' }}" href="{{ route('userrole') }}">Add Role</a>
        @endcan
    </nav>
</div>
