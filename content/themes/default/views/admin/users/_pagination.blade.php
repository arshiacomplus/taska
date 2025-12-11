@if ($pagination->totalPages > 1)
    <nav>
        <ul class="pagination mb-0">
            <li class="page-item {{ $pagination->currentPage <= 1 ? 'disabled' : '' }}">
                <a class="page-link" href="?page={{ $pagination->currentPage - 1 }}">@trans('previous')</a>
            </li>
            @for ($i = 1; $i <= $pagination->totalPages; $i++)
                <li class="page-item {{ $i == $pagination->currentPage ? 'active' : '' }}">
                    <a class="page-link" href="?page={{ $i }}">{{ $i }}</a>
                </li>
            @endfor
            <li class="page-item {{ $pagination->currentPage >= $pagination->totalPages ? 'disabled' : '' }}">
                <a class="page-link" href="?page={{ $pagination->currentPage + 1 }}">@trans('next')</a>
            </li>
        </ul>
    </nav>
@endif