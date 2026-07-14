@if ($paginator->hasPages())
<div class="dataTables_wrapper">
<div class="dataTables_paginate paging_simple_numbers">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
        <a class="paginate_button previous disabled" aria-disabled="true">Previous</a>
    @else
        <a class="paginate_button previous" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
    @endif

    <span>
        @php
            $currentPage = $paginator->currentPage();
            $lastPage = $paginator->lastPage();
            
            // Tentukan start dan end untuk maksimal 4 angka
            $start = $currentPage - 1;
            $end = $currentPage + 2;
            
            if ($start < 1) {
                $start = 1;
                $end = min(4, $lastPage);
            }
            
            if ($end > $lastPage) {
                $end = $lastPage;
                $start = max(1, $lastPage - 3);
            }
        @endphp

        @for ($page = $start; $page <= $end; $page++)
            @if ($page == $currentPage)
                <a class="paginate_button current" aria-current="page">{{ $page }}</a>
            @else
                <a class="paginate_button" href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endfor
    </span>

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
        <a class="paginate_button next" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
    @else
        <a class="paginate_button next disabled" aria-disabled="true">Next</a>
    @endif
</div>
</div>
@endif
