@extends('layouts.admin')
@section('title', trans('activity_logs'))
@section('header-title', trans('system_activity_reports'))
@section('content')
    @if (isset($_SESSION['flash_message']))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $_SESSION['flash_message'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @php unset($_SESSION['flash_message']); @endphp
    @endif
    @if (isset($_SESSION['flash_error']))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $_SESSION['flash_error'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @php unset($_SESSION['flash_error']); @endphp
    @endif
    <div class="card shadow mb-4 glass-effect">
        <div class="card-header glass-effect">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <h6 class="m-0 fw-bold">@trans('event_history')</h6>


                    <form action="/admin/logs/clear-all" method="POST" id="clearAllLogsForm">
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmClearAll()">
                            <i class='bx bx-trash'></i> @trans('clear_all_logs')
                        </button>
                    </form>
                </div>

                    <form action="/admin/logs" method="GET" class="d-flex gap-2">
                        <select name="search_column" class="form-select form-select-sm" style="min-width: 100px;">
                            <option value="description" {{ ($search['column'] ?? '') == 'description' ? 'selected' : '' }}>@trans('description')</option>
                            <option value="username" {{ ($search['column'] ?? '') == 'username' ? 'selected' : '' }}>@trans('user')</option>
                            <option value="action" {{ ($search['column'] ?? '') == 'action' ? 'selected' : '' }}>@trans('operation')</option>
                        </select>
                        <input type="text" name="search_query" class="form-control form-control-sm" placeholder="@trans('search')..." value="{{ $search['query'] ?? '' }}">
                        <button class="btn btn-sm btn-light" type="submit"><i class='bx bx-search'></i></button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-dark-custom">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>@trans('user')</th>
                            <th>@trans('operation')</th>
                            <th>@trans('description')</th>
                            <th>@trans('time')</th>
                            <th>@trans('actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pagination->data as $log)
                            <tr>
                                <td data-label="#">{{ $log->id }}</td>
                                <td data-label="@trans('user')">{{ $log->username ?? trans('system') }}</td>
                                <td data-label="@trans('operation')">
                                    @php
                                        $action = $log->action;
                                        $badgeClass = 'bg-info text-dark';
                                        if (str_contains($action, 'created')) $badgeClass = 'bg-success';
                                        elseif (str_contains($action, 'updated')) $badgeClass = 'bg-primary';
                                        elseif (str_contains($action, 'deleted')) $badgeClass = 'bg-danger';
                                        elseif (str_contains($action, 'login')) $badgeClass = 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">@trans($log->action)</span>
                                </td>
                                <td data-label="@trans('description')">{!! translate_log_description($log->description) !!}</td>
                                <td data-label="@trans('time')">{{  show_date($log->created_at) }}</td>
                                <td data-label="@trans('actions')">
                                    <form action="/admin/logs/delete/{{ $log->id }}" method="POST" class="d-inline delete-form">
                                        <button type="submit" class="btn btn-danger btn-sm" title="@trans('delete')">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">@trans('no_activities_found')</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <form action="/admin/logs" method="GET">
                     <input type="hidden" name="search_query" value="{{ $search['query'] ?? '' }}">
                     <input type="hidden" name="search_column" value="{{ $search['column'] ?? 'description' }}">
                    <select name="perPage" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 150px;">
                        @foreach ($perPageOptions as $option)
                            <option value="{{ $option }}" {{ $pagination->perPage == $option ? 'selected' : '' }}>
                                @trans('items_per_page', ['count' => $option])
                            </option>
                        @endforeach
                    </select>
                </form>
                <div>
                     @if($pagination->totalRecords > 0)
                        <span>
                            @trans('page_x_of_y', ['current' => $pagination->currentPage, 'total' => $pagination->totalPages])
                        </span>
                    @endif
                </div>
                <form action="/admin/logs" method="GET" class="d-flex gap-1">
                    <input type="hidden" name="perPage" value="{{ $pagination->perPage }}">
                    <input type="hidden" name="search_query" value="{{ $search['query'] ?? '' }}">
                    <input type="hidden" name="search_column" value="{{ $search['column'] ?? 'description' }}">
                    <div class="input-group input-group-sm" style="width: 120px;">
                        <input type="number" name="page" class="form-control" min="1" max="{{ $pagination->totalPages }}" value="{{ $pagination->currentPage }}">
                        <button class="btn btn-outline-secondary" type="submit">@trans('go')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script>
    window.logTrans = {
        title: "@trans('confirm_clear_all_title')",
        text: "@trans('confirm_clear_all_text')",
        confirm: "@trans('yes_delete_it')",
        cancel: "@trans('cancel')"
    };
</script>
<script src="/assets/js/pages/logs.js"></script>
@endpush