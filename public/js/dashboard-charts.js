/**
 * Dashboard Charts JavaScript
 * Mengelola semua chart di halaman dashboard
 */

// ============================================
// Utilities
// ============================================

/**
 * Get CSS variable value
 */
function getCSSVar(varName) {
    return getComputedStyle(document.documentElement).getPropertyValue(varName).trim();
}

/**
 * Default chart colors
 */
const CHART_COLORS = {
    primary: getCSSVar('--tblr-primary') || '#0d6dfc',
    success: getCSSVar('--tblr-green') || '#32cf37',
    warning: getCSSVar('--tblr-yellow') || '#ffda6b',
    danger: getCSSVar('--tblr-red') || '#dc3545',
    secondary: getCSSVar('--tblr-secondary') || '#6c757d',
    purple: '#a259ec',
    pink: '#f672a7',
    orange: getCSSVar('--tblr-orange') || '#fd7e14',
    info: getCSSVar('--tblr-info') || '#4299e1'
};

const MONTH_LABELS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const MONTH_LABELS_FULL = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

/**
 * Common chart options
 */
const commonChartOptions = {
    chart: {
        fontFamily: 'inherit',
        toolbar: { show: false },
        animations: { enabled: true, speed: 800 }
    },
    tooltip: { 
        theme: 'dark',
        style: {
            fontSize: '12px',
            fontFamily: 'inherit'
        }
    },
    legend: {
        show: true,
        position: 'bottom',
        offsetY: 12,
        markers: { width: 10, height: 10, radius: 100 },
        itemMargin: { horizontal: 8, vertical: 8 }
    }
};

// ============================================
// PENGADUAN CHARTS
// ============================================

/**
 * Render chart pengaduan bulanan
 */
function renderPengaduanBulanan(data) {
    const element = document.getElementById('chart-line-total-pengaduan');
    if (!window.ApexCharts || !element) return;

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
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
        stroke: { width: 3, curve: "smooth" },
        series: [{
            name: "Jumlah Pengaduan",
            data: data || []
        }],
        xaxis: {
            categories: MONTH_LABELS_FULL,
            labels: { 
                style: { fontSize: '12px' },
                rotate: -45
            }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.primary],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false }
    }).render();
}

/**
 * Render chart pengaduan per platform
 */
function renderPengaduanPerPlatform(data) {
    const element = document.getElementById('chart-line-total-pengaduan-per-platform');
    if (!window.ApexCharts || !element) return;

    const series = (Array.isArray(data) && data.length > 0)
        ? data.map(item => ({
            name: item?.jenis || 'Tidak Ada Nama',
            data: Array.isArray(item?.data) ? item.data.map(val => Number(val) || 0) : Array(12).fill(0)
        }))
        : [];

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "line",
            height: 350,
        },
        stroke: { width: 3, curve: "smooth" },
        series: series,
        xaxis: {
            categories: MONTH_LABELS_FULL,
            labels: { 
                style: { fontSize: '12px' },
                rotate: -45
            }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.primary, CHART_COLORS.success, CHART_COLORS.warning, CHART_COLORS.danger, CHART_COLORS.secondary],
        dataLabels: { enabled: false },
        markers: {
            size: 4,
            hover: { size: 6 }
        }
    }).render();
}

/**
 * Render chart top kategori pelapor
 */
function renderTopKategoriPelapor(data) {
    const element = document.getElementById('chart-bar-top-kategori-pelapor');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.nama_kategori);
    const values = data.map(item => item.jumlah);

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "bar",
            height: 350,
        },
        plotOptions: {
            bar: {
                borderRadius: 8,
                distributed: true,
                horizontal: false,
                columnWidth: '60%'
            }
        },
        dataLabels: { 
            enabled: true,
            style: {
                fontSize: '12px',
                fontWeight: 'bold'
            }
        },
        series: [{
            name: "Jumlah",
            data: values
        }],
        xaxis: {
            categories: labels,
            labels: { 
                style: { fontSize: '11px' },
                rotate: -45
            }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.primary, CHART_COLORS.success, CHART_COLORS.warning, CHART_COLORS.danger, CHART_COLORS.secondary],
        legend: { show: false }
    }).render();
}

