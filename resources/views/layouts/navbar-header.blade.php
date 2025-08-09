<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg">
    <div class="container-fluid">
        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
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
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                        <img src="{{ safe_image_url($userFoto, 'foto_user', 'images/avatar.png') }}" alt="image profile" class="avatar-img rounded-circle">
                    </div>
                    <span class="profile-username">
                        <span class="fw-bold">{{ $currentUser->nama_user ?? auth()->user()->nama_user }}</span>
                    </span>
                </a>
                {{-- User Menu --}}
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                        <li>
                            <div class="user-box">
                                <div class="avatar-lg">
                                    <img src="{{ safe_image_url($userFoto, 'foto_user', 'images/avatar.png') }}" alt="image profile" class="avatar-img rounded-circle">
                                </div>
                                <div class="u-text">
                                    <h4>{{ $currentUser->nama_user ?? auth()->user()->nama_user }}</h4>
                                    <p class="text-muted">{{ $currentUser->roles->nama ?? auth()->user()->roles->nama }}</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>

                            <a href="{{ route('profile.edit') }}" class="dropdown-item py-2">
                                <i class="ti ti-user fs-5 me-2"></i> Edit Profil
                            </a>

                            <a href="{{ route('password.edit') }}" class="dropdown-item py-2">
                                <i class="ti ti-lock fs-5 me-2"></i> Ubah Password
                            </a>

                            <div class="dropdown-divider mb-1"></div>
                            
                            <div class="dropdown-item py-3">
                                {{-- button logout --}}
                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalLogout"> 
                                    Logout
                                </button>
                            </div>
                        </li>
                    </div>
                </ul>
            </li>
        </ul>
    </div>
</nav>