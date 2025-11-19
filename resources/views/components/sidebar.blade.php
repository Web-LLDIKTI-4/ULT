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
                @foreach($sidebarMenu as $index => $menu)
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

                            // Collect child menus
                            $childMenus = [];
                            if ($showSection) {
                                for ($i = $index + 1; $i < count($sidebarMenu); $i++) {
                                    if (isset($sidebarMenu[$i]['section'])) {
                                        break; // Stop at next section
                                    }
                                    
                                    $childMenu = $sidebarMenu[$i];
                                    $showChild = true;
                                    
                                    if (isset($childMenu['roles'])) {
                                        $showChild = in_array(auth()->user()->roleid, $childMenu['roles']);
                                    }
                                    if (isset($childMenu['permission'])) {
                                        $showChild = $showChild && auth()->user()->hasPermission($childMenu['permission']);
                                    }
                                    
                                    if ($showChild && isset($childMenu['route']) && isset($childMenu['title'])) {
                                        $childMenus[] = $childMenu;
                                    }
                                }
                            }

                            $hasChildren = count($childMenus) > 0;
                            $sectionId = 'section-' . \Str::slug($menu['section']);
                        @endphp
                        
                        @if($showSection && $hasChildren)
                            <li class="nav-item submenu">
                                <a data-bs-toggle="collapse" href="#{{ $sectionId }}" class="collapsed" aria-expanded="false">
                                    <i class="{{ $menu['icon'] ?? 'ti ti-dots' }}"></i>
                                    <p>{{ $menu['section'] }}</p>
                                </a>
                                <div class="collapse" id="{{ $sectionId }}">
                                    <ul class="nav nav-collapse">
                                        @foreach($childMenus as $childMenu)
                                            <li>
                                                <x-sidebar-link href="{{ route($childMenu['route']) }}" :active="request()->routeIs($childMenu['route'].'*')">
                                                    <i class="{{ $childMenu['icon'] ?? 'ti ti-point-filled' }}"></i>
                                                    <p>{{ $childMenu['title'] }}</p>
                                                </x-sidebar-link>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @elseif($showSection && !$hasChildren)
                            {{-- Section header tanpa children (seperti sebelumnya) --}}
                            <li class="nav-section">
                                <span class="sidebar-mini-icon">
                                    <i class="{{ $menu['icon'] ?? 'ti ti-dots' }}"></i>
                                </span>
                                <h4 class="text-section">{{ $menu['section'] }}</h4>
                            </li>
                        @endif
                    @elseif(isset($menu['route']) && isset($menu['title']))
                        @php
                            // Check if this menu is already rendered as child
                            $isChild = false;
                            for ($j = $index - 1; $j >= 0; $j--) {
                                if (isset($sidebarMenu[$j]['section'])) {
                                    // This menu belongs to a section
                                    $isChild = true;
                                    break;
                                }
                            }
                            
                            // Skip if it's a child menu (already rendered in collapse)
                            if ($isChild) {
                                continue;
                            }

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
        padding: 10px 12px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a i {
        font-size: 21px !important;
        min-width: 21px;
        width: 21px;
        flex-shrink: 0;
        text-align: center;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a p {
        flex: 1;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Submenu parent button specific styles */
    .sidebar.sidebar-style-2 .nav .nav-item.submenu > a {
        position: relative;
        padding: 10px 40px 10px 12px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar.sidebar-style-2 .nav .nav-item.submenu > a i {
        font-size: 21px !important;
        min-width: 21px;
        width: 21px;
        flex-shrink: 0;
        text-align: center;
    }

    .sidebar.sidebar-style-2 .nav .nav-item.submenu > a p {
        flex: 1;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        padding-right: 5px;
    }

    .sidebar.sidebar-style-2 .nav .nav-item.submenu > a::after {
        content: '\ea5f';
        font-family: 'tabler-icons';
        font-size: 18px;
        color: #575962;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%) rotate(0deg);
        transition: transform 0.3s ease;
    }

    .sidebar.sidebar-style-2 .nav .nav-item.submenu > a[aria-expanded="true"]::after {
        transform: translateY(-50%) rotate(0deg);
        color: {{ $attributes['theme_color'] }};
    }

    .sidebar.sidebar-style-2 .nav .nav-item.submenu > a.collapsed::after {
        transform: translateY(-50%) rotate(-90deg);
    }

    .sidebar.sidebar-style-2 .nav .nav-item a:hover p,
    .sidebar.sidebar-style-2 .nav .nav-item a:hover i,
    .sidebar.sidebar-style-2 .nav .nav-item a:focus p,
    .sidebar.sidebar-style-2 .nav .nav-item a:focus i,
    .sidebar.sidebar-style-2
        .nav
        .nav-item
        a[data-bs-toggle="collapse"][aria-expanded="true"]
        p,
    .sidebar.sidebar-style-2
        .nav
        .nav-item
        a[data-bs-toggle="collapse"][aria-expanded="true"]
        i {
        color: {{ $attributes['theme_color'] }} !important;
    }

    /* Collapse Animation */
    .sidebar .nav .collapse {
        transition: all 0.3s ease;
    }

    /* Sub Item Styles */
    .sidebar.sidebar-style-2 .nav .nav-collapse {
        padding-left: 0;
        margin-top: 5px;
        margin-bottom: 5px;
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li {
        list-style: none;
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a {
        padding: 10px 12px 10px 20px !important;
        margin: 2px 0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a i {
        font-size: 19px !important;
        color: #575962;
        transition: all 0.2s ease;
        min-width: 19px;
        width: 19px;
        flex-shrink: 0;
        text-align: center;
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a p {
        color: #575962;
        font-weight: 400;
        line-height: normal;
        margin: 0;
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a:hover {
        background: rgba({{
            hexdec(substr($attributes['theme_color'], 1, 2))
        }}, {{
            hexdec(substr($attributes['theme_color'], 3, 2))
        }}, {{
            hexdec(substr($attributes['theme_color'], 5, 2))
        }}, 0.1);
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a:hover p {
        color: {{ $attributes['theme_color'] }};
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a:hover i {
        color: {{ $attributes['theme_color'] }};
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a.active {
        background: {{ $attributes['theme_color'] }};
        box-shadow: 0 10px 15px -5px rgba({{
            hexdec(substr($attributes['theme_color'], 1, 2))
        }}, {{
            hexdec(substr($attributes['theme_color'], 3, 2))
        }}, {{
            hexdec(substr($attributes['theme_color'], 5, 2))
        }}, 0.3);
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a.active p {
        color: #ffffff !important;
        font-weight: 500;
    }

    .sidebar.sidebar-style-2 .nav .nav-collapse li a.active i {
        color: #ffffff !important;
    }

    /* Section Header for non-collapsible sections */
    .sidebar .nav-section {
        margin-top: 20px;
        margin-bottom: 10px;
    }

    .sidebar .nav-section:first-child {
        margin-top: 0;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a p {
        line-height: normal;
        color: #575962 !important;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a i {
        font-size: 21px !important;
        min-width: 21px;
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
        a[data-bs-toggle="collapse"][aria-expanded="true"]
        i,
    .sidebar[data-background-color="white"] .nav.nav-primary > .nav-item a:focus i,
    .sidebar[data-background-color="white"] .nav.nav-primary > .nav-item a:hover i,
    .sidebar[data-background-color="white"]
        .nav.nav-primary
        > .nav-item
        a[data-bs-toggle="collapse"][aria-expanded="true"]
        i {
        color: {{ $attributes['theme_color'] }} !important;
    }
</style>

<script>
    // Auto expand active submenu
    document.addEventListener('DOMContentLoaded', function() {
        const activeLink = document.querySelector('.sidebar .nav-collapse li a.active');
        if (activeLink) {
            const collapse = activeLink.closest('.collapse');
            if (collapse) {
                // Show the collapse
                collapse.classList.add('show');
                // Set aria-expanded to true on the toggle link
                const toggleLink = document.querySelector('[href="#' + collapse.id + '"]');
                if (toggleLink) {
                    toggleLink.classList.remove('collapsed');
                    toggleLink.setAttribute('aria-expanded', 'true');
                }
            }
        }
    });
</script>