/**
 * Render chart status pengaduan
 */
function renderStatusPengaduan(data) {
    const element = document.getElementById('chart-pie-status-pengaduan');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.status);
    const values = data.map(item => item.jumlah);

    // Map colors based on status name
    const colors = labels.map(status => {
        if (status === 'Tutup') return CHART_COLORS.danger; // Red for Tutup
        if (status === 'Buka') return CHART_COLORS.success; // Green for Buka
        return CHART_COLORS.primary; // Default color
    });

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "donut",
            height: 300,
        },
        series: values,
        labels: labels,
        colors: colors,
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '16px',
                            fontWeight: 600
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val.toFixed(1) + "%"
            }
        }
    }).render();
}

/**
 * Render chart status tindak lanjut
 */
function renderStatusTindakLanjut(data) {
    const element = document.getElementById('chart-pie-status-tindaklanjut');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.status);
    const values = data.map(item => item.jumlah);

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "donut",
            height: 300,
        },
        series: values,
        labels: labels,
        colors: [CHART_COLORS.primary, CHART_COLORS.success, CHART_COLORS.warning, CHART_COLORS.danger, CHART_COLORS.secondary, CHART_COLORS.purple, CHART_COLORS.pink],
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '16px',
                            fontWeight: 600
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val.toFixed(1) + "%"
            }
        }
    }).render();
}

// ============================================
// LAYANAN ULT CHARTS
// ============================================

/**
 * Render chart klasifikasi layanan ULT (horizontal bar)
 */
function renderKlasifikasiLayananULT(data) {
    const element = document.getElementById('chart-bar-klasifikasi-layanan-ult');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.klasifikasi_layanan?.nama_klasifikasi || item.nama_klasifikasi || '');
    const values = data.map(item => item.total || item.jumlah || 0);

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "bar",
            height: 400,
        },
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 8,
                distributed: true,
                barHeight: '70%'
            }
        },
        dataLabels: { 
            enabled: true,
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#fff']
            },
            offsetX: 30
        },
        series: [{
            name: "Jumlah",
            data: values
        }],
        xaxis: {
            categories: labels,
            labels: { 
                style: { fontSize: '12px' }
            }
        },
        yaxis: {
            labels: {
                style: { fontSize: '11px' },
                maxWidth: 200
            }
        },
        colors: [
            CHART_COLORS.primary, 
            CHART_COLORS.success, 
            CHART_COLORS.warning, 
            CHART_COLORS.danger, 
            CHART_COLORS.secondary,
            CHART_COLORS.purple,
            CHART_COLORS.pink,
            CHART_COLORS.orange,
            CHART_COLORS.info,
            '#17a2b8'
        ],
        legend: { show: false },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " layanan"
                }
            }
        }
    }).render();
}

/**
 * Render chart layanan bulanan
 */
function renderLayananBulanan(data) {
    const element = document.getElementById('chart-line-total-layanan-per-bulan');
    if (!window.ApexCharts || !element) return;

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
        },
        stroke: { width: 3, curve: "smooth" },
        series: [{
            name: "Jumlah Layanan",
            data: data || []
        }],
        xaxis: {
            categories: MONTH_LABELS,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.success],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false }
    }).render();
}

/**
 * Render chart top jenis layanan
 */
function renderTopJenisLayanan(data) {
    const element = document.getElementById('chart-bar-top-jenis-layanan');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.klasifikasi_layanan?.nama_klasifikasi || '');
    const values = data.map(item => item.total || 0);

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "bar",
            height: 350,
        },
        plotOptions: {
            bar: {
                borderRadius: 8,
                distributed: true,
                horizontal: false,
                columnWidth: '60%'
            }
        },
        dataLabels: { 
            enabled: true,
            style: {
                fontSize: '12px',
                fontWeight: 'bold'
            }
        },
        series: [{
            name: "Jumlah",
            data: values
        }],
        xaxis: {
            categories: labels,
            labels: { 
                style: { fontSize: '11px' },
                rotate: -45
            }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.primary, CHART_COLORS.success, CHART_COLORS.warning, CHART_COLORS.danger, CHART_COLORS.secondary],
        legend: { show: false }
    }).render();
}

