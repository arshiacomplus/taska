@extends('layouts.admin')
@section('title', trans('create_new_project'))
@section('header-title', trans('create_new_project_form'))

@section('content')
    <div class="card shadow mb-4 glass-effect">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">@trans('enter_project_info')</h6>
        </div>
        <div class="card-body">
            <form action="/admin/projects/store" method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">@trans('project_name')</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">@trans('description_optional')</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class='bx bx-check'></i> @trans('save_project')
                </button>
                <a href="/admin/projects" class="btn btn-secondary">
                    <i class='bx bx-x'></i> @trans('cancel')
                </a>
            </form>
        </div>
    </div>
@endsection