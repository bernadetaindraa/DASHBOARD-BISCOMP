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
    @if($permissions['create'] ?? false)
        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i>
            <span>{{ __('Add Project') }}</span>
        </a>
    @endif
@endsection

@section('content')

<style>
    .pi-wrapper {
        font-size: 12px;
        line-height: 1.5;
        color: #334155;
    }

    .pi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
    }

    /* FILAMENT-STYLE TOOLBAR */
    .pi-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .pi-toolbar-left {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        min-height: 32px;
    }

    .pi-toolbar-right {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-left: auto;
    }

    .pi-filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 600;
    }

    .pi-search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 240px;
        max-width: 100%;
        height: 34px;
        background: #ffffff;
        border: 1px solid #dbe3ed;
        border-radius: 8px;
        padding: 0 11px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .pi-search-box i {
        color: #94a3b8;
        font-size: 13px;
    }

    .pi-search-box input {
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
        color: #334155;
        font-size: 12px;
    }

    .pi-search-box input::placeholder {
        color: #94a3b8;
    }

    .pi-search-box:focus-within {
        border-color: var(--brand-blue, #0052B4);
        box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.10);
    }

    .pi-icon-trigger {
        position: relative;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid #dbe3ed;
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .pi-icon-trigger:hover {
        background: #f8fafc;
        color: var(--brand-blue, #0052B4);
        border-color: #cbd5e1;
    }

    .pi-icon-trigger.has-active {
        border-color: #93c5fd;
        background: #eff6ff;
        color: var(--brand-blue, #0052B4);
    }

    .pi-filter-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 999px;
        background: var(--brand-teal, #0D9488);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
    }

    .pi-filter-badge.is-zero {
        background: #94a3b8;
    }

    .pi-popover-menu {
        width: 280px;
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        font-size: 12px;
    }

    .pi-columns-menu {
        width: 220px;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        font-size: 12px;
    }

    .pi-col-toggle-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 2px;
        cursor: pointer;
        color: #334155;
        font-size: 12px;
        user-select: none;
    }

    .pi-col-toggle-item input {
        cursor: pointer;
    }

    /* TABLE WRAPPER & MONITORING EXCEL FORMAT */
    .pi-table-wrapper {
        width: 100%;
        max-height: 72vh;
        overflow: auto;
        background: #ffffff;
        scrollbar-width: thin;
        scrollbar-color: #94a3b8 #f1f5f9;
    }

    .pi-table-wrapper::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .pi-table-wrapper::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .pi-table-wrapper::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 8px;
    }

    .excel-table.table {
        width: max-content;
        min-width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        color: #334155;
        font-size: 12px;
    }

    .excel-table.table th,
    .excel-table.table td {
        border-right: 1px solid #dbe3ed;
        border-bottom: 1px solid #dbe3ed;
        padding: 10px 10px;
        vertical-align: middle;
        font-size: 12px;
        line-height: 1.45;
    }

    .excel-table.table th:last-child,
    .excel-table.table td:last-child {
        border-right: none;
    }

    .excel-table.table thead th {
        position: sticky;
        top: 0;
        z-index: 20;
        background: #e9eef5 !important;
        color: #334155 !important;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        text-transform: none;
        letter-spacing: 0;
        height: 40px;
    }

    .excel-table.table thead th:first-child {
        background: #e2e8f0 !important;
    }

    .excel-table.table tbody td {
        background: #ffffff;
        color: #475569;
    }

    .excel-table.table tbody tr:hover td {
        background: #f8fafc;
    }

    .excel-table.table .sticky-action {
        position: sticky;
        right: 0;
        z-index: 15;
        background: #ffffff !important;
        box-shadow: -4px 0 6px rgba(15, 23, 42, 0.05);
    }

    .excel-table.table tbody tr:hover td.sticky-action {
        background: #f8fafc !important;
    }

    .excel-table.table thead th.sticky-action {
        z-index: 30;
        background: #e9eef5 !important;
    }

    .sort-button {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        width: 100%;
        padding: 0;
        border: none;
        background: transparent;
        color: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-align: left;
    }

    .sort-button:hover {
        color: #1d4ed8;
    }

    .sort-icon {
        color: #94a3b8;
        font-size: 11px;
        flex-shrink: 0;
    }

    .sort-button.active .sort-icon {
        color: #1d4ed8;
    }

    .customer-cell {
        color: #1e293b !important;
        font-weight: 600;
        min-width: 175px;
        max-width: 240px;
        white-space: normal;
    }

    .project-code-link {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #1d4ed8;
        font-weight: 600;
        font-size: 12px;
        text-decoration: none;
        white-space: nowrap;
    }

    .project-code-link:hover {
        color: #1e3a8a;
        text-decoration: underline;
    }

    .group-pill {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* DOCUMENT STATUS ICONS (MATCHING MONITORING.BLADE.PHP) */
    .document-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 23px;
        height: 23px;
        border-radius: 50%;
        font-size: 12px;
        font-weight: 700;
    }

    .document-verified {
        background: #dcfce7;
        color: #16a34a;
    }

    .document-pending {
        background: #fef3c7;
        color: #d97706;
    }

    .document-rejected {
        background: #fee2e2;
        color: #dc2626;
    }

    .document-empty {
        background: #f1f5f9;
        color: #94a3b8;
    }

    /* COMPLIANCE CELL */
    .compliance-cell {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-width: 100px;
        font-size: 11px;
        font-weight: 700;
        color: #1e293b;
    }

    .compliance-progress {
        width: 55px;
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .compliance-progress-bar {
        height: 100%;
        background: #2563eb;
        border-radius: 10px;
    }

    /* ACTION MENU */
    .detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: #475569;
        font-size: 14px;
        cursor: pointer;
    }

    .detail-button:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .action-menu {
        min-width: 150px;
        padding: 5px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    }

    .action-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 9px;
        border-radius: 5px;
        color: #334155;
        font-size: 12px;
    }

    .action-menu .dropdown-item:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    /* LEGEND & PAGINATION FOOTER */
    .pi-footer-legend {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        padding: 10px 16px;
        border-top: 1px solid #e2e8f0;
        background: #fcfcfd;
        font-size: 11px;
        color: #64748b;
    }

    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }

    .dot-verified { background: #16a34a; }
    .dot-pending { background: #d97706; }
    .dot-rejected { background: #dc2626; }
    .dot-empty { background: #cbd5e1; }

    .pi-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 12px 16px;
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .pagination-info {
        color: #64748b;
        font-size: 11.5px;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .pagination-controls label {
        color: #64748b;
        font-size: 11px;
        margin: 0;
    }

    .per-page-select {
        background: #ffffff;
        border: 1px solid #dbe3ed;
        border-radius: 6px;
        padding: 4px 8px;
        color: #334155;
        font-size: 11.5px;
    }

    .pi-pagination .pagination {
        margin: 0;
        gap: 3px;
    }

    .pi-pagination .page-link {
        background: #ffffff;
        border: 1px solid #dbe3ed;
        color: #475569;
        font-size: 11.5px;
        border-radius: 5px;
    }

    .pi-pagination .page-item.active .page-link {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #ffffff;
    }

    .col-hidden {
        display: none !important;
    }
</style>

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

        {{-- TOOLBAR (SEARCH + FILTER POPOVER + COLUMN TOGGLE) --}}
        <div class="pi-toolbar">
            <div class="pi-toolbar-left">
                @if(request('year'))
                    <span class="pi-filter-chip">{{ __('Year') }}: {{ request('year') }}</span>
                @endif
                @if(request('group'))
                    <span class="pi-filter-chip">{{ __('Group') }}: {{ request('group') }}</span>
                @endif
                @if(request('ams_user_id'))
                    @php
                        $selectedAms = request('ams_user_id') === 'unassigned'
                            ? __('Unassigned')
                            : ($amsUsers->firstWhere('id', (int) request('ams_user_id'))->name ?? '-');
                    @endphp
                    <span class="pi-filter-chip">{{ __('AMS') }}: {{ $selectedAms }}</span>
                @endif
                @if(request('compliance'))
                    <span class="pi-filter-chip">
                        {{ __('Compliance') }}: {{ request('compliance') === 'complete' ? __('Complete') : __('Incomplete') }}
                    </span>
                @endif
                @if(($activeFilterCount ?? 0) > 0 || request()->filled('search'))
                    <a href="{{ route('projects.index', ['per_page' => request('per_page', $perPage ?? 15)]) }}"
                       class="text-decoration-none text-danger fw-semibold ms-1 hover-underline"
                       style="font-size: 11.5px;">
                        {{ __('Reset') }}
                    </a>
                @endif
            </div>

            <div class="pi-toolbar-right">
                {{-- SEARCH --}}
                <form method="GET" action="{{ route('projects.index') }}" id="projectSearchForm">
                    <input type="hidden" name="per_page" value="{{ request('per_page', $perPage ?? 15) }}" id="projectSearchPerPage">
                    @if(request('year'))<input type="hidden" name="year" value="{{ request('year') }}">@endif
                    @if(request('group'))<input type="hidden" name="group" value="{{ request('group') }}">@endif
                    @if(request('ams_user_id'))<input type="hidden" name="ams_user_id" value="{{ request('ams_user_id') }}">@endif
                    @if(request('compliance'))<input type="hidden" name="compliance" value="{{ request('compliance') }}">@endif

                    <div class="pi-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               id="projectSearchInput"
                               value="{{ request('search') }}"
                               placeholder="{{ __('Search') }}...">
                    </div>
                </form>

                {{-- FILTER DROPDOWN BUTTON --}}
                <div class="dropdown">
                    <button type="button"
                            class="pi-icon-trigger {{ ($activeFilterCount ?? 0) > 0 ? 'has-active' : '' }}"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                            aria-expanded="false"
                            title="{{ __('Filter Projects') }}">
                        <i class="bi bi-funnel-fill"></i>
                        <span class="pi-filter-badge {{ ($activeFilterCount ?? 0) === 0 ? 'is-zero' : '' }}">
                            {{ $activeFilterCount ?? 0 }}
                        </span>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end pi-popover-menu mt-2">
                        <form method="GET" action="{{ route('projects.index') }}">
                            <input type="hidden" name="per_page" value="{{ request('per_page', $perPage ?? 15) }}">
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif

                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <span class="fw-bold text-dark">{{ __('Filter Projects') }}</span>
                                <a href="{{ route('projects.index', array_filter(['search' => request('search'), 'per_page' => request('per_page', $perPage ?? 15)])) }}"
                                   class="text-danger text-decoration-none hover-underline"
                                   style="font-size: 11px;">
                                    {{ __('Reset') }}
                                </a>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('Year') }}</label>
                                <select name="year" class="form-select form-select-sm">
                                    <option value="">{{ __('All Years') }}</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" {{ (string) request('year') === (string) $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('Group') }}</label>
                                <select name="group" class="form-select form-select-sm">
                                    <option value="">{{ __('All Groups') }}</option>
                                    @foreach($groups as $grp)
                                        <option value="{{ $grp }}" {{ request('group') === $grp ? 'selected' : '' }}>
                                            {{ $grp }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('AMS') }}</label>
                                <select name="ams_user_id" class="form-select form-select-sm">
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
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('Compliance Status') }}</label>
                                <select name="compliance" class="form-select form-select-sm">
                                    <option value="">{{ __('All Status') }}</option>
                                    <option value="complete" {{ request('compliance') === 'complete' ? 'selected' : '' }}>{{ __('Complete') }} (100%)</option>
                                    <option value="incomplete" {{ request('compliance') === 'incomplete' ? 'selected' : '' }}>{{ __('Incomplete') }} (&lt;100%)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-funnel"></i> {{ __('Apply') }}
                            </button>
                        </form>
                    </div>
                </div>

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
        </div>

        {{-- TABLE (MONITORING FORMAT) --}}
        <div class="pi-table-wrapper">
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

                                            @if($permissions['delete'] ?? false)
                                                <li><hr class="dropdown-divider my-1"></li>
                                                <li>
                                                    <button type="button"
                                                            class="dropdown-item text-danger js-delete-project-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteIndexProjectModal"
                                                            data-delete-url="{{ route('projects.destroy', $project) }}"
                                                            data-project-code="{{ $project->project_code }}"
                                                            data-customer-name="{{ $project->customer_name }}">
                                                        <i class="bi bi-trash"></i>
                                                        <span>{{ __('Delete') }}</span>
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
                            <td colspan="17" class="text-center py-5 text-secondary">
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