/**
 * Render chart tim kerja
 */
function renderTimKerja(data) {
    const element = document.getElementById('chart-bar-timkerja');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.nama_tim);
    const values = data.map(item => item.jumlah);

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "bar",
            height: 350,
        },
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 8,
                distributed: true,
                barHeight: '70%'
            }
        },
        dataLabels: { 
            enabled: true,
            style: {
                fontSize: '12px',
                fontWeight: 'bold'
            }
        },
        series: [{
            name: "Jumlah",
            data: values
        }],
        xaxis: {
            categories: labels,
            labels: { style: { fontSize: '12px' } }
        },
        colors: [CHART_COLORS.primary, CHART_COLORS.success, CHART_COLORS.warning, CHART_COLORS.danger, CHART_COLORS.secondary],
        legend: { show: false }
    }).render();
}

/**
 * Render chart klasifikasi layanan pengaduan (horizontal bar)
 */
function renderKlasifikasiLayananPengaduan(data) {
    const element = document.getElementById('chart-bar-klasifikasi-layanan-pengaduan');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.klasifikasi_layanan?.nama_klasifikasi || item.nama_klasifikasi || '');
    const values = data.map(item => item.total || item.jumlah || 0);

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "bar",
            height: 400,
        },
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 8,
                distributed: true,
                barHeight: '70%'
            }
        },
        dataLabels: { 
            enabled: true,
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#fff']
            },
            offsetX: 30
        },
        series: [{
            name: "Jumlah",
            data: values
        }],
        xaxis: {
            categories: labels,
            labels: { 
                style: { fontSize: '12px' }
            }
        },
        yaxis: {
            labels: {
                style: { fontSize: '11px' },
                maxWidth: 200
            }
        },
        colors: [
            CHART_COLORS.primary, 
            CHART_COLORS.success, 
            CHART_COLORS.warning, 
            CHART_COLORS.danger, 
            CHART_COLORS.secondary,
            CHART_COLORS.purple,
            CHART_COLORS.pink,
            CHART_COLORS.orange,
            CHART_COLORS.info,
            '#17a2b8'
        ],
        legend: { show: false },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " layanan"
                }
            }
        }
    }).render();
}

// ============================================
// PENGAJUAN AUDIENSI CHARTS
// ============================================

/**
 * Render chart pengajuan per status per bulan
 */
function renderPengajuanPerStatus(pengajuan) {
    const element = document.getElementById('chart-line-count-every-status-every-months-this-year');
    if (!window.ApexCharts || !element) return;

    const now = new Date();
    const year = now.getFullYear();

    const statusSet = new Set();
    pengajuan.forEach(item => statusSet.add(item.status));
    const statusArr = Array.from(statusSet);

    const statusNameMap = {
        pending: 'Menunggu',
        approved: 'Disetujui',
        declined: 'Ditolak',
        canceled: 'Dibatalkan'
    };

    const statusColors = {
        pending: CHART_COLORS.warning,
        approved: CHART_COLORS.success,
        declined: CHART_COLORS.danger,
        canceled: CHART_COLORS.orange
    };

    const chartColors = statusArr.map(status => statusColors[status] || CHART_COLORS.primary);

    const series = statusArr.map(status => {
        const data = MONTH_LABELS.map((_, m) => {
            const monthStr = (m + 1).toString().padStart(2, '0');
            return pengajuan.filter(item => {
                if (!item?.created_at) return false;
                const tgl = item.created_at.split('-');
                return item.status === status && tgl[0] == year && tgl[1] == monthStr;
            }).length;
        });
        return {
            name: statusNameMap[status] || (status.charAt(0).toUpperCase() + status.slice(1)),
            data
        };
    });

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
        },
        stroke: { width: 2, curve: "smooth" },
        series: series,
        colors: chartColors,
        xaxis: {
            categories: MONTH_LABELS,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        dataLabels: { enabled: false }
    }).render();
}

