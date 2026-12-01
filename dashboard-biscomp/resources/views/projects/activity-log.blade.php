@extends('layouts.app')

@section('title', $isGlobal ? __('Activity Log') : __('Activity Log') . ' - ' . $project->project_code)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <a href="{{ route('projects.index') }}">{{ __('Projects') }}</a>
    @if(!$isGlobal && $project)
        <i class="bi bi-chevron-right crumb-sep"></i>
        <a href="{{ route('projects.show', $project) }}">{{ $project->project_code }}</a>
    @endif
    <i class="bi bi-chevron-right crumb-sep"></i>
    <span class="crumb-current">{{ __('Activity Log') }}</span>
@endsection

@section('heading', $isGlobal ? __('Activity Log') : __('Project Activity Log'))

@section('header-actions')
    <div class="d-flex flex-wrap align-items-center gap-2">
        @if(!$isGlobal && $project)
            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> {{ __('Back') }}
            </a>
            <a href="{{ route('activity-logs.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-clock-history"></i> {{ __('All Activity Logs') }}
            </a>
        @else
            <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-folder2-open"></i> {{ __('Project List') }}
            </a>
        @endif
    </div>
@endsection

@section('content')

<style>
    .al-wrapper {
        font-size: 12px;
        line-height: 1.5;
        color: var(--text-main);
    }

    .al-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 14px;
    }

    .al-card-header {
        padding: 12px 16px;
        border-bottom: 1px solid #E2E8F0;
        background: #ffffff;
    }

    .al-table {
        margin-bottom: 0;
        font-size: 12px;
    }

    .al-table thead th {
        background: #F8FAFC;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 8px 12px;
        border-bottom: 1px solid #E2E8F0;
        white-space: nowrap;
    }

    .al-table tbody td {
        padding: 8px 12px;
        font-size: 12px;
        line-height: 1.5;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
    }

    .al-table tbody tr:last-child td {
        border-bottom: none;
    }

    .al-table tbody tr:hover td {
        background: #F8FAFC;
    }

    .al-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .al-badge-create { background: #DCFCE7; color: #166534; }
    .al-badge-update { background: #EFF6FF; color: #1D4ED8; }
    .al-badge-delete { background: #FEE2E2; color: #991B1B; }
    .al-badge-upload { background: #CCFBF1; color: #0F766E; }
    .al-badge-verify { background: #FEF3C7; color: #92400E; }
</style>

<div class="al-wrapper">

    @if(!$isGlobal && $project)
        <div class="al-card p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <span class="badge text-bg-light border text-primary fw-bold me-2" style="font-size: 11.5px;">
                        {{ $project->project_code }}
                    </span>
                    <span class="fw-bold" style="color: var(--brand-navy); font-size: 14px;">
                        {{ $project->customer_name }}
                    </span>
                    <span class="text-secondary ms-2" style="font-size: 12px;">
                        Group: {{ $project->group_name ?? '-' }}
                    </span>
                </div>
                <span class="text-secondary" style="font-size: 11.5px;">
                    {{ $logs->total() }} {{ __('entries') }}
                </span>
            </div>
        </div>
    @endif

    <div class="al-card p-3">
        <form method="GET"
              action="{{ $isGlobal ? route('activity-logs.index') : route('projects.activity-log', $project) }}"
              class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('Action Type') }}</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">{{ __('All Actions') }}</option>
                    <option value="project.created" @selected(request('action') === 'project.created')>{{ __('Create Project') }}</option>
                    <option value="project.updated" @selected(request('action') === 'project.updated')>{{ __('Update Project') }}</option>
                    <option value="project.deleted" @selected(request('action') === 'project.deleted')>{{ __('Delete Project') }}</option>
                    <option value="period.created" @selected(request('action') === 'period.created')>{{ __('Create Period') }}</option>
                    <option value="period.deleted" @selected(request('action') === 'period.deleted')>{{ __('Delete Period') }}</option>
                    <option value="document.uploaded" @selected(request('action') === 'document.uploaded')>{{ __('Upload Document') }}</option>
                    <option value="document.verified" @selected(request('action') === 'document.verified')>{{ __('Verify Document') }}</option>
                    <option value="document.rejected" @selected(request('action') === 'document.rejected')>{{ __('Reject Document') }}</option>
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label fw-semibold text-secondary mb-1" style="font-size: 11px;">{{ __('Search') }}</label>
                <input type="text"
                       name="search"
                       class="form-control form-control-sm"
                       value="{{ request('search') }}"
                       placeholder="{{ __('Search description, project code, or user...') }}">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-funnel"></i> {{ __('Filter') }}
                </button>
                <a href="{{ $isGlobal ? route('activity-logs.index') : route('projects.activity-log', $project) }}"
                   class="btn btn-secondary btn-sm">
                    {{ __('Reset') }}
                </a>
            </div>
        </form>
    </div>

    <div class="al-card">
        <div class="al-card-header d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 14px;">
                <i class="bi bi-clock-history me-1" style="color: var(--brand-blue);"></i>
                {{ __('Activity History') }}
            </h6>
            <span class="text-secondary" style="font-size: 11.5px;">
                {{ number_format($logs->total()) }} {{ __('entries') }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table al-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 45px;" class="text-center">{{ __('No') }}</th>
                        <th>{{ __('Timestamp') }}</th>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Action') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Details') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $index => $log)
                        @php
                            $meta = is_array($log->metadata) ? $log->metadata : [];
                            [$badgeClass, $icon, $label] = match ($log->action) {
                                'project.created', 'period.created' => ['al-badge-create', 'bi-plus-circle-fill', 'Create'],
                                'project.updated' => ['al-badge-update', 'bi-pencil-fill', 'Update'],
                                'project.deleted', 'period.deleted' => ['al-badge-delete', 'bi-trash-fill', 'Delete'],
                                'document.uploaded' => ['al-badge-upload', 'bi-cloud-arrow-up-fill', 'Upload'],
                                'document.verified' => ['al-badge-create', 'bi-patch-check-fill', 'Verified'],
                                'document.rejected' => ['al-badge-delete', 'bi-x-circle-fill', 'Rejected'],
                                default => ['al-badge-verify', 'bi-activity', $log->action],
                            };
                        @endphp
                        <tr>
                            <td class="text-center text-secondary">{{ $logs->firstItem() + $index }}</td>
                            <td class="text-nowrap text-secondary">
                                {{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="fw-semibold text-dark">
                                <i class="bi bi-person-circle text-secondary me-1"></i>
                                {{ $log->user?->name ?? 'System' }}
                            </td>
                            <td>
                                <span class="al-badge {{ $badgeClass }}">
                                    <i class="bi {{ $icon }}"></i>
                                    {{ $label }}
                                </span>
                            </td>
                            <td>{{ $log->description }}</td>
                            <td>
                                @if(!empty($meta['project_code']))
                                    <span class="badge text-bg-light border text-primary">{{ $meta['project_code'] }}</span>
                                @endif
                                @if(!empty($meta['document_name']))
                                    <span class="badge text-bg-light border text-dark">{{ $meta['document_name'] }}</span>
                                @endif
                                @if(!empty($meta['notes']))
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        Notes: {{ $meta['notes'] }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                {{ __('No activity logs recorded yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" style="background: #FCFCFD;">
                <div class="text-secondary small">
                    {{ __('Showing') }} {{ $logs->firstItem() }}–{{ $logs->lastItem() }} {{ __('of') }} {{ $logs->total() }} {{ __('entries') }}
                </div>
                <div>
                    {{ $logs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

@endsection
