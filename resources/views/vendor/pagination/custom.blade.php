@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('app.pagination.label') }}" class="pager">

        {{-- Summary --}}
        <p class="pager-info">
            {{ __('app.pagination.showing') }}
            <strong>{{ number_format($paginator->firstItem()) }}</strong>
            &ndash;
            <strong>{{ number_format($paginator->lastItem()) }}</strong>
            {{ __('app.common.of') }}
            <strong>{{ number_format($paginator->total()) }}</strong>
            {{ __('app.pagination.results') }}
        </p>

        <ul class="pager-list">

            {{-- First + Previous --}}
            @if ($paginator->onFirstPage())
                <li class="pager-hide-sm"><span class="pager-btn is-disabled" aria-disabled="true" aria-label="{{ __('app.pagination.first') }}"><i class="fa-solid fa-angles-left"></i></span></li>
                <li><span class="pager-btn is-disabled" aria-disabled="true" aria-label="{{ __('app.pagination.previous') }}"><i class="fa-solid fa-chevron-left"></i></span></li>
            @else
                <li class="pager-hide-sm"><a class="pager-btn" href="{{ $paginator->url(1) }}" aria-label="{{ __('app.pagination.first') }}"><i class="fa-solid fa-angles-left"></i></a></li>
                <li><a class="pager-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('app.pagination.previous') }}"><i class="fa-solid fa-chevron-left"></i></a></li>
            @endif

            {{-- Mobile: compact "Page x of y" instead of the number list --}}
            <li class="pager-compact" aria-hidden="true">
                {{ __('app.pagination.page_of', ['current' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}
            </li>

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="pager-hide-sm"><span class="pager-btn pager-dots" aria-hidden="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="pager-hide-sm"><span class="pager-btn is-active" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li class="pager-hide-sm"><a class="pager-btn" href="{{ $url }}" aria-label="{{ __('app.pagination.go_to_page', ['page' => $page]) }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next + Last --}}
            @if ($paginator->hasMorePages())
                <li><a class="pager-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('app.pagination.next') }}"><i class="fa-solid fa-chevron-right"></i></a></li>
                <li class="pager-hide-sm"><a class="pager-btn" href="{{ $paginator->url($paginator->lastPage()) }}" aria-label="{{ __('app.pagination.last') }}"><i class="fa-solid fa-angles-right"></i></a></li>
            @else
                <li><span class="pager-btn is-disabled" aria-disabled="true" aria-label="{{ __('app.pagination.next') }}"><i class="fa-solid fa-chevron-right"></i></span></li>
                <li class="pager-hide-sm"><span class="pager-btn is-disabled" aria-disabled="true" aria-label="{{ __('app.pagination.last') }}"><i class="fa-solid fa-angles-right"></i></span></li>
            @endif
        </ul>
    </nav>
@endif
