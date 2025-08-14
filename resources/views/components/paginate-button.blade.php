@props(['paginator', 'theme_color' => '#14438b'])

@php
    use Illuminate\Pagination\Paginator as BasePaginator;
    use Illuminate\Pagination\LengthAwarePaginator;
    $isPaginator = $paginator instanceof BasePaginator || $paginator instanceof LengthAwarePaginator;
@endphp

@if ($isPaginator)
    @if ($paginator->hasPages())
    <nav aria-label="Pagination">
        <ul class="pagination justify-content-center my-2 flex-wrap">
            {{-- Previous Page Link --}}
            <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $paginator->onFirstPage() ? '#' : $paginator->previousPageUrl() }}" tabindex="{{ $paginator->onFirstPage() ? '-1' : '0' }}" aria-disabled="{{ $paginator->onFirstPage() ? 'true' : 'false' }}" style="color:{{ $theme_color }}">Sebelumnya</a>
            </li>

            {{-- Pagination Elements --}}
            @foreach ($paginator->elements() as $element)
                @if (is_string($element))
                    <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}">
                            @if ($page == $paginator->currentPage())
                                <span class="page-link" style="background:{{ $theme_color }}; border-color:{{ $theme_color }}; color:#fff;">{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $url }}" style="color:{{ $theme_color }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $paginator->hasMorePages() ? $paginator->nextPageUrl() : '#' }}" tabindex="{{ $paginator->hasMorePages() ? '0' : '-1' }}" aria-disabled="{{ $paginator->hasMorePages() ? 'false' : 'true' }}" style="color:{{ $theme_color }}">Berikutnya</a>
            </li>
        </ul>
    </nav>
    @else
    <nav aria-label="Pagination">
        <ul class="pagination justify-content-center my-2 flex-wrap">
            <li class="page-item disabled"><span class="page-link">Sebelumnya</span></li>
            <li class="page-item active"><span class="page-link" style="background:{{ $theme_color }}; border-color:{{ $theme_color }}; color:#fff;">1</span></li>
            <li class="page-item disabled"><span class="page-link">Berikutnya</span></li>
        </ul>
    </nav>
    @endif
@endif