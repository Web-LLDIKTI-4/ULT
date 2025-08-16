<x-app 
    app_name="{{ $setting->app_name }}" 
    theme_color="{{ $setting->theme_color }}" 
    logo_instansi="{{ $setting->logo_landscape }}" 
    logo_icon="{{ $setting->logo_small }}"
    >
    <x-slot:title>Sekretaris Dashboard</x-slot:title>

    <style>
        :root {
            --tblr-yellow: #ffda6b;
            --tblr-green: #32cf37;
            --tblr-primary: #0d6dfc;
            --tblr-red: #dc3545;
        }
        #chart-line-total-every-month-this-year,
        #chart-line-count-every-status-every-months-this-year,
        #chart-pie-count-every-status-every-months-this-year {
            max-height: 500px;
            border-radius: 12px;
            padding: 24px 16px 16px 16px;
            box-sizing: border-box;
            overflow: hidden;
        }
        /* Custom legend style */
        .apexcharts-legend {
            font-size: 1rem;
            margin-top: 8px;
        }
        /* Tooltip style */
        .apexcharts-tooltip {
            border-radius: 8px !important;
            font-size: 0.95rem !important;
        }
    </style>

    <div class="card p-3 col">
        <h5 class="text-muted text-center">Total Pengajuan Tiap Bulan Tahun {{ date('Y') }}</h5>
        <div id="chart-line-total-every-month-this-year" class="position-relative"></div>
    </div>
    <div class="d-flex flex-column flex-md-row gap-3">
        <div class="card p-3 col">
            <h5 class="text-muted text-center">Jumlah Data Per Status Tahun {{ date('Y') }}</h5>
            <div id="chart-line-count-every-status-every-months-this-year" class="position-relative"></div>
        </div>
        
        <div class="card p-3">
            <h5 class="text-muted text-center">Jumlah Pengajuan Per Status Bulan {{ date('F Y') }}</h5>
            <div class="d-flex align-items-center justify-content-center" style="height: 100%;">
                <div id="chart-pie-count-every-status-every-months-this-year" class="position-relative"></div>
            </div>
        </div>
    </div>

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
            // Kelompokkan data per status dan bulan
            const statusSet = new Set();
            pengajuan.forEach(item => statusSet.add(item.status));
            const statusArr = Array.from(statusSet);
            // Gunakan hex atau CSS variable agar ApexCharts mengenali warna
            const statusColors = {
                pending: getComputedStyle(document.documentElement).getPropertyValue('--tblr-yellow').trim() || '#ffc108',
                approved: getComputedStyle(document.documentElement).getPropertyValue('--tblr-green').trim() || '#198754',
                declined: getComputedStyle(document.documentElement).getPropertyValue('--tblr-red').trim() || '#007bff',
            };
            const chartColors = statusArr.map(status => statusColors[status] || getComputedStyle(document.documentElement).getPropertyValue('--tblr-primary').trim() || '#007bff');
            // Hitung jumlah per status per bulan
            const series = statusArr.map((status, idx) => {
                const data = monthLabels.map((label, m) => {
                    // Bulan m+1 (karena JS 0-indexed)
                    const monthStr = (m+1).toString().padStart(2, '0');
                    return pengajuan.filter(item => {
                        const tgl = item.created_at.split('-');
                        return item.status === status && tgl[0] == year && tgl[1] == monthStr;
                    }).length;
                });
                return {
                    name: status.charAt(0).toUpperCase() + status.slice(1),
                    data: data
                };
            });
            window.ApexCharts && (new ApexCharts(document.getElementById('chart-line-count-every-status-every-months-this-year'), {
                chart: {
                    type: "area",
                    fontFamily: 'inherit',
                    height: 350,
                    parentHeightOffset: 0,
                    toolbar: {
                        show: false,
                    },
                    animations: {
                        enabled: false
                    },
                },
                stroke: {
                    width: 2,
                    lineCap: "round",
                    curve: "straight",
                },
                series: series,
                colors: chartColors,
                tooltip: {
                    theme: 'dark'
                },
                grid: {
                    padding: {
                        top: -20,
                        right: 0,
                        left: -4,
                        bottom: -4
                    },
                    strokeDashArray: 4,
                },
                xaxis: {
                    categories: monthLabels,
                    labels: {
                        padding: 0,
                    },
                    tooltip: {
                        enabled: false
                    },
                    type: 'category',
                },
                yaxis: {
                    labels: {
                        padding: 4
                    },
                },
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
            })).render();
            
        // Pie chart: jumlah pengajuan per status bulan ini
        const currentMonth = (now.getMonth() + 1).toString().padStart(2, '0');
        const pieLabels = statusArr;
        const pieData = statusArr.map(status => pengajuan.filter(item => {
            const tgl = item.created_at.split('-');
            return item.status === status && tgl[0] == year && tgl[1] == currentMonth;
        }).length);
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
            labels: pieLabels.map(s => s.charAt(0).toUpperCase() + s.slice(1)),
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
        const totalPerMonth = monthLabels.map((label, m) => {
            const monthStr = (m+1).toString().padStart(2, '0');
            return pengajuan.filter(item => {
                const tgl = item.created_at.split('-');
                return tgl[0] == year && tgl[1] == monthStr;
            }).length;
        });
        window.ApexCharts && (new ApexCharts(document.getElementById('chart-line-total-every-month-this-year'), {
            chart: {
                type: "area",
                fontFamily: 'inherit',
                height: 350,
                parentHeightOffset: 0,
                toolbar: {
                    show: false,
                },
                animations: {
                    enabled: false
                },
            },
            stroke: {
                width: 3,
                lineCap: "round",
                curve: "straight",
            },
            series: [{
                name: "Total Pengajuan",
                data: totalPerMonth
            }],
            colors: [getComputedStyle(document.documentElement).getPropertyValue('--tblr-primary').trim() || '#0d6dfc'],
            tooltip: {
                theme: 'dark'
            },
            grid: {
                padding: {
                    top: -20,
                    right: 0,
                    left: -4,
                    bottom: -4
                },
                strokeDashArray: 4,
            },
            xaxis: {
                categories: monthLabels,
                labels: {
                    padding: 0,
                },
                tooltip: {
                    enabled: false
                },
                type: 'category',
            },
            yaxis: {
                labels: {
                    padding: 4
                },
            },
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
        })).render();
        });
    </script>
</x-app>