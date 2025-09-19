@props([
    'placeholder' => 'Cari...',
    'query' => request('query'),
    'route' => request()->url()
])

<form action="{{ $route }}" method="GET" class="d-flex gap-2 align-items-center position-relative" id="searchForm" autocomplete="off" style="min-width:220px;">
    <input type="text" name="query" class="form-control pe-5" placeholder="{{ $placeholder }}" id="searchInput" value="{{ $query }}">
    @if($query)
        <button type="button" class="btn text-secondary position-absolute end-0 top-50 translate-middle-y px-2 py-0" style="z-index:2;" onclick="document.getElementById('searchInput').value=''; setTimeout(function(){ document.getElementById('searchForm').submit(); }, 0);" title="Reset">
            <i class="ti ti-x"></i>
        </button>
    @endif
</form>