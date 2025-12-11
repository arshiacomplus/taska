@extends('layouts.admin')
@section('title', trans('create_new_user'))
@section('header-title', trans('create_new_user_form'))
@section('content')
    <div class="card shadow mb-4 glass-effect">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">@trans('enter_user_info')</h6>
        </div>
        <div class="card-body">
            <form action="/admin/users/store" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">@trans('username')</label>
                        <input type="text" class="form-control {{ has_error('username') ? 'is-invalid' : '' }}" id="username" name="username" value="{{ $_SESSION['old_input']['username'] ?? '' }}" required>
                        @if (has_error('username'))
                            <div class="invalid-feedback">{{ get_error('username') }}</div>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">@trans('email')</label>
                        <input type="email" class="form-control {{ has_error('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ $_SESSION['old_input']['email'] ?? '' }}" required>
                        @if (has_error('email'))
                            <div class="invalid-feedback">{{ get_error('email') }}</div>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">@trans('password')</label>
                        <input type="password" class="form-control {{ has_error('password') ? 'is-invalid' : '' }}" id="password" name="password" required>
                        @if (has_error('password'))
                            <div class="invalid-feedback">{{ get_error('password') }}</div>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="role" class="form-label">@trans('role')</label>
                        <select class="form-select" id="role" name="role">
                            <option value="user" {{ ($_SESSION['old_input']['role'] ?? '') == 'user' ? 'selected' : '' }}>@trans('user')</option>
                            <option value="admin" {{ ($_SESSION['old_input']['role'] ?? '') == 'admin' ? 'selected' : '' }}>@trans('admin')</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-success"><i class='bx bx-check'></i> @trans('save')</button>
                <a href="/admin/users" class="btn btn-secondary"><i class='bx bx-x'></i> @trans('cancel')</a>
            </form>
            @php
                unset($_SESSION['flash_errors']);
                unset($_SESSION['old_input']);
            @endphp
        </div>
    </div>
@endsection