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
                    <a class="page-link" href="javascript:;"><i class="fa-solid fa-arrow-left" width="24" style="font-size:19px" height="24" style="font-size:19px"></i></a>
                </li>
            @else
                <li class="page-item prev">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i width="24" style="font-size:19px" height="24" style="font-size:19px" class="fa-solid fa-arrow-left"></i></a>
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
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"><i class="fa-solid fa-arrow-right" width="24" style="font-size:19px" height="24" style="font-size:19px"></i></a>
                </li>
            @else
                <li class="page-item next">
                    <a class="page-link" href="javasecript:;"><i class="fa-solid fa-arrow-right" width="24" style="font-size:19px" height="24" style="font-size:19px"></i></a>
                </li>
            @endif
        </ul>
    </nav>
@endif
