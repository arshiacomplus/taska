@extends('layouts.guest')
@section('title', 'Login')
@section('content')
    <div class="d-flex justify-content-center">
        <div class="glass-card">
            <div class="logo-area">
                <i class='bx bxs-component'></i>
                <h4 class="fw-bold text-white">Taska Panel</h4>
                <span class="text-white-50 small">Project Management System</span>
            </div>
            @if (isset($_SESSION['flash_error']))
                <div class="alert alert-danger py-2 mb-4 small" role="alert">
                    <i class='bx bx-error-circle align-middle me-1'></i>
                    {{ $_SESSION['flash_error'] }}
                </div>
                @php unset($_SESSION['flash_error']); @endphp
            @endif
            <form action="/login" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group" dir="ltr">
                        <span class="input-group-text">
                            <i class='bx bx-envelope'></i>
                        </span>
                        <input type="email" name="email" id="email" class="form-control" placeholder="example@mail.com" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group" dir="ltr">
                        <span class="input-group-text cursor-pointer" onclick="togglePassword()" style="cursor: pointer;">
                            <i class='bx bx-hide' id="eye-icon"></i>
                        </span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input bg-transparent border-secondary" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-white-50 small" for="remember">
                            Remember Me
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-login">
                    Login
                </button>
            </form>
        </div>
    </div>
@endsection