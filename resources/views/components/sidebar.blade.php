<?php
    $sidebarMenu = config('sidebar-menu');
?>

<div class="sidebar sidebar-style-2" data-background-color="white">
    {{-- Sidebar Logo --}}
    <div class="sidebar-logo">
        {{-- Logo Header --}}
        <x-logo-header logo="{{ $attributes['logo'] }}" />
    </div>

    {{-- Sidebar Menu --}}
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-primary">
                @foreach($sidebarMenu as $menu)
                    @if(isset($menu['section']))
                        @php
                            $showSection = true;
                            if (isset($menu['permission'])) {
                                if (is_array($menu['permission'])) {
                                    $showSection = false;
                                    foreach ($menu['permission'] as $perm) {
                                        if (auth()->user()->hasPermission($perm)) {
                                            $showSection = true;
                                            break;
                                        }
                                    }
                                } else {
                                    $showSection = auth()->user()->hasPermission($menu['permission']);
                                }
                            }

                            if (isset($menu['roles'])) {
                                $showSection = $showSection && in_array(auth()->user()->roleid, $menu['roles']);
                            }
                        @endphp
                        @if($showSection)
                            <li class="nav-section">
                                <span class="sidebar-mini-icon">
                                    <i class="{{ $menu['icon'] ?? 'ti ti-dots' }}"></i>
                                </span>
                                <h4 class="text-section">{{ $menu['section'] }}</h4>
                            </li>
                        @endif
                    @elseif(isset($menu['route']) && isset($menu['title']))
                        @php
                            $show = true;
                            if (isset($menu['roles'])) {
                                $show = in_array(auth()->user()->roleid, $menu['roles']);
                            }
                            if (isset($menu['permission'])) {
                                $show = $show && auth()->user()->hasPermission($menu['permission']);
                            }
                        @endphp
                        @if($show)
                            <li class="nav-item">
                                <x-sidebar-link href="{{ route($menu['route']) }}" :active="request()->routeIs($menu['route'].'*')">
                                    <i class="{{ $menu['icon'] }}"></i>
                                    <p>{{ $menu['title'] }}</p>
                                </x-sidebar-link>
                            </li>
                        @endif
                    @endif
                @endforeach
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