/**
 * Render chart pie pengajuan bulan ini
 */
function renderPengajuanBulanIni(pengajuan) {
    const element = document.getElementById('chart-pie-count-every-status-every-months-this-year');
    if (!window.ApexCharts || !element) return;

    const now = new Date();
    const year = now.getFullYear();
    const currentMonth = (now.getMonth() + 1).toString().padStart(2, '0');

    const statusSet = new Set();
    pengajuan.forEach(item => statusSet.add(item.status));
    const statusArr = Array.from(statusSet);

    const statusLabelMap = {
        pending: 'Menunggu',
        approved: 'Disetujui',
        declined: 'Ditolak',
        canceled: 'Dibatalkan'
    };

    const statusColors = {
        pending: CHART_COLORS.warning,
        approved: CHART_COLORS.success,
        declined: CHART_COLORS.danger,
        canceled: CHART_COLORS.orange
    };

    const chartColors = statusArr.map(status => statusColors[status] || CHART_COLORS.primary);

    const pieData = statusArr.map(status => pengajuan.filter(item => {
        if (!item?.created_at) return false;
        const tgl = item.created_at.split('-');
        return item.status === status && tgl[0] == year && tgl[1] == currentMonth;
    }).length);

    const pieLabels = statusArr.map(s => statusLabelMap[s] || (s.charAt(0).toUpperCase() + s.slice(1)));

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "donut",
            height: 300,
        },
        series: pieData,
        labels: pieLabels,
        colors: chartColors,
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '16px',
                            fontWeight: 600
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val.toFixed(1) + "%"
            }
        }
    }).render();
}

/**
 * Render chart total pengajuan per bulan
 */
function renderTotalPengajuan(pengajuan, customLabels, seriesLabel) {
    const element = document.getElementById('chart-line-total-every-month-this-year');
    if (!window.ApexCharts || !element) return;

    const now = new Date();
    const year = now.getFullYear();

    const finalMonthLabels = (Array.isArray(customLabels) && customLabels.length === 12) ? customLabels : MONTH_LABELS;

    const totalPerMonth = Array.from({ length: 12 }, (_, i) => {
        const monthNum = (i + 1).toString().padStart(2, '0');
        return pengajuan.filter(item => {
            if (!item?.created_at) return false;
            const parts = item.created_at.split('-');
            return parts[0] == year && parts[1] == monthNum;
        }).length;
    });

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
        },
        stroke: { width: 3, curve: "smooth" },
        series: [{
            name: seriesLabel || 'Total Pengajuan',
            data: totalPerMonth
        }],
        xaxis: {
            categories: finalMonthLabels,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.primary],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false }
    }).render();
}

// ============================================
// REKAPITULASI AUDIENSI CHARTS
// ============================================

/**
 * Render chart rekap audiensi per bulan
 */
function renderRekapAudiensi(rekapAudiensi, customLabels, seriesLabel) {
    const element = document.getElementById('chart-line-total-rekap-audiensi-every-month-this-year');
    if (!window.ApexCharts || !element) return;

    const now = new Date();
    const year = now.getFullYear();

    const finalMonthLabels = (Array.isArray(customLabels) && customLabels.length === 12) ? customLabels : MONTH_LABELS;

    const totalPerMonth = Array.from({ length: 12 }, (_, i) => {
        const monthNum = (i + 1).toString().padStart(2, '0');
        return rekapAudiensi.filter(item => {
            if (!item?.created_at) return false;
            const parts = item.created_at.split('-');
            return parts[0] == year && parts[1] == monthNum;
        }).length;
    });

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
        },
        stroke: { width: 3, curve: "smooth" },
        series: [{
            name: seriesLabel || 'Total Rekapitulasi Audiensi',
            data: totalPerMonth
        }],
        xaxis: {
            categories: finalMonthLabels,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.info],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false }
    }).render();
}

