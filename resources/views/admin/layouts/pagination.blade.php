@if($paginated->lastPage() > 1)
    <ul class="pagination pagination-md m-0">
        @php
            $currentPage = $paginated->currentPage();
        @endphp
        <li class="page-item @if($paginated->onFirstPage()) disabled @endif">
            <a class="page-link" href="{{ $paginated->previousPageUrl() ?: '#' }}" aria-label="قبلی">«</a>
        </li>
        @foreach ($paginated->links()->elements[0] as $page => $url)
            <li class="page-item @if($currentPage == $page) active @endif">
                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            </li>
        @endforeach
        <li class="page-item @if(!$paginated->hasMorePages()) disabled @endif">
            <a class="page-link" href="{{ $paginated->nextPageUrl() ?: '#' }}" aria-label="بعدی">»</a>
        </li>
    </ul>
@endif
