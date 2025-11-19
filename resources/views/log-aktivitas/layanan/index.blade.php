<x-app>
    <x-slot:title>Log Aktivitas Layanan</x-slot:title>

    {{-- Log Activities in Side by Side Cards --}}
    <div class="row">
        {{-- Log Layanan Informasi --}}
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="ti ti-message-report text-primary me-2"></i>Log Layanan Informasi
                        </h5>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="search-layananinformasi">
                            <i class="ti ti-search"></i>
                        </span>
                        <input type="text" class="form-control" id="searchPengaduan" placeholder="Cari berdasarkan nama, deskripsi, atau aktivitas...">
                    </div>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="ti ti-calendar"></i>
                        </span>
                        <input type="date" class="form-control" id="filterDatePengaduan" placeholder="Filter berdasarkan tanggal...">
                        <button class="btn btn-outline-secondary" type="button" id="clearDatePengaduan">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body" id="logPengaduanContainer" style="max-height: 600px; overflow-y: auto;">
                    @forelse($logPengaduan as $log)
                        @php
                            $activityConfig = match($log->activity) {
                                'created' => [
                                    'color' => '#28a745',
                                    'bg_opacity' => 'rgba(40, 167, 69, 0.1)',
                                    'icon' => 'ti-plus'
                                ],
                                'updated' => [
                                    'color' => '#007bff',
                                    'bg_opacity' => 'rgba(0, 123, 255, 0.1)',
                                    'icon' => 'ti-edit'
                                ],
                                'deleted' => [
                                    'color' => '#dc3545',
                                    'bg_opacity' => 'rgba(220, 53, 69, 0.1)',
                                    'icon' => 'ti-trash'
                                ],
                                default => [
                                    'color' => '#6c757d',
                                    'bg_opacity' => 'rgba(108, 117, 125, 0.1)',
                                    'icon' => 'ti-activity'
                                ]
                            };
                        @endphp
                        <div class="log-item d-flex mb-3 p-3 rounded" 
                             style="border: 2px dashed {{ $activityConfig['color'] }}; background: {{ $activityConfig['bg_opacity'] }};"
                             data-search-content="{{ strtolower($log->pengaduan->user->name ?? '') }} {{ strtolower($log->description) }} {{ strtolower($log->activity) }} {{ strtolower($log->pengaduan->klasifikasi_layanan->pluck('nama_klasifikasi')->join(' ') ?? '') }} {{ strtolower($log->pengaduan->deskripsi_pengaduan ?? '') }}"
                             data-date="{{ $log->created_at->format('Y-m-d') }}">
                            <div class="flex-shrink-0 me-3">
                                <div class="text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: {{ $activityConfig['color'] }};">
                                    <i class="ti {{ $activityConfig['icon'] }}"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="d-flex align-items-center">
                                        @if($log->pengaduan->user && $log->pengaduan->user->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists('foto_profiles/' . $log->pengaduan->user->foto))
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url('foto_profiles/' . $log->pengaduan->user->foto) }}" 
                                                 alt="{{ $log->pengaduan->user->name }}" 
                                                 class="rounded-circle me-2" 
                                                 style="width: 32px; height: 32px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center text-white fw-bold" 
                                                 style="width: 32px; height: 32px; background: {{ $activityConfig['color'] }}; font-size: 12px;">
                                                {{ strtoupper(substr($log->pengaduan->user->name ?? 'N', 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <strong>{{ $log->pengaduan->user->name ?? 'N/A' }}</strong>
                                            <small class="text-muted d-block">{{ $log->pengaduan->user->roles->jenis_role ?? 'Role tidak diketahui' }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        @switch($log->activity)
                                            @case('created')
                                                <span class="badge" style="background: {{ $activityConfig['color'] }}; color: white;">Dibuat</span>
                                                @break
                                            @case('updated')
                                                <span class="badge" style="background: {{ $activityConfig['color'] }}; color: white;">Diperbarui</span>
                                                @break
                                            @case('deleted')
                                                <span class="badge" style="background: {{ $activityConfig['color'] }}; color: white;">Dihapus</span>
                                                @break
                                            @default
                                                <span class="badge" style="background: {{ $activityConfig['color'] }}; color: white;">{{ ucfirst($log->activity) }}</span>
                                        @endswitch
                                        <small class="text-muted d-block mt-1">{{ $log->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                <p class="mb-1">{{ $log->description }}</p>
                                @if($log->pengaduan)
                                    <div class="bg-light p-2 rounded mt-2">
                                        <small class="text-muted">
                                            <strong>Terkait:</strong> {{ $log->pengaduan->klasifikasi_layanan->pluck("nama_klasifikasi")->join(", ") }} #{{ $log->pengaduan->id }} - {{ Str::limit($log->pengaduan->deskripsi_pengaduan, 80) }}
                                        </small>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted">{{ $log->created_at->format('d M Y, H:i') }}</small>
                                    @if($log->pengaduan)
                                        <a href="{{ route('pengaduan.show', $log->pengaduan->id) }}" 
                                           class="btn btn-sm" 
                                           style="border: 1px solid {{ $activityConfig['color'] }}; color: {{ $activityConfig['color'] }}; background: transparent;">
                                            <i class="ti ti-eye me-1"></i>Detail
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5" id="emptyStatePengaduan">
                            <i class="ti ti-message-off text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">Belum ada log layanan informasi</h5>
                            <p class="text-muted">Log akan muncul saat ada aktivitas layanan informasi</p>
                        </div>
                    @endforelse
                    <div class="text-center py-5 d-none" id="noResultsPengaduan">
                        <i class="ti ti-search-off text-muted mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-muted">Tidak ada hasil pencarian</h5>
                        <p class="text-muted">Coba kata kunci yang berbeda</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Log Layanan ULT --}}
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="ti ti-building-community text-primary me-2"></i>Log Layanan ULT
                        </h5>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="search-ult">
                            <i class="ti ti-search"></i>
                        </span>
                        <input type="text" class="form-control" id="searchULT" placeholder="Cari berdasarkan nama, deskripsi, atau aktivitas...">
                    </div>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="ti ti-calendar"></i>
                        </span>
                        <input type="date" class="form-control" id="filterDateULT" placeholder="Filter berdasarkan tanggal...">
                        <button class="btn btn-outline-secondary" type="button" id="clearDateULT">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body" id="logULTContainer" style="max-height: 600px; overflow-y: auto;">
                    @forelse($logLayananULT as $log)
                        @php
                            $activityConfig = match($log->activity) {
                                'created' => [
                                    'color' => '#28a745',
                                    'bg_opacity' => 'rgba(40, 167, 69, 0.1)',
                                    'icon' => 'ti-plus'
                                ],
                                'updated' => [
                                    'color' => '#007bff',
                                    'bg_opacity' => 'rgba(0, 123, 255, 0.1)',
                                    'icon' => 'ti-edit'
                                ],
                                'deleted' => [
                                    'color' => '#dc3545',
                                    'bg_opacity' => 'rgba(220, 53, 69, 0.1)',
                                    'icon' => 'ti-trash'
                                ],
                                default => [
                                    'color' => '#6c757d',
                                    'bg_opacity' => 'rgba(108, 117, 125, 0.1)',
                                    'icon' => 'ti-activity'
                                ]
                            };
                        @endphp
                        <div class="log-item d-flex mb-3 p-3 rounded" 
                             style="border: 2px dashed {{ $activityConfig['color'] }}; background: {{ $activityConfig['bg_opacity'] }};"
                             data-search-content="{{ strtolower($log->layanan_ult->user->name ?? '') }} {{ strtolower($log->description) }} {{ strtolower($log->activity) }} {{ strtolower($log->layanan_ult->klasifikasi_layanan->pluck('nama_klasifikasi')->join(' ') ?? '') }} {{ strtolower($log->layanan_ult->nama ?? '') }} {{ strtolower($log->layanan_ult->asal ?? '') }}"
                             data-date="{{ $log->created_at->format('Y-m-d') }}">
                            <div class="flex-shrink-0 me-3">
                                <div class="text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: {{ $activityConfig['color'] }};">
                                    <i class="ti {{ $activityConfig['icon'] }}"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="d-flex align-items-center">
                                        @if($log->user && $log->layanan_ult->user->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists('foto_profiles/' . $log->layanan_ult->user->foto))
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url('foto_profiles/' . $log->layanan_ult->user->foto) }}" 
                                                 alt="{{ $log->layanan_ult->user->name }}" 
                                                 class="rounded-circle me-2" 
                                                 style="width: 32px; height: 32px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center text-white fw-bold" 
                                                 style="width: 32px; height: 32px; background: {{ $activityConfig['color'] }}; font-size: 12px;">
                                                {{ strtoupper(substr($log->layanan_ult->user->name ?? 'N', 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <strong>{{ $log->layanan_ult->user->name ?? 'N/A' }}</strong>
                                            <small class="text-muted d-block">{{ $log->layanan_ult->user->roles->jenis_role ?? 'Role tidak diketahui' }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        @switch($log->activity)
                                            @case('created')
                                                <span class="badge" style="background: {{ $activityConfig['color'] }}; color: white;">Dibuat</span>
                                                @break
                                            @case('updated')
                                                <span class="badge" style="background: {{ $activityConfig['color'] }}; color: white;">Diperbarui</span>
                                                @break
                                            @case('deleted')
                                                <span class="badge" style="background: {{ $activityConfig['color'] }}; color: white;">Dihapus</span>
                                                @break
                                            @default
                                                <span class="badge" style="background: {{ $activityConfig['color'] }}; color: white;">{{ ucfirst($log->activity) }}</span>
                                        @endswitch
                                        <small class="text-muted d-block mt-1">{{ $log->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                <p class="mb-1">{{ $log->description }}</p>
                                @if($log->layanan_ult)
                                    <div class="bg-light p-2 rounded mt-2">
                                        <small class="text-muted">
                                            <strong>Terkait:</strong> {{ $log->layanan_ult->klasifikasi_layanan->pluck('nama_klasifikasi')->join(", ") }} #{{ $log->layanan_ult->id }} - {{ $log->layanan_ult->nama }} ({{ $log->layanan_ult->asal }})
                                        </small>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted">{{ $log->created_at->format('d M Y, H:i') }}</small>
                                    @if($log->layanan_ult)
                                        <a href="{{ route('ult.show', $log->layanan_ult->id) }}" 
                                           class="btn btn-sm" 
                                           style="border: 1px solid {{ $activityConfig['color'] }}; color: {{ $activityConfig['color'] }}; background: transparent;">
                                            <i class="ti ti-eye me-1"></i>Detail
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5" id="emptyStateULT">
                            <i class="ti ti-building-off text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">Belum ada log layanan ULT</h5>
                            <p class="text-muted">Log akan muncul saat ada aktivitas layanan ULT</p>
                        </div>
                    @endforelse
                    <div class="text-center py-5 d-none" id="noResultsULT">
                        <i class="ti ti-search-off text-muted mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-muted">Tidak ada hasil pencarian</h5>
                        <p class="text-muted">Coba kata kunci yang berbeda</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Custom Styles for Scrollable Card --}}
    <style>
        /* Custom scrollbar styling */
        .card-body::-webkit-scrollbar {
            width: 6px;
        }

        .card-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .card-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .card-body::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Smooth scroll behavior */
        .card-body {
            scroll-behavior: smooth;
        }

        /* Fade effect at bottom of scroll area */
        .card-body::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 17px; /* Account for scrollbar width */
            height: 20px;
            /* background: linear-gradient(transparent, rgba(255, 255, 255, 0.8)); */
            pointer-events: none;
        }

        /* Dynamic button hover effects */
        .btn[style*="border: 1px solid #28a745"]:hover {
            background-color: #28a745 !important;
            color: white !important;
        }

        .btn[style*="border: 1px solid #007bff"]:hover {
            background-color: #007bff !important;
            color: white !important;
        }

        .btn[style*="border: 1px solid #dc3545"]:hover {
            background-color: #dc3545 !important;
            color: white !important;
        }

        .btn[style*="border: 1px solid #6c757d"]:hover {
            background-color: #6c757d !important;
            color: white !important;
        }

        /* Responsive adjustments for mobile */
        @media (max-width: 991.98px) {
            .card-body {
                max-height: 400px !important;
            }
        }

        @media (max-width: 575.98px) {
            .card-body {
                max-height: 350px !important;
            }
            
            .d-flex.mb-3 {
                flex-direction: column;
            }
            
            .flex-shrink-0.me-3 {
                margin-bottom: 1rem !important;
                margin-right: 0 !important;
                align-self: flex-start;
            }
        }
    </style>

    {{-- JavaScript for Search Functionality --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Search functionality loaded');
            
            // ========================================
            // LOG LAYANAN INFORMASI - Search & Filter
            // ========================================
            const searchPengaduan = document.getElementById('searchPengaduan');
            const filterDatePengaduan = document.getElementById('filterDatePengaduan');
            const clearDatePengaduan = document.getElementById('clearDatePengaduan');
            const logPengaduanContainer = document.getElementById('logPengaduanContainer');
            const emptyStatePengaduan = document.getElementById('emptyStatePengaduan');
            const noResultsPengaduan = document.getElementById('noResultsPengaduan');
            
            function filterPengaduanLogs() {
                const searchTerm = searchPengaduan ? searchPengaduan.value.toLowerCase().trim() : '';
                const filterDate = filterDatePengaduan ? filterDatePengaduan.value : '';
                const logItems = logPengaduanContainer.querySelectorAll('.log-item');
                let visibleCount = 0;
                
                logItems.forEach((item) => {
                    const searchContent = item.getAttribute('data-search-content');
                    const itemDate = item.getAttribute('data-date');
                    
                    const matchesSearch = !searchTerm || (searchContent && searchContent.includes(searchTerm));
                    const matchesDate = !filterDate || itemDate === filterDate;
                    
                    if (matchesSearch && matchesDate) {
                        item.classList.remove('d-none');
                        item.classList.add('d-flex');
                        visibleCount++;
                    } else {
                        item.classList.remove('d-flex');
                        item.classList.add('d-none');
                    }
                });
                
                // Show/hide no results message
                if (noResultsPengaduan) {
                    if ((searchTerm !== '' || filterDate !== '') && visibleCount === 0 && logItems.length > 0) {
                        noResultsPengaduan.classList.remove('d-none');
                        if (emptyStatePengaduan) emptyStatePengaduan.classList.add('d-none');
                    } else {
                        noResultsPengaduan.classList.add('d-none');
                    }
                }
                
                // Handle empty state
                if (emptyStatePengaduan) {
                    if (logItems.length === 0) {
                        emptyStatePengaduan.classList.remove('d-none');
                    } else if ((searchTerm === '' && filterDate === '') || visibleCount > 0) {
                        emptyStatePengaduan.classList.add('d-none');
                    }
                }
            }
            
            if (searchPengaduan) {
                searchPengaduan.addEventListener('input', filterPengaduanLogs);
            }
            
            if (filterDatePengaduan) {
                filterDatePengaduan.addEventListener('change', filterPengaduanLogs);
            }
            
            if (clearDatePengaduan) {
                clearDatePengaduan.addEventListener('click', function() {
                    if (filterDatePengaduan) {
                        filterDatePengaduan.value = '';
                        filterPengaduanLogs();
                    }
                });
            }
            
            // ========================================
            // LOG LAYANAN ULT - Search & Filter
            // ========================================
            const searchULT = document.getElementById('searchULT');
            const filterDateULT = document.getElementById('filterDateULT');
            const clearDateULT = document.getElementById('clearDateULT');
            const logULTContainer = document.getElementById('logULTContainer');
            const emptyStateULT = document.getElementById('emptyStateULT');
            const noResultsULT = document.getElementById('noResultsULT');
            
            function filterULTLogs() {
                const searchTerm = searchULT ? searchULT.value.toLowerCase().trim() : '';
                const filterDate = filterDateULT ? filterDateULT.value : '';
                const logItems = logULTContainer.querySelectorAll('.log-item');
                let visibleCount = 0;
                
                logItems.forEach((item) => {
                    const searchContent = item.getAttribute('data-search-content');
                    const itemDate = item.getAttribute('data-date');
                    
                    const matchesSearch = !searchTerm || (searchContent && searchContent.includes(searchTerm));
                    const matchesDate = !filterDate || itemDate === filterDate;
                    
                    if (matchesSearch && matchesDate) {
                        item.classList.remove('d-none');
                        item.classList.add('d-flex');
                        visibleCount++;
                    } else {
                        item.classList.remove('d-flex');
                        item.classList.add('d-none');
                    }
                });
                
                // Show/hide no results message
                if (noResultsULT) {
                    if ((searchTerm !== '' || filterDate !== '') && visibleCount === 0 && logItems.length > 0) {
                        noResultsULT.classList.remove('d-none');
                        if (emptyStateULT) emptyStateULT.classList.add('d-none');
                    } else {
                        noResultsULT.classList.add('d-none');
                    }
                }
                
                // Handle empty state
                if (emptyStateULT) {
                    if (logItems.length === 0) {
                        emptyStateULT.classList.remove('d-none');
                    } else if ((searchTerm === '' && filterDate === '') || visibleCount > 0) {
                        emptyStateULT.classList.add('d-none');
                    }
                }
            }
            
            if (searchULT) {
                searchULT.addEventListener('input', filterULTLogs);
            }
            
            if (filterDateULT) {
                filterDateULT.addEventListener('change', filterULTLogs);
            }
            
            if (clearDateULT) {
                clearDateULT.addEventListener('click', function() {
                    if (filterDateULT) {
                        filterDateULT.value = '';
                        filterULTLogs();
                    }
                });
            }
        });
    </script>
</x-app>
