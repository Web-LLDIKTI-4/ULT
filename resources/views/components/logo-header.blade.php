<div class="logo-header" data-background-color="white">
    {{-- Logo --}}
    <a href="{{ route('superadmin.index') }}" class="logo d-flex align-items-center">
        <img src="{{ safe_image_url($attributes['logo_instansi'], 'images', 'images/default/logo.png') }}" 
             alt="Logo Instansi" 
             class="navbar-brand me-2" 
             style="height: 50px; width: auto; max-width: 120px; object-fit: contain;">
    </a>
    {{-- Toggle Nav --}}
    <div class="nav-toggle">
        <button class="btn btn-toggle toggle-sidebar">
            <i class="gg-menu-right"></i>
        </button>
        <button class="btn btn-toggle sidenav-toggler">
            <i class="gg-menu-left"></i>
        </button>
    </div>
    <button class="topbar-toggler more">
        <i class="gg-more-vertical-alt"></i>
    </button>
</div>