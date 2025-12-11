@extends('layouts.admin')
@section('title', trans('dashboard') . ' | ' . trans('admin_panel_title'))
@section('header-title', trans('main_dashboard'))
@section('content')
    @if ($user)
        <div class="alert alert-primary mb-4 shadow-sm border-0">
            {!! trans('welcome_message', ['username' => "<strong>{$user->username}</strong>"]) !!}
        </div>
    @endif
    <div class="row">
        @if($isAdmin)
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start-primary shadow h-100 py-2 glass-effect">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">@trans('total_users')</div>
                            <div class="h5 mb-0 fw-bold text-secondary">{{ $stats['total_users'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class='bx bxs-group bx-lg text-gray-300'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <div class="{{ $isAdmin ? 'col-xl-3' : 'col-xl-4' }} col-md-6 mb-4">
            <div class="card border-start-success shadow h-100 py-2 glass-effect">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">@trans('total_projects')</div>
                            <div class="h5 mb-0 fw-bold text-secondary">{{ $stats['total_boards'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class='bx bxs-folder bx-lg text-gray-300'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="{{ $isAdmin ? 'col-xl-3' : 'col-xl-4' }} col-md-6 mb-4">
            <div class="card border-start-info shadow h-100 py-2 glass-effect">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">@trans('active_cards')</div>
                            <div class="h5 mb-0 fw-bold text-secondary">{{ $stats['total_cards'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class='bx bxs-zap bx-lg text-gray-300'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="{{ $isAdmin ? 'col-xl-3' : 'col-xl-4' }} col-md-6 mb-4">
            <div class="card border-start-warning shadow h-100 py-2 glass-effect">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                @trans('todays_date')
                            </div>
                            <div class="h5 mb-0 fw-bold text-secondary" style="direction: ltr">
                                {{  show_date(date('Y-m-d')) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class='bx bxs-calendar bx-lg text-gray-300'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4 glass-effect">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">@trans('weekly_activity_new_tasks')</h6>
                </div>
                <div class="card-body">
                    <div id="weeklyActivityChart" data-series='{!! $chartData !!}' data-labels='{!! $chartLabels !!}'></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4 glass-effect">
                    <div class="card-header py-3 border-0 d-flex align-items-center">
                        <i class='bx bx-help-circle fs-4 me-2 text-primary'></i>
                        <h6 class="m-0 fw-bold text-primary">@trans('panel_guide')</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="accordion accordion-flush" id="faqAccordion">
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed bg-transparent shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                        <i class='bx bx-folder-plus me-2 text-success'></i> @trans('guide_q1')
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted small">
                                        @trans('guide_a1')
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed bg-transparent shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                        <i class='bx bx-list-ul me-2 text-info'></i> @trans('guide_q2')
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted small">
                                        @trans('guide_a2')
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed bg-transparent shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                        <i class='bx bx-palette me-2 text-warning'></i> @trans('guide_q3')
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted small">
                                        @trans('guide_a3')
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed bg-transparent shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                        <i class='bx bx-history me-2 text-danger'></i> @trans('guide_q4')
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted small">
                                        @trans('guide_a4')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow glass-effect border-top-primary">
                    <div class="card-header py-3 border-0">
                        <h6 class="m-0 fw-bold text-secondary">@trans('quick_actions')</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="/admin/projects/create" class="btn btn-outline-primary text-start">
                                <i class='bx bx-plus-circle align-middle me-2'></i> @trans('create_new_project')
                            </a>
                            @if($isAdmin)
                            <a href="/admin/users/create" class="btn btn-outline-success text-start">
                                <i class='bx bx-user-plus align-middle me-2'></i> @trans('create_new_user')
                            </a>
                            @endif
                            <a href="/admin/projects" class="btn btn-outline-secondary text-start">
                                <i class='bx bx-list-check align-middle me-2'></i> @trans('projects_list')
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="/assets/js/pages/dashboard.js"></script>
@endpush