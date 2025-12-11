@extends('layouts.admin')
@section('title', trans('edit_user_title', ['username' => $user->username]))
@section('header-title', trans('edit_user_form'))

@section('content')
    <div class="card shadow mb-4 glass-effect">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">@trans('edit_user_info', ['username' => $user->username])</h6>
        </div>
        <div class="card-body">
            <form action="/admin/users/update/{{ $user->id }}" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">@trans('username')</label>
                        <input type="text" class="form-control" id="username" name="username" value="{{ $user->username }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">@trans('email')</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">@trans('new_password')</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="form-text text-muted">@trans('password_leave_blank')</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="role" class="form-label">@trans('role')</label>
                        <select class="form-select" id="role" name="role">
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>@trans('user')</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>@trans('admin')</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class='bx bx-check'></i> @trans('update_user')
                </button>
                <a href="/admin/users" class="btn btn-secondary">
                    <i class='bx bx-x'></i> @trans('cancel')
                </a>
            </form>
        </div>
    </div>
@endsection