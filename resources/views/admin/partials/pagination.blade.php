@if ($paginator->hasPages())
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 px-4 py-3 no-print">
        <p class="text-muted mb-0 text-start">
            Mostrando {{ $paginator->lastItem() }} de {{ $paginator->total() }}
        </p>

        <nav aria-label="Paginação">
            <ul class="pagination mb-0">
                <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                    @if ($paginator->onFirstPage())
                        <span class="page-link" aria-disabled="true">Anterior</span>
                    @else
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}">Anterior</a>
                    @endif
                </li>
                <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                    @if ($paginator->hasMorePages())
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}">Seguinte</a>
                    @else
                        <span class="page-link" aria-disabled="true">Seguinte</span>
                    @endif
                </li>
            </ul>
        </nav>
    </div>
@endif
