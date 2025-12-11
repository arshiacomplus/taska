@extends('layouts.admin')
@section('title', trans('general_settings'))
@section('header-title', trans('general_site_settings'))

@section('content')
    @if (isset($_SESSION['flash_message']))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $_SESSION['flash_message'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @php unset($_SESSION['flash_message']); @endphp
    @endif

    <div class="card shadow mb-4 glass-effect">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">@trans('main_settings')</h6>
        </div>
        <div class="card-body">
            <form action="/admin/settings/update" method="POST">
                <div class="mb-3">
                    <label for="app_name" class="form-label">@trans('app_name')</label>
                    <input type="text" class="form-control" id="app_name" name="app_name" value="{{ $settings['app_name'] ?? '' }}">
                </div>
                <div class="mb-3 form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="enable_jalali_date" name="enable_jalali_date" {{ ($settings['enable_jalali_date'] ?? 0) == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="enable_jalali_date">@trans('enable_jalali_date')</label>
                </div>
                <button type="submit" class="btn btn-success">
                    <i class='bx bx-check'></i> @trans('save_changes')
                </button>
            </form>
        </div>
    </div>
@endsection