@extends('layouts.admin')
@section('title', trans('manage_projects'))
@section('header-title', trans('projects_list'))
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
                <h6 class="m-0 fw-bold">@trans('all_projects')</h6>
                <form action="/admin/projects" method="GET" class="d-flex gap-2">
                    <input type="text" name="search_query" class="form-control form-control-sm" placeholder="@trans('search_project_placeholder')" value="{{ $search['query'] ?? '' }}">
                    <button class="btn btn-sm btn-light" type="submit"><i class='bx bx-search'></i></button>
                </form>
                <a href="/admin/projects/create" class="btn btn-primary btn-sm">
                    <i class='bx bx-plus'></i> @trans('new_project')
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover responsive-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>@trans('project_name')</th>
                            <th>@trans('description')</th>
                            <th>@trans('created_at')</th>
                            <th>@trans('actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($boards as $board)
                            <tr>
                                <td data-label="#">{{ $board->id }}</td>

                                <td data-label="@trans('project_name')">
                                    {{ $board->name }}
                                </td>

                                <td data-label="@trans('description')">
                                    {{ str_limit($board->description, 50) }}
                                </td>

                                <td data-label="@trans('created_at')">
                                    {{ show_date($board->created_at) }}
                                </td>

                                <td data-label="@trans('actions')" class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="/boards/{{ $board->id }}" class="btn btn-success btn-sm" title="@trans('view')">
                                            <i class='bx bx-show'></i>
                                        </a>
                                        <a href="/admin/projects/edit/{{ $board->id }}" class="btn btn-info btn-sm" title="@trans('edit')">
                                            <i class='bx bx-edit'></i>
                                        </a>
                                        <form action="/admin/projects/delete/{{ $board->id }}" method="POST" class="d-inline delete-form">
                                            <button type="submit" class="btn btn-danger btn-sm" title="@trans('delete')">
                                                <i class='bx bx-trash'></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <form action="/admin/projects" method="GET">
                    <input type="hidden" name="search_query" value="{{ $search['query'] ?? '' }}">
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
                <form action="/admin/projects" method="GET" class="d-flex gap-1">
                    <input type="hidden" name="perPage" value="{{ $pagination->perPage }}">
                    <input type="hidden" name="search_query" value="{{ $search['query'] ?? '' }}">
                    <div class="input-group input-group-sm" style="width: 120px;">
                        <input type="number" name="page" class="form-control" min="1" max="{{ $pagination->totalPages }}" value="{{ $pagination->currentPage }}">
                        <button class="btn btn-outline-secondary" type="submit">@trans('go')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection