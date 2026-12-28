@props([
    // Basic
    'id' => 'chart-' . uniqid(),
    'title' => '',
    'icon' => 'ti-chart-line',
    'sectionTitle' => null,
    
    // Chart Config
    'type' => 'area', // area, line, bar, donut, pie
    'height' => 350,
    'data' => [],
    'labels' => [],
    'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
    'series' => null, // untuk multi-series
    'seriesName' => 'Jumlah',
    
    // Styling
    'colors' => null,
    'gradient' => true,
    'horizontal' => false,
    'distributed' => true,
    'showLegend' => true,
    'showDataLabels' => false,
    'rotateLabels' => 0,
    
    // Donut specific
    'donutSize' => '65%',
    'showTotal' => true,
    'totalLabel' => 'Total',
    
    // Tooltip
    'tooltipSuffix' => '',
    
    // Card wrapper
    'cardClass' => '',
    'fullWidth' => true,
])

@php
    // Default colors
    $defaultColors = ['#0d6dfc', '#32cf37', '#ffda6b', '#dc3545', '#6c757d', '#a259ec', '#f672a7', '#fd7e14', '#4299e1', '#17a2b8'];
    $chartColors = $colors ?? $defaultColors;
    
    // Default monthly categories
    $defaultMonthlyCategories = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    
    // Ensure data is array
    $chartData = is_array($data) ? array_values($data) : [];
    $chartLabels = is_array($labels) ? array_values($labels) : [];
    $chartCategories = is_array($categories) ? array_values($categories) : [];
    
    // Check if using default categories (monthly)
    $isDefaultCategories = ($chartCategories === $defaultMonthlyCategories);
    
    // Filter out null/empty categories and corresponding data for non-default categories
    if (!$isDefaultCategories && count($chartCategories) > 0) {
        $filteredCategories = [];
        $filteredCategoryData = [];
        foreach ($chartCategories as $index => $category) {
            $categoryStr = is_string($category) ? trim($category) : (is_null($category) ? '' : (string)$category);
            if ($categoryStr !== '' && $categoryStr !== 'null' && strtolower($categoryStr) !== 'nan') {
                $filteredCategories[] = $categoryStr;
                $filteredCategoryData[] = $chartData[$index] ?? 0;
            }
        }
        $chartCategories = $filteredCategories;
        $chartData = $filteredCategoryData;
    }
    
    // Filter out null/empty labels and corresponding data for donut/pie charts
    if (count($chartLabels) > 0) {
        $filteredLabels = [];
        $filteredLabelData = [];
        $originalData = is_array($data) ? array_values($data) : [];
        foreach ($chartLabels as $index => $label) {
            $labelStr = is_string($label) ? trim($label) : (is_null($label) ? '' : (string)$label);
            if ($labelStr !== '' && $labelStr !== 'null' && strtolower($labelStr) !== 'nan') {
                $filteredLabels[] = $labelStr;
                $filteredLabelData[] = $originalData[$index] ?? 0;
            }
        }
        $chartLabels = $filteredLabels;
        // Only override chartData for donut/pie
        if (in_array($type, ['donut', 'pie'])) {
            $chartData = $filteredLabelData;
        }
    }
    
    // Bar horizontal: beri ruang per baris agar label tidak bertumpuk
    if ($type === 'bar' && $horizontal) {
        $height = max($height, count($chartCategories) * 32 + 60);
    }

    // Generate unique ID
    $chartId = $id;
@endphp

@if ($sectionTitle)
    <div class="section-divider">
        <span class="section-divider-label">{{ $sectionTitle }}</span>
    </div>
@endif

<div class="chart-card {{ $cardClass }} @if(!$fullWidth) h-100 @endif">
    @if ($title)
        <div class="chart-card-title">
            <i class="ti {{ $icon }}"></i>
            <span>{{ $title }}</span>
        </div>
    @endif
    <div id="{{ $chartId }}" class="chart-container"></div>
</div>

