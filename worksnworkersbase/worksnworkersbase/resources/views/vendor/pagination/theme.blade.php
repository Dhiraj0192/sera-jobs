@if ($paginator->hasPages())
    <div class="pagination mt-0">
        <ul>
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="prev disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <a href="javascript:void(0);" aria-hidden="true"><i class="la la-long-arrow-left"></i> Prev</a>
                </li>
            @else
                <li class="prev">
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')"><i class="la la-long-arrow-left"></i> Prev</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li><span class="delimeter">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page"><a href="javascript:void(0);">{{ $page }}</a></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="next">
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">Next <i class="la la-long-arrow-right"></i></a>
                </li>
            @else
                <li class="next disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <a href="javascript:void(0);" aria-hidden="true">Next <i class="la la-long-arrow-right"></i></a>
                </li>
            @endif
    </div>
@endif
