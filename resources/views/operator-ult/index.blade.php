<x-app>
    <x-slot:title>Dashboard Pelayanan ULT</x-slot:title>

    <div class="card p-3">
        <h5 class="text-muted text-center mb-3">Jumlah Total Layanan Per Bulan Tahun {{ date('Y') }}</h5>
        <div id="chart-line-total-layanan-per-bulan"></div>
    </div>

    <div class="d-flex flex-column flex-md-row gap-3">
        <div class="card p-3 col">
            <h5 class="text-muted text-center mb-3">5 Jenis Layanan Terbanyak</h5>
            <div id="chart-bar-top-jenis-layanan"></div>
        </div>
        <div class="card p-3 col">
            <h5 class="text-muted text-center mb-3">Total Layanan Berdasarkan Tim Kerja</h5>
            <div id="chart-bar-timkerja"></div>
        </div>
    </div>

    <style>
        #chart-bar-top-jenis-layanan,
        #chart-line-total-layanan-per-bulan,
        #chart-bar-timkerja {
            /* max-height: 350px; */
            border-radius: 12px;
            padding: 16px;
            box-sizing: border-box;
            /* overflow: hidden; */
            background: transparent;
            justify-content: center;
            align-items: center;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</x-app>