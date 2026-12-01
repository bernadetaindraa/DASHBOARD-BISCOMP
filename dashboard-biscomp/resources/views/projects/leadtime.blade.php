@extends('layouts.app')

@section('title', __('Document Lead Time'))

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <a href="{{ route('projects.index') }}">{{ __('Projects') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <span class="crumb-current">{{ __('Lead Time') }}</span>
@endsection

@section('heading', __('Document Lead Time'))

@section('header-actions')
    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
        <i class="bi bi-folder2-open"></i> {{ __('Project List') }}
    </a>
@endsection

@section('content')

@php
    $totalCols = 6 + (count($visibleDocs) * 3);
@endphp

<style>
    /* =========================================
       DOCUMENT LEAD TIME - CLEAN LIGHT THEME
       (Consistent with Project Monitoring table)
    ========================================= */

    .lt-wrapper {
        font-size: 12px;
        line-height: 1.5;
        color: #334155;
    }

    /* COMPACT SUMMARY CARDS */
    .lt-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
        height: 100%;
    }

    .lt-kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 6px;
    }

    .lt-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
    }

    .lt-kpi-pct {
        font-size: 11px;
        font-weight: 600;
        color: #475569;
        background: #f1f5f9;
        border-radius: 5px;
        padding: 1px 6px;
        font-variant-numeric: tabular-nums;
    }

    .lt-kpi-value {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.25;
        font-variant-numeric: tabular-nums;
    }

    .lt-kpi-value span {
        font-size: 12px;
        font-weight: 500;
        color: #94a3b8;
    }

    .lt-kpi-meta {
        margin-top: 4px;
        font-size: 11px;
        color: #64748b;
        font-variant-numeric: tabular-nums;
    }

    .lt-kpi-meta strong {
        color: #334155;
        font-weight: 600;
    }

    /* MAIN CARD */
    .monitoring-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        color: #334155;
        box-shadow: none;
    }

    .monitoring-card h5 {
        color: #1e293b;
        font-size: 14px;
        font-weight: 700;
    }

    /* HEADER & SEARCH */
    .lt-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 12px;
    }

    .lt-title-group {
        display: flex;
        align-items: baseline;
        gap: 10px;
    }

    .lt-count-text {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
        font-variant-numeric: tabular-nums;
    }

    .monitoring-search {
        width: 280px;
        max-width: 100%;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 9px;
        height: 32px;
        background: #ffffff;
        border: 1px solid #dbe3ed;
        border-radius: 6px;
        padding: 0 11px;
    }

    .search-box i {
        color: #64748b;
        font-size: 12px;
    }

    .search-box input {
        width: 100%;
        border: none;
        outline: none;
        color: #334155;
        background: transparent;
        font-size: 11.5px;
    }

    .search-box input::placeholder {
        color: #94a3b8;
    }

    .search-box:focus-within {
        border-color: #64748b;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.10);
    }

    /* TOOLBAR FILTERS */
    .monitoring-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .lt-filter-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .lt-filter-select {
        height: 30px;
        padding: 0 26px 0 9px;
        font-size: 11.5px;
        color: #334155;
        background-color: #ffffff;
        border: 1px solid #dbe3ed;
        border-radius: 6px;
        width: auto;
        min-width: 112px;
    }

    .lt-filter-select:focus {
        border-color: #64748b;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.10);
    }

    .lt-reset-btn {
        height: 30px !important;
        max-height: 30px !important;
        padding: 0 10px !important;
        font-size: 11.5px !important;
        font-weight: 600;
        color: #475569 !important;
        background: #ffffff !important;
        border: 1px solid #dbe3ed !important;
        border-radius: 6px !important;
    }

    .lt-reset-btn:hover {
        background: #f8fafc !important;
        color: #1e293b !important;
        border-color: #cbd5e1 !important;
    }

    /* TABLE WRAPPER */
    .monitoring-table-wrapper {
        width: 100%;
        max-height: 72vh;
        overflow: auto;
        border: 1px solid #dbe3ed;
        border-radius: 4px;
        background: #ffffff;
        scrollbar-width: thin;
        scrollbar-color: #94a3b8 #f1f5f9;
    }

    .monitoring-table-wrapper::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }

    .monitoring-table-wrapper::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .monitoring-table-wrapper::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 10px;
    }

    /* EXCEL TABLE */
    .excel-table.table {
        width: max-content;
        min-width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        color: #334155;
        font-size: 12px;
    }

    .excel-table.table thead th,
    .excel-table.table tbody td,
    .excel-table.table tfoot td {
        border-right: 1px solid #dbe3ed;
        border-bottom: 1px solid #dbe3ed;
        padding: 9px 10px;
        vertical-align: middle;
        font-size: 12px;
        line-height: 1.45;
        font-variant-numeric: tabular-nums;
    }

    .excel-table.table th:last-child,
    .excel-table.table td:last-child {
        border-right: none;
    }

    /* HEADER */
    .excel-table.table thead th {
        position: sticky;
        z-index: 20;
        background: #e9eef5;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-transform: none;
        letter-spacing: normal;
        white-space: nowrap;
        border-bottom: 1px solid #cbd5e1;
    }

    .excel-table.table thead tr.lt-head-group th {
        top: 0;
        height: 38px;
        padding: 8px 10px;
    }

    .excel-table.table thead tr.lt-head-sub th {
        top: 38px;
        height: 32px;
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 600;
        padding: 6px 10px;
    }

    .excel-table.table .lt-group-sep {
        border-left: 2px solid #cbd5e1;
    }

    /* BODY */
    .excel-table.table tbody td {
        background: #ffffff;
        color: #475569;
        white-space: nowrap;
    }

    .excel-table.table tbody tr:hover td {
        background: #f8fafc;
    }

    /* FREEZE LEFT COLUMNS (No + Nama Proyek) */
    .excel-table.table .lt-col-no {
        position: sticky;
        left: 0;
        width: 48px;
        min-width: 48px;
        max-width: 48px;
        text-align: center;
    }

    .excel-table.table .lt-col-name {
        position: sticky;
        left: 48px;
        width: 230px;
        min-width: 230px;
        max-width: 260px;
        white-space: normal;
        border-right: 2px solid #cbd5e1;
        box-shadow: 4px 0 6px -2px rgba(15, 23, 42, 0.06);
    }

    .excel-table.table thead th.lt-col-no,
    .excel-table.table thead th.lt-col-name {
        z-index: 30;
        background: #e2e8f0;
    }

    .excel-table.table tbody td.lt-col-no,
    .excel-table.table tbody td.lt-col-name {
        z-index: 10;
        background: #f8fafc;
    }

    .excel-table.table tbody tr:hover td.lt-col-no,
    .excel-table.table tbody tr:hover td.lt-col-name {
        background: #f1f5f9;
    }

    /* FREEZE RIGHT ACTION COLUMN */
    .excel-table.table .lt-col-action {
        position: sticky;
        right: 0;
        width: 60px;
        min-width: 60px;
        text-align: center;
        border-left: 1px solid #cbd5e1;
        box-shadow: -4px 0 6px -2px rgba(15, 23, 42, 0.06);
    }

    .excel-table.table thead th.lt-col-action {
        z-index: 35;
        background: #e9eef5;
    }

    .excel-table.table tbody td.lt-col-action {
        z-index: 15;
        background: #ffffff;
    }

    .excel-table.table tbody tr:hover td.lt-col-action {
        background: #f8fafc;
    }

    /* SORTABLE HEADERS */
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

    /* PROJECT INFO */
    .customer-cell {
        color: #1e293b;
        font-weight: 600;
        line-height: 1.35;
    }

    .customer-meta {
        margin-top: 2px;
        font-size: 11px;
        font-weight: 400;
        color: #64748b;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .meta-tag {
        display: inline-block;
        padding: 0 5px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
        background: #e2e8f0;
        color: #475569;
    }

    .project-code {
        color: #1d4ed8;
        font-weight: 600;
        text-decoration: none;
    }

    .project-code:hover {
        text-decoration: underline;
        color: #1e40af;
    }

    /* DOCUMENT STATUS ICON (Matching monitoring.blade.php) */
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

    .document-empty {
        background: #f1f5f9;
        color: #94a3b8;
    }

    /* LEAD TIME BADGES (Matching monitoring.blade.php status-badge) */
    .status-badge {
        display: inline-block;
        min-width: 38px;
        padding: 3px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .lt-lead-fast {
        background: #dcfce7;
        color: #166534;
    }

    .lt-lead-mid {
        background: #fef3c7;
        color: #92400e;
    }

    .lt-lead-slow {
        background: #fee2e2;
        color: #991b1b;
    }

    .lt-lead-none {
        color: #94a3b8;
        font-weight: 500;
    }

    /* TABLE FOOTER */
    .excel-table.table tfoot td {
        background: #f8fafc;
        border-top: 2px solid #cbd5e1;
        padding: 8px 10px;
        font-size: 11.5px;
        font-weight: 700;
        color: #1e293b;
        white-space: nowrap;
    }

    .excel-table.table tfoot tr.lt-foot-avg td {
        border-top: 1px solid #dbe3ed;
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
    }

    .excel-table.table tfoot td.lt-col-no,
    .excel-table.table tfoot td.lt-col-name {
        z-index: 12;
        background: #f1f5f9;
    }

    .excel-table.table tfoot tr.lt-foot-avg td.lt-col-no,
    .excel-table.table tfoot tr.lt-foot-avg td.lt-col-name {
        background: #e9eef5;
    }

    .excel-table.table tfoot td.lt-col-action {
        z-index: 16;
        background: #f8fafc;
    }

    .excel-table.table tfoot tr.lt-foot-avg td.lt-col-action {
        background: #f1f5f9;
    }

    /* MODAL TABLE */
    .lt-modal-table.table thead th {
        background: #e9eef5;
        color: #334155;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: none;
        letter-spacing: normal;
        padding: 9px 12px;
        border-bottom: 1px solid #cbd5e1;
    }

    .lt-modal-table.table tbody td {
        padding: 9px 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .lt-modal-table.table tbody tr:last-child td {
        border-bottom: none;
    }

    /* ACTION MENU (Matching monitoring.blade.php) */
    .detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: none;
        border-radius: 5px;
        background: transparent;
        color: #475569;
        font-size: 15px;
        cursor: pointer;
    }

    .detail-button:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .action-menu {
        min-width: 155px;
        padding: 5px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    }

    .action-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 9px;
        border-radius: 5px;
        color: #334155;
        font-size: 11.5px;
    }

    .action-menu .dropdown-item:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    /* EMPTY STATE */
    .empty-state {
        color: #64748b !important;
        padding: 36px !important;
        text-align: center;
        white-space: normal !important;
    }

    /* LEGEND (Matching monitoring.blade.php) */
    .monitoring-legend {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        padding: 12px 2px 0;
        margin-top: 10px;
        border-top: 1px solid #e2e8f0;
    }

    .legend-title {
        font-size: 11px;
        font-weight: 700;
        color: #334155;
    }

    .legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        color: #64748b;
    }

    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .dot-fast  { background: #22c55e; }
    .dot-mid   { background: #f59e0b; }
    .dot-slow  { background: #ef4444; }
    .dot-empty { background: #94a3b8; }

    .lt-loading {
        opacity: 0.55;
        pointer-events: none;
        transition: opacity 0.15s ease;
    }

    @media (max-width: 768px) {
        .monitoring-card {
            padding: 14px;
        }

        .monitoring-search {
            width: 100%;
        }

        .lt-filter-select {
            flex: 1 1 130px;
        }
    }
</style>

<div class="lt-wrapper">

    {{-- SUMMARY STRIP --}}
    <div id="ltKpiSummary">
        <div class="row g-3 mb-3">
            @foreach($allDocDefs as $code => $def)
                @php
                    $sum = $docSummary[$code] ?? ['done_count' => 0, 'measured_count' => 0, 'avg_days' => null, 'min_days' => null, 'max_days' => null];
                    $pct = $stats['total_periods'] > 0
                        ? round(($sum['done_count'] / $stats['total_periods']) * 100, 1)
                        : 0;
                @endphp
                <div class="col-xl-3 col-md-6 col-6">
                    <div class="lt-kpi-card">
                        <div class="lt-kpi-top">
                            <span class="lt-kpi-label">{{ $def['name'] }} ({{ $code }})</span>
                            <span class="lt-kpi-pct">{{ number_format($pct, 1) }}%</span>
                        </div>
                        <div class="lt-kpi-value">
                            {{ $sum['done_count'] }} <span>/ {{ $stats['total_periods'] }}</span>
                        </div>
                        <div class="lt-kpi-meta">
                            {{ __('Average:') }}
                            <strong>{{ $sum['avg_days'] !== null ? number_format($sum['avg_days'], 1) . ' ' . __('days') : '-' }}</strong>
                            @if($sum['min_days'] !== null && $sum['max_days'] !== null)
                                <span class="ms-1">({{ $sum['min_days'] }}–{{ $sum['max_days'] }})</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- MAIN TABLE CARD --}}
    <div class="content-card monitoring-card">

        <form id="ltFilterForm" method="GET" action="{{ route('projects.leadtime') }}">
            {{-- TOP ROW: TITLE + SEARCH --}}
            <div class="lt-header-row">
                <div class="lt-title-group">
                    <h5 class="mb-0">{{ __('Document Lead Time') }}</h5>
                    <span id="ltProjectCount" class="lt-count-text">{{ $stats['total_periods'] }} {{ __('projects') }}</span>
                </div>

                <div class="monitoring-search">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               id="ltSearchInput"
                               value="{{ request('search') }}"
                               autocomplete="off"
                               placeholder="{{ __('Search project, code, month, year...') }}">
                    </div>
                </div>
            </div>

            {{-- COMPACT FILTER TOOLBAR --}}
            <div class="monitoring-toolbar">
                <div class="lt-filter-group">
                    <select name="year" class="form-select form-select-sm lt-filter-select js-lt-auto-filter" aria-label="{{ __('Year') }}">
                        <option value="">{{ __('All Years Filter') }}</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" @selected((string) request('year') === (string) $yr)>{{ $yr }}</option>
                        @endforeach
                    </select>

                    <select name="month" class="form-select form-select-sm lt-filter-select js-lt-auto-filter" aria-label="Month">
                        <option value="">{{ __('All Months') }}</option>
                        @foreach($monthNames as $mNum => $mLabel)
                            <option value="{{ $mNum }}" @selected((string) request('month') === (string) $mNum)>{{ $mLabel }}</option>
                        @endforeach
                        <option value="none" @selected(request('month') === 'none')>{{ __('No Date Yet') }}</option>
                    </select>

                    <select name="doc_code" class="form-select form-select-sm lt-filter-select js-lt-auto-filter" aria-label="{{ __('Document') }}">
                        <option value="">{{ __('All Documents') }}</option>
                        @foreach($allDocDefs as $code => $def)
                            <option value="{{ $code }}" @selected(strtoupper((string) request('doc_code')) === $code)>
                                {{ $def['name'] }} ({{ $code }})
                            </option>
                        @endforeach
                    </select>

                    <select name="completion_state" class="form-select form-select-sm lt-filter-select js-lt-auto-filter" aria-label="{{ __('Status') }}">
                        <option value="">{{ __('All Status') }}</option>
                        <option value="complete" @selected(request('completion_state') === 'complete')>{{ __('Complete') }}</option>
                        <option value="incomplete" @selected(request('completion_state') === 'incomplete')>{{ __('Incomplete') }}</option>
                    </select>

                    <select name="ams_id" class="form-select form-select-sm lt-filter-select js-lt-auto-filter" aria-label="{{ __('AMS') }}">
                        <option value="">{{ __('All AMS') }}</option>
                        @foreach($amsUsers as $ams)
                            <option value="{{ $ams->id }}" @selected((string) request('ams_id') === (string) $ams->id)>{{ $ams->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="button" id="ltResetBtn" class="btn btn-sm lt-reset-btn">
                    <i class="bi bi-arrow-counterclockwise"></i> {{ __('Reset') }}
                </button>
            </div>
        </form>

        {{-- TABLE AREA (AJAX TARGET) --}}
        <div id="ltTableArea">
            <div class="monitoring-table-wrapper">
                <table id="ltTable" class="table excel-table align-middle">
                    <thead>
                        <tr class="lt-head-group">
                            <th rowspan="2" class="lt-col-no">
                                <button type="button" class="sort-button justify-content-center" data-col-index="0" data-sort="number">
                                    {{ __('No') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                                </button>
                            </th>
                            <th rowspan="2" class="lt-col-name">
                                <button type="button" class="sort-button" data-col-index="1" data-sort="text">
                                    {{ __('Project Name') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                                </button>
                            </th>
                            <th rowspan="2" style="min-width: 112px;">
                                <button type="button" class="sort-button" data-col-index="2" data-sort="date">
                                    {{ __('Start Date') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                                </button>
                            </th>
                            <th rowspan="2" style="min-width: 130px;">
                                <button type="button" class="sort-button" data-col-index="3" data-sort="text">
                                    {{ __('Project Code') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                                </button>
                            </th>
                            <th rowspan="2" style="min-width: 112px;">
                                <button type="button" class="sort-button" data-col-index="4" data-sort="date">
                                    {{ __('End Date') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                                </button>
                            </th>
                            @foreach($visibleDocs as $code => $def)
                                <th colspan="3" class="text-center lt-group-sep">
                                    {{ $def['name'] }} ({{ $code }})
                                </th>
                            @endforeach
                            <th rowspan="2" class="lt-col-action text-center">{{ __('Detail') }}</th>
                        </tr>
                        <tr class="lt-head-sub">
                            @foreach($visibleDocs as $code => $def)
                                <th class="text-center lt-group-sep" style="width: 58px;">{{ __('Status') }}</th>
                                <th class="text-center" style="min-width: 105px;">{{ __('Upload Date') }}</th>
                                <th class="text-center" style="min-width: 82px;">{{ __('Leadtime') }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rows as $row)
                            <tr>
                                <td class="lt-col-no text-secondary" data-sort-value="{{ $row['row_no'] }}">
                                    {{ $row['row_no'] }}
                                </td>

                                <td class="lt-col-name" data-sort-value="{{ $row['customer_name'] }}">
                                    <div class="customer-cell">{{ $row['customer_name'] }}</div>
                                    @if($row['period_number'] > 1 || $row['period_status'] === 'inactive' || $row['ams_name'])
                                        <div class="customer-meta">
                                            @if($row['period_number'] > 1)
                                                <span class="meta-tag">P{{ $row['period_number'] }}</span>
                                            @endif
                                            @if($row['period_status'] === 'inactive')
                                                <span class="meta-tag">Tidak Aktif</span>
                                            @endif
                                            @if($row['ams_name'])
                                                <span>{{ $row['ams_name'] }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>

                                <td data-sort-value="{{ $row['start_date'] ? $row['start_date']->timestamp : 0 }}">
                                    {{ $row['start_date'] ? $row['start_date']->translatedFormat('d M Y') : '-' }}
                                </td>

                                <td data-sort-value="{{ $row['project_code'] }}">
                                    <a href="{{ route('projects.show', $row['project_id']) }}" class="project-code">
                                        {{ $row['project_code'] }}
                                    </a>
                                </td>

                                <td data-sort-value="{{ $row['end_date'] ? $row['end_date']->timestamp : 0 }}">
                                    {{ $row['end_date'] ? $row['end_date']->translatedFormat('d M Y') : '-' }}
                                </td>

                                @foreach($visibleDocs as $code => $def)
                                    @php
                                        $docInfo = $row['docs'][$code];
                                        $leadDays = $docInfo['lead_days'];
                                        if ($leadDays === null) {
                                            $leadClass = 'lt-lead-none';
                                        } elseif ($leadDays <= 0) {
                                            $leadClass = 'lt-lead-fast';
                                        } elseif ($leadDays <= 30) {
                                            $leadClass = 'lt-lead-mid';
                                        } else {
                                            $leadClass = 'lt-lead-slow';
                                        }
                                    @endphp
                                    <td class="text-center lt-group-sep">
                                        @if($docInfo['is_done'])
                                            <span class="document-status document-verified" title="Selesai" aria-label="Selesai">
                                                <i class="bi bi-check-lg"></i>
                                            </span>
                                        @else
                                            <span class="document-status document-empty" title="Belum Selesai" aria-label="Belum Selesai">
                                                -
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($docInfo['completed_date'])
                                            {{ $docInfo['completed_date']->translatedFormat('d M Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($leadDays !== null)
                                            <span class="status-badge {{ $leadClass }}">{{ $leadDays }} hr</span>
                                        @else
                                            <span class="lt-lead-none">-</span>
                                        @endif
                                    </td>
                                @endforeach

                                <td class="lt-col-action">
                                    <div class="dropdown">
                                        <button class="detail-button"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                data-bs-popper-config='{"strategy":"fixed"}'
                                                aria-expanded="false"
                                                title="Aksi">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end action-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('projects.show', $row['project_id']) }}">
                                                    <i class="bi bi-eye"></i>
                                                    <span>{{ __('Project Details') }}</span>
                                                </a>
                                            </li>
                                            @if($canEditProject)
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('projects.edit', ['project' => $row['project_id'], 'period' => $row['period_id']]) }}">
                                                        <i class="bi bi-pencil-square"></i>
                                                        <span>{{ __('Edit Project') }}</span>
                                                    </a>
                                                </li>
                                            @endif
                                            @if($canEditLeadtime)
                                                <li>
                                                    <button type="button"
                                                            class="dropdown-item js-edit-leadtime-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editLeadtimeModal"
                                                            data-update-url="{{ route('projects.leadtime.update', $row['period_id']) }}"
                                                            data-edit-project-url="{{ route('projects.edit', ['project' => $row['project_id'], 'period' => $row['period_id']]) }}"
                                                            data-project-code="{{ $row['project_code'] }}"
                                                            data-customer-name="{{ $row['customer_name'] }}"
                                                            data-period-number="{{ $row['period_number'] }}"
                                                            data-start-date="{{ $row['start_date'] ? $row['start_date']->format('Y-m-d') : '' }}"
                                                            data-start-date-display="{{ $row['start_date'] ? $row['start_date']->translatedFormat('d M Y') : '-' }}"
                                                            data-end-date-display="{{ $row['end_date'] ? $row['end_date']->translatedFormat('d M Y') : '-' }}"
                                                            data-rr-date="{{ $row['docs']['RR']['completed_date'] ? $row['docs']['RR']['completed_date']->format('Y-m-d') : '' }}"
                                                            data-pa-date="{{ $row['docs']['PA']['completed_date'] ? $row['docs']['PA']['completed_date']->format('Y-m-d') : '' }}"
                                                            data-gi-date="{{ $row['docs']['GI']['completed_date'] ? $row['docs']['GI']['completed_date']->format('Y-m-d') : '' }}"
                                                            data-pi-date="{{ $row['docs']['PI']['completed_date'] ? $row['docs']['PI']['completed_date']->format('Y-m-d') : '' }}">
                                                        <i class="bi bi-calendar2-check"></i>
                                                        <span>{{ __('Edit Upload Dates') }}</span>
                                                    </button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $totalCols }}" class="empty-state">
                                    <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                    {{ __('No matching lead time records found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($stats['total_periods'] > 0)
                        <tfoot>
                            <tr>
                                <td class="lt-col-no"></td>
                                <td class="lt-col-name">{{ __('Total Completed') }}</td>
                                <td colspan="3" class="text-end text-secondary fw-semibold">
                                    {{ $stats['total_periods'] }} {{ __('Projects') }}
                                </td>
                                @foreach($visibleDocs as $code => $def)
                                    @php
                                        $sum = $docSummary[$code];
                                        $pct = $stats['total_periods'] > 0
                                            ? round(($sum['done_count'] / $stats['total_periods']) * 100, 1)
                                            : 0;
                                    @endphp
                                    <td class="text-center lt-group-sep text-success">
                                        {{ $sum['done_count'] }}
                                    </td>
                                    <td class="text-center text-secondary">
                                        {{ number_format($pct, 1) }}%
                                    </td>
                                    <td class="text-center text-secondary">
                                        {{ $sum['measured_count'] }} {{ __('measured') }}
                                    </td>
                                @endforeach
                                <td class="lt-col-action"></td>
                            </tr>
                            <tr class="lt-foot-avg">
                                <td class="lt-col-no"></td>
                                <td class="lt-col-name">{{ __('Average Leadtime') }}</td>
                                <td colspan="3" class="text-end">
                                    {{ __('Overall:') }} {{ $stats['avg_days'] !== null ? number_format($stats['avg_days'], 1) . ' ' . __('days') : '-' }}
                                </td>
                                @foreach($visibleDocs as $code => $def)
                                    @php $sum = $docSummary[$code]; @endphp
                                    <td class="text-center lt-group-sep">{{ __('Avg') }}</td>
                                    <td class="text-center">
                                        @if($sum['min_days'] !== null && $sum['max_days'] !== null)
                                            {{ $sum['min_days'] }}–{{ $sum['max_days'] }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($sum['avg_days'] !== null)
                                            <span class="status-badge {{ $sum['avg_days'] <= 0 ? 'lt-lead-fast' : ($sum['avg_days'] <= 30 ? 'lt-lead-mid' : 'lt-lead-slow') }}">
                                                {{ number_format($sum['avg_days'], 1) }} {{ __('d') }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach
                                <td class="lt-col-action"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            {{-- LEGEND --}}
            <div class="monitoring-legend">
                <span class="legend-title">{{ __('Legend:') }}</span>

                <span class="legend-item">
                    <span class="legend-dot dot-fast"></span>
                    {{ __('<= 0 Days (On Time)') }}
                </span>

                <span class="legend-item">
                    <span class="legend-dot dot-mid"></span>
                    {{ __('1–30 Days') }}
                </span>

                <span class="legend-item">
                    <span class="legend-dot dot-slow"></span>
                    {{ __('> 30 Days') }}
                </span>

                <span class="legend-item">
                    <span class="legend-dot dot-empty"></span>
                    {{ __('No Upload Date') }}
                </span>
            </div>
        </div>

    </div>

</div>

@if($canEditLeadtime)
    <div class="modal fade" id="editLeadtimeModal" tabindex="-1" aria-labelledby="editLeadtimeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <form id="editLeadtimeForm" method="POST" action="">
                    @csrf
                    @method('PUT')

                    <div class="modal-header border-bottom" style="background: #f8fafc;">
                        <div>
                            <h6 class="modal-title fw-bold mb-0" id="editLeadtimeModalLabel" style="color: #1e293b;">
                                {{ __('Edit Document Upload Dates') }}
                            </h6>
                            <div class="small text-secondary mt-1">
                                <span id="ltModalProjectCode" class="project-code me-2">-</span>
                                <span id="ltModalCustomerName" class="fw-semibold text-dark">-</span>
                                <span id="ltModalPeriodBadge" class="meta-tag ms-1">{{ __('Period') }} 1</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 mb-3 rounded-2 border" style="background: #f8fafc; border-color: #dbe3ed !important; font-size: 12px;">
                            <div class="d-flex flex-wrap align-items-center gap-4">
                                <div>
                                    <span class="text-secondary">{{ __('Start Date') }}:</span>
                                    <strong id="ltModalStartDateText" class="text-dark ms-1">-</strong>
                                </div>
                                <div>
                                    <span class="text-secondary">{{ __('End Date') }}:</span>
                                    <strong id="ltModalEndDateText" class="text-dark ms-1">-</strong>
                                </div>
                            </div>
                            @if($canEditProject)
                                <a id="ltModalEditProjectLink" href="#" class="text-decoration-none fw-semibold" style="font-size: 11.5px; color: #1d4ed8;">
                                    <i class="bi bi-pencil-square me-1"></i>{{ __('Edit Project Data') }}
                                </a>
                            @endif
                        </div>

                        <div class="border rounded-2 overflow-hidden" style="border-color: #dbe3ed !important;">
                            <table class="table table-sm lt-modal-table align-middle mb-0" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th>{{ __('Document') }}</th>
                                        <th style="width: 230px;">{{ __('Upload Date') }}</th>
                                        <th class="text-center" style="width: 120px;">{{ __('Leadtime') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($allDocDefs as $code => $def)
                                        <tr>
                                            <td>
                                                <span class="meta-tag me-1">{{ $code }}</span>
                                                <span class="fw-semibold text-dark">{{ $def['name'] }}</span>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="date"
                                                           id="ltInputDoc{{ $code }}"
                                                           name="dates[{{ $code }}]"
                                                           class="form-control js-lt-date-input js-lt-doc-input"
                                                           data-doc-code="{{ $code }}">
                                                    <button type="button"
                                                            class="btn btn-outline-secondary js-lt-clear-btn"
                                                            data-target="ltInputDoc{{ $code }}"
                                                            title="Kosongkan">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span id="ltPreview{{ $code }}" class="status-badge lt-lead-none">-</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer border-top bg-light py-2 px-4">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-check2-circle"></i> {{ __('Save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('ltFilterForm');
        const searchInput = document.getElementById('ltSearchInput');
        const resetBtn = document.getElementById('ltResetBtn');
        const kpiContainer = document.getElementById('ltKpiSummary');
        const tableArea = document.getElementById('ltTableArea');
        const projectCount = document.getElementById('ltProjectCount');
        let debounceTimer = null;
        let activeController = null;

        function syncStickySubHeader() {
            const table = document.getElementById('ltTable');
            if (!table) return;
            const groupRow = table.querySelector('thead tr.lt-head-group');
            const subHeaders = table.querySelectorAll('thead tr.lt-head-sub th');
            if (!groupRow || !subHeaders.length) return;
            const offset = groupRow.getBoundingClientRect().height;
            subHeaders.forEach(function (th) {
                th.style.top = offset + 'px';
            });
        }

        function bindTableSorting() {
            const table = document.getElementById('ltTable');
            if (!table) return;
            const sortButtons = table.querySelectorAll('.sort-button');
            let currentSortColumn = -1;
            let currentSortDirection = 'asc';

            sortButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    const columnIndex = parseInt(this.dataset.colIndex, 10);
                    const sortType = this.dataset.sort;

                    if (currentSortColumn === columnIndex) {
                        currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
                    } else {
                        currentSortColumn = columnIndex;
                        currentSortDirection = 'asc';
                    }

                    const tbody = table.querySelector('tbody');
                    const rows = Array.from(tbody.querySelectorAll('tr')).filter(function (row) {
                        return row.children.length > 1;
                    });

                    rows.sort(function (rowA, rowB) {
                        const cellA = rowA.children[columnIndex];
                        const cellB = rowB.children[columnIndex];
                        const valA = cellA.dataset.sortValue ?? cellA.textContent.trim();
                        const valB = cellB.dataset.sortValue ?? cellB.textContent.trim();

                        const emptyA = valA === '' || valA === '-' || (sortType === 'date' && Number(valA) === 0);
                        const emptyB = valB === '' || valB === '-' || (sortType === 'date' && Number(valB) === 0);

                        if (emptyA && !emptyB) return 1;
                        if (!emptyA && emptyB) return -1;
                        if (emptyA && emptyB) return 0;

                        let cmp = 0;
                        if (sortType === 'number' || sortType === 'date') {
                            cmp = parseFloat(valA) - parseFloat(valB);
                        } else {
                            cmp = String(valA).localeCompare(String(valB), 'id', { numeric: true, sensitivity: 'base' });
                        }

                        return currentSortDirection === 'asc' ? cmp : -cmp;
                    });

                    rows.forEach(function (row) {
                        tbody.appendChild(row);
                    });

                    sortButtons.forEach(function (item) {
                        const idx = parseInt(item.dataset.colIndex, 10);
                        const icon = item.querySelector('.sort-icon');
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

        function buildFilterUrl() {
            const params = new URLSearchParams();
            const formData = new FormData(filterForm);
            for (const [key, value] of formData.entries()) {
                const trimmed = String(value).trim();
                if (trimmed !== '') {
                    params.set(key, trimmed);
                }
            }
            const qs = params.toString();
            return filterForm.action + (qs ? '?' + qs : '');
        }

        function applyFilters() {
            const url = buildFilterUrl();
            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();

            kpiContainer.classList.add('lt-loading');
            tableArea.classList.add('lt-loading');

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: activeController.signal
            })
                .then(function (response) {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.text();
                })
                .then(function (html) {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    const nextKpi = doc.getElementById('ltKpiSummary');
                    const nextTable = doc.getElementById('ltTableArea');
                    const nextCount = doc.getElementById('ltProjectCount');

                    if (nextKpi) kpiContainer.innerHTML = nextKpi.innerHTML;
                    if (nextTable) tableArea.innerHTML = nextTable.innerHTML;
                    if (nextCount && projectCount) projectCount.textContent = nextCount.textContent;

                    window.history.replaceState({}, '', url);
                    syncStickySubHeader();
                    bindTableSorting();
                })
                .catch(function (err) {
                    if (err.name !== 'AbortError') {
                        window.location.href = url;
                    }
                })
                .finally(function () {
                    kpiContainer.classList.remove('lt-loading');
                    tableArea.classList.remove('lt-loading');
                });
        }

        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            applyFilters();
        });

        filterForm.querySelectorAll('.js-lt-auto-filter').forEach(function (el) {
            el.addEventListener('change', applyFilters);
        });

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(applyFilters, 300);
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                filterForm.querySelectorAll('select').forEach(function (el) {
                    el.value = '';
                });
                if (searchInput) {
                    searchInput.value = '';
                }
                applyFilters();
            });
        }

        syncStickySubHeader();
        bindTableSorting();
        window.addEventListener('resize', syncStickySubHeader);

        @if($canEditLeadtime)
            const editForm = document.getElementById('editLeadtimeForm');
            if (editForm) {
                const startDateText = document.getElementById('ltModalStartDateText');
                const endDateText = document.getElementById('ltModalEndDateText');
                const editProjectLink = document.getElementById('ltModalEditProjectLink');
                const docCodes = ['RR', 'PA', 'GI', 'PI'];
                let currentModalStartDate = '';

                function parseIsoDateUtc(val) {
                    if (!val || !/^\d{4}-\d{2}-\d{2}$/.test(val)) {
                        return null;
                    }
                    const parts = val.split('-').map(Number);
                    return Date.UTC(parts[0], parts[1] - 1, parts[2]);
                }

                function refreshLeadtimePreviews() {
                    const startMs = parseIsoDateUtc(currentModalStartDate);

                    docCodes.forEach(function (code) {
                        const input = document.getElementById('ltInputDoc' + code);
                        const badge = document.getElementById('ltPreview' + code);
                        if (!input || !badge) return;

                        const doneMs = parseIsoDateUtc(input.value);
                        badge.className = 'status-badge';

                        if (startMs === null || doneMs === null) {
                            badge.classList.add('lt-lead-none');
                            badge.textContent = '-';
                            return;
                        }

                        const diffDays = Math.round((doneMs - startMs) / 86400000);
                        if (diffDays <= 0) {
                            badge.classList.add('lt-lead-fast');
                        } else if (diffDays <= 30) {
                            badge.classList.add('lt-lead-mid');
                        } else {
                            badge.classList.add('lt-lead-slow');
                        }
                        badge.textContent = diffDays + ' hr';
                    });
                }

                document.addEventListener('click', function (e) {
                    const btn = e.target.closest('.js-edit-leadtime-btn');
                    if (!btn) return;

                    editForm.action = btn.dataset.updateUrl || '';
                    document.getElementById('ltModalProjectCode').textContent = btn.dataset.projectCode || '-';
                    document.getElementById('ltModalCustomerName').textContent = btn.dataset.customerName || '-';
                    document.getElementById('ltModalPeriodBadge').textContent = 'Periode ' + (btn.dataset.periodNumber || '1');

                    currentModalStartDate = btn.dataset.startDate || '';
                    if (startDateText) startDateText.textContent = btn.dataset.startDateDisplay || '-';
                    if (endDateText) endDateText.textContent = btn.dataset.endDateDisplay || '-';
                    if (editProjectLink && btn.dataset.editProjectUrl) {
                        editProjectLink.href = btn.dataset.editProjectUrl;
                    }

                    document.getElementById('ltInputDocRR').value = btn.dataset.rrDate || '';
                    document.getElementById('ltInputDocPA').value = btn.dataset.paDate || '';
                    document.getElementById('ltInputDocGI').value = btn.dataset.giDate || '';
                    document.getElementById('ltInputDocPI').value = btn.dataset.piDate || '';

                    refreshLeadtimePreviews();
                });

                editForm.querySelectorAll('.js-lt-date-input').forEach(function (el) {
                    el.addEventListener('input', refreshLeadtimePreviews);
                    el.addEventListener('change', refreshLeadtimePreviews);
                });

                editForm.querySelectorAll('.js-lt-clear-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const target = document.getElementById(btn.dataset.target);
                        if (target) {
                            target.value = '';
                            refreshLeadtimePreviews();
                        }
                    });
                });
            }
        @endif
    });
</script>
@endpush