/**
 * Render chart buku register pelayanan informasi publik per bulan
 */
function renderBukuRegisterPelayananInformasiPublik(bukuRegister, customLabels, seriesLabel) {
    const element = document.getElementById('chart-line-total-buku-register-every-month-this-year');
    if (!window.ApexCharts || !element) return;

    const now = new Date();
    const year = now.getFullYear();

    const finalMonthLabels = (Array.isArray(customLabels) && customLabels.length === 12) ? customLabels : MONTH_LABELS;

    const totalPerMonth = Array.from({ length: 12 }, (_, i) => {
        const monthNum = (i + 1).toString().padStart(2, '0');
        return bukuRegister.filter(item => {
            if (!item?.created_at) return false;
            const parts = item.created_at.split('-');
            return parts[0] == year && parts[1] == monthNum;
        }).length;
    });

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
        },
        stroke: { width: 3, curve: "smooth" },
        series: [{
            name: seriesLabel || 'Total Buku Register Pelayanan Informasi Publik',
            data: totalPerMonth
        }],
        xaxis: {
            categories: finalMonthLabels,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.info],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false }
    }).render();
}

/**
 * Render chart top 10 kategori informasi (horizontal bar)
 */
function renderTopKategoriInformasi(data) {
    const element = document.getElementById('chart-bar-top-kategori-informasi');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.nama_kategori);
    const values = data.map(item => item.jumlah);

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "bar",
            height: 400,
        },
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 8,
                distributed: true,
                barHeight: '70%'
            }
        },
        dataLabels: { 
            enabled: true,
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#fff']
            },
            offsetX: 30
        },
        series: [{
            name: "Jumlah",
            data: values
        }],
        xaxis: {
            categories: labels,
            labels: { 
                style: { fontSize: '12px' }
            }
        },
        yaxis: {
            labels: {
                style: { fontSize: '11px' },
                maxWidth: 200
            }
        },
        colors: [
            CHART_COLORS.primary, 
            CHART_COLORS.success, 
            CHART_COLORS.warning, 
            CHART_COLORS.danger, 
            CHART_COLORS.secondary,
            CHART_COLORS.purple,
            CHART_COLORS.pink,
            CHART_COLORS.orange,
            CHART_COLORS.info,
            '#17a2b8'
        ],
        legend: { show: false },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " dokumen"
                }
            }
        }
    }).render();
}

/**
 * Render chart status permohonan buku register (pie chart)
 */
function renderStatusPermohonanBukuRegister(data) {
    const element = document.getElementById('chart-pie-status-permohonan-buku-register');
    if (!window.ApexCharts || !element) return;

    const labels = data.map(item => item.status);
    const values = data.map(item => item.jumlah);

    // Map colors based on status name
    const colors = labels.map(status => {
        if (status === 'Disetujui') return CHART_COLORS.success; // Green for Disetujui
        if (status === 'Ditolak') return CHART_COLORS.danger; // Red for Ditolak
        return CHART_COLORS.warning; // Yellow for others (if any)
    });

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "donut",
            height: 300,
        },
        series: values,
        labels: labels,
        colors: colors,
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '16px',
                            fontWeight: 600
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val.toFixed(1) + "%"
            }
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " permohonan"
                }
            }
        }
    }).render();
}

// ============================================
// PENERIMAAN BERKAS CHARTS
// ============================================

/**
 * Render chart penerimaan berkas ULT per bulan
 */
function renderPenerimaanBerkasULT(data) {
    const element = document.getElementById('chart-line-total-penerimaan-berkas-ult-every-month-this-year');
    if (!window.ApexCharts || !element) return;

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
        },
        stroke: { width: 3, curve: "smooth" },
        series: [{
            name: "Jumlah Penerimaan Berkas ULT",
            data: data || []
        }],
        xaxis: {
            categories: MONTH_LABELS,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.purple],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " berkas"
                }
            }
        }
    }).render();
}

/**
 * Render chart penerimaan berkas Non-ULT per bulan
 */
