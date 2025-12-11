@extends('layouts.admin')
@section('title', trans('project_title', ['name' => $board->name]))
@section('header-title', trans('project_title', ['name' => $board->name]))
@section('content')
<link rel="stylesheet" href="/assets/css/board.css">
<style>
    .main-content {
        padding: 0 !important; 
        overflow: hidden; 
    }
    .board-container {
        height: calc(100vh - 80px) !important;
        padding: 20px !important;
    }
</style>
<div class="sidebar-toggle-btn" id="toggleSidebar" title="@trans('toggle_sidebar')">
    <i class='bx bx-chevron-left fs-4'></i>
</div>
<div class="history-toggle-btn" id="showHistory" title="@trans('view_history')">
    <i class='bx bx-history fs-4'></i>
</div>
<div class="board-bg"></div>
<div class="board-container" id="board-lists" data-board-id="{{ $board->id }}">
    @forelse ($lists as $list)
        <div class="list-wrapper" data-id="{{ $list->id }}">
            <div class="list-content glass-effect">
                <div class="list-header">
                    <h3>{{ $list->name }}</h3>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-link text-dark" data-bs-toggle="dropdown">
                            <i class='bx bx-dots-horizontal-rounded fs-5'></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item js-edit-list" href="#">
                                    <i class='bx bx-pencil me-2'></i> @trans('edit')
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger js-delete-list" href="#">
                                    <i class='bx bx-trash me-2'></i> @trans('delete')
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="list-cards" id="list-{{ $list->id }}" data-list-id="{{ $list->id }}">
                    @foreach ($list->cards as $card)
                    <div class="list-card"
                        data-id="{{ $card->id }}"
                        data-title="{{ $card->title }}"
                        data-description="{{ $card->description ?? '' }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="card-title">{{ $card->title }}</span>
                            <div class="card-actions">
                                <i class='bx bx-pencil card-action-btn js-edit-card' title="@trans('edit')"></i>
                                <i class='bx bx-trash card-action-btn text-danger js-delete-card' title="@trans('delete')"></i>
                            </div>
                        </div>
                        @if(!empty($card->description))
                        <div class="card-meta-desc">
                            <i class='bx bx-align-left'></i>
                            <span>{{ $card->description }}</span>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                <div class="list-footer">
                    <a href="#" class="add-card-btn">
                        <i class='bx bx-plus'></i> @trans('add_card')
                    </a>
                </div>
            </div>
        </div>
    @empty
       <div class="m-4 text-white" id="no-list-msg">@trans('no_lists_created')</div>
    @endforelse
    <div class="add-list-wrapper">
        <div class="add-list-btn">
            <i class='bx bx-plus me-2'></i> @trans('add_list')
        </div>
    </div>
</div>
<script>
    window.trans = {
        cancel: "@trans('cancel')",
        save: "@trans('save')",
        add: "@trans('add')",
        delete: "@trans('delete')",
        edit: "@trans('edit')",
        yes_delete: "@trans('yes_delete_it')",
        are_you_sure: "@trans('are_you_sure')",
        card_title: "@trans('card_title')",
        card_title_ph: "@trans('card_title_placeholder')",
        card_desc_ph: "@trans('card_desc_placeholder')",
        list_title: "@trans('list_title')",
        list_title_ph: "@trans('list_name_placeholder')",
        list_name_req: "@trans('list_name_required')",
        edit_list_title: "@trans('edit_list_title')",
        edit_card: "@trans('edit_card')",
        del_list_title: "@trans('delete_list_confirm_title')",
        del_list_text: "@trans('delete_list_confirm_text')",
        title_required: "@trans('title_required')",
        loading_history: "@trans('loading_history')",
        no_activity_logs: "@trans('no_activity_logs')",
        activity_history: "@trans('activity_history')",
        clear_history: "@trans('clear_history')",
        history_warning: "@trans('all_history_deleted_warning')",
        connection_failed: "@trans('connection_failed')",
        description: "@trans('description')",
        error: "@trans('error')",
        success: "@trans('success')"
    };
</script>
@push('scripts')
<script src="/assets/js/Sortable.min.js"></script>
<script src="/assets/js/sweetalert2.js"></script>
<script src="/assets/js/pages/board.js"></script>
@endpush
@endsection