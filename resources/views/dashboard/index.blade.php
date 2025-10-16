<x-app>
    <x-slot:title>Dashboard</x-slot:title>

    @if (in_array(auth()->user()->roleid, [1, 3, 5, 7]))
        <div class="card p-3">
            <h1>DATA PENGADUAN <br /> UNIT LAYANAN TERPADU {{ $setting->instansi }}</h1>
        </div>
        <div class="card p-3">
            <h5 class="text-muted text-center mb-3">Total Data Pengaduan Per Bulan {{ date('F') }} Tahun {{ date('Y') }}</h5>
            <div id="chart-line-total-pengaduan"></div>
        </div>
        <div class="card p-3">
            <h5 class="text-muted text-center mb-3">Total Data Pengaduan Per Platform Bulan {{ date('F') }} Tahun {{ date('Y') }}</h5>
            <div id="chart-line-total-pengaduan-per-platform"></div>
        </div>

        <div class="d-flex flex-column flex-md-row gap-3">
            <div class="card p-3 col">
                <h5 class="text-muted text-center mb-3">Total Status Pengaduan</h5>
                <div id="chart-pie-status-pengaduan"></div>
            </div>
            <div class="card p-3 col">
                <h5 class="text-muted text-center mb-3">Status Tindaklanjut Pengaduan</h5>
                <div id="chart-pie-status-tindaklanjut"></div>
            </div>
        </div>
        <div class="card p-3">
            <h5 class="text-muted text-center mb-3">5 Kategori Tamu Terbanyak</h5>
            <div id="chart-bar-top-kategori-pelapor"></div>
        </div>
    @endif

    @if (in_array(auth()->user()->roleid, [1, 4, 5, 7]))
        <div class="card p-3">
            <h1>DATA LAYANAN TAMU <br /> UNIT LAYANAN TERPADU {{ $setting->instansi }}</h1>
        </div>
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
    @endif

    @if (in_array(auth()->user()->roleid, [1, 2]))
        <div class="card p-3">
            <h1>DATA REKAPITULASI AUDIENSI <br /> UNIT LAYANAN TERPADU {{ $setting->instansi }}</h1>
        </div>
        <div class="card p-3 col">
            <h5 class="text-muted text-center">Total Rekapitulasi Audiensi Tiap Bulan Tahun {{ date('Y') }}</h5>
            <div id="chart-line-total-rekap-audiensi-every-month-this-year" class="position-relative"></div>
        </div>

        {{-- <div class="card p-3">
            <h1>DATA PENGAJUAN AUDIENSI <br /> UNIT LAYANAN TERPADU {{ $setting->instansi }}</h1>
        </div>
        <div class="card p-3 col">
            <h5 class="text-muted text-center">Total Pengajuan Audiensi Tiap Bulan Tahun {{ date('Y') }}</h5>
            <div id="chart-line-total-every-month-this-year" class="position-relative"></div>
        </div>
        <div class="d-flex flex-column flex-md-row gap-3">
            <div class="card p-3 col">
                <h5 class="text-muted text-center">Jumlah Data Pengajuan Audiensi Per Status Tahun {{ date('Y') }}</h5>
                <div id="chart-line-count-every-status-every-months-this-year" class="position-relative"></div>
            </div>
            
            <div class="card p-3">
                <h5 class="text-muted text-center">Jumlah Pengajuan Audiensi Per Status Bulan {{ date('F Y') }}</h5>
                <div class="d-flex align-items-center justify-content-center" style="height: 100%;">
                    <div id="chart-pie-count-every-status-every-months-this-year" class="position-relative"></div>
                </div>
            </div>
        </div> --}}
    @endif

    <style>
        #chart-line-total-pengaduan,
        #chart-line-total-pengaduan-per-platform,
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

    {{-- Data Pengaduan --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Line chart jumlah pengaduan bulanan
            const pengaduanBulanan = @json($pengaduan_bulanan ?? []);
            const monthLabels = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            window.ApexCharts && (new ApexCharts(document.getElementById('chart-line-total-pengaduan'), {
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
                    name: "Jumlah Pengaduan",
                    data: pengaduanBulanan
                }],
                xaxis: {
                    categories: monthLabels,
                    labels: { style: { fontSize: '1rem' } }
                },
                colors: ["#0d6dfc"],
                tooltip: { theme: 'dark' },
                legend: { show: false }
            })).render();

            // Line chart jumlah pengaduan per platform
            const pengaduanPerPlatform = @json($pengaduan_per_jenis_bulanan ?? []);
            const monthLabelsPlatform = monthLabels;
            const seriesPlatform = (Array.isArray(pengaduanPerPlatform) && pengaduanPerPlatform.length > 0)
                ? pengaduanPerPlatform.map(item => ({
                    name: item && item.jenis ? item.jenis : 'Tidak Ada Nama',
                    data: Array.isArray(item?.data) ? item.data.map(val => Number(val) || 0) : Array(12).fill(0)
                }))
                : [];
            const chartJenisEl = document.getElementById('chart-line-total-pengaduan-per-platform');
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
                    series: seriesPlatform,
                    xaxis: {
                        categories: monthLabelsPlatform,
                        labels: { style: { fontSize: '1rem' } }
                    },
                    colors: ["#0d6dfc", "#32cf37", "#ffda6b", "#dc3545", "#6c757d"],
                    tooltip: { theme: 'dark' },
                    legend: { show: true, position: 'bottom' },
                    dataLabels: { enabled: true }
                }).render();
            }

            // Bar chart kategori tamu 5 terbanyak
            const topKategori = @json($kategori_tamu ?? []);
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

            // Pie chart status pengaduan
            const statusData = @json($status_tindaklanjut_data ?? []);
            const statusLabels = statusData.map(item => item.status);
            const statusCounts = statusData.map(item => item.jumlah);
            window.ApexCharts && (new ApexCharts(document.getElementById('chart-pie-status-pengaduan'), {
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

            // Pie chart status tindaklanjut
            const tindakLanjutData = @json($status_tindaklanjut_chart ?? []);
            const tindakLanjutLabels = tindakLanjutData.map(item => item.status);
            const tindakLanjutCounts = tindakLanjutData.map(item => item.jumlah);
            window.ApexCharts && (new ApexCharts(document.getElementById('chart-pie-status-tindaklanjut'), {
                chart: {
                    type: "pie",
                    height: 350,
                    fontFamily: 'inherit',
                    toolbar: { show: false },
                },
                series: tindakLanjutCounts,
                labels: tindakLanjutLabels,
                colors: ["#0d6dfc", "#32cf37", "#ffda6b", "#dc3545", "#6c757d", "#a259ec", "#f672a7"],
                legend: { show: true, position: 'bottom' },
                tooltip: { theme: 'dark' }
            })).render();
        });
    </script>

    {{-- Data Layanan ULT --}}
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

    {{-- Data Pengajuan Audiensi --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Line chart: jumlah pengajuan setiap status per bulan di tahun sekarang
            const pengajuan = @json($pengajuan);
            const now = new Date();
            const year = now.getFullYear();

            // Label bulan
            const monthLabels = [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
            ];

            // Set status unik
            const statusSet = new Set();
            pengajuan.forEach(item => statusSet.add(item.status));
            const statusArr = Array.from(statusSet);

            // Peta nama status custom (seperti pie chart)
            const statusNameMap = {
                pending: 'Menunggu',
                approved: 'Disetujui',
                declined: 'Ditolak',
                canceled: 'Dibatalkan'
            };

            // Warna per status
            const statusColors = {
                pending: (getComputedStyle(document.documentElement).getPropertyValue('--tblr-yellow').trim() || '#ffc108'),
                approved: (getComputedStyle(document.documentElement).getPropertyValue('--tblr-green').trim() || '#32cf37'),
                declined: (getComputedStyle(document.documentElement).getPropertyValue('--tblr-red').trim() || '#dc3545'),
                canceled: (getComputedStyle(document.documentElement).getPropertyValue('--tblr-orange').trim() || '#fd7e14'),
            };

            const chartColors = statusArr.map(status =>
                statusColors[status] ||
                (getComputedStyle(document.documentElement).getPropertyValue('--tblr-primary').trim() || '#0d6dfc')
            );

            // Hitung jumlah per status per bulan
            const series = statusArr.map(status => {
                const data = monthLabels.map((_, m) => {
                    const monthStr = (m + 1).toString().padStart(2, '0');
                    return pengajuan.filter(item => {
                        if (!item?.created_at) return false;
                        const tgl = item.created_at.split('-'); // YYYY-MM-DD
                        return item.status === status && tgl[0] == year && tgl[1] == monthStr;
                    }).length;
                });
                return {
                    name: statusNameMap[status] ?? (status.charAt(0).toUpperCase() + status.slice(1)),
                    data
                };
            });

            window.ApexCharts && (new ApexCharts(document.getElementById('chart-line-count-every-status-every-months-this-year'), {
                chart: {
                    type: "area",
                    fontFamily: 'inherit',
                    height: 350,
                    parentHeightOffset: 0,
                    toolbar: { show: false },
                    animations: { enabled: false },
                },
                stroke: {
                    width: 2,
                    lineCap: "round",
                    curve: "straight",
                },
                series: series,
                colors: chartColors,
                tooltip: { theme: 'dark' },
                grid: {
                    padding: { top: -20, right: 0, left: -4, bottom: -4 },
                    strokeDashArray: 4,
                },
                xaxis: {
                    categories: monthLabels,
                    labels: { padding: 0 },
                    tooltip: { enabled: false },
                    type: 'category',
                },
                yaxis: {
                    labels: { padding: 4 },
                },
                legend: {
                    show: true,
                    position: 'bottom',
                    offsetY: 12,
                    markers: { width: 10, height: 10, radius: 100 },
                    itemMargin: { horizontal: 8, vertical: 8 }
                },
            })).render();
            
        // Pie chart: jumlah pengajuan per status bulan ini
        const currentMonth = (now.getMonth() + 1).toString().padStart(2, '0');

        // Custom nama status (ubah sesuai kebutuhan)
        const statusLabelMap = {
            pending: 'Menunggu',
            approved: 'Disetujui',
            declined: 'Ditolak',
            canceled: 'Dibatalkan'
        };

        const pieData = statusArr.map(status => pengajuan.filter(item => {
            const tgl = item.created_at.split('-');
            return item.status === status && tgl[0] == year && tgl[1] == currentMonth;
        }).length);

        const pieLabels = statusArr.map(s => statusLabelMap[s] ?? (s.charAt(0).toUpperCase() + s.slice(1)));

        window.ApexCharts && (new ApexCharts(document.getElementById('chart-pie-count-every-status-every-months-this-year'), {
            chart: {
            type: "donut",
            fontFamily: 'inherit',
            height: 350,
            sparkline: {
                enabled: true
            },
            animations: {
                enabled: false
            },
            },
            series: pieData,
            labels: pieLabels,
            tooltip: {
            theme: 'dark'
            },
            grid: {
            strokeDashArray: 4,
            },
            colors: chartColors,
            legend: {
            show: true,
            position: 'bottom',
            offsetY: 12,
            markers: {
                width: 10,
                height: 10,
                radius: 100,
            },
            itemMargin: {
                horizontal: 8,
                vertical: 8
            },
            },
            tooltip: {
            fillSeriesColor: false
            },
        })).render();

        // Line chart: total seluruh pengajuan tiap bulan di tahun sekarang
        // Config label custom (opsional dari backend)
        const customMonthLabels = @json($customMonthLabels ?? []);
        const totalSeriesLabel = @json($totalPengajuanLabel ?? 'Total Pengajuan');

        // Pakai custom jika valid (12 item), kalau tidak fallback ke monthLabels yang sudah didefinisikan sebelumnya
        const finalMonthLabels = (Array.isArray(customMonthLabels) && customMonthLabels.length === 12)
            ? customMonthLabels
            : monthLabels;

        // Total pengajuan per bulan (tahun berjalan)
        const totalPerMonth = Array.from({ length: 12 }, (_, i) => {
            const monthNum = (i + 1).toString().padStart(2, '0');
            return pengajuan.filter(item => {
            if (!item?.created_at) return false;
            const parts = item.created_at.split('-');
            return parts[0] == year && parts[1] == monthNum;
            }).length;
        });

        const totalChartEl = document.getElementById('chart-line-total-every-month-this-year');
        if (window.ApexCharts && totalChartEl) {
            new ApexCharts(totalChartEl, {
            chart: {
                type: "area",
                fontFamily: 'inherit',
                height: 350,
                parentHeightOffset: 0,
                toolbar: { show: false },
                animations: { enabled: false }
            },
            plotOptions: {
                area: { fillTo: 'origin' }
            },
            stroke: {
                width: 3,
                curve: "straight",
                lineCap: "round"
            },
            fill: {
                type: 'gradient',
                gradient: {
                shadeIntensity: 0.4,
                opacityFrom: 0.6,
                opacityTo: 0.1,
                stops: [0, 100]
                }
            },
            series: [{
                name: totalSeriesLabel,
                data: totalPerMonth
            }],
            colors: [getComputedStyle(document.documentElement).getPropertyValue('--tblr-primary').trim() || '#0d6dfc'],
            tooltip: { theme: 'dark' },
            grid: {
                padding: { top: -20, right: 0, left: -4, bottom: -4 },
                strokeDashArray: 4
            },
            xaxis: {
                categories: finalMonthLabels,
                labels: { padding: 0 },
                tooltip: { enabled: false },
                type: 'category'
            },
            yaxis: {
                labels: { padding: 4 }
            },
            legend: {
                show: true,
                position: 'bottom',
                offsetY: 12,
                markers: { width: 10, height: 10, radius: 100 },
                itemMargin: { horizontal: 8, vertical: 8 }
            },
            noData: { text: 'Tidak ada data' }
            }).render();
        }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Line chart: jumlah rekap audiensi tiap bulan di tahun sekarang
            const rekapAudiensi = @json($rekapAudiensi);
            const now = new Date();
            const year = now.getFullYear();
            const monthLabels = [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
            ];
            const customMonthLabels = @json($customMonthLabels ?? []);
            const totalSeriesLabel = @json($totalrekapAudiensiLabel ?? 'Total Rekapitulasi Audiensi');
            const finalMonthLabels = (Array.isArray(customMonthLabels) && customMonthLabels.length === 12)
                ? customMonthLabels
                : monthLabels;
            const totalPerMonth = Array.from({ length: 12 }, (_, i) => {
                const monthNum = (i + 1).toString().padStart(2, '0');
                return rekapAudiensi.filter(item => {
                    if (!item?.created_at) return false;
                    const parts = item.created_at.split('-');
                    return parts[0] == year && parts[1] == monthNum;
                }).length;
            });
            const totalChartEl = document.getElementById('chart-line-total-rekap-audiensi-every-month-this-year');
            if (window.ApexCharts && totalChartEl) {
                new ApexCharts(totalChartEl, {
                    chart: {
                        type: "area",
                        fontFamily: 'inherit',
                        height: 350,
                        parentHeightOffset: 0,
                        toolbar: { show: false },
                        animations: { enabled: false }
                    },
                    plotOptions: {
                        area: { fillTo: 'origin' }
                    },
                    stroke: {
                        width: 3,
                        curve: "straight",
                        lineCap: "round"
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 0.4,
                            opacityFrom: 0.6,
                            opacityTo: 0.1,
                            stops: [0, 100]
                        }
                    },
                    series: [{
                        name: totalSeriesLabel,
                        data: totalPerMonth
                    }],
                    colors: [getComputedStyle(document.documentElement).getPropertyValue('--tblr-primary').trim() || '#0d6dfc'],
                    tooltip: { theme: 'dark' },
                    grid: {
                        padding: { top: -20, right: 0, left: -4, bottom: -4 },
                        strokeDashArray: 4
                    },
                    xaxis: {
                        categories: finalMonthLabels,
                        labels: { padding: 0 },
                        tooltip: { enabled: false },
                        type: 'category'
                    },
                    yaxis: {
                        labels: { padding: 4 }
                    },
                    legend: {
                        show: true,
                        position: 'bottom',
                        offsetY: 12,
                        markers: { width: 10, height: 10, radius: 100 },
                        itemMargin: { horizontal: 8, vertical: 8 }
                    },
                    noData: { text: 'Tidak ada data' }
                }).render();
            }
        });
    </script>
</x-app>