@props([
    'data' => [], 
])

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 mb-3 @if(!$data->hasPages()) d-none @endif">
    <div class="d-none d-md-block">
        <span>Menampilkan {{ $data->firstItem() }} hingga {{ $data->lastItem() }} dari {{ $data->total() }} entri</span>
    </div>
    <div class="custom-pagination d-flex gap-2">
        @if ($data->onFirstPage())
            <div class="custom-item disabled">
                <span class="custom-link">Sebelumnya</span>
            </div>
        @else
            <div class="custom-item">
                <a class="custom-link" href="{{ $data->appends(request()->query())->previousPageUrl() }}">Sebelumnya</a>
            </div>
        @endif
        @php
            $currentPage = $data->currentPage();
            $lastPage = $data->lastPage();
            $start = max(1, $currentPage - 2);
            $end = min($lastPage, $currentPage + 2);
        @endphp

        {{-- First page --}}
        @if ($start > 1)
            <div class="custom-item">
            <a class="custom-link" href="{{ $data->appends(request()->query())->url(1) }}">1</a>
            </div>
            @if ($start > 2)
            <div class="custom-item disabled">
                <span class="custom-link">...</span>
            </div>
            @endif
        @endif

        {{-- Page range --}}
        @for ($page = $start; $page <= $end; $page++)
            @if ($page == $currentPage)
            <div class="custom-item active">
                <span class="custom-link">{{ $page }}</span>
            </div>
            @else
            <div class="custom-item">
                <a class="custom-link" href="{{ $data->appends(request()->query())->url($page) }}">{{ $page }}</a>
            </div>
            @endif
        @endfor

        {{-- Last page --}}
        @if ($end < $lastPage)
            @if ($end < $lastPage - 1)
            <div class="custom-item disabled">
                <span class="custom-link">...</span>
            </div>
            @endif
            <div class="custom-item">
            <a class="custom-link" href="{{ $data->appends(request()->query())->url($lastPage) }}">{{ $lastPage }}</a>
            </div>
        @endif
        @if ($data->hasMorePages())
            <div class="custom-item">
                <a class="custom-link" href="{{ $data->appends(request()->query())->nextPageUrl() }}">Berikutnya</a>
            </div>
        @else
            <div class="custom-item disabled">
                <span class="custom-link">Berikutnya</span>
            </div>
        @endif
    </div>
</div>
<style>
    .custom-pagination .custom-link {
        border: 1px solid #ddd;
        background: #f8f9fa;
        color: #333;
        padding: 5px 10px;
        margin: 0px;
        border-radius: 8px;
        transition: background 0.2s, color 0.2s;
        text-decoration: none;
        font-weight: 500;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .custom-pagination .custom-item.active .custom-link,
    .custom-pagination .custom-link:hover {
        background: {{ $setting->theme_color }};
        color: #fff;
    }
    .custom-pagination .custom-item.disabled .custom-link {
        background: #e9ecef;
        color: #adb5bd;
        cursor: not-allowed;
    }
</style>
