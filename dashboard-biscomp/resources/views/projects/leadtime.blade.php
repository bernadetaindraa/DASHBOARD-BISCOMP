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
    $totalCols = 7 + (count($visibleDocs) * 3);
@endphp

<div class="lt-wrapper">

    @php
        $docCardMeta = [
            'RR' => ['theme' => 'lt-kpi-rr', 'icon' => 'bi-shield-exclamation'],
            'PA' => ['theme' => 'lt-kpi-pa', 'icon' => 'bi-graph-up-arrow'],
            'GI' => ['theme' => 'lt-kpi-gi', 'icon' => 'bi-info-circle-fill'],
            'PI' => ['theme' => 'lt-kpi-pi', 'icon' => 'bi-folder-check'],
        ];
    @endphp
    <div id="ltKpiSummary">
        <div class="row g-3 mb-3">
            @foreach($allDocDefs as $code => $def)
                @php
                    $sum = $docSummary[$code] ?? ['done_count' => 0, 'measured_count' => 0, 'avg_days' => null, 'min_days' => null, 'max_days' => null];
                    $pct = $stats['total_periods'] > 0
                        ? round(($sum['done_count'] / $stats['total_periods']) * 100, 1)
                        : 0;
                    $cardTheme = $docCardMeta[$code]['theme'] ?? 'lt-kpi-rr';
                    $cardIcon = $docCardMeta[$code]['icon'] ?? 'bi-stopwatch';
                @endphp
                <div class="col-xl-3 col-md-6 col-6">
                    <div class="lt-kpi-card {{ $cardTheme }}">
                        <div class="lt-kpi-top">
                            <div>
                                <div class="lt-kpi-label">{{ $def['name'] }} ({{ $code }})</div>
                                <div class="lt-kpi-value-row">
                                    <div class="lt-kpi-value">
                                        {{ $sum['done_count'] }} <span>/ {{ $stats['total_periods'] }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="lt-kpi-icon">
                                <i class="bi {{ $cardIcon }}"></i>
                            </div>
                        </div>

                        <div>
                            <div class="lt-kpi-progress">
                                <div class="lt-kpi-progress-bar" style="width: {{ min(100, max(0, $pct)) }}%;"></div>
                            </div>
                            <div class="lt-kpi-meta">
                                <span>
                                    {{ __('Average:') }}
                                    <strong>{{ $sum['avg_days'] !== null ? number_format($sum['avg_days'], 1) . ' ' . __('days') : '-' }}</strong>
                                    @if($sum['min_days'] !== null && $sum['max_days'] !== null)
                                        <span class="ms-1">({{ $sum['min_days'] }}–{{ $sum['max_days'] }})</span>
                                    @endif
                                </span>
                                <span class="lt-kpi-pct">{{ number_format($pct, 1) }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="content-card monitoring-card">

        @php
            $ltActiveFilterCount = collect(['year', 'month', 'doc_code', 'completion_state', 'status', 'ams_id'])
                ->filter(fn ($key) => request()->filled($key))
                ->count();
        @endphp

        <form id="ltFilterForm" method="GET" action="{{ route('projects.leadtime') }}">

            <div class="lt-header-row">
                <div class="lt-title-group">
                    <h5 class="mb-0">{{ __('Document Lead Time') }}</h5>
                    <span id="ltProjectCount" class="lt-count-text">{{ $stats['total_periods'] }} {{ __('projects') }}</span>
                </div>

                <div class="lt-header-actions">
                    <div class="pi-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               id="ltSearchInput"
                               value="{{ request('search') }}"
                               autocomplete="off"
                               placeholder="{{ __('Search project, code, month, year...') }}">
                    </div>

                    <div class="dropdown">
                        <button type="button"
                                id="ltFilterTriggerBtn"
                                class="bcomp-filter-btn {{ $ltActiveFilterCount > 0 ? 'has-active' : '' }}"
                                data-bs-toggle="dropdown"
                                data-bs-auto-close="outside"
                                aria-expanded="false"
                                title="{{ __('Filter') }}">
                            <i id="ltFilterTriggerIcon" class="bi {{ $ltActiveFilterCount > 0 ? 'bi-funnel-fill' : 'bi-funnel' }}"></i>
                            <span>{{ __('Filter') }}</span>
                            <span id="ltFilterCountBadge" class="bcomp-filter-count {{ $ltActiveFilterCount === 0 ? 'is-zero' : '' }}">
                                {{ $ltActiveFilterCount }}
                            </span>
                        </button>

                        <div class="dropdown-menu dropdown-menu-end pi-popover-menu mt-2">
                            <div class="bcomp-filter-header">
                                <span class="bcomp-filter-title">
                                    <i class="bi bi-funnel text-primary"></i>
                                    {{ __('Filter') }}
                                </span>
                                <button type="button" id="ltResetBtn" class="bcomp-filter-reset-link">
                                    {{ __('Reset') }}
                                </button>
                            </div>

                            <div class="bcomp-filter-grid">
                                <div class="bcomp-filter-field">
                                    <label for="ltFilterYear" class="bcomp-filter-label">{{ __('Year') }}</label>
                                    <select id="ltFilterYear" name="year" data-chip-label="{{ __('Year') }}" class="form-select form-select-sm bcomp-filter-panel-select js-lt-auto-filter">
                                        <option value="">{{ __('All Years Filter') }}</option>
                                        @foreach($years as $yr)
                                            <option value="{{ $yr }}" @selected((string) request('year') === (string) $yr)>{{ $yr }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="bcomp-filter-field">
                                    <label for="ltFilterMonth" class="bcomp-filter-label">{{ __('Month') }}</label>
                                    <select id="ltFilterMonth" name="month" data-chip-label="{{ __('Month') }}" class="form-select form-select-sm bcomp-filter-panel-select js-lt-auto-filter">
                                        <option value="">{{ __('All Months') }}</option>
                                        @foreach($monthNames as $mNum => $mLabel)
                                            <option value="{{ $mNum }}" @selected((string) request('month') === (string) $mNum)>{{ $mLabel }}</option>
                                        @endforeach
                                        <option value="none" @selected(request('month') === 'none')>{{ __('No Date Yet') }}</option>
                                    </select>
                                </div>

                                <div class="bcomp-filter-field">
                                    <label for="ltFilterDoc" class="bcomp-filter-label">{{ __('Document') }}</label>
                                    <select id="ltFilterDoc" name="doc_code" data-chip-label="{{ __('Document') }}" class="form-select form-select-sm bcomp-filter-panel-select js-lt-auto-filter">
                                        <option value="">{{ __('All Documents') }}</option>
                                        @foreach($allDocDefs as $code => $def)
                                            <option value="{{ $code }}" @selected(strtoupper((string) request('doc_code')) === $code)>
                                                {{ $def['name'] }} ({{ $code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="bcomp-filter-field">
                                    <label for="ltFilterStatus" class="bcomp-filter-label">{{ __('Compliance') }}</label>
                                    <select id="ltFilterStatus" name="completion_state" data-chip-label="{{ __('Compliance') }}" class="form-select form-select-sm bcomp-filter-panel-select js-lt-auto-filter">
                                        <option value="">{{ __('All Status') }}</option>
                                        <option value="complete" @selected(request('completion_state') === 'complete')>{{ __('Complete') }}</option>
                                        <option value="incomplete" @selected(request('completion_state') === 'incomplete')>{{ __('Incomplete') }}</option>
                                    </select>
                                </div>

                                <div class="bcomp-filter-field">
                                    <label for="ltFilterProjectStatus" class="bcomp-filter-label">{{ __('Project Status') }}</label>
                                    <select id="ltFilterProjectStatus" name="status" data-chip-label="{{ __('Project Status') }}" class="form-select form-select-sm bcomp-filter-panel-select js-lt-auto-filter">
                                        <option value="">{{ __('All Status') }}</option>
                                        <option value="active" @selected(request('status') === 'active')>{{ __('Active') }}</option>
                                        <option value="inactive" @selected(request('status') === 'inactive')>{{ __('Inactive') }}</option>
                                    </select>
                                </div>

                                <div class="bcomp-filter-field">
                                    <label for="ltFilterAms" class="bcomp-filter-label">{{ __('AMS') }}</label>
                                    <select id="ltFilterAms" name="ams_id" data-chip-label="{{ __('AMS') }}" class="form-select form-select-sm bcomp-filter-panel-select js-lt-auto-filter">
                                        <option value="">{{ __('All AMS') }}</option>
                                        @foreach($amsUsers as $ams)
                                            <option value="{{ $ams->id }}" @selected((string) request('ams_id') === (string) $ams->id)>{{ $ams->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="ltActiveFilterBar" class="lt-active-chips-bar {{ $ltActiveFilterCount === 0 ? 'd-none' : '' }}"></div>
        </form>

        <div class="lt-freeze-bar">
            <div class="freeze-controls">
                <span>{{ __('Freeze Panes:') }}</span>
                <button type="button" id="ltFreezeMinus" title="-">
                    <i class="bi bi-dash"></i>
                </button>
                <span class="freeze-count" id="ltFreezeCount">2 cols</span>
                <button type="button" id="ltFreezePlus" title="+">
                    <i class="bi bi-plus"></i>
                </button>
            </div>

            <div class="table-options">
                <label>
                    <input type="checkbox" id="ltFreezeActions" checked>
                    {{ __('Freeze Actions (Right)') }}
                </label>
                <label>
                    <input type="checkbox" id="ltStickyHeader" checked>
                    {{ __('Sticky Header') }}
                </label>
                <label>
                    <input type="checkbox" id="ltScrollBox" checked>
                    {{ __('Scroll Box (Max 75vh)') }}
                </label>
            </div>
        </div>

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
                            <th rowspan="2" class="text-center" style="min-width: 100px;">
                                <button type="button" class="sort-button justify-content-center" data-col-index="5" data-sort="text">
                                    {{ __('Project Status') }} <i class="bi bi-arrow-down-up sort-icon"></i>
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
                                    @if($row['period_number'] > 1 || $row['ams_name'])
                                        <div class="customer-meta">
                                            @if($row['period_number'] > 1)
                                                <span class="meta-tag">P{{ $row['period_number'] }}</span>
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

                                @php
                                    $isPeriodActive = ($row['period_status'] ?? 'active') === 'active';
                                @endphp
                                <td class="text-center" data-sort-value="{{ $isPeriodActive ? 'active' : 'inactive' }}">
                                    <span class="status-pill {{ $isPeriodActive ? 'status-pill-active' : 'status-pill-inactive' }}">
                                        {{ $isPeriodActive ? __('Active') : __('Inactive') }}
                                    </span>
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
                                                    <span>{{ __('View') }}</span>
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
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-end text-secondary fw-semibold">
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
                                <td></td>
                                <td></td>
                                <td class="text-end">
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
        const filterTriggerBtn = document.getElementById('ltFilterTriggerBtn');
        const filterTriggerIcon = document.getElementById('ltFilterTriggerIcon');
        const filterCountBadge = document.getElementById('ltFilterCountBadge');
        const activeFilterBar = document.getElementById('ltActiveFilterBar');
        const kpiContainer = document.getElementById('ltKpiSummary');
        const tableArea = document.getElementById('ltTableArea');
        const projectCount = document.getElementById('ltProjectCount');
        const resetLabel = @json(__('Reset'));
        let debounceTimer = null;
        let activeController = null;

        function resetAllFilters() {
            filterForm.querySelectorAll('select.js-lt-auto-filter').forEach(function (el) {
                el.value = '';
            });
            if (searchInput) {
                searchInput.value = '';
            }
            applyFilters();
        }

        function syncFilterUi() {
            const selects = filterForm.querySelectorAll('select.js-lt-auto-filter');
            const activeItems = [];

            selects.forEach(function (sel) {
                if (sel.value !== '') {
                    const selectedOpt = sel.options[sel.selectedIndex];
                    activeItems.push({
                        select: sel,
                        label: sel.dataset.chipLabel || sel.name,
                        text: selectedOpt ? selectedOpt.textContent.trim() : sel.value
                    });
                }
            });

            const count = activeItems.length;

            if (filterCountBadge) {
                filterCountBadge.textContent = String(count);
                filterCountBadge.classList.toggle('is-zero', count === 0);
            }
            if (filterTriggerBtn) {
                filterTriggerBtn.classList.toggle('has-active', count > 0);
            }
            if (filterTriggerIcon) {
                filterTriggerIcon.className = count > 0 ? 'bi bi-funnel-fill' : 'bi bi-funnel';
            }

            if (activeFilterBar) {
                activeFilterBar.innerHTML = '';
                activeFilterBar.classList.toggle('d-none', count === 0);

                activeItems.forEach(function (item) {
                    const chip = document.createElement('span');
                    chip.className = 'pi-filter-chip';

                    const textSpan = document.createElement('span');
                    textSpan.textContent = item.label + ': ' + item.text;

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'pi-filter-chip-remove';
                    removeBtn.setAttribute('aria-label', resetLabel);
                    removeBtn.innerHTML = '<i class="bi bi-x"></i>';
                    removeBtn.addEventListener('click', function () {
                        item.select.value = '';
                        applyFilters();
                    });

                    chip.appendChild(textSpan);
                    chip.appendChild(removeBtn);
                    activeFilterBar.appendChild(chip);
                });

                if (count > 0) {
                    const clearAllBtn = document.createElement('button');
                    clearAllBtn.type = 'button';
                    clearAllBtn.className = 'bcomp-filter-reset-link ms-1';
                    clearAllBtn.textContent = resetLabel;
                    clearAllBtn.addEventListener('click', resetAllFilters);
                    activeFilterBar.appendChild(clearAllBtn);
                }
            }
        }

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

                    applyLtFreezeColumns();
                    applyLtFreezeAction();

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
            syncFilterUi();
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
                    applyLtTableState();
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
            if (filterTriggerBtn && window.bootstrap && window.bootstrap.Dropdown) {
                const instance = window.bootstrap.Dropdown.getInstance(filterTriggerBtn);
                if (instance) instance.hide();
            }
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
                resetAllFilters();
            });
        }

        syncFilterUi();

        const freezeMinus = document.getElementById('ltFreezeMinus');
        const freezePlus = document.getElementById('ltFreezePlus');
        const freezeCount = document.getElementById('ltFreezeCount');
        const freezeActions = document.getElementById('ltFreezeActions');
        const stickyHeader = document.getElementById('ltStickyHeader');
        const scrollBox = document.getElementById('ltScrollBox');

        let ltFrozenColumns = 2;

        function applyLtFreezeColumns() {
            const table = tableArea.querySelector('#ltTable');
            if (!table) return;

            const groupHeaders = table.querySelectorAll('thead tr.lt-head-group th');
            const bodyRows = table.querySelectorAll('tbody tr');
            const footRows = table.querySelectorAll('tfoot tr');

            table.querySelectorAll('.sticky-col, .sticky-col-last').forEach(function (cell) {
                cell.classList.remove('sticky-col', 'sticky-col-last');
                cell.style.left = '';
            });

            let left = 0;
            const maxCols = Math.min(ltFrozenColumns, 6);

            for (let i = 0; i < maxCols; i++) {
                const header = groupHeaders[i];
                if (!header) break;

                const width = header.getBoundingClientRect().width;
                const isLast = i === maxCols - 1;

                header.classList.add('sticky-col');
                header.style.left = left + 'px';
                if (isLast) header.classList.add('sticky-col-last');

                bodyRows.forEach(function (row) {
                    if (row.children.length <= 1) return;
                    const cell = row.children[i];
                    if (!cell) return;
                    cell.classList.add('sticky-col');
                    cell.style.left = left + 'px';
                    if (isLast) cell.classList.add('sticky-col-last');
                });

                footRows.forEach(function (row) {
                    if (row.children.length <= 1) return;
                    const cell = row.children[i];
                    if (!cell) return;
                    cell.classList.add('sticky-col');
                    cell.style.left = left + 'px';
                    if (isLast) cell.classList.add('sticky-col-last');
                });

                left += width;
            }

            if (freezeCount) {
                freezeCount.textContent = ltFrozenColumns + ' cols';
            }
        }

        function applyLtFreezeAction() {
            const table = tableArea.querySelector('#ltTable');
            if (!table || !freezeActions) return;
            table.querySelectorAll('.lt-col-action').forEach(function (cell) {
                cell.classList.toggle('sticky-action', freezeActions.checked);
            });
        }

        function applyLtStickyHeader() {
            const table = tableArea.querySelector('#ltTable');
            if (!table || !stickyHeader) return;
            const isSticky = stickyHeader.checked;
            table.querySelectorAll('thead th').forEach(function (th) {
                th.style.position = isSticky ? 'sticky' : 'static';
                if (!isSticky) th.style.top = '';
            });
            if (isSticky) {
                syncStickySubHeader();
            }
            applyLtFreezeColumns();
            applyLtFreezeAction();
        }

        function applyLtScrollBox() {
            const wrapper = tableArea.querySelector('.monitoring-table-wrapper');
            if (!wrapper || !scrollBox) return;
            wrapper.style.maxHeight = scrollBox.checked ? '75vh' : 'none';
            wrapper.style.overflow = scrollBox.checked ? 'auto' : 'visible';
        }

        function applyLtTableState() {
            applyLtScrollBox();
            applyLtStickyHeader();
        }

        freezeMinus?.addEventListener('click', function () {
            ltFrozenColumns = Math.max(0, ltFrozenColumns - 1);
            applyLtFreezeColumns();
        });

        freezePlus?.addEventListener('click', function () {
            ltFrozenColumns = Math.min(6, ltFrozenColumns + 1);
            applyLtFreezeColumns();
        });

        freezeActions?.addEventListener('change', applyLtFreezeAction);
        stickyHeader?.addEventListener('change', applyLtStickyHeader);
        scrollBox?.addEventListener('change', applyLtScrollBox);

        applyLtTableState();
        bindTableSorting();
        window.addEventListener('resize', function () {
            syncStickySubHeader();
            applyLtFreezeColumns();
        });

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
