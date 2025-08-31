<x-app>
    <x-slot:title>Dashboard Layanan</x-slot:title>

    <div class="card p-3">
        <h5 class="text-muted text-center mb-3">Total Data Layanan Per Bulan {{ date('F') }} Tahun {{ date('Y') }}</h5>
        <div id="chart-line-total-layanan"></div>
    </div>
    <div class="card p-3">
        <h5 class="text-muted text-center mb-3">Total Data Layanan Per Jenis Pelayanan Bulan {{ date('F') }} Tahun {{ date('Y') }}</h5>
        <div id="chart-line-total-layanan-per-jenis-pelayanan"></div>
    </div>

    <div class="d-flex flex-column flex-md-row gap-3">
        <div class="card p-3 fill-flex">
            <h5 class="text-muted text-center mb-3">Total Status Layanan</h5>
            <div id="chart-pie-status-layanan"></div>
        </div>
        <div class="card p-3 col">
            <h5 class="text-muted text-center mb-3">5 Kategori Pelapor Terbanyak</h5>
            <div id="chart-bar-top-kategori-pelapor"></div>
        </div>
    </div>

    <style>
        #chart-line-total-layanan,
        #chart-line-total-layanan-per-jenis-pelayanan,
        #chart-pie-status-pengaduan,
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

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Line chart jumlah layanan bulanan
            const layananBulanan = @json($layanan_bulanan ?? []);
            const monthLabels = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            window.ApexCharts && (new ApexCharts(document.getElementById('chart-line-total-layanan'), {
                chart: {
                    type: "area",
                    height: 350,
                    fontFamily: 'inherit',
                    toolbar: { show: false },
                },
                plotOptions: {
                    area: {
                        borderRadius: 6,
                        fillTo: 'origin',
                        gradient: {
                            shadeIntensity: 0.4,
                            opacityFrom: 0.7,
                            opacityTo: 0.1,
                            stops: [0, 100, 100, 100]
                        }
                    }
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

            // Line chart jumlah layanan bulanan per jenis pelayanan
            const layananPerJenis = @json($layanan_per_jenis_bulanan ?: []);
            const monthLabelsJenis = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            // Format series untuk ApexCharts
            const seriesJenis = (Array.isArray(layananPerJenis) && layananPerJenis.length > 0)
                ? layananPerJenis.map(item => ({
                    name: item && item.jenis ? item.jenis : 'Tidak Ada Nama',
                    data: Array.isArray(item?.data) ? item.data.map(val => Number(val) || 0) : Array(12).fill(0)
                }))
                : [];
            const chartJenisEl = document.getElementById('chart-line-total-layanan-per-jenis-pelayanan');
            if (window.ApexCharts && chartJenisEl) {
                new ApexCharts(chartJenisEl, {
                    chart: {
                        type: "area",
                        height: 350,
                        fontFamily: 'inherit',
                        toolbar: { show: false },
                    },
                    plotOptions: {
                        area: {
                            borderRadius: 6,
                            fillTo: 'origin',
                            gradient: {
                                shadeIntensity: 0.4,
                                opacityFrom: 0.7,
                                opacityTo: 0.1,
                                stops: [0, 100, 100, 100]
                            }
                        }
                    },
                    stroke: {
                        width: 3,
                        curve: "straight",
                    },
                    series: seriesJenis,
                    xaxis: {
                        categories: monthLabelsJenis,
                        labels: { style: { fontSize: '1rem' } }
                    },
                    colors: ["#0d6dfc", "#32cf37", "#ffda6b", "#dc3545", "#6c757d"],
                    tooltip: { theme: 'dark' },
                    legend: { show: true, position: 'bottom' },
                    dataLabels: { enabled: true } // Tampilkan angka di chart
                }).render();
            }

            // Data kategori pelapor 5 terbanyak, contoh dari controller:
            // $topKategori = [['nama_kategori'=>'Instansi','jumlah'=>12], ...]
            const topKategori = @json($kategori_pelapor);

            const kategoriLabels = topKategori.map(item => item.nama_kategori);
            const kategoriData = topKategori.map(item => item.jumlah);

            window.ApexCharts && (new ApexCharts(document.getElementById('chart-bar-top-kategori-pelapor'), {
                chart: {
                    type: "bar",
                    height: 350,
                    width: '90%',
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

            // Pie chart jumlah status layanan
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