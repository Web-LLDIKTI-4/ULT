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
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Line chart total data layanan tiap bulan tahun ini
            const layananBulanan = @json($dataPerBulan ?? []);
            const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            if (window.ApexCharts && document.getElementById('chart-line-total-layanan-per-bulan')) {
                new ApexCharts(document.getElementById('chart-line-total-layanan-per-bulan'), {
                    chart: {
                        type: "area",
                        height: 350,
                        fontFamily: 'inherit',
                        toolbar: { show: false },
                    },
                    stroke: {
                        width: 3,
                        curve: "straight",
                    },
                    series: [{
                        name: "Jumlah Layanan",
                        data: layananBulanan
                    }],
                    xaxis: {
                        categories: monthLabels,
                        labels: { style: { fontSize: '1rem' } }
                    },
                    colors: ["#0d6dfc"],
                    tooltip: { theme: 'dark' },
                    legend: { show: false }
                }).render();
            }

            // Bar chart 5 jenis layanan terbanyak
            const topJenisLayanan = @json($topKlasifikasi ?? []);
            const jenisLabels = topJenisLayanan.map(item => item.klasifikasi_layanan?.nama_klasifikasi ?? '');
            const jenisData = topJenisLayanan.map(item => item.total ?? 0);
            if (window.ApexCharts && document.getElementById('chart-bar-top-jenis-layanan')) {
                new ApexCharts(document.getElementById('chart-bar-top-jenis-layanan'), {
                    chart: {
                        type: "bar",
                        height: 350,
                        toolbar: { show: false },
                        fontFamily: 'inherit',
                        parentHeightOffset: 0,
                    },
                    plotOptions: {
                        bar: {
                            borderRadius: 6,
                            distributed: true,
                            barHeight: '60%'
                        }
                    },
                    dataLabels: { enabled: true },
                    series: [{
                        name: "Jumlah",
                        data: jenisData
                    }],
                    xaxis: {
                        categories: jenisLabels,
                        labels: { style: { fontSize: '1rem' } }
                    },
                    colors: ["#0d6dfc", "#32cf37", "#ffda6b", "#dc3545", "#6c757d"],
                    tooltip: { theme: 'dark' },
                    legend: { show: false }
                }).render();
            }

            // Bar chart horizontal jumlah layanan per tim kerja
            const timKerjaData = @json($timkerja_chart ?? []);
            const timLabels = timKerjaData.map(item => item.nama_tim);
            const timCounts = timKerjaData.map(item => item.jumlah);
            if (window.ApexCharts && document.getElementById('chart-bar-timkerja')) {
                new ApexCharts(document.getElementById('chart-bar-timkerja'), {
                    chart: {
                        type: "bar",
                        height: 350,
                        fontFamily: 'inherit',
                        toolbar: { show: false },
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 6,
                            distributed: true,
                            barHeight: '60%'
                        }
                    },
                    dataLabels: { enabled: true },
                    series: [{
                        name: "Jumlah",
                        data: timCounts
                    }],
                    xaxis: {
                        categories: timLabels,
                        labels: { style: { fontSize: '1rem' } }
                    },
                    colors: ["#0d6dfc", "#32cf37", "#ffda6b", "#dc3545", "#6c757d"],
                    tooltip: { theme: 'dark' },
                    legend: { show: false }
                }).render();
            }
        });
    </script>
</x-app>