@push('scripts')
<script>
(function() {
    const element = document.getElementById('{{ $chartId }}');
    if (!window.ApexCharts || !element) return;

    // Sanitize categories to ensure no null/undefined/NaN values
    let chartCategories = {!! json_encode($chartCategories) !!} || [];
    let chartDataArr = {!! json_encode($chartData) !!} || [];
    
    // Ensure arrays
    if (!Array.isArray(chartCategories)) chartCategories = [];
    if (!Array.isArray(chartDataArr)) chartDataArr = [];
    
    // Filter out invalid categories and sync data
    const validPairs = [];
    chartCategories.forEach((cat, idx) => {
        const catStr = (cat === null || cat === undefined) ? '' : String(cat).trim();
        if (catStr !== '' && catStr.toLowerCase() !== 'null' && catStr.toLowerCase() !== 'nan') {
            validPairs.push({
                category: catStr,
                data: chartDataArr[idx] ?? 0
            });
        }
    });
    
    chartCategories = validPairs.map(p => p.category);
    chartDataArr = validPairs.map(p => p.data);
    
    // If no valid categories, don't render
    @php
        $chartType = $type;
        $isDonut = in_array($type, ['donut', 'pie']);
        $isBar = $type === 'bar';
        $isLine = in_array($type, ['line', 'area']);
    @endphp
    
    @if(!$isDonut)
    if (chartCategories.length === 0) {
        element.innerHTML = '<div class="text-center text-muted p-4">Tidak ada data</div>';
        return;
    }
    @endif

    const options = {
        chart: {
            type: '{{ $isDonut ? "donut" : $type }}',
            height: {{ $height }},
            fontFamily: 'inherit',
            toolbar: { show: false },
            animations: { enabled: true, speed: 800 }
        },
        
        @if($isDonut)
        series: {!! json_encode($chartData) !!},
        labels: {!! json_encode($chartLabels) !!},
        plotOptions: {
            pie: {
                donut: {
                    size: '{{ $donutSize }}',
                    labels: {
                        show: true,
                        total: {
                            show: {{ $showTotal ? 'true' : 'false' }},
                            label: '{{ $totalLabel }}',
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
                return val.toFixed(1) + '%';
            }
        },
        @else
        series: @if($series) {!! json_encode($series) !!} @else [{ name: '{{ $seriesName }}', data: chartDataArr }] @endif,
        stroke: { width: {{ $isLine ? 3 : 0 }}, curve: 'smooth' },
        xaxis: {
            categories: chartCategories,
            labels: { 
                style: { fontSize: '12px' },
                rotate: {{ $rotateLabels }},
                formatter: function(val) {
                    if (val === null || val === undefined || val === '' || val === 'null') return '-';
                    if (typeof val === 'number' && isNaN(val)) return '-';
                    return String(val);
                }
            }
        },
        yaxis: {
            labels: {
                formatter: function(val) { 
                    if (val === null || val === undefined) return '-';
                    if (typeof val === 'number' && isNaN(val)) return '-';
                    if (typeof val === 'number') return Math.floor(val);
                    return String(val);
                },
                @if($isBar && $horizontal)
                style: { fontSize: '11px' },
                maxWidth: 200
                @endif
            }
        },
        @if($isBar)
        plotOptions: {
            bar: {
                horizontal: {{ $horizontal ? 'true' : 'false' }},
                borderRadius: 8,
                distributed: {{ $distributed ? 'true' : 'false' }},
                @if($horizontal)
                barHeight: '70%'
                @else
                columnWidth: '60%'
                @endif
            }
        },
        @endif
        dataLabels: { 
            enabled: {{ $showDataLabels || $isBar ? 'true' : 'false' }},
            formatter: function(val, opts) {
                if (val === null || val === undefined || (typeof val === 'number' && isNaN(val))) return '';
                return val;
            },
            @if($isBar && $horizontal)
            style: { fontSize: '12px', fontWeight: 'bold', colors: ['#fff'] },
            offsetX: 30
            @endif
        },
        @if($isLine && $gradient)
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        @endif
        @endif
        
        colors: {!! json_encode(is_array($chartColors) ? $chartColors : [$chartColors]) !!},
        
        legend: {
            show: {{ $showLegend && !$isBar ? 'true' : 'false' }},
            position: 'bottom',
            offsetY: 12,
            markers: { width: 10, height: 10, radius: 100 },
            itemMargin: { horizontal: 8, vertical: 8 }
        },
        
        tooltip: {
            theme: 'dark',
            style: { fontSize: '12px', fontFamily: 'inherit' },
            y: {
                formatter: function(val) {
                    if (val === null || val === undefined || (typeof val === 'number' && isNaN(val))) return '-';
                    @if($tooltipSuffix)
                    return val + ' {{ $tooltipSuffix }}';
                    @else
                    return val;
                    @endif
                }
            },
            x: {
                formatter: function(val) {
                    if (val === null || val === undefined || val === 'null' || val === '') return '-';
                    if (typeof val === 'number' && isNaN(val)) return '-';
                    return val;
                }
            }
        }
    };

    new ApexCharts(element, options).render();
})();
</script>
@endpush