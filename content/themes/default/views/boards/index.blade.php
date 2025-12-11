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
                                <td>{{ $board->id }}</td>
                                <td>{{ $board->name }}</td>
                                <td>{{ $board->description }}</td>
                                <td>{{ show_date($board->created_at) }}</td>
                                <td data-label="@trans('actions')" class="text-center">
                                    <div class="d-flex justify-content-center  gap-1">
                                        <a href="/boards/{{ $board->id }}" class="btn btn-success btn-sm" title="@trans('view')"><i class='bx bx-show'></i></a>
                                        <a href="/admin/projects/edit/{{ $board->id }}" class="btn btn-info btn-sm" title="@trans('edit')"><i class='bx bx-edit'></i></a>
                                        <form action="/admin/projects/delete/{{ $board->id }}" method="POST" class="d-inline">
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
        </div>
    </div>
@endsection

@push('scripts')
    <script src="/assets/js/pages/projects.js"></script>
@endpush