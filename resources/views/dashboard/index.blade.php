<x-app>
    <x-slot:title>Dashboard</x-slot:title>

    {{-- Modern Header --}}
    <div class="modern-page-header">
        <h1><i class="ti ti-layout-dashboard me-2"></i>Dashboard</h1>
        <p class="subtitle mb-0">{{ $setting->app_name }} Unit Layanan Terpadu di {{ $setting->instansi }}</p>
    </div>

    {{-- DATA LAYANAN TAMU SECTION --}}
    @if (in_array('manage-ult', $tampil, true))
        <x-chart
            sectionTitle="Data Layanan Tamu"
            id="chart-area-total-layanan-per-bulan"
            title="Jumlah Total Layanan Per Bulan Tahun {{ date('Y') }}"
            icon="ti-calendar-stats"
            type="area"
            :data="$dataPerBulan ?? []"
            :colors="'#32cf37'"
            seriesName="Jumlah Layanan"
        />

        <x-ranked-bars
            title="Klasifikasi Layanan dari Data Layanan Tamu"
            icon="ti-category"
            :items="$klasifikasi_layanan_ult"
            labelKey="nama_klasifikasi"
            suffix="layanan"
        />

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                @php
                    $filteredTopKlasifikasi = collect($topKlasifikasi ?? [])->filter(function($item) {
                        if (is_array($item)) {
                            return !empty($item['klasifikasi_layanan']['nama_klasifikasi'] ?? null);
                        }
                        return !empty($item->klasifikasi_layanan->nama_klasifikasi ?? null);
                    });
                    $topKlasifikasiData = $filteredTopKlasifikasi->map(function($item) {
                        return is_array($item) ? ($item['total'] ?? 0) : ($item->total ?? 0);
                    })->values()->toArray();
                    $topKlasifikasiCategories = $filteredTopKlasifikasi->map(function($item) {
                        if (is_array($item)) {
                            return $item['klasifikasi_layanan']['nama_klasifikasi'] ?? '';
                        }
                        return $item->klasifikasi_layanan->nama_klasifikasi ?? '';
                    })->values()->toArray();
                @endphp
                <x-chart
                    id="chart-bar-top-jenis-layanan"
                    title="5 Jenis Layanan Terbanyak"
                    icon="ti-list"
                    type="bar"
                    :fullWidth="false"
                    :data="$topKlasifikasiData"
                    :categories="$topKlasifikasiCategories"
                    :rotateLabels="-45"
                />
            </div>
            <div class="col-12 col-md-6">
                @php
                    $filteredTimkerja = collect($timkerja_chart ?? [])->filter(function($item) {
                        $nama = is_array($item) ? ($item['nama_tim'] ?? null) : ($item->nama_tim ?? null);
                        return !empty($nama);
                    });
                    $timkerjaData = $filteredTimkerja->map(fn($item) => is_array($item) ? ($item['jumlah'] ?? 0) : ($item->jumlah ?? 0))->values()->toArray();
                    $timkerjaCategories = $filteredTimkerja->map(fn($item) => is_array($item) ? ($item['nama_tim'] ?? '') : ($item->nama_tim ?? ''))->values()->toArray();
                @endphp
                <x-chart
                    id="chart-bar-timkerja"
                    title="Total Layanan Berdasarkan Tim Kerja"
                    icon="ti-users-group"
                    type="bar"
                    :horizontal="true"
                    :fullWidth="false"
                    :data="$timkerjaData"
                    :categories="$timkerjaCategories"
                />
            </div>
        </div>
    @endif

    {{-- DATA PENGADUAN SECTION --}}
    @if (in_array('manage-pengaduan', $tampil, true))
        <x-chart
            sectionTitle="Data Layanan Informasi"
            id="chart-area-total-pengaduan"
            title="Total Data Layanan Informasi Per Bulan {{ date('F Y') }}"
            icon="ti-trending-up"
            type="area"
            :data="$pengaduan_bulanan ?? []"
            :categories="['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']"
            :colors="'#0d6dfc'"
            seriesName="Jumlah Pengaduan"
            :rotateLabels="-45"
        />

        <x-chart
            id="chart-area-total-pengaduan-per-platform"
            title="Total Data Layanan Informasi Per Platform Bulan {{ date('F Y') }}"
            icon="ti-device-analytics"
            type="area"
            :series="collect($pengaduan_per_jenis_bulanan ?? [])->map(fn($item) => ['name' => $item['jenis'] ?? 'Unknown', 'data' => $item['data'] ?? array_fill(0, 12, 0)])->toArray()"
            :categories="['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']"
            :gradient="false"
            :rotateLabels="-45"
        />

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <x-chart
                    id="chart-pie-status-pengaduan"
                    title="Total Status Layanan Informasi"
                    icon="ti-chart-pie"
                    type="donut"
                    :height="300"
                    :fullWidth="false"
                    :data="$status_tindaklanjut_data['values'] ?? []"
                    :labels="$status_tindaklanjut_data['labels'] ?? []"
                    :colors="$status_tindaklanjut_data['colors'] ?? []"
                />
            </div>
            <div class="col-12 col-md-6">
                <x-chart
                    id="chart-pie-status-tindaklanjut"
                    title="Status Tindaklanjut"
                    icon="ti-checklist"
                    type="donut"
                    :height="300"
                    :fullWidth="false"
                    :data="$status_tindaklanjut_chart['values'] ?? []"
                    :labels="$status_tindaklanjut_chart['labels'] ?? []"
                />
            </div>
        </div>

        <x-ranked-bars
            title="Klasifikasi Layanan dari Data Layanan Informasi"
            icon="ti-category"
            :items="$klasifikasi_layanan_pengaduan"
            labelKey="nama_klasifikasi"
            suffix="layanan"
        />
    @endif

    {{-- DATA REKAPITULASI AUDIENSI SECTION --}}
    @if (in_array('manage-rekapitulasi-audiensi', $tampil, true))
        <x-chart
            sectionTitle="Data Rekapitulasi Audiensi"
            id="chart-area-total-rekap-audiensi-every-month-this-year"
            title="Total Rekapitulasi Audiensi Tiap Bulan Tahun {{ date('Y') }}"
            icon="ti-report-analytics"
            type="area"
            :data="$rekapAudiensi ?? []"
            :colors="'#4299e1'"
            seriesName="Total Rekapitulasi Audiensi"
        />
    @endif

    {{-- DATA BUKU REGISTER PELAYANAN INFORMASI PUBLIK SECTION --}}
    @if (in_array('manage-buku-register-pelayanan-informasi-publik', $tampil, true))
        <x-chart
            sectionTitle="Data Buku Register Pelayanan Informasi Publik"
            id="chart-area-total-buku-register-every-month-this-year"
            title="Total Buku Register Pelayanan Informasi Publik Tiap Bulan Tahun {{ date('Y') }}"
            icon="ti-report-analytics"
            type="area"
            :data="$bukuRegister ?? []"
            :colors="'#4299e1'"
            seriesName="Total Buku Register"
        />

        <div class="d-flex flex-column flex-md-row gap-3 mb-4">
            <x-chart
                id="chart-pie-status-permohonan-buku-register"
                title="Status Permohonan"
                icon="ti-chart-pie"
                type="donut"
                :height="300"
                :data="$statusPermohonanBukuRegister['values'] ?? []"
                :labels="$statusPermohonanBukuRegister['labels'] ?? []"
                :colors="$statusPermohonanBukuRegister['colors'] ?? []"
                tooltipSuffix="permohonan"
            />

            <x-chart
                id="chart-bar-top-kategori-informasi"
                title="10 Kategori Informasi Terbanyak"
                icon="ti-chart-bar"
                type="bar"
                cardClass="col"
                :horizontal="true"
                :height="400"
                :data="$topKategoriInformasi['values'] ?? []"
                :categories="$topKategoriInformasi['labels'] ?? []"
                tooltipSuffix="dokumen"
            />
        </div>
    @endif

    {{-- DATA PENERIMAAN BERKAS ULT --}}
    @if (in_array('manage-penerimaan-berkas-ult', $tampil, true))
        <x-chart
            sectionTitle="Data Penerimaan Berkas ULT"
            id="chart-area-total-penerimaan-berkas-ult-every-month-this-year"
            title="Total Penerimaan Berkas ULT Tiap Bulan Tahun {{ date('Y') }}"
            icon="ti-report-analytics"
            type="area"
            :data="$penerimaanBerkasULT ?? []"
            :colors="'#a259ec'"
            seriesName="Jumlah Penerimaan Berkas ULT"
            tooltipSuffix="berkas"
        />
    @endif

    {{-- DATA PENERIMAAN BERKAS NON ULT --}}
    @if (in_array('manage-penerimaan-berkas-non-ult', $tampil, true))
        <x-chart
            sectionTitle="Data Penerimaan Berkas NON ULT"
            id="chart-area-total-penerimaan-berkas-non-ult-every-month-this-year"
            title="Total Penerimaan Berkas NON ULT Tiap Bulan Tahun {{ date('Y') }}"
            icon="ti-report-analytics"
            type="area"
            :data="$penerimaanBerkasNonULT ?? []"
            :colors="'#f672a7'"
            seriesName="Jumlah Penerimaan Berkas NON-ULT"
            tooltipSuffix="berkas"
        />
    @endif

    {{-- DATA JADWAL KEGIATAN LLDIKTI --}}
    @if (in_array('manage-jadwal-kegiatan', $tampil, true))
        <x-chart
            sectionTitle="Data Jadwal Kegiatan LLDIKTI"
            id="chart-area-total-jadwal-kegiatan-every-month-this-year"
            title="Total Jadwal Kegiatan LLDIKTI Tiap Bulan Tahun {{ date('Y') }}"
            icon="ti-report-analytics"
            type="area"
            :data="$jadwalKegiatan ?? []"
            :colors="'#f672a7'"
            seriesName="Jumlah Jadwal Kegiatan"
            tooltipSuffix="kegiatan"
        />

        <x-chart
            id="chart-bar-jadwal-kegiatan-by-pj"
            title="Jadwal Kegiatan By PJ Kegiatan"
            icon="ti-chart-bar"
            type="bar"
            :horizontal="true"
            :height="400"
            :data="$jadwalKegiatanPj['values'] ?? []"
            :categories="$jadwalKegiatanPj['labels'] ?? []"
            tooltipSuffix="kegiatan"
        />
    @endif
</x-app>

