@extends('layouts.admin')
@section('title', trans('language_customization'))
@section('header-title', trans('edit_system_phrases'))
@section('content')
    @if (isset($_SESSION['flash_message']))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $_SESSION['flash_message'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @php unset($_SESSION['flash_message']); @endphp
    @endif
    @if (isset($_SESSION['flash_error']))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $_SESSION['flash_error'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @php unset($_SESSION['flash_error']); @endphp
    @endif
    <form action="/admin/language/update" method="POST" id="translation-form">
        <div class="card glass-effect">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <p class="mb-0">{!! trans('editing_language_phrases', ['lang' => "<strong>{$currentLang}</strong>"]) !!}</p>
                        <small>@trans('fill_only_what_you_want')</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> @trans('save_changes')
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <input type="hidden" name="language" value="{{ $currentLang }}">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 40%;">@trans('default_phrase_system')</th>
                                <th style="width: 60%;">@trans('your_replacement_phrase')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pagination->data as $key => $value)
                                <tr>
                                    <td>
                                        <label for="lang-{{ $key }}" class="form-label">{{ $value }}</label>
                                        <small class="d-block text-muted">@trans('key'): {{ $key }}</small>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" id="lang-{{ $key }}" name="translations[{{ $key }}]" value="{{ $customTranslations[$key] ?? '' }}" placeholder="@trans('placeholder_default_phrase')">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">@trans('no_user_found')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
    <div class="card glass-effect mt-3">
        <div class="card-body py-2">
            <div class="d-flex justify-content-between align-items-center">
                <form action="/admin/language" method="GET" class="d-inline">
                    <input type="hidden" name="search_query" value="{{ $search['query'] ?? '' }}">
                    <input type="hidden" name="search_column" value="{{ $search['column'] ?? 'value' }}">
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
                        <span>@trans('page_x_of_y', ['current' => $pagination->currentPage, 'total' => $pagination->totalPages])</span>
                    @endif
                </div>
                <form action="/admin/language" method="GET" class="d-flex gap-1">
                    <input type="hidden" name="perPage" value="{{ $pagination->perPage }}">
                    <input type="hidden" name="search_query" value="{{ $search['query'] ?? '' }}">
                    <input type="hidden" name="search_column" value="{{ $search['column'] ?? 'value' }}">
                    <div class="input-group input-group-sm" style="width: 120px;">
                        <input type="number" name="page" class="form-control" min="1" max="{{ $pagination->totalPages }}" value="{{ $pagination->currentPage }}">
                        <button class="btn btn-outline-secondary" type="submit">@trans('go')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <hr>
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card glass-effect h-100">
                <div class="card-body">
                    <h5>@trans('export_settings')</h5>
                    <p>@trans('export_description')</p>
                    <a href="/admin/language/export" class="btn btn-secondary">
                        <i class='bx bx-export'></i> @trans('export_to_json')
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card glass-effect h-100">
                <div class="card-body">
                    <h5>@trans('import_settings')</h5>
                    <p>@trans('import_description')</p>
                    <form action="/admin/language/import" method="POST" enctype="multipart/form-data">
                        <div class="input-group">
                            <input type="file" class="form-control" name="import_file" id="import_file" accept=".json" required>
                            <button class="btn btn-primary" type="submit">
                                <i class='bx bx-import'></i> @trans('import_from_json')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection