<x-app>
    <x-slot:title>Dashboard</x-slot:title>

    {{-- Modern Header --}}
    <div class="modern-page-header">
        <h1><i class="ti ti-layout-dashboard me-2"></i>Dashboard</h1>
        <p class="subtitle mb-0">{{ $setting->app_name }} Unit Layanan Terpadu di {{ $setting->instansi }}</p>
    </div>

    {{-- DATA PENGADUAN SECTION --}}
    @if (in_array(auth()->user()->roleid, [1, 3, 5, 7]))
        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-trending-up"></i>
                <span>Total Data Pengaduan Per Bulan {{ date('F Y') }}</span>
            </div>
            <div id="chart-line-total-pengaduan" class="chart-container"></div>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-device-analytics"></i>
                <span>Total Data Pengaduan Per Platform Bulan {{ date('F Y') }}</span>
            </div>
            <div id="chart-line-total-pengaduan-per-platform" class="chart-container"></div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <div class="chart-card h-100">
                    <div class="chart-card-title">
                        <i class="ti ti-chart-pie"></i>
                        <span>Total Status Pengaduan</span>
                    </div>
                    <div id="chart-pie-status-pengaduan" class="chart-container"></div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="chart-card h-100">
                    <div class="chart-card-title">
                        <i class="ti ti-checklist"></i>
                        <span>Status Tindaklanjut Pengaduan</span>
                    </div>
                    <div id="chart-pie-status-tindaklanjut" class="chart-container"></div>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-chart-bar"></i>
                <span>5 Kategori Tamu Terbanyak</span>
            </div>
            <div id="chart-bar-top-kategori-pelapor" class="chart-container"></div>
        </div>

        <div class="section-divider">
            <span class="section-divider-label">Data Layanan Tamu</span>
        </div>
    @endif

    {{-- DATA LAYANAN TAMU SECTION --}}
    @if (in_array(auth()->user()->roleid, [1, 4, 5, 7]))
        @if (!in_array(auth()->user()->roleid, [1, 3, 5, 7]))
            <div class="dashboard-header">
                <h1><i class="ti ti-users me-2"></i>Data Layanan Tamu</h1>
                <p class="subtitle mb-0">Unit Layanan Terpadu {{ $setting->instansi }}</p>
            </div>
        @endif

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-calendar-stats"></i>
                <span>Jumlah Total Layanan Per Bulan Tahun {{ date('Y') }}</span>
            </div>
            <div id="chart-line-total-layanan-per-bulan" class="chart-container"></div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <div class="chart-card h-100">
                    <div class="chart-card-title">
                        <i class="ti ti-list"></i>
                        <span>5 Jenis Layanan Terbanyak</span>
                    </div>
                    <div id="chart-bar-top-jenis-layanan" class="chart-container"></div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="chart-card h-100">
                    <div class="chart-card-title">
                        <i class="ti ti-users-group"></i>
                        <span>Total Layanan Berdasarkan Tim Kerja</span>
                    </div>
                    <div id="chart-bar-timkerja" class="chart-container"></div>
                </div>
            </div>
        </div>

        @if (in_array(auth()->user()->roleid, [1, 2]))
            <div class="section-divider">
                <span class="section-divider-label">Data Rekapitulasi Audiensi</span>
            </div>
        @endif
    @endif

    {{-- DATA REKAPITULASI AUDIENSI SECTION --}}
    @if (in_array(auth()->user()->roleid, [1, 2]))
        @if (!in_array(auth()->user()->roleid, [1, 3, 4, 5, 7]))
            <div class="dashboard-header">
                <h1><i class="ti ti-chart-line me-2"></i>Data Rekapitulasi Audiensi</h1>
                <p class="subtitle mb-0">Unit Layanan Terpadu {{ $setting->instansi }}</p>
            </div>
        @endif

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-report-analytics"></i>
                <span>Total Rekapitulasi Audiensi Tiap Bulan Tahun {{ date('Y') }}</span>
            </div>
            <div id="chart-line-total-rekap-audiensi-every-month-this-year" class="chart-container"></div>
        </div>
    @endif

    {{-- Load Dashboard Charts JS --}}
    <script src="{{ asset('js/dashboard-charts.js') }}?v={{ filemtime(public_path('js/dashboard-charts.js')) }}"></script>

    {{-- Initialize Charts --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Data Pengaduan Charts
            @if (in_array(auth()->user()->roleid, [1, 3, 5, 7]))
                DashboardCharts.renderPengaduanBulanan(@json($pengaduan_bulanan ?? []));
                DashboardCharts.renderPengaduanPerPlatform(@json($pengaduan_per_jenis_bulanan ?? []));
                DashboardCharts.renderTopKategoriPelapor(@json($kategori_tamu ?? []));
                DashboardCharts.renderStatusPengaduan(@json($status_tindaklanjut_data ?? []));
                DashboardCharts.renderStatusTindakLanjut(@json($status_tindaklanjut_chart ?? []));
            @endif

            // Data Layanan ULT Charts
            @if (in_array(auth()->user()->roleid, [1, 4, 5, 7]))
                DashboardCharts.renderLayananBulanan(@json($dataPerBulan ?? []));
                DashboardCharts.renderTopJenisLayanan(@json($topKlasifikasi ?? []));
                DashboardCharts.renderTimKerja(@json($timkerja_chart ?? []));
            @endif

            // Data Pengajuan Audiensi Charts (Commented out in original)
            // DashboardCharts.renderPengajuanPerStatus(@json($pengajuan ?? []));
            // DashboardCharts.renderPengajuanBulanIni(@json($pengajuan ?? []));
            // DashboardCharts.renderTotalPengajuan(@json($pengajuan ?? []), @json($customMonthLabels ?? []), @json($totalPengajuanLabel ?? 'Total Pengajuan'));

            // Data Rekapitulasi Audiensi Charts
            @if (in_array(auth()->user()->roleid, [1, 2]))
                DashboardCharts.renderRekapAudiensi(
                    @json($rekapAudiensi ?? []),
                    @json($customMonthLabels ?? []),
                    @json($totalrekapAudiensiLabel ?? 'Total Rekapitulasi Audiensi')
                );
            @endif
        });
    </script>
</x-app>