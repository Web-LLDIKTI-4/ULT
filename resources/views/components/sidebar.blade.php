<div class="sidebar sidebar-style-2" data-background-color="white">
    {{-- Sidebar Logo --}}
    <div class="sidebar-logo">
        {{-- Logo Header --}}
        <x-logo-header logo_instansi="{{ $attributes['logo_instansi'] }}" />
    </div>

    {{-- Sidebar Menu --}}
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-primary">
                <li class="nav-item">
                    <x-sidebar-link href="{{ route('dashboard.index') }}" :active="request()->routeIs('dashboard.index')">
                        <i class="ti ti-layout-dashboard"></i>
                        <p>Dashboard</p>
                    </x-sidebar-link>
                </li>
                @if (auth()->user()->roles && auth()->user()->roles->jenis_role === 'SUPERADMIN')
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="ti ti-dots fs-5"></i>
                    </span>
                    <h4 class="text-section">Master Data</h4>
                </li>
                <li class="nav-item">
                    <x-sidebar-link href="{{ route('permissions.index') }}" :active="request()->routeIs('permissions.*')">
                        <i class="ti ti-accessible"></i>
                        <p>Permissions</p>
                    </x-sidebar-link>
                </li>
                <li class="nav-item">
                    <x-sidebar-link href="{{ route('roles.index') }}" :active="request()->routeIs('roles.*')">
                        <i class="ti ti-user-circle"></i>
                        <p>Role</p>
                    </x-sidebar-link>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="ti ti-dots fs-5"></i>
                    </span>
                    <h4 class="text-section">Manajemen Pengguna</h4>
                </li>
                <li class="nav-item">
                    <x-sidebar-link href="{{ route('users.index') }}" :active="request()->routeIs('users.*')">
                        <i class="ti ti-users"></i>
                        <p>Manajemen User</p>
                    </x-sidebar-link>
                </li>
                @endif
            </ul>
        </div>
    </div>
</div>

<style>
    .sidebar,
    .sidebar[data-background-color="white"] {
        box-shadow: none;
    }

    @media (min-width: 992px) {
        .sidebar .nav,
        .sidebar[data-background-color="white"] .nav {
            margin-top: 10px;
        }
    }

    .sidebar.sidebar-style-2 .nav .nav-item a {
        padding: 9px 12px;
        border-radius: 12px;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a:hover p,
    .sidebar.sidebar-style-2 .nav .nav-item a:hover i,
    .sidebar.sidebar-style-2 .nav .nav-item a:focus p,
    .sidebar.sidebar-style-2 .nav .nav-item a:focus i,
    .sidebar.sidebar-style-2
        .nav
        .nav-item
        a[data-toggle="collapse"][aria-expanded="true"]
        p,
    .sidebar.sidebar-style-2
        .nav
        .nav-item
        a[data-toggle="collapse"][aria-expanded="true"]
        i {
        color: {{ $attributes['theme_color'] }} !important;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a p {
        line-height: normal;
        color: #575962 !important;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a i {
        font-size: 21px !important;
    }

    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active {
        background: {{ $attributes['theme_color'] }} !important;
        box-shadow: 0 17px 20px -8px rgba(77, 91, 236, 0.231372549);
    }

    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active p,
    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active i {
        color: #ffffff !important;
    }

    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active:hover p,
    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active:hover i,
    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active:focus p,
    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active:focus i {
        color: #ffffff !important;
    }

    .sidebar .nav.nav-primary > .nav-item a:focus i,
    .sidebar .nav.nav-primary > .nav-item a:hover i,
    .sidebar
        .nav.nav-primary
        > .nav-item
        a[data-toggle="collapse"][aria-expanded="true"]
        i,
    .sidebar[data-background-color="white"] .nav.nav-primary > .nav-item a:focus i,
    .sidebar[data-background-color="white"] .nav.nav-primary > .nav-item a:hover i,
    .sidebar[data-background-color="white"]
        .nav.nav-primary
        > .nav-item
        a[data-toggle="collapse"][aria-expanded="true"]
        i {
        color: {{ $attributes['theme_color'] }} !important;
    }
</style>