@if($permissions['delete'] ?? false)
    <div class="modal fade" id="deleteIndexProjectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                    <h6 class="modal-title fw-bold mb-0 text-danger" style="font-size: 14px;">
                        <i class="bi bi-trash3-fill me-1"></i> {{ __('Delete Project') }}
                    </h6>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3" style="font-size: 12px;">
                    <p class="mb-2 text-secondary">{{ __('Are you sure you want to delete this project?') }}</p>
                    <div class="p-2 rounded-2 border" style="background: #F8FAFC;">
                        <div class="fw-bold text-dark" id="deleteModalProjectCode">-</div>
                        <div class="text-secondary" id="deleteModalCustomerName">-</div>
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <form id="deleteIndexProjectForm" action="" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> {{ __('Delete') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('projectSearchInput');
    const searchForm = document.getElementById('projectSearchForm');
    const perPageSelect = document.getElementById('projectPerPageSelect');
    const searchPerPage = document.getElementById('projectSearchPerPage');
    const table = document.getElementById('projectsIndexTable');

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

    // Delete project modal
    const deleteForm = document.getElementById('deleteIndexProjectForm');
    const deleteCode = document.getElementById('deleteModalProjectCode');
    const deleteCustomer = document.getElementById('deleteModalCustomerName');

    document.querySelectorAll('.js-delete-project-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (deleteForm) deleteForm.action = this.dataset.deleteUrl || '';
            if (deleteCode) deleteCode.textContent = this.dataset.projectCode || '-';
            if (deleteCustomer) deleteCustomer.textContent = this.dataset.customerName || '-';
        });
    });
});
</script>
@endpush
