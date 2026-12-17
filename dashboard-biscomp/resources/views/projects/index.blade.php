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
            <a href="{{ route('reports.annual.export', request()->only(['year', 'group'])) }}"
               target="_blank"
               rel="noopener"
               class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>{{ __('Annual Report') }}</span>
            </a>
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

        @php
            $piActiveChips = [];
            $piQueryBase = request()->except(['page']);

            if (request()->filled('year')) {
                $piActiveChips[] = [
                    'label' => __('Year') . ': ' . request('year'),
                    'remove_url' => route('projects.index', collect($piQueryBase)->except('year')->all()),
                ];
            }
            if (request()->filled('group')) {
                $piActiveChips[] = [
                    'label' => __('Group') . ': ' . request('group'),
                    'remove_url' => route('projects.index', collect($piQueryBase)->except('group')->all()),
                ];
            }
            if (request()->filled('ams_user_id')) {
                $amsLabel = request('ams_user_id') === 'unassigned'
                    ? __('Unassigned')
                    : ($amsUsers->firstWhere('id', (int) request('ams_user_id'))?->name ?? request('ams_user_id'));
                $piActiveChips[] = [
                    'label' => __('AMS') . ': ' . $amsLabel,
                    'remove_url' => route('projects.index', collect($piQueryBase)->except('ams_user_id')->all()),
                ];
            }
            if (request()->filled('status')) {
                $statusLabel = request('status') === 'active' ? __('Active') : __('Inactive');
                $piActiveChips[] = [
                    'label' => __('Status') . ': ' . $statusLabel,
                    'remove_url' => route('projects.index', collect($piQueryBase)->except('status')->all()),
                ];
            }
            if (request()->filled('compliance')) {
                $compLabel = request('compliance') === 'complete' ? __('Complete') : __('Incomplete');
                $piActiveChips[] = [
                    'label' => __('Compliance') . ': ' . $compLabel,
                    'remove_url' => route('projects.index', collect($piQueryBase)->except('compliance')->all()),
                ];
            }
        @endphp

        <form method="GET" action="{{ route('projects.index') }}" id="projectSearchForm" class="pi-toolbar">
            <input type="hidden" name="per_page" value="{{ request('per_page', $perPage ?? 15) }}" id="projectSearchPerPage">

            <div class="pi-toolbar-left">
                @if(count($piActiveChips) > 0)
                    <div class="bcomp-active-chips">
                        @foreach($piActiveChips as $chip)
                            <span class="pi-filter-chip">
                                <span>{{ $chip['label'] }}</span>
                                <a href="{{ $chip['remove_url'] }}" class="pi-filter-chip-remove" title="{{ __('Reset') }}" aria-label="{{ __('Reset') }}">
                                    <i class="bi bi-x"></i>
                                </a>
                            </span>
                        @endforeach
                        <a href="{{ route('projects.index', array_filter(['per_page' => request('per_page', $perPage ?? 15), 'search' => request('search')])) }}"
                           class="bcomp-filter-reset-link ms-1">
                            {{ __('Reset') }}
                        </a>
                    </div>
                @endif
            </div>

            <div class="pi-toolbar-right flex-wrap justify-content-end">
                <div class="pi-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           name="search"
                           id="projectSearchInput"
                           value="{{ request('search') }}"
                           autocomplete="off"
                           placeholder="{{ __('Search') }}...">
                </div>

                <div class="dropdown">
                    <button type="button"
                            class="bcomp-filter-btn {{ ($activeFilterCount ?? 0) > 0 ? 'has-active' : '' }}"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                            aria-expanded="false"
                            title="{{ __('Filter Projects') }}">
                        <i class="bi {{ ($activeFilterCount ?? 0) > 0 ? 'bi-funnel-fill' : 'bi-funnel' }}"></i>
                        <span>{{ __('Filter') }}</span>
                        <span class="bcomp-filter-count {{ ($activeFilterCount ?? 0) === 0 ? 'is-zero' : '' }}">
                            {{ $activeFilterCount ?? 0 }}
                        </span>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end pi-popover-menu mt-2">
                        <div class="bcomp-filter-header">
                            <span class="bcomp-filter-title">
                                <i class="bi bi-funnel text-primary"></i>
                                {{ __('Filter Projects') }}
                            </span>
                            @if(($activeFilterCount ?? 0) > 0 || request()->filled('search'))
                                <a href="{{ route('projects.index', ['per_page' => request('per_page', $perPage ?? 15)]) }}"
                                   class="bcomp-filter-reset-link">
                                    {{ __('Reset') }}
                                </a>
                            @endif
                        </div>

                        <div class="bcomp-filter-grid">
                            <div class="bcomp-filter-field">
                                <label for="piFilterYear" class="bcomp-filter-label">{{ __('Year') }}</label>
                                <select id="piFilterYear" name="year" class="form-select form-select-sm bcomp-filter-panel-select" onchange="this.form.submit()">
                                    <option value="">{{ __('All Years') }}</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" {{ (string) request('year') === (string) $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bcomp-filter-field">
                                <label for="piFilterGroup" class="bcomp-filter-label">{{ __('Group') }}</label>
                                <select id="piFilterGroup" name="group" class="form-select form-select-sm bcomp-filter-panel-select" onchange="this.form.submit()">
                                    <option value="">{{ __('All Groups') }}</option>
                                    @foreach($groups as $grp)
                                        <option value="{{ $grp }}" {{ request('group') === $grp ? 'selected' : '' }}>
                                            {{ $grp }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bcomp-filter-field">
                                <label for="piFilterStatus" class="bcomp-filter-label">{{ __('Project Status') }}</label>
                                <select id="piFilterStatus" name="status" class="form-select form-select-sm bcomp-filter-panel-select" onchange="this.form.submit()">
                                    <option value="">{{ __('All Status') }}</option>
                                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                                </select>
                            </div>

                            <div class="bcomp-filter-field">
                                <label for="piFilterCompliance" class="bcomp-filter-label">{{ __('Compliance') }}</label>
                                <select id="piFilterCompliance" name="compliance" class="form-select form-select-sm bcomp-filter-panel-select" onchange="this.form.submit()">
                                    <option value="">{{ __('All') }}</option>
                                    <option value="complete" {{ request('compliance') === 'complete' ? 'selected' : '' }}>{{ __('Complete') }} (100%)</option>
                                    <option value="incomplete" {{ request('compliance') === 'incomplete' ? 'selected' : '' }}>{{ __('Incomplete') }} (&lt;100%)</option>
                                </select>
                            </div>

                            <div class="bcomp-filter-field is-full">
                                <label for="piFilterAms" class="bcomp-filter-label">{{ __('AMS') }}</label>
                                <select id="piFilterAms" name="ams_user_id" class="form-select form-select-sm bcomp-filter-panel-select" onchange="this.form.submit()">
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
                        </div>
                    </div>
                </div>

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

                            @php
                                $canChecklist = (bool) ($permissions['checklist_toggle'] ?? false);
                                $canQuickVerify = (bool) ($permissions['verify'] ?? false);
                            @endphp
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
                                    $evidence = $doc?->currentEvidence;
                                    $hasFile = $evidence && (!empty($evidence->file_path) || !empty($evidence->external_url));
                                    $previewUrl = ($project && $hasFile) ? route('projects.evidences.preview', [$project, $evidence]) : '';
                                    $fileName = $evidence?->original_file_name
                                        ?: ($evidence?->file_path ? basename($evidence->file_path) : ($evidence?->external_url ? 'External Link' : '-'));
                                    $uploaderName = $evidence?->uploader?->name ?? '-';
                                    $uploadedAt = $evidence?->uploaded_at ?? $evidence?->created_at;
                                    $latestNote = $evidence?->verifications?->sortByDesc('id')->first()?->notes ?? '';

                                    [$statusClass, $statusIcon, $statusLabel] = match ($status) {
                                        'verified' => ['document-verified', 'bi-check-lg', __('Verified')],
                                        'pending' => ['document-pending', 'bi-hourglass-split', __('Pending')],
                                        'rejected' => ['document-rejected', 'bi-x-lg', __('Rejected')],
                                        default => ['document-empty', 'bi-dash', __('Not Uploaded')],
                                    };
                                @endphp
                                <td class="col-doc-{{ $docCode }} text-center" data-sort-value="{{ $statusOrder }}">
                                    @if($hasFile && $project && $doc)
                                        @if($canQuickVerify)
                                            <button type="button"
                                                    class="document-status document-status-btn {{ $statusClass }} has-file js-pi-review-doc"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#piQuickReviewModal"
                                                    data-verify-url="{{ route('projects.documents.verify', [$project, $doc]) }}"
                                                    data-project-code="{{ $project->project_code }}"
                                                    data-customer-name="{{ $project->customer_name }}"
                                                    data-period-label="P{{ $period->period_number }}"
                                                    data-doc-name="{{ $doc->documentType?->name ?? $docLabel }}"
                                                    data-doc-unit="{{ $doc->documentType?->responsible_unit_code ?? '-' }}"
                                                    data-status="{{ $status }}"
                                                    data-status-label="{{ $statusLabel }}"
                                                    data-file-name="{{ $fileName }}"
                                                    data-uploader="{{ $uploaderName }}"
                                                    data-uploaded-at="{{ $uploadedAt ? $uploadedAt->format('d M Y, H:i') : '-' }}"
                                                    data-preview-url="{{ $previewUrl }}"
                                                    data-latest-note="{{ $latestNote }}"
                                                    title="{{ $statusLabel }} — {{ __('Click to verify or reject file') }}">
                                                <i class="bi {{ $statusIcon }}"></i>
                                                <span class="doc-file-dot" aria-hidden="true"></span>
                                            </button>
                                        @else
                                            <a href="{{ $previewUrl }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="document-status document-status-btn {{ $statusClass }} has-file"
                                               title="{{ $statusLabel }} — {{ $fileName }}">
                                                <i class="bi {{ $statusIcon }}"></i>
                                                <span class="doc-file-dot" aria-hidden="true"></span>
                                            </a>
                                        @endif
                                    @elseif($canChecklist && $project && $doc)
                                        @php $isCheckedDoc = $status === 'verified'; @endphp
                                        <button type="button"
                                                class="document-status document-status-btn {{ $isCheckedDoc ? 'document-verified' : 'document-empty' }} is-checkable js-pi-toggle-checklist"
                                                data-url="{{ route('projects.documents.checklist', [$project, $doc]) }}"
                                                data-checked="{{ $isCheckedDoc ? '1' : '0' }}"
                                                data-period-id="{{ $period->id }}"
                                                title="{{ $isCheckedDoc ? __('Uncheck verification') : __('Check to verify') }}"
                                                aria-label="{{ $isCheckedDoc ? __('Uncheck verification') : __('Check to verify') }}">
                                            <i class="bi {{ $isCheckedDoc ? 'bi-check-lg' : 'bi-dash' }}"></i>
                                        </button>
                                    @else
                                        <span class="document-status {{ $statusClass }}" title="{{ $statusLabel }}">
                                            <i class="bi {{ $statusIcon }}"></i>
                                        </span>
                                    @endif
                                </td>
                            @endforeach

                            <td class="col-compliance text-center" data-sort-value="{{ $percentage }}" data-period-compliance="{{ $period->id }}">
                                <div class="compliance-cell">
                                    <span class="js-compliance-pct">{{ $percentage }}%</span>
                                    <div class="compliance-progress">
                                        <div class="compliance-progress-bar js-compliance-bar" style="width: {{ $percentage }}%;"></div>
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

                                            @if($permissions['delete'] ?? false)
                                                @if(!($permissions['edit'] ?? false))
                                                    <li><hr class="dropdown-divider my-1"></li>
                                                @endif
                                                <li>
                                                    <button type="button"
                                                            class="dropdown-item text-danger js-confirm-action"
                                                            data-confirm-url="{{ route('projects.destroy', $project) }}"
                                                            data-confirm-method="DELETE"
                                                            data-confirm-title="{{ __('Delete Project') }}"
                                                            data-confirm-icon="bi-trash3 text-danger"
                                                            data-confirm-message="{{ __('Are you sure you want to permanently delete this project along with all its periods and documents? This action cannot be undone.') }}"
                                                            data-confirm-subject="{{ $project->project_code }}"
                                                            data-confirm-subtext="{{ $project->customer_name }}"
                                                            data-confirm-btn-text="{{ __('Delete Project') }}"
                                                            data-confirm-btn-class="btn-danger"
                                                            data-confirm-btn-icon="bi-trash3">
                                                        <i class="bi bi-trash3 text-danger"></i>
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

        <div class="pi-footer-legend">
            <span class="fw-bold text-dark">{{ __('Legend:') }}</span>
            <span><span class="legend-dot dot-verified"></span>{{ __('Verified') }}</span>
            <span><span class="legend-dot dot-pending"></span>{{ __('Pending') }}</span>
            <span><span class="legend-dot dot-rejected"></span>{{ __('Rejected') }}</span>
            <span><span class="legend-dot dot-empty"></span>{{ __('Not Uploaded') }}</span>
            <span><span class="legend-dot dot-file-indicator"></span>{{ __('File Uploaded (Verify / Reject)') }}</span>
        </div>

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

@if($permissions['verify'] ?? false)
    <div class="modal fade" id="piQuickReviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form id="piQuickReviewForm" action="" method="POST">
                    @csrf
                    <input type="hidden" name="redirect_to" value="projects.index">
                    <input type="hidden" name="status" id="piReviewStatusInput" value="verified">

                    <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                        <div class="min-w-0">
                            <h6 class="modal-title fw-bold mb-0 text-truncate" id="piReviewDocTitle" style="color: var(--brand-navy); font-size: 14px;">
                                {{ __('Document Verification') }}
                            </h6>
                            <div class="text-secondary mt-1" id="piReviewSubtitle" style="font-size: 11.5px;">-</div>
                        </div>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                    </div>

                    <div class="modal-body px-4 py-3" style="font-size: 12px;">
                        <div class="p-2.5 px-3 py-2 mb-3 rounded-3 border d-flex align-items-center justify-content-between gap-2" style="background: #F8FAFC;">
                            <div class="min-w-0">
                                <div class="fw-semibold text-dark text-truncate" id="piReviewFileName" style="font-size: 12px;">-</div>
                                <div class="text-secondary text-truncate" id="piReviewFileMeta" style="font-size: 11px;">-</div>
                            </div>
                            <a href="#" id="piReviewFileLink" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary flex-shrink-0" style="font-size: 11.5px;">
                                <i class="bi bi-box-arrow-up-right"></i> {{ __('View File') }}
                            </a>
                        </div>

                        <div id="piReviewPrevNoteBox" class="p-2 px-3 mb-3 rounded-2 border d-none" style="background: #FEF2F2; border-color: #FECACA !important; font-size: 11.5px; color: #991B1B;">
                            <span class="fw-semibold">{{ __('Notes') }}:</span> <span id="piReviewPrevNoteText"></span>
                        </div>

                        <div>
                            <label for="piReviewNotesInput" class="form-label fw-semibold text-secondary mb-1">
                                {{ __('Notes') }}
                                <span class="fw-normal text-muted" style="font-size: 11px;">({{ __('required if rejected') }})</span>
                            </label>
                            <textarea name="notes"
                                      id="piReviewNotesInput"
                                      rows="2"
                                      class="form-control form-control-sm"
                                      placeholder="{{ __('Optional notes...') }}"></textarea>
                            <div id="piReviewNotesError" class="text-danger mt-1 d-none" style="font-size: 11px;">
                                {{ __('Revision notes are required when a document is rejected.') }}
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top py-2 px-4 d-flex justify-content-between" style="background: #F8FAFC;">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <div class="d-flex gap-2">
                            <button type="button" id="piReviewRejectBtn" class="btn btn-sm btn-danger">
                                <i class="bi bi-x-circle"></i> {{ __('Reject') }}
                            </button>
                            <button type="button" id="piReviewApproveBtn" class="btn btn-sm btn-success">
                                <i class="bi bi-patch-check"></i> {{ __('Verify') }}
                            </button>
                        </div>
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

    applyStickyHeader();

    window.addEventListener('resize', function () {
        applyFreezeColumns();
    });

    function showQuickToast(message, type) {
        let stack = document.querySelector('.bcomp-toast-stack');
        if (!stack) {
            stack = document.createElement('div');
            stack.className = 'bcomp-toast-stack';
            stack.setAttribute('aria-live', 'polite');
            stack.setAttribute('aria-atomic', 'true');
            document.body.appendChild(stack);
        }

        const isError = type === 'error';
        const duration = isError ? 3400 : 2400;
        const alertEl = document.createElement('div');
        alertEl.className = 'alert ' + (isError ? 'alert-danger' : 'alert-success') + ' bcomp-auto-alert d-flex align-items-center gap-2';
        alertEl.setAttribute('role', 'alert');
        alertEl.style.setProperty('--alert-duration', duration + 'ms');

        const icon = document.createElement('i');
        icon.className = (isError ? 'bi bi-exclamation-circle-fill' : 'bi bi-check-circle-fill') + ' flex-shrink-0';
        icon.style.fontSize = '14px';

        const textEl = document.createElement('div');
        textEl.className = 'flex-grow-1';
        textEl.textContent = message;

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'alert-close-btn';
        closeBtn.setAttribute('aria-label', @json(__('Close')));
        closeBtn.innerHTML = '<i class="bi bi-x-lg"></i>';

        const track = document.createElement('div');
        track.className = 'alert-countdown-track';
        track.innerHTML = '<div class="alert-countdown-fill"></div>';

        alertEl.appendChild(icon);
        alertEl.appendChild(textEl);
        alertEl.appendChild(closeBtn);
        alertEl.appendChild(track);
        stack.appendChild(alertEl);

        let remaining = duration;
        let startedAt = Date.now();
        let dismissed = false;
        let timerId = null;

        function dismiss() {
            if (dismissed) return;
            dismissed = true;
            clearTimeout(timerId);
            alertEl.classList.add('is-dismissing');
            setTimeout(function () { alertEl.remove(); }, 280);
        }

        function start() {
            if (dismissed) return;
            startedAt = Date.now();
            alertEl.classList.remove('is-paused');
            timerId = setTimeout(dismiss, remaining);
        }

        function pause() {
            if (dismissed) return;
            clearTimeout(timerId);
            remaining = Math.max(0, remaining - (Date.now() - startedAt));
            alertEl.classList.add('is-paused');
        }

        alertEl.addEventListener('mouseenter', pause);
        alertEl.addEventListener('mouseleave', start);
        closeBtn.addEventListener('click', dismiss);
        start();
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const checkTitle = @json(__('Check to verify'));
    const uncheckTitle = @json(__('Uncheck verification'));

    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.js-pi-toggle-checklist');
        if (!btn || btn.disabled) return;

        const url = btn.dataset.url;
        if (!url) return;

        const currentlyChecked = btn.dataset.checked === '1';
        const nextChecked = !currentlyChecked;

        btn.disabled = true;
        btn.classList.add('is-loading');

        try {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ checked: nextChecked }),
            });

            const data = await res.json().catch(function () { return {}; });

            if (!res.ok || !data.ok) {
                showQuickToast(data.message || @json(__('Failed to update checklist.')), 'error');
                return;
            }

            const isVerified = Boolean(data.checked);
            btn.dataset.checked = isVerified ? '1' : '0';
            btn.classList.toggle('document-verified', isVerified);
            btn.classList.toggle('document-empty', !isVerified);
            btn.title = isVerified ? uncheckTitle : checkTitle;
            btn.setAttribute('aria-label', isVerified ? uncheckTitle : checkTitle);
            btn.innerHTML = '<i class="bi ' + (isVerified ? 'bi-check-lg' : 'bi-dash') + '"></i>';

            const td = btn.closest('td');
            if (td) {
                td.dataset.sortValue = isVerified ? '3' : '0';
            }

            const periodId = btn.dataset.periodId;
            if (periodId && typeof data.compliance_percentage === 'number') {
                const compTd = document.querySelector('td[data-period-compliance="' + periodId + '"]');
                if (compTd) {
                    compTd.dataset.sortValue = String(data.compliance_percentage);
                    const pctEl = compTd.querySelector('.js-compliance-pct');
                    const barEl = compTd.querySelector('.js-compliance-bar');
                    if (pctEl) pctEl.textContent = data.compliance_percentage + '%';
                    if (barEl) barEl.style.width = data.compliance_percentage + '%';
                }
            }

            if (data.message) {
                showQuickToast(data.message, 'success');
            }
        } catch (err) {
            showQuickToast(@json(__('Failed to update checklist.')), 'error');
        } finally {
            btn.disabled = false;
            btn.classList.remove('is-loading');
        }
    });

    const reviewForm = document.getElementById('piQuickReviewForm');
    const reviewStatusInput = document.getElementById('piReviewStatusInput');
    const reviewDocTitle = document.getElementById('piReviewDocTitle');
    const reviewSubtitle = document.getElementById('piReviewSubtitle');
    const reviewFileName = document.getElementById('piReviewFileName');
    const reviewFileMeta = document.getElementById('piReviewFileMeta');
    const reviewFileLink = document.getElementById('piReviewFileLink');
    const reviewPrevNoteBox = document.getElementById('piReviewPrevNoteBox');
    const reviewPrevNoteText = document.getElementById('piReviewPrevNoteText');
    const reviewNotesInput = document.getElementById('piReviewNotesInput');
    const reviewNotesError = document.getElementById('piReviewNotesError');
    const reviewApproveBtn = document.getElementById('piReviewApproveBtn');
    const reviewRejectBtn = document.getElementById('piReviewRejectBtn');

    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('.js-pi-review-doc');
        if (!trigger || !reviewForm) return;

        const d = trigger.dataset;
        reviewForm.action = d.verifyUrl || '';
        if (reviewDocTitle) reviewDocTitle.textContent = (d.docName || '-') + ' (' + (d.docUnit || '-') + ')';
        if (reviewSubtitle) reviewSubtitle.textContent = (d.projectCode || '-') + ' • ' + (d.periodLabel || '') + ' • ' + (d.customerName || '-') + ' • ' + (d.statusLabel || '');
        if (reviewFileName) reviewFileName.textContent = d.fileName || '-';
        if (reviewFileMeta) reviewFileMeta.textContent = (d.uploader || '-') + ' • ' + (d.uploadedAt || '-');
        if (reviewFileLink) reviewFileLink.href = d.previewUrl || '#';

        if (reviewPrevNoteBox && reviewPrevNoteText) {
            if (d.latestNote && d.latestNote.trim() !== '') {
                reviewPrevNoteText.textContent = d.latestNote;
                reviewPrevNoteBox.classList.remove('d-none');
            } else {
                reviewPrevNoteBox.classList.add('d-none');
            }
        }

        if (reviewNotesInput) reviewNotesInput.value = '';
        if (reviewNotesError) reviewNotesError.classList.add('d-none');
    });

    if (reviewApproveBtn && reviewForm && reviewStatusInput) {
        reviewApproveBtn.addEventListener('click', function () {
            if (reviewNotesError) reviewNotesError.classList.add('d-none');
            reviewStatusInput.value = 'verified';
            reviewForm.submit();
        });
    }

    if (reviewRejectBtn && reviewForm && reviewStatusInput && reviewNotesInput) {
        reviewRejectBtn.addEventListener('click', function () {
            if (reviewNotesInput.value.trim() === '') {
                if (reviewNotesError) reviewNotesError.classList.remove('d-none');
                reviewNotesInput.focus();
                return;
            }
            if (reviewNotesError) reviewNotesError.classList.add('d-none');
            reviewStatusInput.value = 'rejected';
            reviewForm.submit();
        });
    }
});
</script>
@endpush
