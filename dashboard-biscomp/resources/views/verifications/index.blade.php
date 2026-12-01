@extends('layouts.app')

@section('title', __('Document Verification'))

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <span class="crumb-current">{{ __('Verification') }}</span>
@endsection

@section('heading', __('Document Verification'))

@section('header-actions')
    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
        <i class="bi bi-folder2-open"></i> {{ __('Project List') }}
    </a>
@endsection

@section('content')

@php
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
    .vf-wrapper {
        font-size: 12px;
        line-height: 1.5;
        color: #334155;
    }

    /* SUMMARY CARDS */
    .vf-kpi-card {
        display: block;
        text-decoration: none;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
        height: 100%;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .vf-kpi-card:hover {
        border-color: #cbd5e1;
        background: #fcfcfd;
    }

    .vf-kpi-card.active {
        border-color: var(--brand-blue);
        box-shadow: 0 0 0 1px var(--brand-blue);
    }

    .vf-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
    }

    .vf-kpi-value {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 4px;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
    }

    .vf-kpi-sub {
        font-size: 11px;
        color: #64748b;
        margin-top: 4px;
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

    .vf-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 12px;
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

    /* TOOLBAR */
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

    .vf-filter-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .vf-filter-select {
        height: 30px;
        padding: 0 26px 0 9px;
        font-size: 11.5px;
        color: #334155;
        background-color: #ffffff;
        border: 1px solid #dbe3ed;
        border-radius: 6px;
        width: auto;
        min-width: 135px;
    }

    /* TABLE */
    .monitoring-table-wrapper {
        width: 100%;
        max-height: 70vh;
        overflow: auto;
        border: 1px solid #dbe3ed;
        border-radius: 4px;
        background: #ffffff;
    }

    .excel-table.table {
        width: 100%;
        min-width: 920px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        color: #334155;
        font-size: 12px;
    }

    .excel-table.table thead th,
    .excel-table.table tbody td {
        border-right: 1px solid #dbe3ed;
        border-bottom: 1px solid #dbe3ed;
        padding: 10px 11px;
        vertical-align: middle;
        font-size: 12px;
        line-height: 1.45;
    }

    .excel-table.table th:last-child,
    .excel-table.table td:last-child {
        border-right: none;
    }

    .excel-table.table tbody tr:last-child td {
        border-bottom: none;
    }

    .excel-table.table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #e9eef5;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-transform: none;
        letter-spacing: normal;
        white-space: nowrap;
        border-bottom: 1px solid #cbd5e1;
    }

    .excel-table.table thead th:first-child {
        background: #e2e8f0;
    }

    .excel-table.table tbody td {
        background: #ffffff;
        color: #475569;
    }

    .excel-table.table tbody tr:hover td {
        background: #f8fafc;
    }

    .excel-table.table tbody tr.vf-row-focus td {
        background: #eff6ff;
    }

    .customer-cell {
        color: #1e293b;
        font-weight: 600;
    }

    .project-code {
        color: #1d4ed8;
        font-weight: 600;
        text-decoration: none;
    }

    .project-code:hover {
        text-decoration: underline;
    }

    .vf-unit-pill {
        display: inline-block;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 4px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-verified { background: #dcfce7; color: #166534; }
    .status-pending  { background: #fef3c7; color: #92400e; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

    .vf-note-preview {
        margin-top: 3px;
        font-size: 11px;
        color: #64748b;
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .empty-state {
        color: #64748b !important;
        padding: 36px !important;
        text-align: center;
    }

    /* MODAL PREVIEW + DECISION */
    .vf-meta-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 12px;
    }

    .vf-meta-label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #64748b;
    }

    .vf-meta-val {
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        word-break: break-word;
    }

    .vf-preview-frame {
        border: 1px solid #dbe3ed;
        border-radius: 8px;
        background: #f8fafc;
        overflow: hidden;
    }

    /* THREE-DOTS ACTION MENU */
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
        padding: 7px 10px;
        border-radius: 5px;
        color: #334155;
        font-size: 12px;
    }

    .action-menu .dropdown-item:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .vf-confirm-banner {
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 12px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .vf-confirm-banner.is-verify {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .vf-confirm-banner.is-reject {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .monitoring-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 13px;
    }

    .pagination-info {
        color: #64748b;
        font-size: 11.5px;
    }

    .monitoring-pagination .pagination {
        margin: 0;
        gap: 3px;
    }

    .monitoring-pagination .page-link {
        background: #fff;
        border: 1px solid #dbe3ed;
        color: #475569;
        font-size: 11.5px;
        border-radius: 5px;
    }

    .monitoring-pagination .page-item.active .page-link {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
    }
</style>

<div class="vf-wrapper">

    {{-- SUMMARY STRIP --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <a href="{{ route('verifications.index', array_filter(['status' => 'pending', 'unit' => $unit, 'search' => $search])) }}"
               class="vf-kpi-card {{ $status === 'pending' ? 'active' : '' }}">
                <div class="vf-kpi-label">{{ __('Pending Verification') }} ({{ __('Pending') }})</div>
                <div class="vf-kpi-value">{{ number_format($counts['pending']) }}</div>
                <div class="vf-kpi-sub">{{ __('Documents newly uploaded by UB (AMS), US, UO') }}</div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('verifications.index', array_filter(['status' => 'verified', 'unit' => $unit, 'search' => $search])) }}"
               class="vf-kpi-card {{ $status === 'verified' ? 'active' : '' }}">
                <div class="vf-kpi-label">{{ __('Verified') }}</div>
                <div class="vf-kpi-value">{{ number_format($counts['verified']) }}</div>
                <div class="vf-kpi-sub">{{ __('Documents approved by UI') }}</div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('verifications.index', array_filter(['status' => 'rejected', 'unit' => $unit, 'search' => $search])) }}"
               class="vf-kpi-card {{ $status === 'rejected' ? 'active' : '' }}">
                <div class="vf-kpi-label">{{ __('Rejected / Revision Needed') }}</div>
                <div class="vf-kpi-value">{{ number_format($counts['rejected']) }}</div>
                <div class="vf-kpi-sub">{{ __('Returned to respective unit for re-upload') }}</div>
            </a>
        </div>
    </div>

    {{-- MAIN TABLE CARD --}}
    <div class="content-card monitoring-card">
        <form id="vfFilterForm" method="GET" action="{{ route('verifications.index') }}">
            <div class="vf-header-row">
                <div class="d-flex align-items-baseline gap-2">
                    <h5 class="mb-0">{{ __('Document Verification Queue') }}</h5>
                    <span class="text-secondary" style="font-size: 11.5px;">{{ $documents->total() }} {{ __('documents') }}</span>
                </div>

                <div class="monitoring-search">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               id="vfSearchInput"
                               value="{{ $search }}"
                               autocomplete="off"
                               placeholder="{{ __('Search project code, customer, document, uploader...') }}">
                    </div>
                </div>
            </div>

            <div class="monitoring-toolbar">
                <div class="vf-filter-group">
                    <select name="status" class="form-select form-select-sm vf-filter-select js-vf-auto-submit" aria-label="{{ __('Status') }}">
                        <option value="pending" @selected($status === 'pending')>{{ __('Pending Verification') }} ({{ $counts['pending'] }})</option>
                        <option value="verified" @selected($status === 'verified')>{{ __('Verified') }} ({{ $counts['verified'] }})</option>
                        <option value="rejected" @selected($status === 'rejected')>{{ __('Rejected / Revision Needed') }} ({{ $counts['rejected'] }})</option>
                        <option value="all" @selected($status === 'all')>{{ __('All Status') }}</option>
                    </select>

                    <select name="unit" class="form-select form-select-sm vf-filter-select js-vf-auto-submit" aria-label="{{ __('Unit') }}">
                        <option value="">{{ __('All Units') }}</option>
                        <option value="AMS" @selected($unit === 'AMS')>UB / AMS</option>
                        <option value="US" @selected($unit === 'US')>US (Legal)</option>
                        <option value="UO" @selected($unit === 'UO')>UO (Operation)</option>
                    </select>
                </div>

                <a href="{{ route('verifications.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> {{ __('Reset') }}
                </a>
            </div>
        </form>

        <div class="monitoring-table-wrapper">
            <table class="table excel-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 48px;" class="text-center">{{ __('No') }}</th>
                        <th style="min-width: 210px;">{{ __('Project') }}</th>
                        <th style="min-width: 170px;">{{ __('Document') }}</th>
                        <th style="width: 85px;" class="text-center">{{ __('Unit') }}</th>
                        <th style="min-width: 190px;">{{ __('File & Uploader') }}</th>
                        <th style="width: 135px;">{{ __('Upload Date') }}</th>
                        <th style="width: 145px;">{{ __('Status') }}</th>
                        <th style="width: 68px;" class="text-center">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $index => $document)
                        @php
                            $period = $document->period;
                            $project = $period->project;
                            $docType = $document->documentType;
                            $unitCode = strtoupper((string) ($docType->responsible_unit_code ?? ''));
                            $evidence = $document->currentEvidence;
                            $hasFile = $evidence && (!empty($evidence->file_path) || !empty($evidence->external_url));
                            $uploadedAt = $evidence?->uploaded_at ?? $evidence?->created_at ?? $document->updated_at;
                            $uploaderName = $evidence?->uploader?->name ?? '-';
                            $fileName = $evidence?->original_file_name
                                ?: ($evidence?->file_path ? basename($evidence->file_path) : ($evidence?->external_url ? 'External Link' : '-'));

                            $latestVerification = $evidence?->verifications?->sortByDesc('id')->first();
                            $latestNote = $latestVerification?->notes;
                            $latestVerifier = $latestVerification?->verifier?->name;
                            $latestVerifiedAt = $latestVerification?->verified_at?->format('d M Y, H:i');

                            [$statusClass, $statusIcon, $statusLabel] = match ($document->status) {
                                'verified' => ['status-verified', 'bi-check-circle-fill', 'Verified'],
                                'rejected' => ['status-rejected', 'bi-x-circle-fill', 'Rejected'],
                                default    => ['status-pending', 'bi-clock-fill', 'Pending'],
                            };

                            $previewUrl = $hasFile ? route('projects.evidences.preview', [$project, $evidence]) : '';
                            $downloadUrl = $hasFile ? route('projects.evidences.download', [$project, $evidence]) : '';
                            $rowNo = ($documents->firstItem() ?? 1) + $index;
                        @endphp
                        <tr class="{{ $focusDocumentId === $document->id ? 'vf-row-focus' : '' }}">
                            <td class="text-center text-secondary">{{ $rowNo }}</td>

                            <td>
                                <div class="customer-cell">{{ $project->customer_name }}</div>
                                <div class="mt-1 d-flex align-items-center gap-2" style="font-size: 11px;">
                                    <a href="{{ route('projects.show', $project) }}" class="project-code">
                                        {{ $project->project_code }}
                                    </a>
                                    <span class="text-muted">• Period {{ $period->period_number }}</span>
                                </div>
                            </td>

                            <td class="fw-semibold" style="color: #1e293b;">
                                {{ $docType->name ?? '-' }}
                            </td>

                            <td class="text-center">
                                <span class="vf-unit-pill">{{ $unitCode ?: '-' }}</span>
                            </td>

                            <td>
                                <div class="text-truncate" style="max-width: 210px;" title="{{ $hasFile ? $fileName : '' }}">
                                    @if($hasFile)
                                        <i class="bi bi-paperclip text-primary me-1"></i>{{ $fileName }}
                                    @else
                                        <span class="text-muted">Tanpa lampiran file</span>
                                    @endif
                                </div>
                                <div class="text-muted mt-1" style="font-size: 11px;">
                                    <i class="bi bi-person me-1"></i>{{ $uploaderName }}
                                </div>
                            </td>

                            <td class="text-nowrap">
                                {{ $uploadedAt ? $uploadedAt->format('d M Y, H:i') : '-' }}
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    <i class="bi {{ $statusIcon }}"></i>
                                    {{ $statusLabel }}
                                </span>
                                @if($latestNote)
                                    <div class="vf-note-preview" title="{{ $latestNote }}">
                                        {{ $latestNote }}
                                    </div>
                                @endif
                            </td>

                            <td class="text-center">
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
                                            <button type="button"
                                                    class="dropdown-item js-vf-open-detail"
                                                    data-doc-id="{{ $document->id }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#vfDetailModal"
                                                    data-verify-url="{{ route('projects.documents.verify', [$project, $document]) }}"
                                                    data-project-url="{{ route('projects.show', $project) }}"
                                                    data-project-code="{{ $project->project_code }}"
                                                    data-customer-name="{{ $project->customer_name }}"
                                                    data-period-label="{{ __('Period') }} {{ $period->period_number }} ({{ $period->year_entered }})"
                                                    data-doc-name="{{ $docType->name ?? '-' }}"
                                                    data-doc-unit="{{ $unitCode ?: '-' }}"
                                                    data-current-status="{{ $document->status }}"
                                                    data-status-label="{{ $statusLabel }}"
                                                    data-status-class="{{ $statusClass }}"
                                                    data-uploader="{{ $uploaderName }}"
                                                    data-uploaded-at="{{ $uploadedAt ? $uploadedAt->format('d M Y, H:i') : '-' }}"
                                                    data-has-file="{{ $hasFile ? '1' : '0' }}"
                                                    data-file-name="{{ $fileName }}"
                                                    data-file-size="{{ $formatFileSize($evidence?->file_size) }}"
                                                    data-file-mime="{{ $evidence?->mime_type ?? ($evidence?->external_url ? 'External URL' : '-') }}"
                                                    data-preview-url="{{ $previewUrl }}"
                                                    data-download-url="{{ $downloadUrl }}"
                                                    data-is-external="{{ ($evidence && !empty($evidence->external_url) && empty($evidence->file_path)) ? '1' : '0' }}"
                                                    data-external-url="{{ $evidence?->external_url ?? '' }}"
                                                    data-latest-note="{{ $latestNote ?? '' }}"
                                                    data-latest-verifier="{{ $latestVerifier ?? '' }}"
                                                    data-latest-verified-at="{{ $latestVerifiedAt ?? '' }}">
                                                <i class="bi bi-eye text-primary"></i>
                                                <span>{{ __('Detail') }}</span>
                                            </button>
                                        </li>

                                        <li><hr class="dropdown-divider my-1"></li>

                                        <li>
                                            <button type="button"
                                                    class="dropdown-item js-vf-open-confirm"
                                                    data-decision="verified"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#vfConfirmModal"
                                                    data-verify-url="{{ route('projects.documents.verify', [$project, $document]) }}"
                                                    data-project-code="{{ $project->project_code }}"
                                                    data-customer-name="{{ $project->customer_name }}"
                                                    data-period-label="{{ __('Period') }} {{ $period->period_number }}"
                                                    data-doc-name="{{ $docType->name ?? '-' }}"
                                                    data-doc-unit="{{ $unitCode ?: '-' }}"
                                                    data-uploader="{{ $uploaderName }}"
                                                    data-file-name="{{ $hasFile ? $fileName : '' }}"
                                                    data-preview-url="{{ $previewUrl }}">
                                                <i class="bi bi-patch-check text-success"></i>
                                                <span>{{ __('Verify') }}</span>
                                            </button>
                                        </li>

                                        <li>
                                            <button type="button"
                                                    class="dropdown-item text-danger js-vf-open-confirm"
                                                    data-decision="rejected"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#vfConfirmModal"
                                                    data-verify-url="{{ route('projects.documents.verify', [$project, $document]) }}"
                                                    data-project-code="{{ $project->project_code }}"
                                                    data-customer-name="{{ $project->customer_name }}"
                                                    data-period-label="{{ __('Period') }} {{ $period->period_number }}"
                                                    data-doc-name="{{ $docType->name ?? '-' }}"
                                                    data-doc-unit="{{ $unitCode ?: '-' }}"
                                                    data-uploader="{{ $uploaderName }}"
                                                    data-file-name="{{ $hasFile ? $fileName : '' }}"
                                                    data-preview-url="{{ $previewUrl }}">
                                                <i class="bi bi-x-circle text-danger"></i>
                                                <span>{{ __('Reject') }}</span>
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="bi bi-check2-circle fs-3 text-success d-block mb-1"></i>
                                @if($status === 'pending')
                                    {{ __('No documents waiting for verification at the moment.') }}
                                @else
                                    {{ __('No documents match the current filter.') }}
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($documents->hasPages() || $documents->total() > 0)
            <div class="monitoring-pagination">
                <div class="pagination-info">
                    {{ __('Showing') }} <strong>{{ $documents->firstItem() ?? 0 }}</strong> – <strong>{{ $documents->lastItem() ?? 0 }}</strong>
                    {{ __('of') }} <strong>{{ $documents->total() }}</strong> {{ __('documents') }}
                </div>
                <div>
                    {{ $documents->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

{{-- DETAIL & PREVIEW MODAL --}}
<div class="modal fade" id="vfDetailModal" tabindex="-1" aria-labelledby="vfDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="vfDetailModalLabel" style="color: #1e293b; font-size: 14px;">
                        {{ __('Document Detail') }}
                    </h6>
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1" style="font-size: 11.5px;">
                        <a href="#" id="vfModalProjectLink" class="project-code">-</a>
                        <span id="vfModalCustomerName" class="text-secondary">-</span>
                        <span id="vfModalUnit" class="vf-unit-pill">-</span>
                        <span id="vfModalCurrentStatus" class="status-badge status-pending">-</span>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4" style="font-size: 12px;">
                <div class="vf-meta-box mb-3">
                    <div class="row g-2">
                        <div class="col-md-4 col-6">
                            <div class="vf-meta-label">{{ __('Period') }}</div>
                            <div class="vf-meta-val mt-1" id="vfModalPeriod">-</div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="vf-meta-label">{{ __('Uploaded By') }}</div>
                            <div class="vf-meta-val mt-1" id="vfModalUploader">-</div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="vf-meta-label">{{ __('Upload Date') }}</div>
                            <div class="vf-meta-val mt-1" id="vfModalUploadedAt">-</div>
                        </div>
                        <div class="col-md-8 col-6">
                            <div class="vf-meta-label">{{ __('File Name') }}</div>
                            <div class="vf-meta-val mt-1" id="vfModalFileName">-</div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="vf-meta-label">{{ __('Size / Type') }}</div>
                            <div class="vf-meta-val mt-1" id="vfModalFileMeta">-</div>
                        </div>
                    </div>
                </div>

                <div id="vfPreviousNoteBox" class="alert alert-light border py-2 px-3 mb-3 d-none" style="font-size: 11.5px;">
                    <div class="fw-semibold text-dark mb-1">
                        <i class="bi bi-chat-left-text me-1 text-primary"></i>
                        {{ __('Latest Verification History') }}
                        <span id="vfPrevVerifierMeta" class="text-secondary fw-normal ms-1"></span>
                    </div>
                    <div id="vfPrevNoteText" class="text-secondary"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold text-secondary" style="font-size: 11.5px;">{{ __('Document Preview') }}</span>
                    <div id="vfFileActionBtns" class="d-flex gap-2">
                        <a href="#" id="vfOpenTabBtn" target="_blank" rel="noopener" class="btn btn-sm btn-secondary hover-underline">
                            {{ __('Open Tab') }}
                        </a>
                        <a href="#" id="vfDownloadBtn" class="btn btn-sm btn-secondary">
                            <i class="bi bi-download"></i> {{ __('Download') }}
                        </a>
                    </div>
                </div>

                <div class="vf-preview-frame" id="vfPreviewContainer"></div>
            </div>

            <div class="modal-footer border-top py-2 px-4 d-flex justify-content-between" style="background: #F8FAFC;">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <div class="d-flex gap-2">
                    <button type="button" id="vfDetailToRejectBtn" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-x-circle"></i> {{ __('Reject') }}
                    </button>
                    <button type="button" id="vfDetailToVerifyBtn" class="btn btn-sm btn-success">
                        <i class="bi bi-patch-check"></i> {{ __('Verify') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CONFIRM VERIFY / REJECT MODAL --}}
<div class="modal fade" id="vfConfirmModal" tabindex="-1" aria-labelledby="vfConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="vfConfirmForm" action="" method="POST">
                @csrf
                <input type="hidden" name="status" id="vfConfirmStatusInput" value="verified">
                <input type="hidden" name="redirect_to" value="verifications">
                <input type="hidden" name="return_status" value="{{ $status }}">
                <input type="hidden" name="return_unit" value="{{ $unit }}">
                <input type="hidden" name="return_search" value="{{ $search }}">

                <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="vfConfirmModalLabel" style="color: #1e293b; font-size: 14px;">
                            {{ __('Confirm Verification') }}
                        </h6>
                        <small class="text-secondary" id="vfConfirmSubtitle" style="font-size: 11.5px;">-</small>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4" style="font-size: 12px;">
                    <div id="vfConfirmBanner" class="vf-confirm-banner is-verify mb-3">
                        <i id="vfConfirmBannerIcon" class="bi bi-patch-check-fill fs-5"></i>
                        <div id="vfConfirmQuestion" class="fw-semibold">
                            {{ __('Are you sure you want to verify (approve) this document?') }}
                        </div>
                    </div>

                    <div class="vf-meta-box mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark" id="vfConfirmDocName">-</span>
                            <span class="vf-unit-pill" id="vfConfirmDocUnit">-</span>
                        </div>
                        <div class="text-secondary" style="font-size: 11.5px;">
                            <span class="project-code me-1" id="vfConfirmProjectCode">-</span>
                            <span id="vfConfirmCustomerName">-</span>
                            <span class="ms-1 text-muted" id="vfConfirmPeriod"></span>
                        </div>
                        <div id="vfConfirmFileRow" class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center gap-2 d-none" style="font-size: 11.5px;">
                            <div class="text-truncate text-secondary">
                                <i class="bi bi-paperclip text-primary me-1"></i>
                                <span id="vfConfirmFileName">-</span>
                            </div>
                            <a href="#" id="vfConfirmPreviewLink" target="_blank" rel="noopener" class="hover-underline fw-semibold flex-shrink-0" style="color: var(--brand-blue);">
                                {{ __('View File') }}
                            </a>
                        </div>
                    </div>

                    <div>
                        <label for="vfConfirmNotesInput" class="form-label fw-semibold text-secondary mb-1" style="font-size: 11.5px;">
                            {{ __('Verification Notes') }} <span id="vfConfirmNotesReq" class="text-danger d-none">*</span>
                        </label>
                        <textarea name="notes"
                                  id="vfConfirmNotesInput"
                                  rows="2"
                                  class="form-control form-control-sm"
                                  placeholder="{{ __('Optional notes...') }}"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-top py-2 px-4" style="background: #F8FAFC;">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" id="vfConfirmSubmitBtn" class="btn btn-sm btn-success">
                        <i id="vfConfirmSubmitIcon" class="bi bi-patch-check"></i>
                        <span id="vfConfirmSubmitText">{{ __('Yes, Verify') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('vfFilterForm');
    const searchInput = document.getElementById('vfSearchInput');
    let searchTimer = null;

    document.querySelectorAll('.js-vf-auto-submit').forEach(function (el) {
        el.addEventListener('change', function () {
            filterForm.submit();
        });
    });

    if (searchInput && filterForm) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                filterForm.submit();
            }, 400);
        });
    }

    const i18n = {
        detailPrefix: @json(__('Detail') . ': '),
        confirmVerifyTitle: @json(__('Confirm Verification')),
        confirmRejectTitle: @json(__('Confirm Rejection')),
        verifyQuestion: @json(__('Are you sure you want to verify (approve) this document?')),
        rejectQuestion: @json(__('Are you sure you want to reject this document? It will be returned to the responsible unit for re-upload.')),
        yesVerify: @json(__('Yes, Verify')),
        yesReject: @json(__('Yes, Reject')),
        optionalNotes: @json(__('Optional notes...')),
        requiredRejectNotes: @json(__('Reason for rejection (required)...')),
        noAttachment: @json(__('No attachment uploaded yet')),
        extLink: @json(__('External Document Link')),
        noPreview: @json(__('Preview unavailable for this file format')),
        useDownload: @json(__('Please use the Download button above to inspect the file.')),
    };

    const detailModalEl = document.getElementById('vfDetailModal');
    const confirmModalEl = document.getElementById('vfConfirmModal');
    const detailModal = detailModalEl ? new bootstrap.Modal(detailModalEl) : null;
    const confirmModal = confirmModalEl ? new bootstrap.Modal(confirmModalEl) : null;

    const modalTitle = document.getElementById('vfDetailModalLabel');
    const projectLink = document.getElementById('vfModalProjectLink');
    const customerName = document.getElementById('vfModalCustomerName');
    const unitEl = document.getElementById('vfModalUnit');
    const statusBadge = document.getElementById('vfModalCurrentStatus');
    const periodEl = document.getElementById('vfModalPeriod');
    const uploaderEl = document.getElementById('vfModalUploader');
    const uploadedAtEl = document.getElementById('vfModalUploadedAt');
    const fileNameEl = document.getElementById('vfModalFileName');
    const fileMetaEl = document.getElementById('vfModalFileMeta');
    const previewContainer = document.getElementById('vfPreviewContainer');
    const fileActionBtns = document.getElementById('vfFileActionBtns');
    const openTabBtn = document.getElementById('vfOpenTabBtn');
    const downloadBtn = document.getElementById('vfDownloadBtn');
    const prevNoteBox = document.getElementById('vfPreviousNoteBox');
    const prevVerifierMeta = document.getElementById('vfPrevVerifierMeta');
    const prevNoteText = document.getElementById('vfPrevNoteText');

    const confirmForm = document.getElementById('vfConfirmForm');
    const confirmStatusInput = document.getElementById('vfConfirmStatusInput');
    const confirmTitle = document.getElementById('vfConfirmModalLabel');
    const confirmSubtitle = document.getElementById('vfConfirmSubtitle');
    const confirmBanner = document.getElementById('vfConfirmBanner');
    const confirmBannerIcon = document.getElementById('vfConfirmBannerIcon');
    const confirmQuestion = document.getElementById('vfConfirmQuestion');
    const confirmDocName = document.getElementById('vfConfirmDocName');
    const confirmDocUnit = document.getElementById('vfConfirmDocUnit');
    const confirmProjectCode = document.getElementById('vfConfirmProjectCode');
    const confirmCustomerName = document.getElementById('vfConfirmCustomerName');
    const confirmPeriod = document.getElementById('vfConfirmPeriod');
    const confirmFileRow = document.getElementById('vfConfirmFileRow');
    const confirmFileName = document.getElementById('vfConfirmFileName');
    const confirmPreviewLink = document.getElementById('vfConfirmPreviewLink');
    const confirmNotesInput = document.getElementById('vfConfirmNotesInput');
    const confirmNotesReq = document.getElementById('vfConfirmNotesReq');
    const confirmSubmitBtn = document.getElementById('vfConfirmSubmitBtn');
    const confirmSubmitIcon = document.getElementById('vfConfirmSubmitIcon');
    const confirmSubmitText = document.getElementById('vfConfirmSubmitText');

    let activeDetailData = null;

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    function populateDetailModal(d) {
        activeDetailData = Object.assign({}, d);
        if (modalTitle) modalTitle.textContent = i18n.detailPrefix + (d.docName || '-');
        if (projectLink) {
            projectLink.textContent = d.projectCode || '-';
            projectLink.href = d.projectUrl || '#';
        }
        if (customerName) customerName.textContent = d.customerName || '-';
        if (unitEl) unitEl.textContent = d.docUnit || '-';
        if (statusBadge) {
            statusBadge.className = 'status-badge ' + (d.statusClass || 'status-pending');
            statusBadge.textContent = d.statusLabel || '-';
        }
        if (periodEl) periodEl.textContent = d.periodLabel || '-';
        if (uploaderEl) uploaderEl.textContent = d.uploader || '-';
        if (uploadedAtEl) uploadedAtEl.textContent = d.uploadedAt || '-';
        if (fileNameEl) fileNameEl.textContent = d.fileName || '-';
        if (fileMetaEl) fileMetaEl.textContent = (d.fileSize || '-') + ' • ' + (d.fileMime || '-');

        if (prevNoteBox && prevNoteText) {
            if (d.latestNote && d.latestNote.trim() !== '') {
                prevNoteBox.classList.remove('d-none');
                prevNoteText.textContent = d.latestNote;
                const metaParts = [d.latestVerifier, d.latestVerifiedAt].filter(Boolean);
                if (prevVerifierMeta) {
                    prevVerifierMeta.textContent = metaParts.length ? '(' + metaParts.join(' • ') + ')' : '';
                }
            } else {
                prevNoteBox.classList.add('d-none');
            }
        }

        const hasFile = d.hasFile === '1';
        if (fileActionBtns) fileActionBtns.classList.toggle('d-none', !hasFile);
        if (openTabBtn) openTabBtn.href = d.previewUrl || '#';
        if (downloadBtn) downloadBtn.href = d.downloadUrl || '#';

        previewContainer.innerHTML = '';
        if (!hasFile) {
            previewContainer.innerHTML =
                '<div class="text-center py-4 px-3 text-secondary">' +
                    '<i class="bi bi-file-earmark-x fs-3 d-block mb-1"></i>' +
                    '<div class="fw-semibold text-dark">' + escapeHtml(i18n.noAttachment) + '</div>' +
                '</div>';
        } else {
            const mime = (d.fileMime || '').toLowerCase();
            const name = (d.fileName || '').toLowerCase();
            const isImage = mime.startsWith('image/') || /\.(png|jpe?g|webp|gif)$/.test(name);
            const isPdf = mime === 'application/pdf' || name.endsWith('.pdf');
            const isExternal = d.isExternal === '1';

            if (isExternal && d.externalUrl) {
                previewContainer.innerHTML =
                    '<div class="text-center py-4 px-3">' +
                        '<i class="bi bi-link-45deg fs-2 d-block mb-1" style="color: var(--brand-blue);"></i>' +
                        '<div class="fw-semibold mb-1 text-dark">' + escapeHtml(i18n.extLink) + '</div>' +
                        '<div class="text-secondary small text-break">' + escapeHtml(d.externalUrl) + '</div>' +
                    '</div>';
            } else if (isImage && d.previewUrl) {
                const img = document.createElement('img');
                img.src = d.previewUrl;
                img.alt = d.fileName || 'Preview';
                img.className = 'img-fluid d-block mx-auto';
                img.style.maxHeight = '340px';
                img.style.objectFit = 'contain';
                previewContainer.appendChild(img);
            } else if (isPdf && d.previewUrl) {
                const iframe = document.createElement('iframe');
                iframe.src = d.previewUrl;
                iframe.title = d.fileName || 'PDF Preview';
                iframe.style.width = '100%';
                iframe.style.height = '360px';
                iframe.style.border = 'none';
                previewContainer.appendChild(iframe);
            } else {
                previewContainer.innerHTML =
                    '<div class="text-center py-4 px-3 text-secondary">' +
                        '<i class="bi bi-file-earmark-arrow-down fs-3 d-block mb-1" style="color: var(--brand-blue);"></i>' +
                        '<div class="fw-semibold text-dark">' + escapeHtml(i18n.noPreview) + '</div>' +
                        '<div class="small">' + escapeHtml(i18n.useDownload) + '</div>' +
                    '</div>';
            }
        }
    }

    function populateConfirmModal(d, decision) {
        const isReject = decision === 'rejected';

        if (confirmForm) confirmForm.action = d.verifyUrl || '';
        if (confirmStatusInput) confirmStatusInput.value = isReject ? 'rejected' : 'verified';
        if (confirmTitle) confirmTitle.textContent = isReject ? i18n.confirmRejectTitle : i18n.confirmVerifyTitle;
        if (confirmSubtitle) confirmSubtitle.textContent = (d.docName || '-') + ' • Unit ' + (d.docUnit || '-');

        if (confirmBanner) {
            confirmBanner.classList.toggle('is-reject', isReject);
            confirmBanner.classList.toggle('is-verify', !isReject);
        }
        if (confirmBannerIcon) {
            confirmBannerIcon.className = isReject ? 'bi bi-x-circle-fill fs-5' : 'bi bi-patch-check-fill fs-5';
        }
        if (confirmQuestion) {
            confirmQuestion.textContent = isReject ? i18n.rejectQuestion : i18n.verifyQuestion;
        }

        if (confirmDocName) confirmDocName.textContent = d.docName || '-';
        if (confirmDocUnit) confirmDocUnit.textContent = d.docUnit || '-';
        if (confirmProjectCode) confirmProjectCode.textContent = d.projectCode || '-';
        if (confirmCustomerName) confirmCustomerName.textContent = d.customerName || '-';
        if (confirmPeriod) confirmPeriod.textContent = d.periodLabel ? '(' + d.periodLabel + ')' : '';

        const hasFileName = d.fileName && d.fileName.trim() !== '' && d.fileName !== '-';
        if (confirmFileRow) {
            confirmFileRow.classList.toggle('d-none', !hasFileName);
            if (hasFileName) {
                if (confirmFileName) confirmFileName.textContent = d.fileName;
                if (confirmPreviewLink) {
                    confirmPreviewLink.href = d.previewUrl || '#';
                    confirmPreviewLink.classList.toggle('d-none', !d.previewUrl);
                }
            }
        }

        if (confirmNotesInput) {
            confirmNotesInput.value = '';
            confirmNotesInput.required = isReject;
            confirmNotesInput.placeholder = isReject ? i18n.requiredRejectNotes : i18n.optionalNotes;
        }
        if (confirmNotesReq) {
            confirmNotesReq.classList.toggle('d-none', !isReject);
        }

        if (confirmSubmitBtn) {
            confirmSubmitBtn.className = isReject ? 'btn btn-sm btn-danger' : 'btn btn-sm btn-success';
        }
        if (confirmSubmitIcon) {
            confirmSubmitIcon.className = isReject ? 'bi bi-x-circle' : 'bi bi-patch-check';
        }
        if (confirmSubmitText) {
            confirmSubmitText.textContent = isReject ? i18n.yesReject : i18n.yesVerify;
        }
    }

    document.querySelectorAll('.js-vf-open-detail').forEach(function (btn) {
        btn.addEventListener('click', function () {
            populateDetailModal(this.dataset);
        });
    });

    document.querySelectorAll('.js-vf-open-confirm').forEach(function (btn) {
        btn.addEventListener('click', function () {
            populateConfirmModal(this.dataset, this.dataset.decision || 'verified');
        });
    });

    document.getElementById('vfDetailToVerifyBtn')?.addEventListener('click', function () {
        if (!activeDetailData) return;
        detailModal?.hide();
        populateConfirmModal(activeDetailData, 'verified');
        confirmModal?.show();
    });

    document.getElementById('vfDetailToRejectBtn')?.addEventListener('click', function () {
        if (!activeDetailData) return;
        detailModal?.hide();
        populateConfirmModal(activeDetailData, 'rejected');
        confirmModal?.show();
    });

    // Auto-buka modal detail jika pengguna datang dari klik notifikasi dokumen tertentu
    const focusDocId = @json($focusDocumentId);
    if (focusDocId) {
        const targetBtn = document.querySelector('.js-vf-open-detail[data-doc-id="' + focusDocId + '"]');
        if (targetBtn && detailModal) {
            populateDetailModal(targetBtn.dataset);
            detailModal.show();
        }
    }
});
</script>
@endpush
