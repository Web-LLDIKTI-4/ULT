<x-app>
    <x-slot:title>Detail Pengguna</x-slot:title>
    
    <x-alert />
    
    {{-- User Profile Header --}}
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            {{-- Profile Card --}}
            <div class="card border-0 shadow-lg overflow-hidden mb-4">
                {{-- Card Body --}}
                <div class="card-body p-0">
                    {{-- Profile Avatar Section --}}
                    <div class="text-center pt-4" style="margin-bottom: 20px;">
                        @if ($user->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists('foto_profiles/' . $user->foto))
                            <img src="{{ \Illuminate\Support\Facades\Storage::url('foto_profiles/' . $user->foto) }}" 
                                 alt="Foto {{ $user->name }}" 
                                 class="rounded-circle border border-5 border-white shadow-lg" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle border border-5 border-white shadow-lg d-inline-flex align-items-center justify-content-center" 
                                 style="width: 120px; height: 120px; background-color: {{ $setting->theme_color ?? '#007bff' }};">
                                <i class="ti ti-user text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        
                        {{-- User Name & Email --}}
                        <div class="mt-3 px-4">
                            <h4 class="mb-1 fw-bold">{{ $user->name }}</h4>
                            <p class="text-muted mb-2">{{ $user->email }}</p>
                            <div class="d-inline-flex align-items-center">
                                @if($user->roles)
                                    <span class="badge fs-6 px-3 py-2 rounded-pill text-white" style="background-color: {{ $setting->theme_color ?? '#007bff' }};">
                                        <i class="ti ti-shield-check me-1"></i>
                                        {{ $user->roles->jenis_role }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary fs-6 px-3 py-2 rounded-pill">
                                        <i class="ti ti-user-question me-1"></i>
                                        Tidak Ada Role
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr class="my-0">

                    {{-- User Information Grid --}}
                    <div class="p-4">
                        <div class="row g-3">
                            {{-- Personal Information --}}
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="rounded-2 p-2 me-2" style="background-color: rgba({{ hexdec(substr($setting->theme_color ?? '#007bff', 1, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 3, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 5, 2)) }}, 0.1);">
                                            <i class="ti ti-user-circle" style="color: {{ $setting->theme_color ?? '#007bff' }};"></i>
                                        </div>
                                        <small class="text-muted fw-medium">IDENTITAS</small>
                                    </div>
                                    <h6 class="mb-1">Nama Lengkap</h6>
                                    <p class="mb-0 text-dark">{{ $user->name ?? '-' }}</p>
                                </div>
                            </div>

                            {{-- Contact Information --}}
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="rounded-2 p-2 me-2" style="background-color: rgba({{ hexdec(substr($setting->theme_color ?? '#007bff', 1, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 3, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 5, 2)) }}, 0.1);">
                                            <i class="ti ti-phone" style="color: {{ $setting->theme_color ?? '#007bff' }};"></i>
                                        </div>
                                        <small class="text-muted fw-medium">Email</small>
                                    </div>
                                    <h6 class="mb-1">Nomor Telepon</h6>
                                    <p class="mb-0 text-dark">
                                        @if($user->phone)
                                            <a href="tel:{{ $user->phone }}" class="text-decoration-none">{{ $user->phone }}</a>
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="rounded-2 p-2 me-2" style="background-color: rgba({{ hexdec(substr($setting->theme_color ?? '#007bff', 1, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 3, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 5, 2)) }}, 0.1);">
                                            <i class="ti ti-mail" style="color: {{ $setting->theme_color ?? '#007bff' }};"></i>
                                        </div>
                                        <small class="text-muted fw-medium">KONTAK</small>
                                    </div>
                                    <h6 class="mb-1">Email</h6>
                                    <p class="mb-0 text-dark">
                                        @if($user->email)
                                            <a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a>
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>
                            </div>

                            {{-- Account Information --}}
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="rounded-2 p-2 me-2" style="background-color: rgba({{ hexdec(substr($setting->theme_color ?? '#007bff', 1, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 3, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 5, 2)) }}, 0.1);">
                                            <i class="ti ti-user-check" style="color: {{ $setting->theme_color ?? '#007bff' }};"></i>
                                        </div>
                                        <small class="text-muted fw-medium">AKUN</small>
                                    </div>
                                    <h6 class="mb-1">Username</h6>
                                    <p class="mb-0 text-dark">{{ $user->username ?? '-' }}</p>
                                </div>
                            </div>

                            {{-- Registration Date --}}
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="rounded-2 p-2 me-2" style="background-color: rgba({{ hexdec(substr($setting->theme_color ?? '#007bff', 1, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 3, 2)) }}, {{ hexdec(substr($setting->theme_color ?? '#007bff', 5, 2)) }}, 0.1);">
                                            <i class="ti ti-calendar-plus" style="color: {{ $setting->theme_color ?? '#007bff' }};"></i>
                                        </div>
                                        <small class="text-muted fw-medium">REGISTRASI</small>
                                    </div>
                                    <h6 class="mb-1">Tanggal Daftar</h6>
                                    <p class="mb-0 text-dark">
                                        {{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }}
                                        @if($user->created_at)
                                            <small class="text-muted d-block">{{ $user->created_at->diffForHumans() }}</small>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="border-top p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center text-muted">
                                <i class="ti ti-info-circle me-2"></i>
                                <small>Terakhir diperbarui {{ $user->updated_at->diffForHumans() }}</small>
                            </div>
                            
                            <div class="d-flex gap-2">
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
        </div>
    </div>

    {{-- Custom Styles --}}
    <style>
        .card {
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
        }

        .bg-light {
            background-color: #f8f9fa !important;
            transition: all 0.3s ease;
        }

        .bg-light:hover {
            background-color: #e9ecef !important;
            transform: translateY(-1px);
        }

        .rounded-2 {
            border-radius: 0.375rem !important;
        }

        .rounded-3 {
            border-radius: 0.5rem !important;
        }

        @media (max-width: 576px) {
            .text-center img, .text-center > div {
                width: 100px !important;
                height: 100px !important;
            }
            
            .text-center .ti-user {
                font-size: 2.5rem !important;
            }
        }
    </style>
</x-app>
