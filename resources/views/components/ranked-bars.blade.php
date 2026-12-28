@props([
    'title',
    'icon' => 'ti-list',
    'items' => [], // sudah terurut dari yang terbesar
    'labelKey',
    'valueKey' => 'jumlah',
    'suffix' => '',
    'limit' => 15,
])

@php
    $terbesar = max(array_column($items, $valueKey) ?: [1]);
    $total = array_sum(array_column($items, $valueKey));
    $sisa = max(count($items) - $limit, 0);
@endphp

<div class="chart-card">
    <div class="chart-card-title">
        <i class="ti {{ $icon }}"></i>
        <span>{{ $title }}</span>
    </div>

    @if ($items)
        <div class="ranked-bars">
            {{-- Bagian kedua hanya ada jika datanya melebihi batas --}}
            @foreach (array_filter([array_slice($items, 0, $limit), array_slice($items, $limit)]) as $bagian)
                @if (! $loop->first)
                    <details>
                        <summary>
                            <span class="saat-tutup">Tampilkan {{ $sisa }} lainnya</span>
                            <span class="saat-buka">Sembunyikan {{ $sisa }} lainnya</span>
                        </summary>
                @endif
                <ol start="{{ $loop->first ? 1 : $limit + 1 }}">
                    @foreach ($bagian as $item)
                        <li title="{{ $item[$labelKey] }}: {{ number_format($item[$valueKey], 0, ',', '.') }} {{ $suffix }} ({{ number_format($item[$valueKey] / max($total, 1) * 100, 1, ',', '.') }}%)">
                            <span class="nama">{{ $item[$labelKey] }}</span>
                            <span class="bar" aria-hidden="true"><span style="width: {{ round($item[$valueKey] / $terbesar * 100, 2) }}%"></span></span>
                            <span class="nilai">{{ number_format($item[$valueKey], 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ol>
                @if (! $loop->first)
                    </details>
                @endif
            @endforeach
        </div>
    @else
        <div class="text-center text-muted p-4">Tidak ada data</div>
    @endif
</div>
