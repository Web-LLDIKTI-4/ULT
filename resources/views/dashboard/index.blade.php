<x-app>
    <x-slot:title>Dashboard</x-slot:title>

    {{-- Modern Header --}}
    <div class="modern-page-header">
        <h1><i class="ti ti-layout-dashboard me-2"></i>Dashboard</h1>
        <p class="subtitle mb-0">{{ $setting->app_name }} Unit Layanan Terpadu di {{ $setting->instansi }}</p>
    </div>

    {{-- DATA LAYANAN TAMU SECTION --}}
    @if (auth()->user()->hasPermission('manage-ult'))
        <div class="section-divider">
            <span class="section-divider-label">Data Layanan Tamu</span>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-calendar-stats"></i>
                <span>Jumlah Total Layanan Per Bulan Tahun {{ date('Y') }}</span>
            </div>
            <div id="chart-line-total-layanan-per-bulan" class="chart-container"></div>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-category"></i>
                <span>Klasifikasi Layanan dari Data Layanan Tamu</span>
            </div>
            <div id="chart-bar-klasifikasi-layanan-ult" class="chart-container"></div>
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
    @endif

    {{-- DATA PENGADUAN SECTION --}}
    @if (auth()->user()->hasPermission('manage-pengaduan'))
        <div class="section-divider">
            <span class="section-divider-label">Data Layanan Informasi</span>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-trending-up"></i>
                <span>Total Data Layanan Informasi Per Bulan {{ date('F Y') }}</span>
            </div>
            <div id="chart-line-total-pengaduan" class="chart-container"></div>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-device-analytics"></i>
                <span>Total Data Layanan Informasi Per Platform Bulan {{ date('F Y') }}</span>
            </div>
            <div id="chart-line-total-pengaduan-per-platform" class="chart-container"></div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <div class="chart-card h-100">
                    <div class="chart-card-title">
                        <i class="ti ti-chart-pie"></i>
                        <span>Total Status Layanan Informasi</span>
                    </div>
                    <div id="chart-pie-status-pengaduan" class="chart-container"></div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="chart-card h-100">
                    <div class="chart-card-title">
                        <i class="ti ti-checklist"></i>
                        <span>Status Tindaklanjut</span>
                    </div>
                    <div id="chart-pie-status-tindaklanjut" class="chart-container"></div>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-category"></i>
                <span>Klasifikasi Layanan dari Data Layanan Informasi</span>
            </div>
            <div id="chart-bar-klasifikasi-layanan-pengaduan" class="chart-container"></div>
        </div>
    @endif

    {{-- DATA REKAPITULASI AUDIENSI SECTION --}}
    @if (auth()->user()->hasPermission('manage-rekapitulasi-audiensi'))
        <div class="section-divider">
            <span class="section-divider-label">Data Rekapitulasi Audiensi</span>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-report-analytics"></i>
                <span>Total Rekapitulasi Audiensi Tiap Bulan Tahun {{ date('Y') }}</span>
            </div>
            <div id="chart-line-total-rekap-audiensi-every-month-this-year" class="chart-container"></div>
        </div>
    @endif

    {{-- DATA BUKU REGISTER PELAYANAN INFORMASI PUBLIK SECTION --}}
    @if (auth()->user()->hasPermission('manage-buku-register-pelayanan-informasi-publik'))
        <div class="section-divider">
            <span class="section-divider-label">Data Buku Register Pelayanan Informasi Publik</span>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-report-analytics"></i>
                <span>Total Buku Register Pelayanan Informasi Publik Tiap Bulan Tahun {{ date('Y') }}</span>
            </div>
            <div id="chart-line-total-buku-register-every-month-this-year" class="chart-container"></div>
        </div>

        <div class="d-flex flex-column flex-md-row gap-3 mb-4">
            <div class="chart-card">
                <div class="chart-card-title">
                    <i class="ti ti-chart-pie"></i>
                    <span>Status Permohonan</span>
                </div>
                <div id="chart-pie-status-permohonan-buku-register" class="chart-container"></div>
            </div>

            <div class="chart-card col">
                <div class="chart-card-title">
                    <i class="ti ti-chart-bar"></i>
                    <span>10 Kategori Informasi Terbanyak</span>
                </div>
                <div id="chart-bar-top-kategori-informasi" class="chart-container"></div>
            </div>
        </div>
    @endif

    {{-- DATA PENERIMAAN BERKAS ULT --}}
    @if (auth()->user()->hasPermission('manage-penerimaan-berkas-ult'))
        <div class="section-divider">
            <span class="section-divider-label">Data Penerimaan Berkas ULT</span>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-report-analytics"></i>
                <span>Total Penerimaan Berkas ULT Tiap Bulan Tahun {{ date('Y') }}</span>
            </div>
            <div id="chart-line-total-penerimaan-berkas-ult-every-month-this-year" class="chart-container"></div>
        </div>
    @endif

    {{-- DATA PENERIMAAN BERKAS NON ULT --}}
    @if (auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult'))
        <div class="section-divider">
            <span class="section-divider-label">Data Penerimaan Berkas NON ULT</span>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-report-analytics"></i>
                <span>Total Penerimaan Berkas NON ULT Tiap Bulan Tahun {{ date('Y') }}</span>
            </div>
            <div id="chart-line-total-penerimaan-berkas-non-ult-every-month-this-year" class="chart-container"></div>
        </div>
    @endif

    {{-- DATA JADWAL KEGIATAN LLDIKTI --}}
    @if (auth()->user()->hasPermission('manage-jadwal-kegiatan'))
        <div class="section-divider">
            <span class="section-divider-label">Data Jadwal Kegiatan LLDIKTI</span>
        </div>

        <div class="chart-card">
            <div class="chart-card-title">
                <i class="ti ti-report-analytics"></i>
                <span>Total Jadwal Kegiatan LLDIKTI Tiap Bulan Tahun {{ date('Y') }}</span>
            </div>
            <div id="chart-line-total-jadwal-kegiatan-every-month-this-year" class="chart-container"></div>
        </div>

        <div class="chart-card col">
            <div class="chart-card-title">
                <i class="ti ti-chart-bar"></i>
                <span>Jadwal Kegiatan By PJ Kegiatan</span>
            </div>
            <div id="chart-bar-jadwal-kegiatan-by-pj" class="chart-container"></div>
        </div>
    @endif

    {{-- Load Dashboard Charts JS --}}
    <script src="{{ asset('js/dashboard-charts.js') }}?v={{ filemtime(public_path('js/dashboard-charts.js')) }}"></script>

    {{-- Initialize Charts --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Data Pengaduan Charts
            @if (auth()->user()->hasPermission('manage-pengaduan'))
                DashboardCharts.renderPengaduanBulanan(@json($pengaduan_bulanan ?? []));
                DashboardCharts.renderPengaduanPerPlatform(@json($pengaduan_per_jenis_bulanan ?? []));
                DashboardCharts.renderKlasifikasiLayananPengaduan(@json($klasifikasi_layanan_pengaduan ?? []));
                DashboardCharts.renderStatusPengaduan(@json($status_tindaklanjut_data ?? []));
                DashboardCharts.renderStatusTindakLanjut(@json($status_tindaklanjut_chart ?? []));
            @endif

            // Data Layanan ULT Charts
            @if (auth()->user()->hasPermission('manage-ult'))
                DashboardCharts.renderLayananBulanan(@json($dataPerBulan ?? []));
                DashboardCharts.renderKlasifikasiLayananULT(@json($klasifikasi_layanan_ult ?? []));
                DashboardCharts.renderTopJenisLayanan(@json($topKlasifikasi ?? []));
                DashboardCharts.renderTimKerja(@json($timkerja_chart ?? []));
            @endif

            // Data Pengajuan Audiensi Charts (Commented out in original)
            // DashboardCharts.renderPengajuanPerStatus(@json($pengajuan ?? []));
            // DashboardCharts.renderPengajuanBulanIni(@json($pengajuan ?? []));
            // DashboardCharts.renderTotalPengajuan(@json($pengajuan ?? []), @json($customMonthLabels ?? []), @json($totalPengajuanLabel ?? 'Total Pengajuan'));

            // Data Rekapitulasi Audiensi Charts
            @if (auth()->user()->hasPermission('manage-rekapitulasi-audiensi'))
                DashboardCharts.renderRekapAudiensi(
                    @json($rekapAudiensi ?? []),
                    @json($customMonthLabels ?? []),
                    @json($totalrekapAudiensiLabel ?? 'Total Rekapitulasi Audiensi')
                );
            @endif

            // Data Buku Register Pelayanan Informasi Publik Charts
            @if (auth()->user()->hasPermission('manage-buku-register-pelayanan-informasi-publik'))
                DashboardCharts.renderBukuRegisterPelayananInformasiPublik(
                    @json($bukuRegister ?? []),
                    @json($customMonthLabels ?? []),
                    @json($totalBukuRegisterPelayananInformasiPublikLabel ?? 'Total Buku Register Pelayanan Informasi Publik')
                );
                DashboardCharts.renderStatusPermohonanBukuRegister(@json($statusPermohonanBukuRegister ?? []));
                DashboardCharts.renderTopKategoriInformasi(@json($topKategoriInformasi ?? []));
            @endif

            // Data Penerimaan Berkas ULT Charts
            @if (auth()->user()->hasPermission('manage-penerimaan-berkas-ult'))
                DashboardCharts.renderPenerimaanBerkasULT(@json($penerimaanBerkasULT ?? []));
            @endif

            // Data Penerimaan Berkas NON-ULT Charts
            @if (auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult'))
                DashboardCharts.renderPenerimaanBerkasNonULT(@json($penerimaanBerkasNonULT ?? []));
            @endif

            // Data Jadwal Kegiatan LLDIKTI Charts
            @if (auth()->user()->hasPermission('manage-jadwal-kegiatan'))
                DashboardCharts.renderJadwalKegiatan(@json($jadwalKegiatan ?? []));
                DashboardCharts.renderJadwalKegiatanByPj(@json($jadwalKegiatanPj ?? []));
            @endif
        });
    </script>
</x-app>