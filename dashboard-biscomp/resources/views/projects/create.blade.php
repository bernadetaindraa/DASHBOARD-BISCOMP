@extends('layouts.app')

@section('title', __('Add Project'))

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <a href="{{ route('projects.index') }}">{{ __('Projects') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <span class="crumb-current">{{ __('Create Project') }}</span>
@endsection

@section('heading', __('Create Project'))

@section('header-actions')
    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
        <i class="bi bi-arrow-left"></i> {{ __('Back') }}
    </a>
@endsection

@section('content')

@php
    $docList = ($documentTypes ?? collect())->isNotEmpty()
        ? $documentTypes
        : collect([
            (object) ['code' => 'PROPOSAL', 'name' => 'Proposal', 'responsible_unit_code' => 'AMS'],
            (object) ['code' => 'GI', 'name' => 'General Information', 'responsible_unit_code' => 'AMS'],
            (object) ['code' => 'RR', 'name' => 'Risk Register', 'responsible_unit_code' => 'AMS'],
            (object) ['code' => 'PA', 'name' => 'Profitability Analysis', 'responsible_unit_code' => 'AMS'],
            (object) ['code' => 'PI', 'name' => 'Project Information', 'responsible_unit_code' => 'AMS'],
            (object) ['code' => 'KONTRAK', 'name' => 'Contract', 'responsible_unit_code' => 'US'],
            (object) ['code' => 'BOQ', 'name' => 'Material / BoQ', 'responsible_unit_code' => 'UO'],
        ]);
@endphp

<style>
    .cp-wrapper {
        font-size: 12.5px;
        color: var(--text-main);
    }

    .cp-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        overflow: hidden;
        margin-bottom: 14px;
    }

    .cp-card-header {
        padding: 14px 18px;
        border-bottom: 1px solid #F1F5F9;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cp-icon-box {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: rgba(0, 82, 180, 0.08);
        color: var(--brand-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .cp-icon-teal {
        background: rgba(0, 163, 137, 0.12);
        color: var(--brand-teal);
    }

    .cp-card-body {
        padding: 18px;
    }

    .cp-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--brand-navy);
        margin-bottom: 5px;
    }

    .cp-doc-row {
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        padding: 10px 12px;
        background: #ffffff;
    }

    .cp-doc-row:hover {
        border-color: rgba(0, 82, 180, 0.3);
        background: #F8FAFC;
    }
</style>

<div class="cp-wrapper">
    <form id="createProjectForm" action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3 align-items-start">
            <div class="col-lg-7">
                <div class="cp-card" style="border-top: 3px solid var(--brand-blue);">
                    <div class="cp-card-header">
                        <div class="cp-icon-box">
                            <i class="bi bi-folder-plus"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 15px;">
                            {{ __('Project Information') }}
                        </h5>
                    </div>

                    <div class="cp-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label cp-label">{{ __('Project Code') }} <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="createProjectCode"
                                       name="project_code"
                                       class="form-control form-control-sm @error('project_code') is-invalid @enderror"
                                       value="{{ old('project_code') }}"
                                       placeholder="e.g. PRJ-001"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="createGroupName" class="form-label cp-label">{{ __('Group') }}</label>
                                <select id="createGroupName"
                                        name="group_name"
                                        class="form-select form-select-sm @error('group_name') is-invalid @enderror">
                                    <option value="">{{ __('Select Group') }}</option>
                                    <option value="GA" @selected(old('group_name') === 'GA')>GA</option>
                                    <option value="NGA" @selected(old('group_name') === 'NGA')>NGA</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label cp-label">{{ __('Customer Name') }} <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="createCustomerName"
                                       name="customer_name"
                                       class="form-control form-control-sm @error('customer_name') is-invalid @enderror"
                                       value="{{ old('customer_name') }}"
                                       placeholder="{{ __('Customer Name') }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label cp-label">{{ __('Year Entered') }} <span class="text-danger">*</span></label>
                                <input type="number"
                                       id="createYearEntered"
                                       name="year_entered"
                                       class="form-control form-control-sm @error('year_entered') is-invalid @enderror"
                                       value="{{ old('year_entered', date('Y')) }}"
                                       min="2000"
                                       max="2100"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label cp-label">{{ __('AMS PIC') }}</label>
                                <select name="ams_user_id" class="form-select form-select-sm">
                                    <option value="">{{ __('Select AMS PIC') }}</option>
                                    @foreach($amsUsers as $user)
                                        <option value="{{ $user->id }}" @selected(old('ams_user_id') == $user->id)>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label cp-label">{{ __('Start Date') }}</label>
                                <input type="date"
                                       name="start_date"
                                       class="form-control form-control-sm"
                                       value="{{ old('start_date') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label cp-label">{{ __('End Date') }}</label>
                                <input type="date"
                                       name="end_date"
                                       class="form-control form-control-sm"
                                       value="{{ old('end_date') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="cp-card" style="border-top: 3px solid var(--brand-teal);">
                    <div class="cp-card-header">
                        <div class="cp-icon-box cp-icon-teal">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 15px;">
                            {{ __('Upload 7 Documents') }}
                        </h5>
                    </div>

                    <div class="cp-card-body">
                        <div class="d-flex flex-column gap-2">
                            @foreach($docList as $index => $docType)
                                @php $code = strtoupper((string) $docType->code); @endphp
                                <div class="cp-doc-row">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="fw-bold" style="color: var(--brand-navy); font-size: 12.5px;">
                                            {{ $index + 1 }}. {{ $docType->name }}
                                        </div>
                                        <span class="badge text-bg-light border text-secondary" style="font-size: 10.5px;">
                                            {{ $docType->responsible_unit_code }}
                                        </span>
                                    </div>
                                    <input type="file"
                                           name="documents[{{ $code }}][file]"
                                           class="form-control form-control-sm js-create-doc-file"
                                           accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.ppt,.pptx,.jpg,.jpeg,.png,.webp,.zip">
                                    <input type="url"
                                           name="documents[{{ $code }}][external_url]"
                                           class="form-control form-control-sm mt-1 js-create-doc-url"
                                           value="{{ old("documents.{$code}.external_url") }}"
                                           placeholder="{{ __('External URL https://... (optional)') }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cp-card p-3">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    {{ __('Cancel') }}
                </a>
                <button type="button" id="openConfirmCreateBtn" class="btn btn-primary">
                    <i class="bi bi-check2-circle"></i>
                    <span>{{ __('Save Project') }}</span>
                </button>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="confirmCreateProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                <h6 class="modal-title fw-bold mb-0" style="color: var(--brand-navy); font-size: 14px;">
                    <i class="bi bi-check-circle me-1 text-primary"></i> {{ __('Confirm Create Project') }}
                </h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-3" style="font-size: 12.5px;">
                <div class="p-3 rounded-3 border" style="background: #F8FAFC;">
                    <div class="mb-1"><span class="text-secondary">{{ __('Project Code') }}:</span> <strong id="confirmCreateCode">-</strong></div>
                    <div class="mb-1"><span class="text-secondary">{{ __('Customer') }}:</span> <strong id="confirmCreateCustomer">-</strong></div>
                    <div class="mb-1"><span class="text-secondary">{{ __('Group') }}:</span> <strong id="confirmCreateGroup">-</strong></div>
                    <div class="mb-1"><span class="text-secondary">{{ __('Year') }}:</span> <strong id="confirmCreateYear">-</strong></div>
                    <div><span class="text-secondary">{{ __('Uploaded Documents') }}:</span> <strong id="confirmCreateDocCount">0</strong></div>
                </div>
            </div>

            <div class="modal-footer border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" id="confirmCreateSubmitBtn" class="btn btn-sm btn-primary">
                    <i class="bi bi-check2-circle"></i> {{ __('Save Project') }}
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('createProjectForm');
    const openBtn = document.getElementById('openConfirmCreateBtn');
    const submitBtn = document.getElementById('confirmCreateSubmitBtn');
    const modalEl = document.getElementById('confirmCreateProjectModal');

    if (openBtn && form && modalEl) {
        const modal = new bootstrap.Modal(modalEl);

        openBtn.addEventListener('click', function () {
            if (!form.reportValidity()) {
                return;
            }

            document.getElementById('confirmCreateCode').textContent =
                document.getElementById('createProjectCode')?.value.trim() || '-';
            document.getElementById('confirmCreateCustomer').textContent =
                document.getElementById('createCustomerName')?.value.trim() || '-';
            document.getElementById('confirmCreateGroup').textContent =
                document.getElementById('createGroupName')?.value.trim() || '-';
            document.getElementById('confirmCreateYear').textContent =
                document.getElementById('createYearEntered')?.value.trim() || '-';

            let docCount = 0;
            document.querySelectorAll('.cp-doc-row').forEach(function (row) {
                const fileInput = row.querySelector('.js-create-doc-file');
                const urlInput = row.querySelector('.js-create-doc-url');
                if ((fileInput && fileInput.files.length > 0) || (urlInput && urlInput.value.trim() !== '')) {
                    docCount++;
                }
            });
            document.getElementById('confirmCreateDocCount').textContent = docCount + ' files';

            modal.show();
        });

        submitBtn?.addEventListener('click', function () {
            modal.hide();
            form.submit();
        });
    }
});
</script>
@endpush
