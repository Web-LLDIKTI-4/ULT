<x-app>
    <x-slot:title>Detail Pengguna</x-slot:title>
    
    <x-alert />
    
    {{-- User Profile Header --}}
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            {{-- Profile Card --}}
            <div class="card border-0 shadow-sm overflow-hidden">
                {{-- Header with gradient --}}
                <div class="card-header border-0 text-white text-center py-4" style="background: linear-gradient(135deg, {{ $setting->theme_color ?? '#667eea' }} 0%, {{ $setting->theme_color ?? '#764ba2' }} 100%);">
                    <div class="position-relative d-inline-block">
                        @if ($user->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists('foto_profiles/' . $user->foto))
                            <img src="{{ \Illuminate\Support\Facades\Storage::url('foto_profiles/' . $user->foto) }}" 
                                 alt="Foto {{ $user->name }}" 
                                 class="rounded-circle border border-4 border-white shadow-lg" 
                                 style="width: 130px; height: 130px; object-fit: cover;">
                        @else
                            <div class="rounded-circle border border-4 border-white shadow-lg d-inline-flex align-items-center justify-content-center bg-white" 
                                 style="width: 130px; height: 130px;">
                                <i class="ti ti-user" style="font-size: 4rem; color: {{ $setting->theme_color ?? '#667eea' }};"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-3">
                        <h3 class="mb-2 fw-bold">{{ $user->name }}</h3>
                        <p class="mb-2 opacity-90">
                            <i class="ti ti-mail me-1"></i>
                            {{ $user->email }}
                        </p>
                        @if($user->roles)
                            <span class="badge bg-white text-dark fs-6 px-3 py-2 rounded-pill shadow-sm">
                                <i class="ti ti-shield-check me-1" style="color: {{ $setting->theme_color ?? '#667eea' }};"></i>
                                {{ $user->roles->jenis_role }}
                            </span>
                        @else
                            <span class="badge bg-white text-secondary fs-6 px-3 py-2 rounded-pill">
                                <i class="ti ti-user-question me-1"></i>
                                Tidak Ada Role
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="card-body p-4">
                    {{-- User Information Grid --}}
                    <div class="row g-4">
                        {{-- Username --}}
                        <div class="col-md-6">
                            <div class="info-box p-3 rounded-3 h-100" style="background-color: #f8f9fa; border-left: 4px solid {{ $setting->theme_color ?? '#667eea' }};">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-wrapper me-2">
                                        <i class="ti ti-user-check fs-4" style="color: {{ $setting->theme_color ?? '#667eea' }};"></i>
                                    </div>
                                    <small class="text-uppercase text-muted fw-semibold">Username</small>
                                </div>
                                <p class="mb-0 fs-5 fw-medium text-dark">{{ $user->username ?? '-' }}</p>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="col-md-6">
                            <div class="info-box p-3 rounded-3 h-100" style="background-color: #f8f9fa; border-left: 4px solid {{ $setting->theme_color ?? '#667eea' }};">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-wrapper me-2">
                                        <i class="ti ti-phone fs-4" style="color: {{ $setting->theme_color ?? '#667eea' }};"></i>
                                    </div>
                                    <small class="text-uppercase text-muted fw-semibold">Nomor Telepon</small>
                                </div>
                                <p class="mb-0 fs-5 fw-medium">
                                    @if($user->phone)
                                        <a href="tel:{{ $user->phone }}" class="text-dark text-decoration-none">
                                            {{ $user->phone }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <div class="info-box p-3 rounded-3 h-100" style="background-color: #f8f9fa; border-left: 4px solid {{ $setting->theme_color ?? '#667eea' }};">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-wrapper me-2">
                                        <i class="ti ti-mail fs-4" style="color: {{ $setting->theme_color ?? '#667eea' }};"></i>
                                    </div>
                                    <small class="text-uppercase text-muted fw-semibold">Email</small>
                                </div>
                                <p class="mb-0 fs-5 fw-medium">
                                    @if($user->email)
                                        <a href="mailto:{{ $user->email }}" class="text-dark text-decoration-none">
                                            {{ $user->email }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Registration Date --}}
                        <div class="col-md-6">
                            <div class="info-box p-3 rounded-3 h-100" style="background-color: #f8f9fa; border-left: 4px solid {{ $setting->theme_color ?? '#667eea' }};">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-wrapper me-2">
                                        <i class="ti ti-calendar-plus fs-4" style="color: {{ $setting->theme_color ?? '#667eea' }};"></i>
                                    </div>
                                    <small class="text-uppercase text-muted fw-semibold">Tanggal Daftar</small>
                                </div>
                                <p class="mb-0 fs-5 fw-medium text-dark">
                                    {{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }}
                                </p>
                                @if($user->created_at)
                                    <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="p-3">
                    <div class="text-muted">
                        <i class="ti ti-clock me-2"></i>
                        <small>Terakhir diperbarui {{ $user->updated_at->diffForHumans() }}</small>
                    </div>
                    
                    <div>
                        <x-button-control-show
                            :item="$user"
                            accessName="manage-users"
                            :prefixRoute="'users'"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Custom Styles --}}
    <style>
        .info-box {
            transition: all 0.3s ease;
        }
        
        .info-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background-color: #ffffff !important;
        }

        .icon-wrapper {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background-color: rgba(102, 126, 234, 0.1);
        }

        .card {
            transition: box-shadow 0.3s ease;
        }

        @media (max-width: 576px) {
            .card-header img, .card-header > div > div {
                width: 110px !important;
                height: 110px !important;
            }
            
            .card-header .ti-user {
                font-size: 3.5rem !important;
            }

            .card-header h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</x-app>
