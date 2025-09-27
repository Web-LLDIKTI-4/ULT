<x-app>
    <x-slot:title>Sekretaris Dashboard</x-slot:title>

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
    </div>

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
</x-app>