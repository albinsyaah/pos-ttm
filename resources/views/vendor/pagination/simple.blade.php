@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('app.pagination.label') }}" class="pager">
        <p class="pager-info">
            {{ __('app.pagination.page_of_simple', ['current' => $paginator->currentPage()]) }}
        </p>

        <ul class="pager-list">
            @if ($paginator->onFirstPage())
                <li><span class="pager-btn pager-btn-text is-disabled" aria-disabled="true"><i class="fa-solid fa-chevron-left"></i> {{ __('app.pagination.previous') }}</span></li>
            @else
                <li><a class="pager-btn pager-btn-text" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="fa-solid fa-chevron-left"></i> {{ __('app.pagination.previous') }}</a></li>
            @endif

            @if ($paginator->hasMorePages())
                <li><a class="pager-btn pager-btn-text" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('app.pagination.next') }} <i class="fa-solid fa-chevron-right"></i></a></li>
            @else
                <li><span class="pager-btn pager-btn-text is-disabled" aria-disabled="true">{{ __('app.pagination.next') }} <i class="fa-solid fa-chevron-right"></i></span></li>
            @endif
        </ul>
    </nav>
@endif
