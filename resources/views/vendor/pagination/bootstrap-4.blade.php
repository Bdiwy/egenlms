{{--
    ***********************************************************************************
    ------------------------ Publish vendor of pagination -----------------------------
    ------------------------ And add my own custmization  -----------------------------
    ***********************************************************************************
    --}}

@if ($paginator->hasPages())
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item prev">
                    <a class="page-link" href="javascript:;"><i data-feather="arrow-left" width="18" height="18"></i></a>
                </li>
            @else
                <li class="page-item prev">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i width="18" height="18" data-feather="arrow-left"></i></a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item"><a class="page-link">{{ $element }}</a></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item"><a class="page-link active bg-primary text-white" >{{ $page }}</a></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item next">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"><i width="18" height="18" data-feather="arrow-right"></i></a>
                </li>
            @else
                <li class="page-item next">
                    <a class="page-link" href="javasecript:;"><i data-feather="arrow-right" width="18" height="18"></i></a>
                </li>
            @endif
        </ul>
    </nav>
@endif
