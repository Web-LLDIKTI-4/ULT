<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg">
    <div class="container-fluid">
        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
            {{-- <li class="nav-item dropdown hidden-caret align-self-center mt=3 me-3">
                <button onclick="fetch('/notifications/create').then((res)=>res.json()).then((data)=>alert('Notifikasi dikirim'))">Kirim Notifikasi</button>
            </li> --}}
            @if (auth()->user()->roleid && in_array(auth()->user()->roleid, [1, 7]))
                <li class="nav-item dropdown hidden-caret me-3">
                    <x-notification />
                </li>
            @endif
            <li class="nav-item topbar-user dropdown hidden-caret">
                @php
                    // Get fresh user data untuk memastikan tidak cache
                    $currentUser = \App\Models\User::with('roles')->find(auth()->id());
                    
                    // Prioritas: fresh user foto > auth user foto > default
                    $userFoto = null;
                    if ($currentUser && $currentUser->foto) {
                        $userFoto = $currentUser->foto;
                    } elseif (auth()->user() && auth()->user()->foto) {
                        $userFoto = auth()->user()->foto;
                    }
                @endphp
                {{-- User Profile --}}
                <a class="profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                        <img src="{{ safe_image_url($userFoto, 'foto_profiles', 'images/default/avatar.png') }}" alt="image profile" class="avatar-img rounded-circle">
                    </div>
                    <span class="profile-username">
                        <span class="fw-bold">
                            <i>Hi, {{ $currentUser->name ?? auth()->user()->name }}</i>
                        </span>
                    </span>
                </a>
                {{-- User Menu --}}
                <ul class="dropdown-menu dropdown-user animated fadeIn rounded-3">
                    <div class="dropdown-user-scroll scrollbar-outer">
                        <li>
                            <div class="user-box">
                                <div class="avatar-lg">
                                    <img src="{{ safe_image_url($userFoto, 'foto_profiles', 'images/default/avatar.png') }}" alt="image profile" class="avatar-img rounded-circle">
                                </div>
                                <div class="u-text">
                                    <h4>{{ $currentUser->name ?? auth()->user()->name }}</h4>
                                    <p class="text-muted">{{ $currentUser->roles->jenis_role ?? auth()->user()->roles->jenis_role }}</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        <li>
                            <div class="px-3">
                                <a href="{{ route('profile.index') }}" class="dropdown-item d-flex align-items-center py-3 rounded-3">
                                    <i class="ti ti-user fs-5 me-2"></i>
                                    <span>Profil</span>
                                </a>
                            </div>

                            <div class="px-3">
                                <a href="{{ route('change-password.index') }}" class="dropdown-item d-flex align-items-center py-3 rounded-3">
                                    <i class="ti ti-lock fs-5 me-2"></i>
                                    <span>Ubah Password</span>
                                </a>
                            </div>

                            @if ($currentUser->roles->jenis_role && $currentUser->roles->id === 1)
                                <div class="px-3">
                                    <a href="{{ route('settings.index') }}" class="dropdown-item d-flex align-items-center py-3 rounded-3">
                                        <i class="ti ti-settings fs-5 me-2"></i>
                                        <span>Pengaturan Aplikasi</span>
                                    </a>
                                </div>
                            @endif
                            
                            <div class="py-3 px-3">
                                {{-- button logout --}}
                                <x-button type="button" class="w-100 py-3" theme_color="{{ $attributes['theme_color'] }}" data-bs-toggle="modal" data-bs-target="#modalLogout">
                                    <i class="ti ti-logout"></i> Logout
                                </x-button>
                            </div>
                        </li>
                    </div>
                </ul>
            </li>
        </ul>
    </div>
</nav>
