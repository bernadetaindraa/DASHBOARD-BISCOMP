@extends('layouts.app')

@section('title', __('Edit Project') . ' - ' . $project->project_code)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <a href="{{ route('projects.index') }}">{{ __('Projects') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <a href="{{ route('projects.show', $project) }}">{{ $project->project_code }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <span class="crumb-current">{{ __('Edit') }}</span>
@endsection

@section('heading', __('Edit Project'))

@section('header-actions')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> {{ __('Back') }}
        </a>
        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-eye"></i> {{ __('Detail') }}
        </a>
        <a href="{{ route('projects.activity-log', $project) }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-clock-history"></i> {{ __('Activity Log') }}
        </a>
    </div>
@endsection

@section('content')

@php
    $periods = $project->periods->sortBy('period_number')->values();
    $selectedPeriodId = (int) request('period', $periods->last()?->id ?? 0);
    if (!$periods->contains('id', $selectedPeriodId)) {
        $selectedPeriodId = (int) ($periods->last()?->id ?? 0);
    }
    $canToggleStatus = in_array(auth()->user()?->role?->code, ['ADMIN', 'UI'], true);
    $canDeleteProject = in_array(auth()->user()?->role?->code, ['ADMIN', 'Auditor'], true);
@endphp

<div class="edit-project-wrapper">
    <div class="row g-3 align-items-start">

        <div class="col-lg-8">
            <div class="ep-card ep-card-accent-top">
                <div class="ep-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="ep-icon-box">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 15px;">
                            {{ __('Project Information') }}
                        </h5>
                    </div>
                    <span class="ep-badge-blue">ID {{ $project->id }}</span>
                </div>

                <div class="ep-card-body">
                    <form id="editProjectForm" action="{{ route('projects.update', $project) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="projectCodeInput" class="ep-label">
                                    <span>{{ __('Project Code') }} <span class="text-danger">*</span></span>
                                </label>
                                <div class="input-group ep-input-group @error('project_code') is-invalid @enderror">
                                    <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                                    <input type="text"
                                           id="projectCodeInput"
                                           name="project_code"
                                           class="form-control ep-code-input"
                                           value="{{ old('project_code', $project->project_code) }}"
                                           data-original="{{ $project->project_code }}"
                                           placeholder="e.g. PRJ-001"
                                           required>
                                </div>
                                @error('project_code')
                                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                @php
                                    $currentGroup = old('group_name', $project->group_name ?? '');
                                    $groupOptions = ['GA', 'NGA'];
                                @endphp
                                <label for="groupNameInput" class="ep-label">
                                    <span>{{ __('Group') }}</span>
                                </label>
                                <div class="input-group ep-input-group @error('group_name') is-invalid @enderror">
                                    <span class="input-group-text"><i class="bi bi-diagram-3"></i></span>
                                    <select id="groupNameInput"
                                            name="group_name"
                                            class="form-select"
                                            data-original="{{ $project->group_name ?? '' }}">
                                        <option value="">{{ __('Select Group') }}</option>
                                        @foreach($groupOptions as $opt)
                                            <option value="{{ $opt }}" @selected($currentGroup === $opt)>{{ $opt }}</option>
                                        @endforeach
                                        @if($currentGroup !== '' && !in_array($currentGroup, $groupOptions, true))
                                            <option value="{{ $currentGroup }}" selected>{{ $currentGroup }}</option>
                                        @endif
                                    </select>
                                </div>
                                @error('group_name')
                                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="customerNameInput" class="ep-label">
                                    <span>{{ __('Customer Name') }} <span class="text-danger">*</span></span>
                                </label>
                                <div class="input-group ep-input-group @error('customer_name') is-invalid @enderror">
                                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                                    <input type="text"
                                           id="customerNameInput"
                                           name="customer_name"
                                           class="form-control"
                                           value="{{ old('customer_name', $project->customer_name) }}"
                                           data-original="{{ $project->customer_name }}"
                                           placeholder="{{ __('Customer Name') }}"
                                           required>
                                </div>
                                @error('customer_name')
                                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @if($periods->isNotEmpty())
                            <hr class="my-4" style="border-color: #E2E8F0;">

                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 13.5px;">
                                    <i class="bi bi-calendar2-range me-1 text-primary"></i>
                                    {{ __('Period & Schedule Details') }}
                                </h6>
                                <span class="text-secondary" style="font-size: 11.5px;">
                                    {{ $periods->count() }} {{ __('Periods') }}
                                </span>
                            </div>

                            <div class="d-flex flex-column gap-3">
                                @foreach($periods as $period)
                                    @php
                                        $pid = $period->id;
                                        $origYear = (string) ($period->year_entered ?? '');
                                        $origAms = (string) ($period->ams_user_id ?? '');
                                        $origStart = $period->start_date ? $period->start_date->format('Y-m-d') : '';
                                        $origEnd = $period->end_date ? $period->end_date->format('Y-m-d') : '';
                                        $origStatus = $period->status ?? 'active';

                                        $valYear = old("periods.{$pid}.year_entered", $origYear);
                                        $valAms = (string) old("periods.{$pid}.ams_user_id", $origAms);
                                        $valStart = old("periods.{$pid}.start_date", $origStart);
                                        $valEnd = old("periods.{$pid}.end_date", $origEnd);
                                        $valStatus = old("periods.{$pid}.status", $origStatus);
                                    @endphp

                                    <div class="ep-period-editor js-period-editor" data-period-number="{{ $period->period_number }}">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-bold" style="color: var(--brand-navy); font-size: 12.5px;">
                                                {{ __('Period') }} {{ $period->period_number }}
                                            </span>
                                            <span class="ep-badge-teal">{{ $valStatus === 'inactive' ? __('Inactive') : __('Active') }}</span>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-5">
                                                <label for="periodAms{{ $pid }}" class="ep-label">
                                                    <span>{{ __('AMS Name') }}</span>
                                                </label>
                                                <div class="input-group ep-input-group @error("periods.{$pid}.ams_user_id") is-invalid @enderror">
                                                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                                    <select id="periodAms{{ $pid }}"
                                                            name="periods[{{ $pid }}][ams_user_id]"
                                                            class="form-select js-ep-resettable js-period-ams"
                                                            data-original="{{ $origAms }}">
                                                        <option value="">{{ __('Unassigned') }}</option>
                                                        @foreach($amsUsers as $ams)
                                                            <option value="{{ $ams->id }}" @selected($valAms === (string) $ams->id)>
                                                                {{ $ams->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error("periods.{$pid}.ams_user_id")
                                                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label for="periodYear{{ $pid }}" class="ep-label">
                                                    <span>{{ __('Year Entered') }} <span class="text-danger">*</span></span>
                                                </label>
                                                <div class="input-group ep-input-group @error("periods.{$pid}.year_entered") is-invalid @enderror">
                                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                                    <input type="number"
                                                           id="periodYear{{ $pid }}"
                                                           name="periods[{{ $pid }}][year_entered]"
                                                           class="form-control js-ep-resettable js-period-year"
                                                           value="{{ $valYear }}"
                                                           data-original="{{ $origYear }}"
                                                           min="2000"
                                                           max="2100"
                                                           required>
                                                </div>
                                                @error("periods.{$pid}.year_entered")
                                                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4">
                                                <label for="periodStatus{{ $pid }}" class="ep-label">
                                                    <span>{{ __('Project Status') }} <span class="text-danger">*</span></span>
                                                </label>
                                                <div class="input-group ep-input-group @error("periods.{$pid}.status") is-invalid @enderror">
                                                    <span class="input-group-text"><i class="bi bi-toggle-on"></i></span>
                                                    <select id="periodStatus{{ $pid }}"
                                                            name="periods[{{ $pid }}][status]"
                                                            class="form-select js-ep-resettable js-period-status"
                                                            data-original="{{ $origStatus }}"
                                                            required>
                                                        <option value="active" @selected($valStatus === 'active')>{{ __('Active') }}</option>
                                                        <option value="inactive" @selected($valStatus === 'inactive')>{{ __('Inactive') }}</option>
                                                    </select>
                                                </div>
                                                @error("periods.{$pid}.status")
                                                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label for="periodStart{{ $pid }}" class="ep-label">
                                                    <span>{{ __('Start Date') }}</span>
                                                </label>
                                                <div class="input-group ep-input-group @error("periods.{$pid}.start_date") is-invalid @enderror">
                                                    <span class="input-group-text"><i class="bi bi-calendar-check"></i></span>
                                                    <input type="date"
                                                           id="periodStart{{ $pid }}"
                                                           name="periods[{{ $pid }}][start_date]"
                                                           class="form-control js-ep-resettable js-period-start"
                                                           value="{{ $valStart }}"
                                                           data-original="{{ $origStart }}">
                                                </div>
                                                @error("periods.{$pid}.start_date")
                                                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label for="periodEnd{{ $pid }}" class="ep-label">
                                                    <span>{{ __('End Date') }}</span>
                                                </label>
                                                <div class="input-group ep-input-group @error("periods.{$pid}.end_date") is-invalid @enderror">
                                                    <span class="input-group-text"><i class="bi bi-calendar-x"></i></span>
                                                    <input type="date"
                                                           id="periodEnd{{ $pid }}"
                                                           name="periods[{{ $pid }}][end_date]"
                                                           class="form-control js-ep-resettable js-period-end"
                                                           value="{{ $valEnd }}"
                                                           data-original="{{ $origEnd }}">
                                                </div>
                                                @error("periods.{$pid}.end_date")
                                                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <hr class="my-3" style="border-color: #E2E8F0;">

                        <div class="d-flex flex-column-reverse flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
                            <button type="button" id="resetFormBtn" class="btn btn-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i> {{ __('Reset') }}
                            </button>

                            <div class="d-flex gap-2">
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
                                    {{ __('Cancel') }}
                                </a>
                                <button type="button" id="openConfirmUpdateBtn" class="btn btn-primary">
                                    <i class="bi bi-check2-circle"></i> {{ __('Save Changes') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="ep-card mt-3" style="border-top: 3px solid var(--brand-teal);">
                <div class="ep-card-header flex-wrap">
                    <div class="d-flex align-items-center gap-2">
                        <div class="ep-icon-box ep-icon-box-teal">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 15px;">
                            Upload Documents
                        </h5>
                    </div>

                    @if($periods->count() > 1)
                        <div class="d-flex flex-wrap gap-1" id="uploadPeriodTabs">
                            @foreach($periods as $period)
                                <button type="button"
                                        class="ep-period-pill js-period-tab {{ $period->id === $selectedPeriodId ? 'active' : '' }}"
                                        data-period-id="{{ $period->id }}">
                                    Period {{ $period->period_number }} ({{ $period->year_entered }})
                                </button>
                            @endforeach
                        </div>
                    @elseif($periods->count() === 1)
                        <span class="ep-badge-teal">
                            Period {{ $periods->first()->period_number }} ({{ $periods->first()->year_entered }})
                        </span>
                    @endif
                </div>

                <div class="ep-card-body">
                    @php
                        $defaultDocuments = [
                            ['code' => 'PROPOSAL', 'name' => 'Proposal', 'unit' => 'AMS'],
                            ['code' => 'GI', 'name' => 'General Information', 'unit' => 'AMS'],
                            ['code' => 'RR', 'name' => 'Risk Register', 'unit' => 'AMS'],
                            ['code' => 'PA', 'name' => 'Profitability Analysis', 'unit' => 'AMS'],
                            ['code' => 'PI', 'name' => 'Project Information', 'unit' => 'AMS'],
                            ['code' => 'KONTRAK', 'name' => 'Contract', 'unit' => 'US'],
                            ['code' => 'BOQ', 'name' => 'Material / BoQ', 'unit' => 'UO'],
                        ];
                    @endphp

                    @forelse($periods as $period)
                        @php
                            $periodDocsByCode = $period->documents->keyBy(
                                fn ($d) => strtoupper((string) ($d->documentType?->code ?? ''))
                            );
                        @endphp
                        <div class="js-period-panel {{ $period->id === $selectedPeriodId ? '' : 'd-none' }}"
                             data-period-panel="{{ $period->id }}">
                            <div class="d-flex flex-column gap-2">
                                @foreach($defaultDocuments as $index => $item)
                                    @php
                                        $doc = $periodDocsByCode->get($item['code']);
                                        $docStatus = $doc->status ?? 'not_uploaded';
                                        [$badgeClass, $badgeIcon, $badgeLabel] = match ($docStatus) {
                                            'verified' => ['ep-doc-verified', 'bi-check-circle-fill', 'Verified'],
                                            'pending'  => ['ep-doc-pending', 'bi-clock-fill', 'Pending'],
                                            'rejected' => ['ep-doc-rejected', 'bi-x-circle-fill', 'Rejected'],
                                            default    => ['ep-doc-empty', 'bi-dash-circle', 'Not Uploaded'],
                                        };
                                    @endphp

                                    <div class="ep-doc-row">
                                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                                            <span class="fw-bold text-secondary" style="width: 22px;">{{ $index + 1 }}.</span>
                                            <span class="fw-bold" style="color: var(--brand-navy); font-size: 13px;">
                                                {{ $doc?->documentType?->name ?? $item['name'] }}
                                            </span>
                                            <span class="badge text-bg-light border text-secondary" style="font-size: 10.5px;">
                                                {{ $doc?->documentType?->responsible_unit_code ?? $item['unit'] }}
                                            </span>
                                        </div>

                                        <div class="d-flex align-items-center gap-2">
                                            <span class="ep-doc-status-badge {{ $badgeClass }}">
                                                <i class="bi {{ $badgeIcon }}"></i>
                                                {{ $badgeLabel }}
                                            </span>

                                            @if($doc)
                                                <button type="button"
                                                        class="btn btn-sm btn-primary js-open-upload-modal"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#uploadDocumentModal"
                                                        data-upload-url="{{ route('projects.documents.upload', [$project, $doc]) }}"
                                                        data-doc-name="{{ $doc->documentType->name ?? $item['name'] }}"
                                                        data-doc-unit="{{ $doc->documentType->responsible_unit_code ?? $item['unit'] }}"
                                                        data-period-label="Period {{ $period->period_number }} ({{ $period->year_entered }})"
                                                        data-current-file="">
                                                    <i class="bi bi-cloud-arrow-up"></i>
                                                    <span>Upload</span>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-secondary" disabled>
                                                    <i class="bi bi-cloud-arrow-up"></i>
                                                    <span>Upload</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="d-flex flex-column gap-2">
                            @foreach($defaultDocuments as $index => $item)
                                <div class="ep-doc-row">
                                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                                        <span class="fw-bold text-secondary" style="width: 22px;">{{ $index + 1 }}.</span>
                                        <span class="fw-bold" style="color: var(--brand-navy); font-size: 13px;">
                                            {{ $item['name'] }}
                                        </span>
                                        <span class="badge text-bg-light border text-secondary" style="font-size: 10.5px;">
                                            {{ $item['unit'] }}
                                        </span>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary" disabled>
                                        <i class="bi bi-cloud-arrow-up"></i>
                                        <span>Upload</span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
            <div class="ep-card">
                <div class="ep-preview-hero">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="text-uppercase fw-bold" style="font-size: 10.5px; letter-spacing: 0.06em; color: rgba(255,255,255,0.75);">
                            Project Summary
                        </span>
                        <span class="ep-preview-code" id="previewProjectCode">
                            <i class="bi bi-folder2-open"></i>
                            <span>{{ old('project_code', $project->project_code) }}</span>
                        </span>
                    </div>

                    <h5 class="fw-bold mb-2 text-white" id="previewCustomerName" style="font-size: 16px; line-height: 1.35;">
                        {{ old('customer_name', $project->customer_name) }}
                    </h5>

                    <div>
                        <span class="ep-preview-group-pill" id="previewGroupBadge">
                            <i class="bi bi-diagram-3"></i>
                            <span id="previewGroupName">{{ old('group_name', $project->group_name) ?: 'No Group' }}</span>
                        </span>
                    </div>
                </div>

                <div class="ep-card-body py-2">
                    <div class="ep-meta-row">
                        <span class="text-secondary">Total Periods</span>
                        <span class="ep-badge-blue">{{ $periods->count() }} Periods</span>
                    </div>
                    <div class="ep-meta-row">
                        <span class="text-secondary">Created</span>
                        <span class="fw-semibold" style="color: var(--brand-navy);">
                            {{ $project->created_at ? $project->created_at->format('d M Y, H:i') : '-' }}
                        </span>
                    </div>
                    <div class="ep-meta-row">
                        <span class="text-secondary">Last Updated</span>
                        <span class="fw-semibold" style="color: var(--brand-navy);">
                            {{ $project->updated_at ? $project->updated_at->format('d M Y, H:i') : '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="ep-card">
                <div class="ep-card-header py-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="ep-icon-box ep-icon-box-teal" style="width: 30px; height: 30px; font-size: 13px;">
                            <i class="bi bi-calendar2-range"></i>
                        </div>
                        <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 13.5px;">
                            Project Periods
                        </h6>
                    </div>
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-secondary">
                        Detail
                    </a>
                </div>

                <div class="ep-card-body py-2">
                    @forelse($periods as $period)
                        <div class="ep-period-item @if(!$loop->last) mb-2 @endif">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="fw-bold" style="color: var(--brand-navy); font-size: 12.5px;">
                                    Period {{ $period->period_number }}
                                </span>
                                <span class="ep-badge-teal">{{ ucfirst($period->status ?? 'active') }}</span>
                            </div>
                            <div class="d-flex flex-wrap gap-3 text-secondary" style="font-size: 11.5px;">
                                <span><i class="bi bi-calendar-event me-1"></i>{{ $period->year_entered ?? '-' }}</span>
                                <span><i class="bi bi-person-badge me-1"></i>{{ $period->amsUser?->name ?? 'Unassigned' }}</span>
                            </div>
                            <div class="text-secondary mt-1" style="font-size: 11px;">
                                <i class="bi bi-calendar-range me-1"></i>
                                {{ $period->start_date ? $period->start_date->translatedFormat('d M Y') : '-' }}
                                &ndash;
                                {{ $period->end_date ? $period->end_date->translatedFormat('d M Y') : '-' }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 text-secondary" style="font-size: 12px;">
                            No periods registered.
                        </div>
                    @endforelse
                </div>
            </div>

            @if($canToggleStatus && $periods->isNotEmpty())
                @php
                    $latestEditPeriod = $periods->last();
                    $isLatestEditActive = strtolower(trim((string) ($latestEditPeriod->status ?? 'active'))) === 'active';
                @endphp
                <div class="ep-card p-3 mb-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <div>
                            <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 13.5px;">
                                <i class="bi bi-toggle-on me-1 text-primary"></i> {{ __('Project Status') }}
                            </h6>
                            <div class="text-secondary mt-1" style="font-size: 11px;">
                                {{ __('Switch project status between Active and Inactive.') }}
                            </div>
                        </div>
                        <button type="button"
                                class="btn btn-sm {{ $isLatestEditActive ? 'btn-warning' : 'btn-success' }} flex-shrink-0 js-confirm-action"
                                data-confirm-url="{{ route('projects.periods.toggle-status', [$project, $latestEditPeriod]) }}"
                                data-confirm-method="PATCH"
                                data-confirm-payload-name="status"
                                data-confirm-payload-value="{{ $isLatestEditActive ? 'inactive' : 'active' }}"
                                data-confirm-title="{{ __('Change Project Status') }}"
                                data-confirm-icon="{{ $isLatestEditActive ? 'bi-pause-circle text-warning' : 'bi-play-circle text-success' }}"
                                data-confirm-message="{{ $isLatestEditActive ? __('Are you sure you want to set this project to Inactive?') : __('Are you sure you want to set this project to Active?') }}"
                                data-confirm-subject="{{ $project->project_code . ' (P' . $latestEditPeriod->period_number . ')' }}"
                                data-confirm-subtext="{{ $project->customer_name }}"
                                data-confirm-btn-text="{{ $isLatestEditActive ? __('Set Inactive') : __('Set Active') }}"
                                data-confirm-btn-class="{{ $isLatestEditActive ? 'btn-warning' : 'btn-success' }}"
                                data-confirm-btn-icon="{{ $isLatestEditActive ? 'bi-pause-circle' : 'bi-play-circle' }}">
                            <i class="bi {{ $isLatestEditActive ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                            {{ $isLatestEditActive ? __('Set Inactive') : __('Set Active') }}
                        </button>
                    </div>
                </div>
            @endif

            @if($canDeleteProject)
                <div class="ep-card p-3" style="border-color: #FECACA;">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <h6 class="fw-bold mb-0 text-danger" style="font-size: 13.5px;">
                                <i class="bi bi-trash3 me-1"></i> {{ __('Delete Project') }}
                            </h6>
                            <div class="text-secondary mt-1" style="font-size: 11px;">
                                {{ __('Permanently delete this project along with all its periods and documents.') }}
                            </div>
                        </div>
                        <button type="button"
                                class="btn btn-sm btn-danger flex-shrink-0 js-confirm-action"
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
                            <i class="bi bi-trash3"></i> {{ __('Delete') }}
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="uploadDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="uploadDocumentForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="redirect_to" value="edit">

                <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="uploadDocumentModalLabel" style="color: var(--brand-navy); font-size: 14px;">
                            Upload Document
                        </h6>
                        <small class="text-secondary" id="uploadModalSubtitle">-</small>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div id="uploadCurrentFileNotice" class="alert alert-light border py-2 px-3 mb-3 d-none" style="font-size: 12px;">
                        Current file: <strong id="uploadCurrentFileName"></strong>
                    </div>

                    <div class="mb-3">
                        <label for="uploadFileInput" class="ep-label">
                            <span>{{ __('Select File (Max 20 MB)') }}</span>
                        </label>
                        <div class="upload-dropzone js-upload-dropzone" id="editUploadDropzone">
                            <input type="file"
                                   id="uploadFileInput"
                                   name="file"
                                   class="upload-dropzone-input"
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.ppt,.pptx,.jpg,.jpeg,.png,.webp,.zip">

                            <div class="upload-dropzone-empty js-dropzone-empty">
                                <div class="upload-dropzone-icon">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>
                                <div class="upload-dropzone-title">
                                    {{ __('Drag & drop file here, or') }} <span>{{ __('Browse') }}</span>
                                </div>
                                <div class="upload-dropzone-hint">
                                    PDF, Word, Excel, PowerPoint, Image, ZIP • Max 20 MB
                                </div>
                            </div>

                            <div class="upload-dropzone-file js-dropzone-file d-none">
                                <div class="upload-dropzone-file-icon">
                                    <i class="bi bi-file-earmark-check-fill"></i>
                                </div>
                                <div class="upload-dropzone-file-info">
                                    <div class="upload-dropzone-file-name js-dropzone-filename">-</div>
                                    <div class="upload-dropzone-file-size js-dropzone-filesize">-</div>
                                </div>
                                <button type="button" class="upload-dropzone-clear js-dropzone-clear" title="{{ __('Remove file') }}">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>

                            <div class="upload-dropzone-error js-dropzone-error d-none"></div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 my-3">
                        <hr class="flex-grow-1 m-0" style="border-color: #E2E8F0;">
                        <span class="text-muted fw-semibold" style="font-size: 11px;">OR EXTERNAL URL</span>
                        <hr class="flex-grow-1 m-0" style="border-color: #E2E8F0;">
                    </div>

                    <div>
                        <label for="uploadExternalUrlInput" class="ep-label">
                            <span>Document URL</span>
                        </label>
                        <div class="input-group ep-input-group">
                            <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                            <input type="url"
                                   id="uploadExternalUrlInput"
                                   name="external_url"
                                   class="form-control"
                                   placeholder="https://...">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top py-2 px-4">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-cloud-arrow-up"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmUpdateProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                <h6 class="modal-title fw-bold mb-0" style="color: var(--brand-navy); font-size: 14px;">
                    <i class="bi bi-pencil-square me-1 text-primary"></i> Confirm Project Update
                </h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-3" style="font-size: 12.5px;">
                <div class="p-3 rounded-3 border" style="background: #F8FAFC;">
                    <div class="mb-1"><span class="text-secondary">Project Code:</span> <strong id="confirmUpdateCode">-</strong></div>
                    <div class="mb-1"><span class="text-secondary">Group:</span> <strong id="confirmUpdateGroup">-</strong></div>
                    <div class="mb-1"><span class="text-secondary">Customer:</span> <strong id="confirmUpdateCustomer">-</strong></div>
                    <div id="confirmUpdatePeriods" class="mt-2 pt-2 border-top" style="font-size: 11.5px;"></div>
                </div>
            </div>
            <div class="modal-footer border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmUpdateSubmitBtn" class="btn btn-sm btn-primary">
                    <i class="bi bi-check2-circle"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const projectCodeInput = document.getElementById('projectCodeInput');
    const groupNameInput = document.getElementById('groupNameInput');
    const customerNameInput = document.getElementById('customerNameInput');
    const resetFormBtn = document.getElementById('resetFormBtn');

    const previewProjectCode = document.querySelector('#previewProjectCode span');
    const previewCustomerName = document.getElementById('previewCustomerName');
    const previewGroupName = document.getElementById('previewGroupName');

    function syncPreview() {
        if (previewProjectCode && projectCodeInput) {
            previewProjectCode.textContent = projectCodeInput.value.trim() || 'PROJECT-CODE';
        }
        if (previewCustomerName && customerNameInput) {
            previewCustomerName.textContent = customerNameInput.value.trim() || 'Customer Name';
        }
        if (previewGroupName && groupNameInput) {
            previewGroupName.textContent = groupNameInput.value.trim() || 'No Group';
        }
    }

    [projectCodeInput, groupNameInput, customerNameInput].forEach(function (input) {
        if (input) {
            input.addEventListener('input', syncPreview);
            input.addEventListener('change', syncPreview);
        }
    });

    if (resetFormBtn) {
        resetFormBtn.addEventListener('click', function () {
            [projectCodeInput, groupNameInput, customerNameInput].forEach(function (input) {
                if (input) {
                    input.value = input.dataset.original ?? '';
                }
            });
            document.querySelectorAll('.js-ep-resettable').forEach(function (field) {
                field.value = field.dataset.original ?? '';
            });
            syncPreview();
        });
    }

    const periodTabs = document.querySelectorAll('.js-period-tab');
    const periodPanels = document.querySelectorAll('.js-period-panel');
    periodTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const targetId = this.dataset.periodId;
            periodTabs.forEach(t => t.classList.toggle('active', t === this));
            periodPanels.forEach(p => p.classList.toggle('d-none', p.dataset.periodPanel !== targetId));
        });
    });

    const uploadButtons = document.querySelectorAll('.js-open-upload-modal');
    const uploadForm = document.getElementById('uploadDocumentForm');
    const uploadTitle = document.getElementById('uploadDocumentModalLabel');
    const uploadSubtitle = document.getElementById('uploadModalSubtitle');
    const uploadCurrentNotice = document.getElementById('uploadCurrentFileNotice');
    const uploadCurrentName = document.getElementById('uploadCurrentFileName');
    const uploadFileInput = document.getElementById('uploadFileInput');
    const uploadDropzone = document.getElementById('editUploadDropzone');
    const uploadExternalUrlInput = document.getElementById('uploadExternalUrlInput');

    uploadButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            if (uploadForm) uploadForm.action = d.uploadUrl || '';
            if (uploadTitle) uploadTitle.textContent = 'Upload: ' + (d.docName || 'Document');
            if (uploadSubtitle) uploadSubtitle.textContent = (d.periodLabel || '') + ' • Unit: ' + (d.docUnit || '-');
            if (uploadDropzone) uploadDropzone.dispatchEvent(new Event('dropzone:reset'));
            else if (uploadFileInput) uploadFileInput.value = '';
            if (uploadExternalUrlInput) uploadExternalUrlInput.value = '';

            if (uploadCurrentNotice && uploadCurrentName) {
                if (d.currentFile && d.currentFile.trim() !== '') {
                    uploadCurrentName.textContent = d.currentFile;
                    uploadCurrentNotice.classList.remove('d-none');
                } else {
                    uploadCurrentNotice.classList.add('d-none');
                }
            }
        });
    });

    const editForm = document.getElementById('editProjectForm');
    const openUpdateBtn = document.getElementById('openConfirmUpdateBtn');
    const updateModalEl = document.getElementById('confirmUpdateProjectModal');
    const confirmUpdateSubmitBtn = document.getElementById('confirmUpdateSubmitBtn');

    if (editForm && openUpdateBtn && updateModalEl) {
        const updateModal = new bootstrap.Modal(updateModalEl);

        openUpdateBtn.addEventListener('click', function () {
            if (!editForm.reportValidity()) {
                return;
            }
            document.getElementById('confirmUpdateCode').textContent = projectCodeInput?.value.trim() || '-';
            document.getElementById('confirmUpdateGroup').textContent = groupNameInput?.value.trim() || '-';
            document.getElementById('confirmUpdateCustomer').textContent = customerNameInput?.value.trim() || '-';

            const periodsBox = document.getElementById('confirmUpdatePeriods');
            if (periodsBox) {
                const editors = document.querySelectorAll('.js-period-editor');
                if (editors.length === 0) {
                    periodsBox.classList.add('d-none');
                    periodsBox.innerHTML = '';
                } else {
                    periodsBox.classList.remove('d-none');
                    periodsBox.innerHTML = '';
                    editors.forEach(function (editor) {
                        const pNum = editor.dataset.periodNumber || '1';
                        const amsSelect = editor.querySelector('.js-period-ams');
                        const amsText = amsSelect && amsSelect.value
                            ? amsSelect.options[amsSelect.selectedIndex].text
                            : 'Unassigned';
                        const yr = editor.querySelector('.js-period-year')?.value || '-';
                        const st = editor.querySelector('.js-period-start')?.value || '-';
                        const en = editor.querySelector('.js-period-end')?.value || '-';
                        const statusSel = editor.querySelector('.js-period-status');
                        const statusText = statusSel && statusSel.value === 'inactive' ? 'Tidak Aktif' : 'Aktif';

                        const row = document.createElement('div');
                        row.className = 'mb-1 text-secondary';
                        row.textContent = 'Period ' + pNum + ': AMS ' + amsText + ' • ' + yr + ' • ' + st + ' s/d ' + en + ' (' + statusText + ')';
                        periodsBox.appendChild(row);
                    });
                }
            }

            updateModal.show();
        });

        confirmUpdateSubmitBtn?.addEventListener('click', function () {
            updateModal.hide();
            editForm.submit();
        });
    }
});
</script>
@endpush
