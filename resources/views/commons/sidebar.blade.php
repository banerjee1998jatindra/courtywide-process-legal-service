<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ url('dashboard') }}">
                <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/dashboard.png') }}">
                <span class="menu-title ml-1">Dashboard</span>
            </a>
        </li>
        @switch(session('admin_role'))
            @case(\App\Models\admin::ROLE_SUPER_ADMIN)
            @case(\App\Models\admin::ROLE_ATTORNEY_ADMIN)
            @case(\App\Models\admin::ROLE_STAFF_ADMIN)
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('open-requests') }}">
                        <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/opencreditrequest.png') }}">
                        <span class="menu-title">Open Credit Requests</span>
                        <i class="menu-arrow"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('invoices') }}">
                        <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/finance.png') }}">
                        <span class="menu-title">Finance</span>
                        <i class="menu-arrow"></i>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink"
                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/user.png') }}">
                        <span class="menu-title">Users</span>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <a class="dropdown-item" href="{{ url('users') }}">Staff</a>  
                        <a class="dropdown-item" href="{{ url('process-servers') }}">Process Servers</a>
                    </div>
                </li>
                @break
        @endswitch
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink"
                role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/placeorder.png') }}">
                <span class="menu-title">Place Order</span>
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="{{ url('place-order') }}">Process Serving</a>  
                <a class="dropdown-item" href="{{ url('subpoena-order') }}">Subpoena Domestication</a>
                <a class="dropdown-item" href="{{ url('e-recording-order') }}">E-Recording</a>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('close-order') }}">
                <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/close.png') }}">
                <span class="menu-title">Closed Order</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('pending-order') }}">
                <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/pending.png') }}">
                <span class="menu-title">Pending Order</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('draft-order') }}">
                <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/draft.png') }}">
                <span class="menu-title">Draft</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('order') }}">
                <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/incoming.png') }}">
                <span class="menu-title">{{ (session('admin_role') == \App\Models\admin::ROLE_OWNER_ADMIN || session('admin_role') == \App\Models\admin::ROLE_STAFF) ? 'Submitted' : 'Incoming' }} Order</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        @switch(session('admin_role'))
            @case(\App\Models\admin::ROLE_SUPER_ADMIN)
            @case(\App\Models\admin::ROLE_ATTORNEY_ADMIN)
            @case(\App\Models\admin::ROLE_STAFF_ADMIN)
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('executed-order') }}">
                        <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/executed.png') }}">
                        <span class="menu-title">Executed Order</span>
                    </a>
                </li>
            @break
        @endswitch

        <li class="nav-item">
            <a class="nav-link" href="{{ route('cases') }}">
                <img class="nav-icon" style="height: 30px; width: 30px;" src="{{ asset('images/icons/violet/cases.png') }}">
                <span class="menu-title">Manage Cases</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

    </ul>
</nav>