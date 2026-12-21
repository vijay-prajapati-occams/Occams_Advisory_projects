@if ($paginator->hasPages())
    <nav aria-label="Pagination">
        <ul class="pagination">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="is-disabled" aria-disabled="true">{{ icon('arrow-left') }}<span class="sr-only">Previous page</span></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ icon('arrow-left') }}<span class="sr-only">Previous page</span></a>
                @endif
            </li>
            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $number => $url)
                <li>
                    @if ($number === $paginator->currentPage())
                        <span aria-current="page">{{ $number }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Page {{ $number }}">{{ $number }}</a>
                    @endif
                </li>
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ icon('arrow-right') }}<span class="sr-only">Next page</span></a>
                @else
                    <span class="is-disabled" aria-disabled="true">{{ icon('arrow-right') }}<span class="sr-only">Next page</span></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
