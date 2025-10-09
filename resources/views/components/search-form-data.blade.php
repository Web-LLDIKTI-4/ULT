@props([
    'placeholder' => 'Pencarian...',
    'query' => request('query'),
    'route' => request()->url()
])

<style>
@media (min-width: 768px) {
    .w-md-auto { width: auto !important; }
}
</style>

<form action="{{ $route }}" method="GET" class="d-flex align-items-center ms-auto w-100 w-md-auto" id="searchForm" autocomplete="off">
    <div class="position-relative w-100">
        <input type="text" name="query" class="form-control pe-5" placeholder="{{ $placeholder }}" id="searchInput" value="{{ $query }}">
        @if($query)
            <button type="button"
                class="position-absolute top-50 end-0 translate-middle-y btn p-0 me-2 text-secondary bg-transparent border-0"
                style="line-height:1;"
                onclick="document.getElementById('searchInput').value=''; setTimeout(()=>document.getElementById('searchForm').submit(),0);"
                title="Reset">
                <i class="ti ti-x"></i>
            </button>
        @endif
    </div>
</form>
