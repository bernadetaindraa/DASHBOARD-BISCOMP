@extends('layouts.app')

@section('title', __('Document Verification'))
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

    .vf-decision-option {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border: 1px solid #dbe3ed;
        border-radius: 8px;
        cursor: pointer;
        background: #ffffff;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .vf-decision-option:has(input[value="verified"]:checked) {
        border-color: #16a34a;
        background: #f0fdf4;
    }

    .vf-decision-option:has(input[value="rejected"]:checked) {
        border-color: #dc2626;
        background: #fef2f2;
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
                        <th style="width: 115px;" class="text-center">{{ __('Action') }}</th>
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
                                <button type="button"
                                        class="btn btn-sm {{ $document->status === 'pending' ? 'btn-primary' : 'btn-secondary' }} js-open-review-modal"
                                        data-doc-id="{{ $document->id }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#reviewVerifyModal"
                                        data-verify-url="{{ route('projects.documents.verify', [$project, $document]) }}"
                                        data-project-url="{{ route('projects.show', $project) }}"
                                        data-project-code="{{ $project->project_code }}"
                                        data-customer-name="{{ $project->customer_name }}"
                                        data-period-label="Period {{ $period->period_number }} ({{ $period->year_entered }})"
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
                                    <i class="bi bi-patch-check"></i>
                                    <span>{{ $document->status === 'pending' ? __('Verify') : __('Review') }}</span>
                                </button>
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

{{-- REVIEW & VERIFY MODAL --}}
<div class="modal fade" id="reviewVerifyModal" tabindex="-1" aria-labelledby="reviewVerifyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="vfVerifyForm" action="" method="POST">
                @csrf
                <input type="hidden" name="redirect_to" value="verifications">
                <input type="hidden" name="return_status" value="{{ $status }}">
                <input type="hidden" name="return_unit" value="{{ $unit }}">
                <input type="hidden" name="return_search" value="{{ $search }}">

                <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="reviewVerifyModalLabel" style="color: #1e293b; font-size: 14px;">
                            Verifikasi Dokumen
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
                            <a href="#" id="vfOpenTabBtn" target="_blank" rel="noopener" class="btn btn-sm btn-secondary">
                                <i class="bi bi-box-arrow-up-right"></i> {{ __('Open Tab') }}
                            </a>
                            <a href="#" id="vfDownloadBtn" class="btn btn-sm btn-secondary">
                                <i class="bi bi-download"></i> {{ __('Download') }}
                            </a>
                        </div>
                    </div>

                    <div class="vf-preview-frame mb-4" id="vfPreviewContainer"></div>

                    <div class="border-top pt-3">
                        <label class="form-label fw-bold text-dark mb-2" style="font-size: 12px;">
                            {{ __('UI Verification Decision') }} <span class="text-danger">*</span>
                        </label>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="vf-decision-option w-100">
                                    <input type="radio" name="status" value="verified" id="vfDecisionVerified" class="form-check-input mt-0" checked>
                                    <div>
                                        <div class="fw-bold text-success" style="font-size: 12px;">
                                            <i class="bi bi-check-circle-fill me-1"></i>{{ __('Approve (Verified)') }}
                                        </div>
                                        <div class="text-secondary" style="font-size: 11px;">{{ __('Document is valid and compliant') }}</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="vf-decision-option w-100">
                                    <input type="radio" name="status" value="rejected" id="vfDecisionRejected" class="form-check-input mt-0">
                                    <div>
                                        <div class="fw-bold text-danger" style="font-size: 12px;">
                                            <i class="bi bi-x-circle-fill me-1"></i>{{ __('Reject / Revision (Rejected)') }}
                                        </div>
                                        <div class="text-secondary" style="font-size: 11px;">{{ __('Return to unit for re-upload') }}</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="vfNotesInput" class="form-label fw-semibold text-secondary mb-1" style="font-size: 11.5px;">
                                {{ __('Verification Notes') }} <span id="vfNotesReqMark" class="text-danger d-none">*</span>
                            </label>
                            <textarea name="notes"
                                      id="vfNotesInput"
                                      rows="2"
                                      class="form-control form-control-sm"
                                      placeholder="{{ __('Add notes (required if rejected)...') }}"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top py-2 px-4" style="background: #F8FAFC;">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-patch-check"></i> {{ __('Save Verification') }}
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

    const verifyForm = document.getElementById('vfVerifyForm');
    const modalTitle = document.getElementById('reviewVerifyModalLabel');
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
    const decisionVerified = document.getElementById('vfDecisionVerified');
    const decisionRejected = document.getElementById('vfDecisionRejected');
    const notesInput = document.getElementById('vfNotesInput');
    const notesReqMark = document.getElementById('vfNotesReqMark');

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    function syncNotesRequirement() {
        const isRejected = decisionRejected && decisionRejected.checked;
        if (notesInput) {
            notesInput.required = isRejected;
        }
        if (notesReqMark) {
            notesReqMark.classList.toggle('d-none', !isRejected);
        }
    }

    decisionVerified?.addEventListener('change', syncNotesRequirement);
    decisionRejected?.addEventListener('change', syncNotesRequirement);

    function populateReviewModal(btn) {
        const d = btn.dataset;
        if (verifyForm) verifyForm.action = d.verifyUrl || '';
        if (modalTitle) modalTitle.textContent = 'Verifikasi: ' + (d.docName || 'Dokumen');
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
        if (fileActionBtns) {
            fileActionBtns.classList.toggle('d-none', !hasFile);
        }
        if (openTabBtn) openTabBtn.href = d.previewUrl || '#';
        if (downloadBtn) downloadBtn.href = d.downloadUrl || '#';

        previewContainer.innerHTML = '';
        if (!hasFile) {
            previewContainer.innerHTML =
                '<div class="text-center py-4 px-3 text-secondary">' +
                    '<i class="bi bi-file-earmark-x fs-3 d-block mb-1"></i>' +
                    '<div class="fw-semibold text-dark">Belum ada file lampiran</div>' +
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
                        '<div class="fw-semibold mb-1 text-dark">External Document Link</div>' +
                        '<div class="text-secondary small text-break">' + escapeHtml(d.externalUrl) + '</div>' +
                    '</div>';
            } else if (isImage && d.previewUrl) {
                const img = document.createElement('img');
                img.src = d.previewUrl;
                img.alt = d.fileName || 'Preview';
                img.className = 'img-fluid d-block mx-auto';
                img.style.maxHeight = '320px';
                img.style.objectFit = 'contain';
                previewContainer.appendChild(img);
            } else if (isPdf && d.previewUrl) {
                const iframe = document.createElement('iframe');
                iframe.src = d.previewUrl;
                iframe.title = d.fileName || 'PDF Preview';
                iframe.style.width = '100%';
                iframe.style.height = '340px';
                iframe.style.border = 'none';
                previewContainer.appendChild(iframe);
            } else {
                previewContainer.innerHTML =
                    '<div class="text-center py-4 px-3 text-secondary">' +
                        '<i class="bi bi-file-earmark-arrow-down fs-3 d-block mb-1" style="color: var(--brand-blue);"></i>' +
                        '<div class="fw-semibold text-dark">Preview tidak tersedia untuk format file ini</div>' +
                        '<div class="small">Silakan gunakan tombol Download di atas untuk memeriksa file.</div>' +
                    '</div>';
            }
        }

        if (d.currentStatus === 'rejected' && decisionRejected) {
            decisionRejected.checked = true;
        } else if (decisionVerified) {
            decisionVerified.checked = true;
        }
        if (notesInput) notesInput.value = '';
        syncNotesRequirement();
    }

    document.querySelectorAll('.js-open-review-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            populateReviewModal(this);
        });
    });

    // Auto-buka modal verifikasi jika pengguna datang dari klik notifikasi dokumen tertentu
    const focusDocId = @json($focusDocumentId);
    if (focusDocId) {
        const targetBtn = document.querySelector('.js-open-review-modal[data-doc-id="' + focusDocId + '"]');
        const modalEl = document.getElementById('reviewVerifyModal');
        if (targetBtn && modalEl) {
            populateReviewModal(targetBtn);
            const modalInstance = new bootstrap.Modal(modalEl);
            modalInstance.show();
        }
    }
});
</script>
@endpush