function renderPenerimaanBerkasNonULT(data) {
    const element = document.getElementById('chart-line-total-penerimaan-berkas-non-ult-every-month-this-year');
    if (!window.ApexCharts || !element) return;

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
        },
        stroke: { width: 3, curve: "smooth" },
        series: [{
            name: "Jumlah Penerimaan Berkas NON-ULT",
            data: data || []
        }],
        xaxis: {
            categories: MONTH_LABELS,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.pink],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " berkas"
                }
            }
        }
    }).render();
}

// Jadwal Kegiatan per Bulan
function renderJadwalKegiatan(data) {
    const element = document.getElementById('chart-line-total-jadwal-kegiatan-every-month-this-year');
    if (!window.ApexCharts || !element) return;

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "area",
            height: 350,
        },
        stroke: { width: 3, curve: "smooth" },
        series: [{
            name: "Jumlah Jadwal Kegiatan",
            data: data || []
        }],
        xaxis: {
            categories: MONTH_LABELS,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                formatter: (val) => Math.floor(val)
            }
        },
        colors: [CHART_COLORS.pink],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " kegiatan"
                }
            }
        }
    }).render();
}

// Jadwal Kegiatan Barchart by pj kegiatan
function renderJadwalKegiatanByPj(data) {
    const element = document.getElementById('chart-bar-jadwal-kegiatan-by-pj');
    if (!window.ApexCharts || !element) return;

    let labels = [];
    let values = [];
    if (Array.isArray(data)) {
        labels = data.map(item => item.pj_kegiatan || item.nama_pj || '');
        values = data.map(item => Number(item.jumlah_kegiatan) || Number(item.count) || 0);
    } else if (typeof data === 'object' && data !== null) {
        labels = Object.keys(data);
        values = Object.values(data).map(v => Number(v) || 0);
    }

    new ApexCharts(element, {
        ...commonChartOptions,
        chart: {
            ...commonChartOptions.chart,
            type: "bar",
            height: 400,
        },
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 8,
                distributed: true,
                barHeight: '70%'
            }
        },
        dataLabels: { 
            enabled: true,
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#fff']
            },
            offsetX: 30
        },
        series: [{
            name: "Jumlah Kegiatan",
            data: values
        }],
        xaxis: {
            categories: labels,
            labels: { style: { fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                style: { fontSize: '11px' },
                maxWidth: 200
            }
        },
        colors: [
            CHART_COLORS.primary, 
            CHART_COLORS.success, 
            CHART_COLORS.warning, 
            CHART_COLORS.danger, 
            CHART_COLORS.secondary,
            CHART_COLORS.purple,
            CHART_COLORS.pink,
            CHART_COLORS.orange,
            CHART_COLORS.info,
            '#17a2b8'
        ],
        legend: { show: false },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " kegiatan"
                }
            }
        }
    }).render();
}

// ============================================
// EXPORT FUNCTIONS
// ============================================

window.DashboardCharts = {
    // Pengaduan
    renderPengaduanBulanan,
    renderPengaduanPerPlatform,
    renderTopKategoriPelapor,
    renderKlasifikasiLayananPengaduan,
    renderStatusPengaduan,
    renderStatusTindakLanjut,
    
    // Layanan ULT
    renderLayananBulanan,
    renderKlasifikasiLayananULT,
    renderTopJenisLayanan,
    renderTimKerja,
    
    // Pengajuan Audiensi
    renderPengajuanPerStatus,
    renderPengajuanBulanIni,
    renderTotalPengajuan,
    
    // Rekap Audiensi
    renderRekapAudiensi,

    // Buku Register Pelayanan Informasi Publik
    renderBukuRegisterPelayananInformasiPublik,
    renderStatusPermohonanBukuRegister,
    renderTopKategoriInformasi,

    // Penerimaan Berkas
    renderPenerimaanBerkasULT,
    renderPenerimaanBerkasNonULT,

    // Jadwal Kegiatan
    renderJadwalKegiatan,
    renderJadwalKegiatanByPj
};
