@extends('layouts.admin')
@section('title', trans('edit_project_title', ['name' => $board->name]))
@section('header-title', trans('edit_project_form'))

@section('content')
    <div class="card shadow mb-4 glass-effect">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">@trans('edit_project_info', ['name' => $board->name])</h6>
        </div>
        <div class="card-body">
            <form action="/admin/projects/update/{{ $board->id }}" method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">@trans('project_name')</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $board->name }}" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">@trans('description_optional')</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ $board->description }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class='bx bx-check'></i> @trans('update_project')
                </button>
                <a href="/admin/projects" class="btn btn-secondary">
                    <i class='bx bx-x'></i> @trans('cancel')
                </a>
            </form>
        </div>
    </div>
@endsection