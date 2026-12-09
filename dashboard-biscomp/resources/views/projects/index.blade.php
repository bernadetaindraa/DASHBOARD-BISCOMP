@extends('layouts.app')

@section('title', __('Project List'))

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <a href="{{ route('projects.index') }}">{{ __('Projects') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <span class="crumb-current">{{ __('List') }}</span>
@endsection

@section('heading', __('Project List'))

@section('header-actions')
    <div class="d-flex flex-wrap align-items-center gap-2">
        @if(in_array(auth()->user()?->role?->code, ['ADMIN', 'UI'], true))
            <button type="button"
                    class="btn btn-success btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#annualReportExportModal">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>{{ __('Annual Report') }}</span>
            </button>
        @endif

        @if($permissions['create'] ?? false)
            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i>
                <span>{{ __('Add Project') }}</span>
            </a>
        @endif
    </div>
@endsection

@section('content')

@php
    $documentColumns = [
        'PROPOSAL' => 'Proposal',
        'GI' => 'GI',
        'RR' => 'RR',
        'PA' => 'PA',
        'PI' => 'PI',
        'KONTRAK' => __('Contract'),
        'BOQ' => 'BoQ',
    ];

    $toggleableColumns = [
        'col-group' => __('Group'),
        'col-status' => __('Status'),
        'col-year' => __('Year'),
        'col-ams' => __('AMS'),
        'col-start' => __('Start Date'),
        'col-end' => __('End Date'),
        'col-doc-PROPOSAL' => 'Proposal',
        'col-doc-GI' => 'GI',
        'col-doc-RR' => 'RR',
        'col-doc-PA' => 'PA',
        'col-doc-PI' => 'PI',
        'col-doc-KONTRAK' => __('Contract'),
        'col-doc-BOQ' => 'BoQ',
        'col-compliance' => __('Compliance'),
    ];
@endphp

<div class="pi-wrapper">
    <div class="pi-card">

        {{-- TOOLBAR (LEFT SEARCH + RIGHT AUTO-SUBMIT FILTERS & COLUMN TOGGLE) --}}
        <form method="GET" action="{{ route('projects.index') }}" id="projectSearchForm" class="pi-toolbar">
            <input type="hidden" name="per_page" value="{{ request('per_page', $perPage ?? 15) }}" id="projectSearchPerPage">

            <div class="pi-toolbar-left">
                {{-- SEARCH --}}
                <div class="pi-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           name="search"
                           id="projectSearchInput"
                           value="{{ request('search') }}"
                           autocomplete="off"
                           placeholder="{{ __('Search') }}...">
                </div>
            </div>

            <div class="pi-toolbar-right flex-wrap justify-content-end">
                @if(($activeFilterCount ?? 0) > 0 || request()->filled('search'))
                    <a href="{{ route('projects.index', ['per_page' => request('per_page', $perPage ?? 15)]) }}"
                       class="btn btn-sm lt-reset-btn">
                        <i class="bi bi-arrow-counterclockwise"></i> {{ __('Reset') }}
                    </a>
                @endif

                <select name="year" class="form-select form-select-sm pi-filter-select" aria-label="{{ __('Year') }}" onchange="this.form.submit()">
                    <option value="">{{ __('All Years') }}</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ (string) request('year') === (string) $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>

                <select name="group" class="form-select form-select-sm pi-filter-select" aria-label="{{ __('Group') }}" onchange="this.form.submit()">
                    <option value="">{{ __('All Groups') }}</option>
                    @foreach($groups as $grp)
                        <option value="{{ $grp }}" {{ request('group') === $grp ? 'selected' : '' }}>
                            {{ $grp }}
                        </option>
                    @endforeach
                </select>

                <select name="ams_user_id" class="form-select form-select-sm pi-filter-select" aria-label="{{ __('AMS') }}" onchange="this.form.submit()">
                    <option value="">{{ __('All AMS') }}</option>
                    @foreach($amsUsers as $ams)
                        <option value="{{ $ams->id }}" {{ (string) request('ams_user_id') === (string) $ams->id ? 'selected' : '' }}>
                            {{ $ams->name }}
                        </option>
                    @endforeach
                    <option value="unassigned" {{ request('ams_user_id') === 'unassigned' ? 'selected' : '' }}>
                        {{ __('Unassigned') }}
                    </option>
                </select>

                <select name="status" class="form-select form-select-sm pi-filter-select" aria-label="{{ __('Project Status') }}" onchange="this.form.submit()">
                    <option value="">{{ __('All Status') }}</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                </select>

                <select name="compliance" class="form-select form-select-sm pi-filter-select" aria-label="{{ __('Compliance Status') }}" onchange="this.form.submit()">
                    <option value="">{{ __('Compliance') }}: {{ __('All') }}</option>
                    <option value="complete" {{ request('compliance') === 'complete' ? 'selected' : '' }}>{{ __('Complete') }} (100%)</option>
                    <option value="incomplete" {{ request('compliance') === 'incomplete' ? 'selected' : '' }}>{{ __('Incomplete') }} (&lt;100%)</option>
                </select>

                {{-- COLUMN VISIBILITY TOGGLE BUTTON --}}
                <div class="dropdown">
                    <button type="button"
                            class="pi-icon-trigger"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                            aria-expanded="false"
                            title="{{ __('Toggle Columns') }}">
                        <i class="bi bi-layout-three-columns"></i>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end pi-columns-menu mt-2">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <span class="fw-bold text-dark">{{ __('Columns') }}</span>
                            <button type="button"
                                    id="resetColumnsBtn"
                                    class="border-0 bg-transparent text-primary p-0 hover-underline"
                                    style="font-size: 11px; font-weight: 600;">
                                {{ __('Reset') }}
                            </button>
                        </div>

                        @foreach($toggleableColumns as $colKey => $colLabel)
                            <label class="pi-col-toggle-item">
                                <input type="checkbox" class="js-col-toggle" value="{{ $colKey }}" checked>
                                <span>{{ $colLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </form>

        {{-- FREEZE COLUMNS & TABLE OPTIONS TOOLBAR --}}
        <div class="pi-freeze-bar">
            <div class="freeze-controls">
                <span>{{ __('Freeze Panes:') }}</span>
                <button type="button" id="piFreezeMinus" title="-">
                    <i class="bi bi-dash"></i>
                </button>
                <span class="freeze-count" id="piFreezeCount">3 cols</span>
                <button type="button" id="piFreezePlus" title="+">
                    <i class="bi bi-plus"></i>
                </button>
            </div>

            <div class="table-options">
                <label>
                    <input type="checkbox" id="piFreezeActions" checked>
                    {{ __('Freeze Actions (Right)') }}
                </label>
                <label>
                    <input type="checkbox" id="piStickyHeader" checked>
                    {{ __('Sticky Header') }}
                </label>
                <label>
                    <input type="checkbox" id="piScrollBox" checked>
                    {{ __('Scroll Box (Max 75vh)') }}
                </label>
            </div>
        </div>

        {{-- TABLE (MONITORING FORMAT) --}}
        <div class="pi-table-wrapper" id="projectsTableWrapper">
            <table class="table excel-table align-middle" id="projectsIndexTable">
                <thead>
                    <tr>
                        <th style="width: 48px;" class="text-center">
                            <button type="button" class="sort-button justify-content-center" data-sort="number">
                                {{ __('No') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-button" data-sort="text">
                                {{ __('Customer') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-button" data-sort="text">
                                {{ __('Project Code') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="col-group text-center">
                            <button type="button" class="sort-button justify-content-center" data-sort="text">
                                {{ __('Group') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="col-status text-center">
                            <button type="button" class="sort-button justify-content-center" data-sort="text">
                                {{ __('Status') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="col-year text-center">
                            <button type="button" class="sort-button justify-content-center" data-sort="number">
                                {{ __('Year') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="col-ams">
                            <button type="button" class="sort-button" data-sort="text">
                                {{ __('AMS') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="col-start">
                            <button type="button" class="sort-button" data-sort="date">
                                {{ __('Start Date') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="col-end">
                            <button type="button" class="sort-button" data-sort="date">
                                {{ __('End Date') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>

                        @foreach($documentColumns as $docCode => $docLabel)
                            <th class="col-doc-{{ $docCode }} text-center" style="width: 90px;">
                                <button type="button" class="sort-button justify-content-center" data-sort="number">
                                    {{ $docLabel }} <i class="bi bi-arrow-down-up sort-icon"></i>
                                </button>
                            </th>
                        @endforeach

                        <th class="col-compliance text-center" style="width: 125px;">
                            <button type="button" class="sort-button justify-content-center" data-sort="number">
                                {{ __('Compliance') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="text-center sticky-action" style="width: 68px;">
                            {{ __('Detail') }}
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($periods as $index => $period)
                        @php
                            $rowNumber = ($periods->firstItem() ?? 1) + $index;
                            $project = $period->project;
                            $docKeys = array_keys($documentColumns);

                            $docsByCode = $period->documents->keyBy(fn ($d) => strtoupper((string) ($d->documentType?->code ?? '')));

                            $verified = 0;
                            foreach ($docKeys as $code) {
                                if (($docsByCode->get($code)?->status ?? null) === 'verified') {
                                    $verified++;
                                }
                            }
                            $totalDocs = count($docKeys);
                            $percentage = $totalDocs > 0 ? round(($verified / $totalDocs) * 100) : 0;
                        @endphp
                        <tr>
                            <td class="text-center text-secondary" data-sort-value="{{ $rowNumber }}">
                                {{ $rowNumber }}
                            </td>

                            <td class="customer-cell" data-sort-value="{{ $project->customer_name ?? '-' }}">
                                {{ $project->customer_name ?? '-' }}
                            </td>

                            <td data-sort-value="{{ $project->project_code ?? '-' }}">
                                @if($project)
                                    <a href="{{ route('projects.show', $project) }}" class="project-code-link">
                                        {{ $project->project_code }}
                                    </a>
                                @else
                                    <span class="text-secondary">-</span>
                                @endif
                            </td>

                            <td class="col-group text-center" data-sort-value="{{ $project->group_name ?? '-' }}">
                                @if(!empty($project?->group_name))
                                    <span class="group-pill">{{ $project->group_name }}</span>
                                @else
                                    <span class="text-secondary">-</span>
                                @endif
                            </td>

                            @php
                                $isProjectActive = strtolower(trim((string) ($period->status ?? 'active'))) === 'active';
                            @endphp
                            <td class="col-status text-center" data-sort-value="{{ $isProjectActive ? 'Active' : 'Inactive' }}">
                                @if($isProjectActive)
                                    <span class="status-pill status-pill-active">{{ __('Active') }}</span>
                                @else
                                    <span class="status-pill status-pill-inactive">{{ __('Inactive') }}</span>
                                @endif
                            </td>

                            <td class="col-year text-center" data-sort-value="{{ $period->year_entered ?? 0 }}">
                                {{ $period->year_entered ?? '-' }}
                            </td>

                            <td class="col-ams text-nowrap" data-sort-value="{{ $period->amsUser->name ?? '-' }}">
                                {{ $period->amsUser->name ?? '-' }}
                            </td>

                            <td class="col-start text-nowrap" data-sort-value="{{ $period->start_date ? \Carbon\Carbon::parse($period->start_date)->format('Y-m-d') : '' }}">
                                {{ $period->start_date ? \Carbon\Carbon::parse($period->start_date)->format('d M Y') : '-' }}
                            </td>

                            <td class="col-end text-nowrap" data-sort-value="{{ $period->end_date ? \Carbon\Carbon::parse($period->end_date)->format('Y-m-d') : '' }}">
                                {{ $period->end_date ? \Carbon\Carbon::parse($period->end_date)->format('d M Y') : '-' }}
                            </td>

                            @foreach($documentColumns as $docCode => $docLabel)
                                @php
                                    $doc = $docsByCode->get($docCode);
                                    $status = $doc->status ?? 'not_uploaded';
                                    $statusOrder = match ($status) {
                                        'verified' => 3,
                                        'pending' => 2,
                                        'rejected' => 1,
                                        default => 0,
                                    };
                                @endphp
                                <td class="col-doc-{{ $docCode }} text-center" data-sort-value="{{ $statusOrder }}">
                                    @if($status === 'verified')
                                        <span class="document-status document-verified" title="{{ __('Verified') }}">
                                            <i class="bi bi-check-lg"></i>
                                        </span>
                                    @elseif($status === 'pending')
                                        <span class="document-status document-pending" title="{{ __('Pending') }}">
                                            <i class="bi bi-hourglass-split"></i>
                                        </span>
                                    @elseif($status === 'rejected')
                                        <span class="document-status document-rejected" title="{{ __('Rejected') }}">
                                            <i class="bi bi-x-lg"></i>
                                        </span>
                                    @else
                                        <span class="document-status document-empty" title="{{ __('Not Uploaded') }}">
                                            <i class="bi bi-dash"></i>
                                        </span>
                                    @endif
                                </td>
                            @endforeach

                            <td class="col-compliance text-center" data-sort-value="{{ $percentage }}">
                                <div class="compliance-cell">
                                    <span>{{ $percentage }}%</span>
                                    <div class="compliance-progress">
                                        <div class="compliance-progress-bar" style="width: {{ $percentage }}%;"></div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-center sticky-action">
                                @if($project)
                                    <div class="dropdown">
                                        <button class="detail-button"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                data-bs-popper-config='{"strategy":"fixed"}'
                                                aria-expanded="false"
                                                title="{{ __('Action') }}">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end action-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('projects.show', $project) }}">
                                                    <i class="bi bi-eye"></i>
                                                    <span>{{ __('View') }}</span>
                                                </a>
                                            </li>

                                            @if($permissions['edit'] ?? false)
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('projects.edit', $project) }}">
                                                        <i class="bi bi-pencil"></i>
                                                        <span>{{ __('Edit') }}</span>
                                                    </a>
                                                </li>
                                            @endif

                                            @if($permissions['activity_log'] ?? false)
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('projects.activity-log', $project) }}">
                                                        <i class="bi bi-clock-history"></i>
                                                        <span>{{ __('Activity Log') }}</span>
                                                    </a>
                                                </li>
                                            @endif

                                            @if($permissions['edit'] ?? false)
                                                <li><hr class="dropdown-divider my-1"></li>
                                                <li>
                                                    <button type="button"
                                                            class="dropdown-item {{ $isProjectActive ? 'text-warning' : 'text-success' }} js-confirm-action"
                                                            data-confirm-url="{{ route('projects.periods.toggle-status', [$project, $period]) }}"
                                                            data-confirm-method="PATCH"
                                                            data-confirm-payload-name="status"
                                                            data-confirm-payload-value="{{ $isProjectActive ? 'inactive' : 'active' }}"
                                                            data-confirm-title="{{ __('Change Project Status') }}"
                                                            data-confirm-icon="{{ $isProjectActive ? 'bi-pause-circle text-warning' : 'bi-play-circle text-success' }}"
                                                            data-confirm-message="{{ $isProjectActive ? __('Are you sure you want to set this project to Inactive?') : __('Are you sure you want to set this project to Active?') }}"
                                                            data-confirm-subject="{{ $project->project_code . ' (P' . $period->period_number . ')' }}"
                                                            data-confirm-subtext="{{ $project->customer_name }}"
                                                            data-confirm-btn-text="{{ $isProjectActive ? __('Set Inactive') : __('Set Active') }}"
                                                            data-confirm-btn-class="{{ $isProjectActive ? 'btn-warning' : 'btn-success' }}"
                                                            data-confirm-btn-icon="{{ $isProjectActive ? 'bi-pause-circle' : 'bi-play-circle' }}">
                                                        <i class="bi {{ $isProjectActive ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                                        <span>{{ $isProjectActive ? __('Set Inactive') : __('Set Active') }}</span>
                                                    </button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="18" class="text-center py-5 text-secondary">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                <div class="fw-semibold text-dark mb-2">{{ __('No projects found.') }}</div>
                                @if($permissions['create'] ?? false)
                                    <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg"></i> {{ __('Add Project') }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- LEGEND --}}
        <div class="pi-footer-legend">
            <span class="fw-bold text-dark">{{ __('Legend:') }}</span>
            <span><span class="legend-dot dot-verified"></span>{{ __('Verified') }}</span>
            <span><span class="legend-dot dot-pending"></span>{{ __('Pending') }}</span>
            <span><span class="legend-dot dot-rejected"></span>{{ __('Rejected') }}</span>
            <span><span class="legend-dot dot-empty"></span>{{ __('Not Uploaded') }}</span>
        </div>

        {{-- PAGINATION --}}
        <div class="pi-pagination">
            <div class="pagination-info">
                {{ __('Showing') }} <strong>{{ $periods->firstItem() ?? 0 }}</strong>–<strong>{{ $periods->lastItem() ?? 0 }}</strong>
                {{ __('of') }} <strong>{{ $periods->total() }}</strong> {{ __('projects') }}
            </div>

            <div class="pagination-controls">
                <label for="projectPerPageSelect">{{ __('Per page') }}</label>
                <select id="projectPerPageSelect" class="per-page-select">
                    @foreach ([10, 15, 25, 50, 100] as $size)
                        <option value="{{ $size }}" {{ (int) request('per_page', $perPage ?? 15) === $size ? 'selected' : '' }}>
                            {{ $size }}
                        </option>
                    @endforeach
                </select>

                {{ $periods->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('projectSearchInput');
    const searchForm = document.getElementById('projectSearchForm');
    const perPageSelect = document.getElementById('projectPerPageSelect');
    const searchPerPage = document.getElementById('projectSearchPerPage');
    const table = document.getElementById('projectsIndexTable');
    const tableWrapper = document.getElementById('projectsTableWrapper');

    const freezeMinus = document.getElementById('piFreezeMinus');
    const freezePlus = document.getElementById('piFreezePlus');
    const freezeCount = document.getElementById('piFreezeCount');
    const freezeActions = document.getElementById('piFreezeActions');
    const stickyHeader = document.getElementById('piStickyHeader');
    const scrollBox = document.getElementById('piScrollBox');

    let frozenColumns = 3;

    function applyFreezeColumns() {
        if (!table) return;

        const rows = table.querySelectorAll('tr');
        const headerCells = Array.from(table.querySelectorAll('thead th'));

        table.querySelectorAll('.sticky-col, .sticky-col-last').forEach(function (cell) {
            cell.classList.remove('sticky-col', 'sticky-col-last');
            cell.style.left = '';
        });

        const visibleIndices = [];
        headerCells.forEach(function (th, idx) {
            if (!th.classList.contains('col-hidden') && idx < headerCells.length - 1) {
                visibleIndices.push(idx);
            }
        });

        const targetIndices = visibleIndices.slice(0, frozenColumns);
        let left = 0;

        targetIndices.forEach(function (colIdx, pos) {
            const header = headerCells[colIdx];
            if (!header) return;

            const width = header.getBoundingClientRect().width;
            const isLastFrozen = pos === targetIndices.length - 1;

            rows.forEach(function (row) {
                if (row.children.length <= 1) return;
                const cell = row.children[colIdx];
                if (!cell || cell.classList.contains('col-hidden')) return;

                cell.classList.add('sticky-col');
                cell.style.left = left + 'px';

                if (isLastFrozen) {
                    cell.classList.add('sticky-col-last');
                }
            });

            left += width;
        });

        if (freezeCount) {
            freezeCount.textContent = frozenColumns + ' cols';
        }
    }

    function applyFreezeAction() {
        if (!table || !freezeActions) return;
        const actionCells = table.querySelectorAll('thead th:last-child, tbody td:last-child');
        actionCells.forEach(function (cell) {
            if (cell.parentElement && cell.parentElement.children.length <= 1) return;
            cell.classList.toggle('sticky-action', freezeActions.checked);
        });
    }

    function applyStickyHeader() {
        if (!table || !stickyHeader) return;
        const headers = table.querySelectorAll('thead th');
        headers.forEach(function (th) {
            th.style.position = stickyHeader.checked ? 'sticky' : 'static';
            th.style.top = stickyHeader.checked ? '0' : '';
        });
        applyFreezeColumns();
        applyFreezeAction();
    }

    freezeMinus?.addEventListener('click', function () {
        frozenColumns = Math.max(0, frozenColumns - 1);
        applyFreezeColumns();
    });

    freezePlus?.addEventListener('click', function () {
        frozenColumns = Math.min(6, frozenColumns + 1);
        applyFreezeColumns();
    });

    freezeActions?.addEventListener('change', applyFreezeAction);
    stickyHeader?.addEventListener('change', applyStickyHeader);

    scrollBox?.addEventListener('change', function () {
        if (!tableWrapper) return;
        tableWrapper.style.maxHeight = this.checked ? '72vh' : 'none';
        tableWrapper.style.overflow = this.checked ? 'auto' : 'visible';
    });

    let searchTimeout;
    if (searchInput && searchForm) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                searchForm.submit();
            }, 400);
        });

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(searchTimeout);
                searchForm.submit();
            }
        });
    }

    if (perPageSelect && searchForm && searchPerPage) {
        perPageSelect.addEventListener('change', function () {
            searchPerPage.value = this.value;
            searchForm.submit();
        });
    }

    // Column visibility toggle (disimpan di localStorage)
    const STORAGE_KEY = 'biscomp_projects_hidden_cols_v1';
    const colCheckboxes = document.querySelectorAll('.js-col-toggle');
    const resetColsBtn = document.getElementById('resetColumnsBtn');

    function applyColumnVisibility(hiddenCols) {
        colCheckboxes.forEach(function (cb) {
            const colClass = cb.value;
            const isHidden = hiddenCols.includes(colClass);
            cb.checked = !isHidden;
            document.querySelectorAll('.' + colClass).forEach(function (cell) {
                cell.classList.toggle('col-hidden', isHidden);
            });
        });
        applyFreezeColumns();
    }

    let savedHiddenCols = [];
    try {
        const parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        if (Array.isArray(parsed)) savedHiddenCols = parsed;
    } catch (e) {}

    applyColumnVisibility(savedHiddenCols);

    colCheckboxes.forEach(function (cb) {
        cb.addEventListener('change', function () {
            const hidden = [];
            colCheckboxes.forEach(function (item) {
                if (!item.checked) hidden.push(item.value);
            });
            try { localStorage.setItem(STORAGE_KEY, JSON.stringify(hidden)); } catch (e) {}
            applyColumnVisibility(hidden);
        });
    });

    if (resetColsBtn) {
        resetColsBtn.addEventListener('click', function () {
            try { localStorage.removeItem(STORAGE_KEY); } catch (e) {}
            applyColumnVisibility([]);
        });
    }

    // Client-side table sorting
    if (table) {
        const sortButtons = table.querySelectorAll('.sort-button');
        let currentSortColumn = -1;
        let currentSortDirection = 'asc';

        sortButtons.forEach((button) => {
            button.addEventListener('click', function () {
                const th = this.closest('th');
                const columnIndex = th ? Array.from(th.parentElement.children).indexOf(th) : -1;
                if (columnIndex < 0) return;

                const sortType = this.dataset.sort;

                if (currentSortColumn === columnIndex) {
                    currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSortColumn = columnIndex;
                    currentSortDirection = 'asc';
                }

                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr')).filter(row => row.children.length > 1);

                rows.sort((rowA, rowB) => {
                    const cellA = rowA.children[columnIndex];
                    const cellB = rowB.children[columnIndex];

                    const valueA = cellA.dataset.sortValue ?? cellA.textContent.trim();
                    const valueB = cellB.dataset.sortValue ?? cellB.textContent.trim();

                    const emptyA = valueA === '' || valueA === '-';
                    const emptyB = valueB === '' || valueB === '-';
                    if (emptyA && !emptyB) return 1;
                    if (!emptyA && emptyB) return -1;
                    if (emptyA && emptyB) return 0;

                    let comparison = 0;
                    if (sortType === 'number') {
                        comparison = parseFloat(valueA) - parseFloat(valueB);
                    } else if (sortType === 'date') {
                        comparison = new Date(valueA) - new Date(valueB);
                    } else {
                        comparison = String(valueA).localeCompare(String(valueB), 'en', {
                            numeric: true,
                            sensitivity: 'base'
                        });
                    }

                    return currentSortDirection === 'asc' ? comparison : -comparison;
                });

                rows.forEach(row => tbody.appendChild(row));
                applyFreezeColumns();
                applyFreezeAction();

                sortButtons.forEach((item) => {
                    const icon = item.querySelector('.sort-icon');
                    const itemTh = item.closest('th');
                    const idx = itemTh ? Array.from(itemTh.parentElement.children).indexOf(itemTh) : -1;
                    item.classList.remove('active');
                    if (idx === currentSortColumn) {
                        item.classList.add('active');
                        icon.className = currentSortDirection === 'asc'
                            ? 'bi bi-arrow-up sort-icon'
                            : 'bi bi-arrow-down sort-icon';
                    } else {
                        icon.className = 'bi bi-arrow-down-up sort-icon';
                    }
                });
            });
        });
    }

    // Initialize freeze columns, action column & sticky header
    applyStickyHeader();

    window.addEventListener('resize', function () {
        applyFreezeColumns();
    });
});
</script>
@endpush
