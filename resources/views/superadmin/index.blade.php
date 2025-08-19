<x-app app_name="{{ $setting->app_name }}" logo_instansi="{{ $setting->logo_large }}" logo_icon="{{ $setting->logo_small }}" theme_color="{{ $setting->theme_color }}">
    <x-slot:title>Dashboard</x-slot:title>

    <div class="card p-3 col">
        <h5 class="text-muted text-center mb-3">Jumlah Pengaduan Per Bulan Tahun {{ date('Y') }}</h5>
        <div id="chart-line-total-layanan-per-bulan"></div>
    </div>
    <div class="d-flex flex-column flex-md-row gap-3">
        <div class="card p-3 col">
            <h5 class="text-muted text-center mb-3">5 Kategori Pengaduan Tertinggi</h5>
            <div id="chart-bar-top-kategori-pelapor"></div>
        </div>
        <div class="card p-3 col">
            <h5 class="text-muted text-center mb-3">Total Per Status Layanan</h5>
            <div id="chart-pie-status-layanan" style="height:350px;"></div>
        </div>
    </div>

    <style>
        :root {
            --tblr-yellow: #ffda6b;
            --tblr-green: #32cf37;
            --tblr-primary: #0d6dfc;
            --tblr-red: #dc3545;
        }

        #chart-bar-top-kategori-pelapor {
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
        // Line Chart Total Pengajuan Tiap Bulan Tahun Ini
        document.addEventListener("DOMContentLoaded", function () {
            // Data layanan bulanan dari controller
            const layananBulanan = @json($layanan_bulanan);
            const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            window.ApexCharts && (new ApexCharts(document.getElementById('chart-line-total-layanan-per-bulan'), {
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
            })).render();
        });

        // Bar Chart Top 5 Kategori Pelapor
        document.addEventListener("DOMContentLoaded", function () {
            // Data kategori pelapor 5 terbanyak, contoh dari controller:
            // $topKategori = [['nama_kategori'=>'Instansi','jumlah'=>12], ...]
            const topKategori = @json($kategori);
            const kategoriLabels = topKategori.map(item => item.nama_kategori);
            const kategoriData = topKategori.map(item => item.jumlah);

            window.ApexCharts && (new ApexCharts(document.getElementById('chart-bar-top-kategori-pelapor'), {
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
                    data: kategoriData
                }],
                xaxis: {
                    categories: kategoriLabels,
                    labels: { style: { fontSize: '1rem' } }
                },
                colors: [
                    "#0d6dfc", "#32cf37", "#ffda6b", "#dc3545", "#6c757d"
                ],
                tooltip: { theme: 'dark' },
                legend: { show: false }
            })).render();
        });

        // Pie Chart Status Layanan
        document.addEventListener("DOMContentLoaded", function () {
            const statusData = @json($status_layanan_data ?? []);
            const statusLabels = statusData.map(item => item.status);
            const statusCounts = statusData.map(item => item.jumlah);
            window.ApexCharts && (new ApexCharts(document.getElementById('chart-pie-status-layanan'), {
                chart: {
                    type: "pie",
                    height: 350,
                    fontFamily: 'inherit',
                    toolbar: { show: false },
                },
                series: statusCounts,
                labels: statusLabels,
                colors: ["#0d6dfc", "#32cf37", "#ffda6b", "#dc3545", "#6c757d"],
                legend: { show: true, position: 'bottom' },
                tooltip: { theme: 'dark' }
            })).render();
        });
    </script>
</x-app>