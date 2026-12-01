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
    </div>
@endsection

@section('content')

@php
    $periods = $project->periods->sortBy('period_number')->values();
    $totalAllDocs = $periods->sum(fn ($p) => $p->documents->count());
    $verifiedAllDocs = $periods->sum(fn ($p) => $p->documents->where('status', 'verified')->count());
    $overallCompliance = $totalAllDocs > 0 ? round(($verifiedAllDocs / $totalAllDocs) * 100) : 0;

    $userRole = $permissions['role'] ?? (auth()->user()?->role?->code ?? null);
    $canEdit = $permissions['edit'] ?? false;
    $canVerify = $permissions['verify'] ?? false;

    $formatFileSize = static function (?int $bytes): string {
        if (!$bytes || $bytes <= 0) {
            return '-';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    };
@endphp

<style>
    .ps-wrapper {
        max-width: 1040px;
        margin: 0 auto;
        font-size: 11.5px;
        line-height: 1.45;
        color: #334155;
    }

    /* Compact Summary Strip */
    .ps-summary-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 16px;
    }

    .ps-code-pill {
        display: inline-flex;
        align-items: center;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 11px;
        font-weight: 700;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: var(--brand-blue);
        padding: 2px 8px;
        border-radius: 5px;
    }

    .ps-group-pill {
        display: inline-flex;
        align-items: center;
        font-size: 10.5px;
        font-weight: 600;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #475569;
        padding: 2px 8px;
        border-radius: 999px;
    }

    .ps-project-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--brand-navy);
        margin: 0;
        line-height: 1.3;
    }

    .ps-meta-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    .ps-compliance-inline {
        min-width: 145px;
    }

    .ps-progress {
        height: 5px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        margin-top: 5px;
    }

    .ps-progress-bar {
        height: 100%;
        background: var(--brand-teal);
        border-radius: 999px;
    }

    /* Section Bar */
    .ps-section-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }

    .ps-section-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--brand-navy);
        margin: 0;
    }

    /* Compact Period Card */
    .ps-period-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 14px;
    }

    .ps-period-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .ps-period-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--brand-navy);
    }

    .ps-period-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }

    .ps-period-meta strong {
        color: #334155;
        font-weight: 600;
    }

    .ps-status-active {
        background: #dcfce7;
        color: #166534;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }

    .ps-status-inactive {
        background: #f1f5f9;
        color: #475569;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }

    /* Compact Clean Document Table */
    .ps-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
    }

    .excel-table.table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        color: #334155;
        font-size: 11.5px;
    }

    .excel-table.table th,
    .excel-table.table td {
        border-right: 1px solid #edf0f4;
        border-bottom: 1px solid #edf0f4;
        padding: 6px 10px;
        vertical-align: middle;
        font-size: 11.5px;
        line-height: 1.4;
    }

    .excel-table.table th:last-child,
    .excel-table.table td:last-child {
        border-right: none;
    }

    .excel-table.table tbody tr:last-child td {
        border-bottom: none;
    }

    .excel-table.table thead th {
        background: #f1f5f9 !important;
        color: #475569 !important;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: none;
        letter-spacing: 0;
        white-space: nowrap;
        height: 32px;
    }

    .excel-table.table tbody td {
        background: #ffffff;
        color: #475569;
    }

    .excel-table.table tbody tr:hover td {
        background: #f8fafc;
    }

    .ps-unit-pill {
        display: inline-block;
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
        font-size: 10px;
        font-weight: 600;
        padding: 1px 6px;
        border-radius: 4px;
        margin-left: 6px;
        vertical-align: middle;
    }

    .ps-file-trigger {
        background: transparent;
        border: none;
        padding: 0;
        color: #1d4ed8;
        font-size: 11.5px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        max-width: 240px;
        display: inline-block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
    }

    .ps-file-trigger:hover {
        text-decoration: underline;
    }

    .ps-doc-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10.5px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .ps-doc-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        display: inline-block;
    }

    .ps-doc-verified { background: #dcfce7; color: #166534; }
    .ps-doc-pending  { background: #fef3c7; color: #92400e; }
    .ps-doc-rejected { background: #fee2e2; color: #991b1b; }
    .ps-doc-empty    { background: #f1f5f9; color: #64748b; }

    /* Three-Dots Action Button & Menu */
    .detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border: none;
        border-radius: 5px;
        background: transparent;
        color: #475569;
        font-size: 13px;
        cursor: pointer;
    }

    .detail-button:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .ps-upload-mini-btn {
        height: 25px !important;
        max-height: 25px !important;
        padding: 0 8px !important;
        font-size: 11px !important;
    }

    .action-menu {
        min-width: 155px;
        padding: 4px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    }

    .action-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 9px;
        border-radius: 5px;
        color: #334155;
        font-size: 11.5px;
    }

    .action-menu .dropdown-item:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    /* Modals */
    .ps-modal-meta-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 12px;
        line-height: 1.5;
    }

    .ps-modal-meta-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
    }

    .ps-modal-meta-val {
        font-size: 12px;
        color: var(--brand-navy);
        font-weight: 600;
        word-break: break-word;
    }

    .ps-preview-frame {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        overflow: hidden;
    }

    .ps-confirm-banner {
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 12px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .ps-confirm-banner.is-verify {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .ps-confirm-banner.is-reject {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }
</style>

<div class="ps-wrapper">

    <div class="ps-summary-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h2 class="ps-project-title">{{ $project->customer_name }}</h2>
                    <span class="ps-code-pill">{{ $project->project_code }}</span>
                    <span class="ps-group-pill">{{ $project->group_name ?? 'Non-Group' }}</span>
                </div>

                <div class="ps-meta-strip">
                    <span>{{ $periods->count() }} {{ __('Periods') }}</span>
                    <span>•</span>
                    <span>{{ $verifiedAllDocs }}/{{ $totalAllDocs }} {{ __('Verified') }}</span>
                </div>
            </div>

            <div class="ps-compliance-inline">
                <div class="d-flex justify-content-between align-items-baseline gap-2">
                    <span class="text-secondary fw-semibold" style="font-size: 11px;">{{ __('Compliance') }}</span>
                    <span class="fw-bold" style="font-size: 14px; color: var(--brand-navy);">{{ $overallCompliance }}%</span>
                </div>
                <div class="ps-progress">
                    <div class="ps-progress-bar" style="width: {{ $overallCompliance }}%;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="ps-section-bar">
        <h5 class="ps-section-title">{{ __('Project Periods & Documents') }}</h5>

        @if($canEdit)
            <button type="button"
                    class="btn btn-sm btn-primary"
                    data-bs-toggle="collapse"
                    data-bs-target="#addPeriodCollapse"
                    aria-expanded="{{ $errors->any() ? 'true' : 'false' }}"
                    aria-controls="addPeriodCollapse">
                <i class="bi bi-plus-circle"></i>
                <span>{{ __('Add Period') }}</span>
            </button>
        @endif
    </div>

    @if($canEdit)
        <div class="collapse {{ $errors->any() ? 'show' : '' }}" id="addPeriodCollapse">
            <div class="ps-period-card" style="border-top: 3px solid var(--brand-teal);">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 14px;">
                        {{ __('Add New Period') }}
                    </h6>
                    <button type="button"
                            class="btn-close shadow-none"
                            style="font-size: 10px;"
                            data-bs-toggle="collapse"
                            data-bs-target="#addPeriodCollapse"
                            aria-label="Close"></button>
                </div>

                <form id="addPeriodForm" action="{{ route('projects.periods.store', $project) }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 12px;">{{ __('Year Entered') }} *</label>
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
                            <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 12px;">{{ __('AMS PIC') }}</label>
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
                            <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 12px;">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ old('start_date') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 12px;">{{ __('End Date') }}</label>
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
                            <i class="bi bi-check2-circle"></i>
                            <span>{{ __('Save Period') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @forelse($periods as $period)
        @php
            $periodDocs = $period->documents->sortBy(fn ($d) => $d->documentType?->sort_order ?? 999)->values();
            $periodTotalDocs = $periodDocs->count();
            $periodVerifiedDocs = $periodDocs->where('status', 'verified')->count();
            $periodCompliance = $periodTotalDocs > 0 ? round(($periodVerifiedDocs / $periodTotalDocs) * 100) : 0;
            $isActivePeriod = strtolower((string) $period->status) === 'active';
        @endphp

        <div class="ps-period-card">
            <div class="ps-period-header">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="ps-period-title">{{ __('Period') }} {{ $period->period_number }}</span>
                        <span class="{{ $isActivePeriod ? 'ps-status-active' : 'ps-status-inactive' }}">
                            {{ $isActivePeriod ? __('Active') : __('Inactive') }}
                        </span>
                    </div>

                    <div class="ps-period-meta">
                        <span>{{ __('Year') }}: <strong>{{ $period->year_entered ?? '-' }}</strong></span>
                        <span>•</span>
                        <span>{{ __('AMS') }}: <strong>{{ $period->amsUser?->name ?? '-' }}</strong></span>
                        <span>•</span>
                        <span>
                            <strong>{{ $period->start_date ? $period->start_date->format('d M Y') : '-' }}</strong>
                            –
                            <strong>{{ $period->end_date ? $period->end_date->format('d M Y') : '-' }}</strong>
                        </span>
                    </div>
                </div>

                <div class="text-md-end" style="min-width: 105px;">
                    <div style="font-size: 11.5px; font-weight: 700; color: var(--brand-navy);">
                        {{ $periodCompliance }}%
                        <span class="text-secondary fw-normal">({{ $periodVerifiedDocs }}/{{ $periodTotalDocs }})</span>
                    </div>
                    <div class="ps-progress" style="height: 4px;">
                        <div class="ps-progress-bar" style="width: {{ $periodCompliance }}%;"></div>
                    </div>
                </div>
            </div>

            <div class="ps-table-wrapper">
                <table class="table excel-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 38px;" class="text-center">{{ __('No') }}</th>
                            <th>{{ __('Document') }}</th>
                            <th style="width: 260px;">{{ __('File') }}</th>
                            <th style="width: 120px;">{{ __('Status') }}</th>
                            <th style="width: 56px;" class="text-center">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($periodDocs as $index => $document)
                            @php
                                $docStatus = $document->status ?? 'not_uploaded';
                                [$badgeClass, $badgeLabel] = match ($docStatus) {
                                    'verified' => ['ps-doc-verified', __('Verified')],
                                    'pending'  => ['ps-doc-pending', __('Pending')],
                                    'rejected' => ['ps-doc-rejected', __('Rejected')],
                                    default    => ['ps-doc-empty', __('Not Uploaded')],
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
                                <td class="text-center text-muted">{{ $index + 1 }}</td>

                                <td>
                                    <span class="fw-semibold" style="color: #1e293b;">{{ $document->documentType->name ?? '-' }}</span>
                                    @if($unitCode)
                                        <span class="ps-unit-pill">{{ $unitCode }}</span>
                                    @endif
                                </td>

                                <td>
                                    @if($hasFile)
                                        <button type="button"
                                                class="ps-file-trigger js-doc-detail-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#documentDetailModal"
                                                data-doc-name="{{ $document->documentType->name ?? '-' }}"
                                                data-doc-unit="{{ $unitCode ?: '-' }}"
                                                data-doc-status="{{ $badgeLabel }}"
                                                data-doc-status-class="{{ $badgeClass }}"
                                                data-file-name="{{ $fileName }}"
                                                data-file-size="{{ $formatFileSize($evidence->file_size) }}"
                                                data-file-mime="{{ $evidence->mime_type ?? ($evidence->external_url ? 'External URL' : '-') }}"
                                                data-uploaded-at="{{ $uploadedAt ? $uploadedAt->format('d M Y, H:i') : '-' }}"
                                                data-preview-url="{{ $previewUrl }}"
                                                data-download-url="{{ $downloadUrl }}"
                                                data-is-external="{{ !empty($evidence->external_url) && empty($evidence->file_path) ? '1' : '0' }}"
                                                data-external-url="{{ $evidence->external_url ?? '' }}"
                                                title="{{ $fileName }}">
                                            {{ $fileName }}
                                        </button>
                                        @if($uploadedAt)
                                            <div class="text-muted" style="font-size: 10px;">
                                                {{ $uploadedAt->format('d M Y') }}@if($uploaderName) • {{ $uploaderName }}@endif
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="ps-doc-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                    @if($latestNote)
                                        <div class="text-muted text-truncate mt-1" style="font-size: 10px; max-width: 145px;" title="{{ $latestNote }}">
                                            {{ $latestNote }}
                                        </div>
                                    @endif
                                </td>

                                <td class="text-center">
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
                                                @if($hasFile)
                                                    <li>
                                                        <button type="button"
                                                                class="dropdown-item js-doc-detail-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#documentDetailModal"
                                                                data-doc-name="{{ $document->documentType->name ?? '-' }}"
                                                                data-doc-unit="{{ $unitCode ?: '-' }}"
                                                                data-doc-status="{{ $badgeLabel }}"
                                                                data-doc-status-class="{{ $badgeClass }}"
                                                                data-file-name="{{ $fileName }}"
                                                                data-file-size="{{ $formatFileSize($evidence->file_size) }}"
                                                                data-file-mime="{{ $evidence->mime_type ?? ($evidence->external_url ? 'External URL' : '-') }}"
                                                                data-uploaded-at="{{ $uploadedAt ? $uploadedAt->format('d M Y, H:i') : '-' }}"
                                                                data-preview-url="{{ $previewUrl }}"
                                                                data-download-url="{{ $downloadUrl }}"
                                                                data-is-external="{{ !empty($evidence->external_url) && empty($evidence->file_path) ? '1' : '0' }}"
                                                                data-external-url="{{ $evidence->external_url ?? '' }}">
                                                            <i class="bi bi-eye text-primary"></i>
                                                            <span>{{ __('Detail') }}</span>
                                                        </button>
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
                                <td colspan="5" class="text-center py-3 text-secondary">
                                    {{ __('No documents available in this period.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="ps-period-card text-center py-4">
            <i class="bi bi-calendar-x fs-4 text-secondary d-block mb-1"></i>
            <div class="fw-bold" style="color: var(--brand-navy); font-size: 13px;">{{ __('No periods found') }}</div>
        </div>
    @endforelse

</div>

<div class="modal fade" id="documentDetailModal" tabindex="-1" aria-labelledby="documentDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="documentDetailModalLabel" style="color: var(--brand-navy); font-size: 14px;">
                        Document Detail
                    </h6>
                    <div class="d-flex align-items-center gap-2 mt-1">
                        <span id="modalDocUnit" class="ps-unit-pill">-</span>
                        <span id="modalDocStatus" class="ps-doc-badge ps-doc-empty">-</span>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4" style="font-size: 12px; line-height: 1.5;">
                <div class="ps-modal-meta-box mb-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="ps-modal-meta-label">File Name</div>
                            <div class="ps-modal-meta-val mt-1" id="modalFileName">-</div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="ps-modal-meta-label">Size</div>
                            <div class="ps-modal-meta-val mt-1" id="modalFileSize">-</div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="ps-modal-meta-label">Type</div>
                            <div class="ps-modal-meta-val mt-1" id="modalFileMime">-</div>
                        </div>
                        <div class="col-md-6">
                            <div class="ps-modal-meta-label">Upload Date</div>
                            <div class="ps-modal-meta-val mt-1" id="modalUploadedAt">-</div>
                        </div>
                    </div>
                </div>

                <div class="ps-preview-frame" id="modalPreviewContainer"></div>
            </div>

            <div class="modal-footer border-top py-2 px-4 d-flex justify-content-between">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                <div class="d-flex gap-2">
                    <a href="#" id="modalOpenTabBtn" target="_blank" rel="noopener" class="btn btn-sm btn-secondary hover-underline">
                        {{ __('Open Tab') }}
                    </a>
                    <a href="#" id="modalDownloadBtn" class="btn btn-sm btn-primary">
                        <i class="bi bi-download"></i> Download
                    </a>
                </div>
            </div>
        </div>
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
                            Upload Document
                        </h6>
                        <small class="text-secondary" id="showUploadModalSubtitle">-</small>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4" style="font-size: 12px;">
                    <div id="showUploadCurrentNotice" class="alert alert-light border py-2 px-3 mb-3 d-none">
                        Current file: <strong id="showUploadCurrentName"></strong>
                    </div>

                    <div class="mb-3">
                        <label for="showUploadFileInput" class="form-label fw-semibold text-secondary mb-1">
                            Select File (Max 20 MB)
                        </label>
                        <input type="file"
                               id="showUploadFileInput"
                               name="file"
                               class="form-control form-control-sm"
                               accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.ppt,.pptx,.jpg,.jpeg,.png,.webp,.zip">
                    </div>

                    <div class="d-flex align-items-center gap-2 my-3">
                        <hr class="flex-grow-1 m-0" style="border-color: #E2E8F0;">
                        <span class="text-muted fw-semibold" style="font-size: 11px;">OR EXTERNAL URL</span>
                        <hr class="flex-grow-1 m-0" style="border-color: #E2E8F0;">
                    </div>

                    <div>
                        <label for="showUploadExternalUrlInput" class="form-label fw-semibold text-secondary mb-1">
                            Document URL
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
                        <i class="bi bi-calendar-plus me-1 text-primary"></i> Confirm Add Period
                    </h6>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3" style="font-size: 12.5px;">
                    Add a new period to <strong>{{ $project->project_code }}</strong> for year <strong id="confirmAddPeriodYear">-</strong>?
                </div>
                <div class="modal-footer border-top py-2 px-4">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmAddPeriodSubmitBtn" class="btn btn-sm btn-success">
                        <i class="bi bi-check2-circle"></i> Save Period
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
    const detailButtons = document.querySelectorAll('.js-doc-detail-btn');
    const modalTitle = document.getElementById('documentDetailModalLabel');
    const modalDocUnit = document.getElementById('modalDocUnit');
    const modalDocStatus = document.getElementById('modalDocStatus');
    const modalFileName = document.getElementById('modalFileName');
    const modalFileSize = document.getElementById('modalFileSize');
    const modalFileMime = document.getElementById('modalFileMime');
    const modalUploadedAt = document.getElementById('modalUploadedAt');
    const modalPreviewContainer = document.getElementById('modalPreviewContainer');
    const modalOpenTabBtn = document.getElementById('modalOpenTabBtn');
    const modalDownloadBtn = document.getElementById('modalDownloadBtn');

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    detailButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = this.dataset;

            modalTitle.textContent = d.docName || 'Document Detail';
            modalDocUnit.textContent = d.docUnit || '-';
            modalDocStatus.className = 'ps-doc-badge ' + (d.docStatusClass || 'ps-doc-empty');
            modalDocStatus.textContent = d.docStatus || '-';

            modalFileName.textContent = d.fileName || '-';
            modalFileSize.textContent = d.fileSize || '-';
            modalFileMime.textContent = d.fileMime || '-';
            modalUploadedAt.textContent = d.uploadedAt || '-';

            modalOpenTabBtn.href = d.previewUrl || '#';
            modalDownloadBtn.href = d.downloadUrl || '#';

            const mime = (d.fileMime || '').toLowerCase();
            const name = (d.fileName || '').toLowerCase();
            const isImage = mime.startsWith('image/') || /\.(png|jpe?g|webp|gif)$/.test(name);
            const isPdf = mime === 'application/pdf' || name.endsWith('.pdf');
            const isExternal = d.isExternal === '1';

            modalPreviewContainer.innerHTML = '';

            if (isExternal && d.externalUrl) {
                modalPreviewContainer.innerHTML =
                    '<div class="text-center py-4 px-3">' +
                        '<i class="bi bi-link-45deg fs-2 d-block mb-1" style="color: var(--brand-blue);"></i>' +
                        '<div class="fw-semibold mb-1" style="color: var(--brand-navy);">External Document Link</div>' +
                        '<div class="text-secondary small text-break">' + escapeHtml(d.externalUrl) + '</div>' +
                    '</div>';
            } else if (isImage && d.previewUrl) {
                const img = document.createElement('img');
                img.src = d.previewUrl;
                img.alt = d.fileName || 'Preview';
                img.className = 'img-fluid d-block mx-auto';
                img.style.maxHeight = '360px';
                img.style.objectFit = 'contain';
                modalPreviewContainer.appendChild(img);
            } else if (isPdf && d.previewUrl) {
                const iframe = document.createElement('iframe');
                iframe.src = d.previewUrl;
                iframe.title = d.fileName || 'PDF Preview';
                iframe.style.width = '100%';
                iframe.style.height = '380px';
                iframe.style.border = 'none';
                modalPreviewContainer.appendChild(iframe);
            } else {
                modalPreviewContainer.innerHTML =
                    '<div class="text-center py-4 px-3 text-secondary">' +
                        '<i class="bi bi-file-earmark-arrow-down fs-3 d-block mb-1" style="color: var(--brand-blue);"></i>' +
                        '<div class="fw-semibold mb-1" style="color: var(--brand-navy);">Preview unavailable for this file format</div>' +
                    '</div>';
            }
        });
    });

    const uploadForm = document.getElementById('showUploadDocumentForm');
    const uploadTitle = document.getElementById('showUploadModalTitle');
    const uploadSubtitle = document.getElementById('showUploadModalSubtitle');
    const uploadCurrentNotice = document.getElementById('showUploadCurrentNotice');
    const uploadCurrentName = document.getElementById('showUploadCurrentName');
    const uploadFileInput = document.getElementById('showUploadFileInput');
    const uploadUrlInput = document.getElementById('showUploadExternalUrlInput');

    document.querySelectorAll('.js-open-upload-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = this.dataset;
            if (uploadForm) uploadForm.action = d.uploadUrl || '';
            if (uploadTitle) uploadTitle.textContent = 'Upload: ' + (d.docName || 'Document');
            if (uploadSubtitle) uploadSubtitle.textContent = (d.periodLabel || '') + ' • Unit: ' + (d.docUnit || '-');
            if (uploadFileInput) uploadFileInput.value = '';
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
