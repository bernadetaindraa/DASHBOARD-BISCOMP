@extends('layouts.app')

@section('title', __('Project Detail') . ' - ' . $project->project_code)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <a href="{{ route('projects.index') }}">{{ __('Projects') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <span class="crumb-current">{{ $project->project_code }}</span>
@endsection

@section('heading', __('Project Detail'))

@section('header-actions')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> {{ __('Back') }}
        </a>

        @if($permissions['activity_log'] ?? false)
            <a href="{{ route('projects.activity-log', $project) }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-clock-history"></i> {{ __('Activity Log') }}
            </a>
        @endif

        @if($permissions['edit'] ?? false)
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil-square"></i> {{ __('Edit Project') }}
            </a>
        @endif

        @if($permissions['delete'] ?? false)
            <button type="button"
                    class="btn btn-sm btn-danger js-confirm-action"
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
                <i class="bi bi-trash3"></i> {{ __('Delete Project') }}
            </button>
        @endif
    </div>
@endsection

@section('content')

@php
    $periods = $project->periods->sortBy('period_number')->values();
    $totalAllDocs = $periods->sum(fn ($p) => $p->documents->count());
    $verifiedAllDocs = $periods->sum(fn ($p) => $p->documents->where('status', 'verified')->count());
    $overallCompliance = $totalAllDocs > 0 ? round(($verifiedAllDocs / $totalAllDocs) * 100) : 0;

    $activePeriodId = (int) request('period', 0);
    if (!$periods->contains('id', $activePeriodId)) {
        $activePeriodId = (int) ($periods->last()?->id ?? 0);
    }

    $userRole = $permissions['role'] ?? (auth()->user()?->role?->code ?? null);
    $canEdit = $permissions['edit'] ?? false;
    $canVerify = $permissions['verify'] ?? false;

    $ringRadius = 20;
    $ringCircumference = round(2 * M_PI * $ringRadius, 2);
    $ringOffset = round($ringCircumference * (1 - ($overallCompliance / 100)), 2);
@endphp

<div class="ps-wrapper">

    <div class="ps-hero-card">
        <div class="ps-hero-top">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="ps-code-tag">{{ $project->project_code }}</span>
                    <span class="ps-group-tag">{{ $project->group_name ?? 'Non-Group' }}</span>
                </div>
                <h2 class="ps-project-title">{{ $project->customer_name }}</h2>
            </div>

            <div class="ps-ring-box">
                <div class="ps-ring-label">
                    <svg class="ps-ring-svg" viewBox="0 0 48 48" aria-hidden="true">
                        <circle cx="24" cy="24" r="{{ $ringRadius }}" fill="none" stroke="#e2e8f0" stroke-width="4.5"></circle>
                        <circle cx="24" cy="24" r="{{ $ringRadius }}" fill="none" stroke="#0D9488" stroke-width="4.5"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $ringCircumference }}"
                                stroke-dashoffset="{{ $ringOffset }}"></circle>
                    </svg>
                    <span class="ps-ring-pct">{{ $overallCompliance }}%</span>
                </div>
                <div>
                    <div class="fw-bold" style="color: #0f172a; font-size: 13.5px;">{{ __('Compliance') }}</div>
                    <div class="text-muted" style="font-size: 12.5px;">{{ $verifiedAllDocs }}/{{ $totalAllDocs }} {{ __('Verified') }}</div>
                </div>
            </div>
        </div>

        <div class="ps-hero-meta">
            <div class="ps-hero-meta-item">
                <div class="ps-meta-key">{{ __('Project Code') }}</div>
                <div class="ps-meta-val" style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace;">{{ $project->project_code }}</div>
            </div>
            <div class="ps-hero-meta-item">
                <div class="ps-meta-key">{{ __('Group') }}</div>
                <div class="ps-meta-val">{{ $project->group_name ?? '-' }}</div>
            </div>
            <div class="ps-hero-meta-item">
                <div class="ps-meta-key">{{ __('Total Periods') }}</div>
                <div class="ps-meta-val">{{ $periods->count() }} {{ $periods->count() > 1 ? __('Periods') : __('Period') }}</div>
            </div>
            <div class="ps-hero-meta-item">
                <div class="ps-meta-key">{{ __('AMS PIC') }}</div>
                <div class="ps-meta-val">{{ $periods->last()?->amsUser?->name ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="ps-docs-card">
        <div class="ps-docs-topbar">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 15.5px;">
                    {{ __('Project Periods & Documents') }}
                </h6>

                @if($periods->count() > 1)
                    <ul class="nav ps-period-pills" id="projectPeriodTabs" role="tablist">
                        @foreach($periods as $pTab)
                            @php $isActiveTab = $pTab->id === $activePeriodId; @endphp
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $isActiveTab ? 'active' : '' }}"
                                        id="period-tab-{{ $pTab->id }}"
                                        data-bs-toggle="tab"
                                        data-bs-target="#period-pane-{{ $pTab->id }}"
                                        type="button"
                                        role="tab"
                                        aria-controls="period-pane-{{ $pTab->id }}"
                                        aria-selected="{{ $isActiveTab ? 'true' : 'false' }}">
                                    {{ __('Period') }} {{ $pTab->period_number }}
                                    @if($pTab->year_entered)
                                        <span class="opacity-75 ms-1">({{ $pTab->year_entered }})</span>
                                    @endif
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @if($canEdit)
                <button type="button"
                        class="btn btn-sm btn-primary"
                        data-bs-toggle="collapse"
                        data-bs-target="#addPeriodCollapse"
                        aria-expanded="{{ $errors->any() ? 'true' : 'false' }}"
                        aria-controls="addPeriodCollapse">
                    <i class="bi bi-plus-lg"></i>
                    <span>{{ __('Add Period') }}</span>
                </button>
            @endif
        </div>

        @if($canEdit)
            <div class="collapse {{ $errors->any() ? 'show' : '' }}" id="addPeriodCollapse">
                <div class="ps-add-period-panel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold" style="color: #0f172a; font-size: 12.5px;">{{ __('Add New Period') }}</span>
                        <button type="button"
                                class="btn-close shadow-none"
                                style="font-size: 9px;"
                                data-bs-toggle="collapse"
                                data-bs-target="#addPeriodCollapse"
                                aria-label="Close"></button>
                    </div>

                    <form id="addPeriodForm" action="{{ route('projects.periods.store', $project) }}" method="POST">
                        @csrf

                        <div class="row g-2">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('Year Entered') }} *</label>
                                <input type="number"
                                       id="addPeriodYearInput"
                                       name="year_entered"
                                       class="form-control form-control-sm"
                                       value="{{ old('year_entered', date('Y')) }}"
                                       min="2000"
                                       max="2100"
                                       required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('AMS PIC') }}</label>
                                <select name="ams_user_id" class="form-select form-select-sm">
                                    <option value="">{{ __('Select AMS PIC') }}</option>
                                    @foreach(\App\Models\User::whereHas('role', fn($q) => $q->where('code', 'AMS'))->orderBy('name')->get() as $user)
                                        <option value="{{ $user->id }}" @selected(old('ams_user_id') == $user->id)>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('Start Date') }}</label>
                                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ old('start_date') }}">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('End Date') }}</label>
                                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ old('end_date') }}">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="button"
                                    class="btn btn-sm btn-secondary"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#addPeriodCollapse">
                                {{ __('Cancel') }}
                            </button>
                            <button type="button" id="openConfirmAddPeriodBtn" class="btn btn-sm btn-success">
                                <i class="bi bi-check2"></i>
                                <span>{{ __('Save Period') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if($periods->isNotEmpty())
            <div class="tab-content" id="projectPeriodTabContent">
                @foreach($periods as $period)
                    @php
                        $periodDocs = $period->documents->sortBy(fn ($d) => $d->documentType?->sort_order ?? 999)->values();
                        $periodTotalDocs = $periodDocs->count();
                        $periodVerifiedDocs = $periodDocs->where('status', 'verified')->count();
                        $periodCompliance = $periodTotalDocs > 0 ? round(($periodVerifiedDocs / $periodTotalDocs) * 100) : 0;
                        $isActivePeriod = strtolower((string) $period->status) === 'active';
                        $isActivePane = $period->id === $activePeriodId;
                    @endphp

                    <div class="tab-pane fade {{ $isActivePane ? 'show active' : '' }}"
                         id="period-pane-{{ $period->id }}"
                         role="tabpanel"
                         aria-labelledby="period-tab-{{ $period->id }}">

                        <div class="ps-period-summary">
                            <div class="ps-period-summary-head">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ps-period-heading">{{ __('Period') }} {{ $period->period_number }}</span>
                                    <span class="{{ $isActivePeriod ? 'ps-status-pill-active' : 'ps-status-pill-inactive' }}">
                                        {{ $isActivePeriod ? __('Active') : __('Inactive') }}
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold" style="color: #0f172a; font-size: 13.5px;">{{ $periodCompliance }}%</span>
                                    <span class="text-muted" style="font-size: 12.5px;">({{ $periodVerifiedDocs }}/{{ $periodTotalDocs }} {{ __('Verified') }})</span>
                                    <div class="ps-progress">
                                        <div class="ps-progress-bar" style="width: {{ $periodCompliance }}%;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="ps-period-meta-grid">
                                <div class="ps-period-meta-item">
                                    <div class="ps-period-meta-label">{{ __('Year') }}</div>
                                    <div class="ps-period-meta-val">{{ $period->year_entered ?? '-' }}</div>
                                </div>
                                <div class="ps-period-meta-item">
                                    <div class="ps-period-meta-label">{{ __('AMS PIC') }}</div>
                                    <div class="ps-period-meta-val">{{ $period->amsUser?->name ?? '-' }}</div>
                                </div>
                                <div class="ps-period-meta-item">
                                    <div class="ps-period-meta-label">{{ __('Start Date') }}</div>
                                    <div class="ps-period-meta-val">{{ $period->start_date ? $period->start_date->format('d M Y') : '-' }}</div>
                                </div>
                                <div class="ps-period-meta-item">
                                    <div class="ps-period-meta-label">{{ __('End Date') }}</div>
                                    <div class="ps-period-meta-val">{{ $period->end_date ? $period->end_date->format('d M Y') : '-' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="ps-table-wrap">
                            <table class="table ps-clean-table align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 44px;">#</th>
                                        @if($permissions['checklist_toggle'] ?? false)
                                            <th style="width: 68px;" class="text-center">{{ __('Checklist') }}</th>
                                        @endif
                                        <th>{{ __('Document') }}</th>
                                        <th style="width: 270px;">{{ __('File') }} <span class="fw-normal text-muted" style="font-size: 11px;">({{ __('Optional') }})</span></th>
                                        <th style="width: 145px;">{{ __('Status') }}</th>
                                        <th style="width: 64px;" class="text-end">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($periodDocs as $index => $document)
                                        @php
                                            $docStatus = $document->status ?? 'not_uploaded';
                                            [$badgeClass, $iconChipClass, $iconName, $badgeLabel] = match ($docStatus) {
                                                'verified' => ['ps-doc-verified', 'is-verified', 'bi-file-earmark-check', __('Verified')],
                                                'pending'  => ['ps-doc-pending', 'is-pending', 'bi-file-earmark-arrow-up', __('Pending')],
                                                'rejected' => ['ps-doc-rejected', 'is-rejected', 'bi-file-earmark-x', __('Rejected')],
                                                default    => ['ps-doc-empty', 'is-empty', 'bi-file-earmark', __('Not Uploaded')],
                                            };

                                            $unitCode = strtoupper((string) ($document->documentType->responsible_unit_code ?? ''));
                                            $normalizedRole = strtoupper((string) $userRole);
                                            $isUploaderOnly = in_array($normalizedRole, ['AMS', 'UB', 'US', 'UO'], true);
                                            $canUploadDoc = in_array($normalizedRole, ['ADMIN', 'UI'], true)
                                                || (in_array($normalizedRole, ['AMS', 'UB'], true) && $unitCode === 'AMS')
                                                || ($normalizedRole === 'US' && $unitCode === 'US')
                                                || ($normalizedRole === 'UO' && $unitCode === 'UO');

                                            $evidence = $document->currentEvidence;
                                            $hasFile = $evidence && (!empty($evidence->file_path) || !empty($evidence->external_url));
                                            $uploadedAt = $evidence?->uploaded_at ?? $evidence?->created_at;
                                            $uploaderName = $evidence?->uploader?->name;
                                            $fileName = $evidence?->original_file_name
                                                ?: ($evidence?->file_path ? basename($evidence->file_path) : ($evidence?->external_url ? 'External Link' : '-'));

                                            $latestVerification = $evidence?->verifications?->sortByDesc('id')->first();
                                            $latestNote = $latestVerification?->notes;

                                            $previewUrl = $hasFile ? route('projects.evidences.preview', [$project, $evidence]) : '';
                                            $downloadUrl = $hasFile ? route('projects.evidences.download', [$project, $evidence]) : '';
                                        @endphp
                                        <tr>
                                            <td class="text-muted fw-medium" style="font-variant-numeric: tabular-nums;">{{ $index + 1 }}</td>

                                            @if($permissions['checklist_toggle'] ?? false)
                                                @php $isCheckedDoc = $docStatus === 'verified'; @endphp
                                                <td class="text-center">
                                                    @if(!$hasFile)
                                                        <form method="POST" action="{{ route('projects.documents.checklist', [$project, $document]) }}" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="checked" value="{{ $isCheckedDoc ? '0' : '1' }}">
                                                            <button type="submit"
                                                                    class="ps-checklist-btn {{ $isCheckedDoc ? 'is-checked' : '' }}"
                                                                    title="{{ $isCheckedDoc ? __('Uncheck verification') : __('Check to verify') }}"
                                                                    aria-label="{{ $isCheckedDoc ? __('Uncheck verification') : __('Check to verify') }}">
                                                                @if($isCheckedDoc)
                                                                    <i class="bi bi-check-lg"></i>
                                                                @endif
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="badge rounded-pill text-bg-light border text-secondary"
                                                              style="font-size: 10px; font-weight: 600;"
                                                              title="{{ __('This document has an uploaded file and must be Verified or Rejected.') }}">
                                                            <i class="bi bi-paperclip text-primary"></i>
                                                        </span>
                                                    @endif
                                                </td>
                                            @endif

                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="ps-doc-icon-chip {{ $iconChipClass }}">
                                                        <i class="bi {{ $iconName }}"></i>
                                                    </span>
                                                    <div>
                                                        <div class="fw-semibold" style="color: #0f172a; line-height: 1.3;">
                                                            {{ $document->documentType->name ?? '-' }}
                                                        </div>
                                                        @if($unitCode)
                                                            <span class="ps-unit-pill mt-1">{{ $unitCode }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                @if($hasFile)
                                                    <a href="{{ $previewUrl }}"
                                                       target="_blank"
                                                       rel="noopener"
                                                       class="ps-file-trigger"
                                                       title="{{ $fileName }}">
                                                        {{ $fileName }}
                                                    </a>
                                                    @if($uploadedAt)
                                                        <div class="text-muted mt-1" style="font-size: 11.5px;">
                                                            {{ $uploadedAt->format('d M Y') }}@if($uploaderName) · {{ $uploaderName }}@endif
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="text-muted fst-italic" style="font-size: 12.5px;">{{ __('No file uploaded (optional)') }}</span>
                                                @endif
                                            </td>

                                            <td>
                                                <span class="ps-doc-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                                @if($latestNote)
                                                    <div class="text-muted text-truncate mt-1" style="font-size: 10.5px; max-width: 155px;" title="{{ $latestNote }}">
                                                        {{ $latestNote }}
                                                    </div>
                                                @endif
                                            </td>

                                            <td class="text-end">
                                                @if($isUploaderOnly && $canUploadDoc && !$hasFile)
                                                    <button type="button"
                                                            class="btn btn-sm btn-primary ps-upload-mini-btn js-open-upload-modal"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#uploadDocumentModal"
                                                            data-upload-url="{{ route('projects.documents.upload', [$project, $document]) }}"
                                                            data-doc-name="{{ $document->documentType->name ?? '-' }}"
                                                            data-doc-unit="{{ $unitCode ?: '-' }}"
                                                            data-period-label="{{ __('Period') }} {{ $period->period_number }} ({{ $period->year_entered }})"
                                                            data-current-file="">
                                                        <i class="bi bi-upload"></i>
                                                        <span>{{ __('Upload') }}</span>
                                                    </button>
                                                @elseif($hasFile || $canUploadDoc || $canVerify)
                                                    <div class="dropdown d-inline-block">
                                                        <button class="detail-button"
                                                                type="button"
                                                                data-bs-toggle="dropdown"
                                                                data-bs-popper-config='{"strategy":"fixed"}'
                                                                aria-expanded="false"
                                                                title="{{ __('Action') }}">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </button>

                                                        <ul class="dropdown-menu dropdown-menu-end action-menu">
                                                            @if($hasFile)
                                                                <li>
                                                                    <a class="dropdown-item" href="{{ $previewUrl }}" target="_blank" rel="noopener">
                                                                        <i class="bi bi-eye text-primary"></i>
                                                                        <span>{{ __('View File') }}</span>
                                                                    </a>
                                                                </li>

                                                                <li>
                                                                    <a class="dropdown-item" href="{{ $downloadUrl }}">
                                                                        <i class="bi bi-download text-success"></i>
                                                                        <span>{{ __('Download') }}</span>
                                                                    </a>
                                                                </li>
                                                            @endif

                                                            @if($canUploadDoc)
                                                                <li>
                                                                    <button type="button"
                                                                            class="dropdown-item js-open-upload-modal"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#uploadDocumentModal"
                                                                            data-upload-url="{{ route('projects.documents.upload', [$project, $document]) }}"
                                                                            data-doc-name="{{ $document->documentType->name ?? '-' }}"
                                                                            data-doc-unit="{{ $unitCode ?: '-' }}"
                                                                            data-period-label="{{ __('Period') }} {{ $period->period_number }} ({{ $period->year_entered }})"
                                                                            data-current-file="{{ $hasFile ? $fileName : '' }}">
                                                                        <i class="bi bi-cloud-arrow-up text-primary"></i>
                                                                        <span>{{ $hasFile ? __('Replace File') : __('Upload File') }}</span>
                                                                    </button>
                                                                </li>
                                                            @endif

                                                            @if($canVerify)
                                                                @if($hasFile || $canUploadDoc)
                                                                    <li><hr class="dropdown-divider my-1"></li>
                                                                @endif
                                                                <li>
                                                                    <button type="button"
                                                                            class="dropdown-item js-open-verify-modal"
                                                                            data-decision="verified"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#verifyDocumentModal"
                                                                            data-verify-url="{{ route('projects.documents.verify', [$project, $document]) }}"
                                                                            data-doc-name="{{ $document->documentType->name ?? '-' }}"
                                                                            data-doc-unit="{{ $unitCode ?: '-' }}"
                                                                            data-file-name="{{ $hasFile ? $fileName : '' }}"
                                                                            data-uploader="{{ $uploaderName ?? '' }}"
                                                                            data-preview-url="{{ $previewUrl }}">
                                                                        <i class="bi bi-patch-check text-success"></i>
                                                                        <span>{{ __('Verify') }}</span>
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <button type="button"
                                                                            class="dropdown-item text-danger js-open-verify-modal"
                                                                            data-decision="rejected"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#verifyDocumentModal"
                                                                            data-verify-url="{{ route('projects.documents.verify', [$project, $document]) }}"
                                                                            data-doc-name="{{ $document->documentType->name ?? '-' }}"
                                                                            data-doc-unit="{{ $unitCode ?: '-' }}"
                                                                            data-file-name="{{ $hasFile ? $fileName : '' }}"
                                                                            data-uploader="{{ $uploaderName ?? '' }}"
                                                                            data-preview-url="{{ $previewUrl }}">
                                                                        <i class="bi bi-x-circle text-danger"></i>
                                                                        <span>{{ __('Reject') }}</span>
                                                                    </button>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ ($permissions['checklist_toggle'] ?? false) ? 6 : 5 }}" class="text-center py-4 text-secondary">
                                                {{ __('No documents available in this period.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-calendar-x fs-4 d-block mb-1"></i>
                <div class="fw-semibold" style="color: #0f172a;">{{ __('No periods found') }}</div>
            </div>
        @endif
    </div>

</div>

<div class="modal fade" id="uploadDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="showUploadDocumentForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="redirect_to" value="show">

                <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="showUploadModalTitle" style="color: var(--brand-navy); font-size: 14px;">
                            {{ __('Upload Document') }}
                        </h6>
                        <small class="text-secondary" id="showUploadModalSubtitle">-</small>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4" style="font-size: 12px;">
                    <div id="showUploadCurrentNotice" class="alert alert-light border py-2 px-3 mb-3 d-none">
                        {{ __('Current file:') }} <strong id="showUploadCurrentName"></strong>
                    </div>

                    <div class="mb-3">
                        <label for="showUploadFileInput" class="form-label fw-semibold text-secondary mb-1">
                            {{ __('Select File (Max 20 MB)') }}
                        </label>
                        <div class="upload-dropzone js-upload-dropzone" id="showUploadDropzone">
                            <input type="file"
                                   id="showUploadFileInput"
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
                        <span class="text-muted fw-semibold" style="font-size: 11px;">{{ __('OR EXTERNAL URL') }}</span>
                        <hr class="flex-grow-1 m-0" style="border-color: #E2E8F0;">
                    </div>

                    <div>
                        <label for="showUploadExternalUrlInput" class="form-label fw-semibold text-secondary mb-1">
                            {{ __('Document URL') }}
                        </label>
                        <input type="url"
                               id="showUploadExternalUrlInput"
                               name="external_url"
                               class="form-control form-control-sm"
                               placeholder="https://...">
                    </div>

                    <div class="mt-3 p-2 rounded-2 border text-secondary" style="background: #F8FAFC; font-size: 11px;">
                        <i class="bi bi-bell me-1 text-primary"></i>
                        {{ __('After uploading, status becomes Pending and a notification is sent to UI for verification.') }}
                    </div>
                </div>

                <div class="modal-footer border-top py-2 px-4">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-cloud-arrow-up"></i> {{ __('Upload') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($canEdit)
    <div class="modal fade" id="confirmAddPeriodModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                    <h6 class="modal-title fw-bold mb-0" style="color: var(--brand-navy); font-size: 14px;">
                        <i class="bi bi-calendar-plus me-1 text-primary"></i> {{ __('Confirm Add Period') }}
                    </h6>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3" style="font-size: 12.5px;">
                    {{ __('Add New Period') }} — <strong>{{ $project->project_code }}</strong> ({{ __('Year') }} <strong id="confirmAddPeriodYear">-</strong>)?
                </div>
                <div class="modal-footer border-top py-2 px-4">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" id="confirmAddPeriodSubmitBtn" class="btn btn-sm btn-success">
                        <i class="bi bi-check2-circle"></i> {{ __('Save Period') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

@if($canVerify)
    <div class="modal fade" id="verifyDocumentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form id="verifyDocumentForm" action="" method="POST">
                    @csrf
                    <input type="hidden" name="status" id="verifyStatusInput" value="verified">

                    <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                        <div>
                            <h6 class="modal-title fw-bold mb-0" id="verifyModalTitle" style="color: var(--brand-navy); font-size: 14px;">
                                {{ __('Confirm Verification') }}
                            </h6>
                            <small class="text-secondary" id="verifyModalSubtitle" style="font-size: 11.5px;">-</small>
                        </div>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 py-3" style="font-size: 12px;">
                        <div id="showConfirmBanner" class="ps-confirm-banner is-verify mb-3">
                            <i id="showConfirmBannerIcon" class="bi bi-patch-check-fill fs-5"></i>
                            <div id="showConfirmQuestion" class="fw-semibold">
                                {{ __('Are you sure you want to verify (approve) this document?') }}
                            </div>
                        </div>

                        <div id="verifyFileInfoBox" class="p-2 px-3 mb-3 rounded-2 border d-none" style="background: #F8FAFC; font-size: 11.5px;">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div class="text-truncate">
                                    <i class="bi bi-paperclip text-primary me-1"></i>
                                    <strong id="verifyFileNameText">-</strong>
                                    <span id="verifyUploaderText" class="text-secondary ms-1"></span>
                                </div>
                                <a href="#" id="verifyPreviewLink" target="_blank" rel="noopener" class="hover-underline fw-semibold flex-shrink-0" style="color: var(--brand-blue);">
                                    {{ __('View File') }}
                                </a>
                            </div>
                        </div>

                        <div>
                            <label for="verifyNotesInput" class="form-label fw-semibold text-secondary mb-1">
                                {{ __('Notes') }} <span id="showVerifyNotesReq" class="text-danger d-none">*</span>
                            </label>
                            <textarea name="notes"
                                      id="verifyNotesInput"
                                      rows="2"
                                      class="form-control form-control-sm"
                                      placeholder="{{ __('Optional notes...') }}"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-top py-2 px-4" style="background: #F8FAFC;">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" id="showVerifySubmitBtn" class="btn btn-sm btn-success">
                            <i id="showVerifySubmitIcon" class="bi bi-patch-check"></i>
                            <span id="showVerifySubmitText">{{ __('Yes, Verify') }}</span>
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
    const uploadForm = document.getElementById('showUploadDocumentForm');
    const uploadTitle = document.getElementById('showUploadModalTitle');
    const uploadSubtitle = document.getElementById('showUploadModalSubtitle');
    const uploadCurrentNotice = document.getElementById('showUploadCurrentNotice');
    const uploadCurrentName = document.getElementById('showUploadCurrentName');
    const uploadFileInput = document.getElementById('showUploadFileInput');
    const uploadDropzone = document.getElementById('showUploadDropzone');
    const uploadUrlInput = document.getElementById('showUploadExternalUrlInput');

    document.querySelectorAll('.js-open-upload-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            if (uploadForm) uploadForm.action = d.uploadUrl || '';
            if (uploadTitle) uploadTitle.textContent = 'Upload: ' + (d.docName || 'Document');
            if (uploadSubtitle) uploadSubtitle.textContent = (d.periodLabel || '') + ' • Unit: ' + (d.docUnit || '-');
            if (uploadDropzone) uploadDropzone.dispatchEvent(new Event('dropzone:reset'));
            else if (uploadFileInput) uploadFileInput.value = '';
            if (uploadUrlInput) uploadUrlInput.value = '';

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

    const addPeriodForm = document.getElementById('addPeriodForm');
    const openAddPeriodBtn = document.getElementById('openConfirmAddPeriodBtn');
    const addPeriodModalEl = document.getElementById('confirmAddPeriodModal');
    const addPeriodSubmitBtn = document.getElementById('confirmAddPeriodSubmitBtn');

    if (addPeriodForm && openAddPeriodBtn && addPeriodModalEl) {
        const addPeriodModal = new bootstrap.Modal(addPeriodModalEl);
        openAddPeriodBtn.addEventListener('click', function () {
            if (!addPeriodForm.reportValidity()) return;
            document.getElementById('confirmAddPeriodYear').textContent =
                document.getElementById('addPeriodYearInput')?.value || '-';
            addPeriodModal.show();
        });
        addPeriodSubmitBtn?.addEventListener('click', function () {
            addPeriodModal.hide();
            addPeriodForm.submit();
        });
    }

    const verifyForm = document.getElementById('verifyDocumentForm');
    const verifyStatusInput = document.getElementById('verifyStatusInput');
    const verifyTitle = document.getElementById('verifyModalTitle');
    const verifySubtitle = document.getElementById('verifyModalSubtitle');
    const showConfirmBanner = document.getElementById('showConfirmBanner');
    const showConfirmBannerIcon = document.getElementById('showConfirmBannerIcon');
    const showConfirmQuestion = document.getElementById('showConfirmQuestion');
    const verifyNotesInput = document.getElementById('verifyNotesInput');
    const showVerifyNotesReq = document.getElementById('showVerifyNotesReq');
    const verifyFileInfoBox = document.getElementById('verifyFileInfoBox');
    const verifyFileNameText = document.getElementById('verifyFileNameText');
    const verifyUploaderText = document.getElementById('verifyUploaderText');
    const verifyPreviewLink = document.getElementById('verifyPreviewLink');
    const showVerifySubmitBtn = document.getElementById('showVerifySubmitBtn');
    const showVerifySubmitIcon = document.getElementById('showVerifySubmitIcon');
    const showVerifySubmitText = document.getElementById('showVerifySubmitText');

    const showVerifyI18n = {
        confirmVerifyTitle: @json(__('Confirm Verification')),
        confirmRejectTitle: @json(__('Confirm Rejection')),
        verifyQuestion: @json(__('Are you sure you want to verify (approve) this document?')),
        rejectQuestion: @json(__('Are you sure you want to reject this document? It will be returned to the responsible unit for re-upload.')),
        yesVerify: @json(__('Yes, Verify')),
        yesReject: @json(__('Yes, Reject')),
        optionalNotes: @json(__('Optional notes...')),
        requiredRejectNotes: @json(__('Reason for rejection (required)...')),
        byLabel: @json(__('by')),
    };

    document.querySelectorAll('.js-open-verify-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            const isReject = d.decision === 'rejected';

            if (verifyForm) verifyForm.action = d.verifyUrl || '';
            if (verifyStatusInput) verifyStatusInput.value = isReject ? 'rejected' : 'verified';
            if (verifyTitle) verifyTitle.textContent = isReject ? showVerifyI18n.confirmRejectTitle : showVerifyI18n.confirmVerifyTitle;
            if (verifySubtitle) verifySubtitle.textContent = (d.docName || '-') + ' • Unit ' + (d.docUnit || '-');

            if (showConfirmBanner) {
                showConfirmBanner.classList.toggle('is-reject', isReject);
                showConfirmBanner.classList.toggle('is-verify', !isReject);
            }
            if (showConfirmBannerIcon) {
                showConfirmBannerIcon.className = isReject ? 'bi bi-x-circle-fill fs-5' : 'bi bi-patch-check-fill fs-5';
            }
            if (showConfirmQuestion) {
                showConfirmQuestion.textContent = isReject ? showVerifyI18n.rejectQuestion : showVerifyI18n.verifyQuestion;
            }

            if (verifyNotesInput) {
                verifyNotesInput.value = '';
                verifyNotesInput.required = isReject;
                verifyNotesInput.placeholder = isReject ? showVerifyI18n.requiredRejectNotes : showVerifyI18n.optionalNotes;
            }
            if (showVerifyNotesReq) {
                showVerifyNotesReq.classList.toggle('d-none', !isReject);
            }

            if (showVerifySubmitBtn) {
                showVerifySubmitBtn.className = isReject ? 'btn btn-sm btn-danger' : 'btn btn-sm btn-success';
            }
            if (showVerifySubmitIcon) {
                showVerifySubmitIcon.className = isReject ? 'bi bi-x-circle' : 'bi bi-patch-check';
            }
            if (showVerifySubmitText) {
                showVerifySubmitText.textContent = isReject ? showVerifyI18n.yesReject : showVerifyI18n.yesVerify;
            }

            if (verifyFileInfoBox) {
                if (d.fileName && d.fileName.trim() !== '') {
                    verifyFileInfoBox.classList.remove('d-none');
                    if (verifyFileNameText) verifyFileNameText.textContent = d.fileName;
                    if (verifyUploaderText) verifyUploaderText.textContent = d.uploader ? '• ' + showVerifyI18n.byLabel + ' ' + d.uploader : '';
                    if (verifyPreviewLink) {
                        verifyPreviewLink.href = d.previewUrl || '#';
                        verifyPreviewLink.classList.toggle('d-none', !d.previewUrl);
                    }
                } else {
                    verifyFileInfoBox.classList.add('d-none');
                }
            }
        });
    });
});
</script>
@endpush
