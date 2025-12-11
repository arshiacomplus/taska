@extends('layouts.admin')
@section('title', trans('manage_users'))
@section('header-title', trans('users_list'))
@section('content')
    @if (isset($_SESSION['flash_message']))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $_SESSION['flash_message'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @php unset($_SESSION['flash_message']); @endphp
    @endif
    <div class="card shadow mb-4 glass-effect">
        <div class="card-header glass-effect">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="m-0 fw-bold">@trans('users_list')</h6>
                <form id="live-search-form" class="d-flex gap-2">
                    <select name="search_column" class="form-select form-select-sm" style="min-width: 100px;">
                        <option value="username">@trans('username')</option>
                        <option value="email">@trans('email')</option>
                        <option value="id">ID</option>
                    </select>
                    <input type="text" name="search_query" class="form-control form-control-sm" placeholder="@trans('search_user_placeholder')">
                </form>
                <a href="/admin/users/create" class="btn btn-primary btn-sm">
                    <i class='bx bx-plus'></i> @trans('new_user')
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-dark-custom">
                    <thead class="table">
                        <tr>
                            <th>#</th>
                            <th>@trans('username')</th>
                            <th>@trans('email')</th>
                            <th>@trans('role')</th>
                            <th>@trans('created_at')</th>
                            <th class="text-center">@trans('actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @include('admin.users._table', ['pagination' => $pagination])
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <form action="/admin/users" method="GET">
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
                <form action="/admin/users" method="GET" class="d-flex gap-1">
                    <input type="hidden" name="perPage" value="{{ $pagination->perPage }}">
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
    <script src="/assets/js/pages/users.js"></script>
@endpush