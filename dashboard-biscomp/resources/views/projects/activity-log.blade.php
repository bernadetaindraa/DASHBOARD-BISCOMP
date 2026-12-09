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

@section('heading', $isGlobal ? __('Activity Log by Project') : __('Project Activity Log'))

@section('header-actions')
    <div class="d-flex flex-wrap align-items-center gap-2">
        @if(!$isGlobal && $project)
            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> {{ __('Back') }}
            </a>
            <a href="{{ route('activity-logs.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-collection"></i> {{ __('All Projects') }}
            </a>
        @else
            <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-folder2-open"></i> {{ __('Project List') }}
            </a>
        @endif
    </div>
@endsection

@section('content')

<div class="al-wrapper">

    @if($isGlobal)
        {{-- DIREKTORI ACTIVITY LOG PER PROJECT --}}
        <div class="al-card p-3">
            <form method="GET"
                  id="activityLogFilterForm"
                  action="{{ route('activity-logs.index') }}"
                  class="al-toolbar">
                <div class="al-toolbar-left">
                    <div class="pi-search-box" style="width: 280px;">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               id="activityLogSearchInput"
                               value="{{ request('search') }}"
                               autocomplete="off"
                               placeholder="{{ __('Search project code, customer, or group...') }}">
                    </div>
                </div>

                <div class="al-toolbar-right d-flex align-items-center flex-wrap justify-content-end gap-2">
                    @if(request()->filled('status') || request()->filled('search'))
                        <a href="{{ route('activity-logs.index') }}"
                           class="btn btn-sm lt-reset-btn">
                            <i class="bi bi-arrow-counterclockwise"></i> {{ __('Reset') }}
                        </a>
                    @endif

                    <select name="status"
                            class="form-select form-select-sm pi-filter-select"
                            aria-label="{{ __('Project Status') }}"
                            onchange="this.form.submit()">
                        <option value="">{{ __('All Status') }}</option>
                        <option value="active" @selected(request('status') === 'active')>{{ __('Active') }}</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>{{ __('Inactive') }}</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="al-card">
            <div class="al-card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 14px;">
                    <i class="bi bi-clock-history me-1" style="color: var(--brand-blue);"></i>
                    {{ __('Select Project to View Activity Log') }}
                </h6>
                <span class="text-secondary" style="font-size: 11.5px;">
                    {{ number_format(($projectLogsSummary ?? collect())->count()) }} {{ __('projects') }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table al-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 45px;" class="text-center">{{ __('No') }}</th>
                            <th>{{ __('Project Code') }}</th>
                            <th>{{ __('Customer Name') }}</th>
                            <th class="text-center">{{ __('Group') }}</th>
                            <th class="text-center">{{ __('Status') }}</th>
                            <th class="text-center">{{ __('Activities') }}</th>
                            <th>{{ __('Last Activity') }}</th>
                            <th class="text-end">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projectLogsSummary ?? [] as $index => $item)
                            @php
                                $proj = $item['project'];
                                $lastLog = $item['last_log'];
                            @endphp
                            <tr>
                                <td class="text-center text-secondary">{{ $index + 1 }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('projects.activity-log', $proj) }}" class="project-code-link">
                                        {{ $proj->project_code }}
                                    </a>
                                    @if($item['period_count'] > 1)
                                        <span class="badge text-bg-light border text-secondary ms-1" style="font-size: 10px;">
                                            {{ $item['period_count'] }} {{ __('Periods') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-semibold text-dark">{{ $proj->customer_name ?? '-' }}</td>
                                <td class="text-center">
                                    @if(!empty($proj->group_name))
                                        <span class="group-pill">{{ $proj->group_name }}</span>
                                    @else
                                        <span class="text-secondary">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item['is_active'])
                                        <span class="status-pill status-pill-active">{{ __('Active') }}</span>
                                    @else
                                        <span class="status-pill status-pill-inactive">{{ __('Inactive') }}</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold text-dark">
                                    {{ number_format($item['log_count']) }}
                                </td>
                                <td>
                                    @if($lastLog)
                                        <div class="text-dark" style="font-size: 11.5px;">{{ \Illuminate\Support\Str::limit($lastLog->description, 65) }}</div>
                                        <div class="text-muted" style="font-size: 10.5px;">
                                            {{ $lastLog->user?->name ?? 'System' }} • {{ $lastLog->created_at ? $lastLog->created_at->format('d M Y, H:i') : '-' }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('projects.activity-log', $proj) }}" class="btn btn-sm btn-secondary">
                                        <i class="bi bi-clock-history"></i> {{ __('View Log') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">
                                    <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                    {{ __('No projects found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- ACTIVITY LOG SPESIFIK PER PROJECT --}}
        @php
            $latestPeriod = $project->periods->sortByDesc('period_number')->first();
            $isProjectActive = strtolower(trim((string) ($latestPeriod?->status ?? 'active'))) === 'active';
        @endphp

        <div class="al-card p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge text-bg-light border text-primary fw-bold" style="font-size: 11.5px;">
                        {{ $project->project_code }}
                    </span>
                    <span class="fw-bold" style="color: var(--brand-navy); font-size: 14px;">
                        {{ $project->customer_name }}
                    </span>
                    <span class="text-secondary" style="font-size: 12px;">
                        Group: {{ $project->group_name ?? '-' }}
                    </span>
                    @if($isProjectActive)
                        <span class="status-pill status-pill-active">{{ __('Active') }}</span>
                    @else
                        <span class="status-pill status-pill-inactive">{{ __('Inactive') }}</span>
                    @endif
                </div>
                <span class="text-secondary" style="font-size: 11.5px;">
                    {{ number_format($logs->total()) }} {{ __('entries') }}
                </span>
            </div>
        </div>

        <div class="al-card p-3">
            <form method="GET"
                  id="activityLogFilterForm"
                  action="{{ route('projects.activity-log', $project) }}"
                  class="al-toolbar">
                <div class="al-toolbar-left">
                    <div class="pi-search-box" style="width: 280px;">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               id="activityLogSearchInput"
                               value="{{ request('search') }}"
                               autocomplete="off"
                               placeholder="{{ __('Search description or user...') }}">
                    </div>
                </div>

                <div class="al-toolbar-right d-flex align-items-center flex-wrap justify-content-end gap-2">
                    @if(request()->filled('action') || request()->filled('search'))
                        <a href="{{ route('projects.activity-log', $project) }}"
                           class="btn btn-sm lt-reset-btn">
                            <i class="bi bi-arrow-counterclockwise"></i> {{ __('Reset') }}
                        </a>
                    @endif

                    <select id="switchProjectLogSelect"
                            class="form-select form-select-sm pi-filter-select"
                            aria-label="{{ __('Switch Project') }}"
                            style="max-width: 230px;">
                        @foreach($allProjects ?? [] as $projOpt)
                            <option value="{{ route('projects.activity-log', $projOpt) }}" @selected($projOpt->id === $project->id)>
                                {{ $projOpt->project_code }} — {{ \Illuminate\Support\Str::limit($projOpt->customer_name, 22) }}
                            </option>
                        @endforeach
                    </select>

                    <select name="action"
                            class="form-select form-select-sm pi-filter-select"
                            aria-label="{{ __('Action Type') }}"
                            onchange="this.form.submit()">
                        <option value="">{{ __('All Actions') }}</option>
                        <option value="project.created" @selected(request('action') === 'project.created')>{{ __('Create Project') }}</option>
                        <option value="project.updated" @selected(request('action') === 'project.updated')>{{ __('Update Project') }}</option>
                        <option value="project.status_changed" @selected(request('action') === 'project.status_changed')>{{ __('Change Status') }}</option>
                        <option value="period.created" @selected(request('action') === 'period.created')>{{ __('Create Period') }}</option>
                        <option value="document.uploaded" @selected(request('action') === 'document.uploaded')>{{ __('Upload Document') }}</option>
                        <option value="document.verified" @selected(request('action') === 'document.verified')>{{ __('Verify Document') }}</option>
                        <option value="document.rejected" @selected(request('action') === 'document.rejected')>{{ __('Reject Document') }}</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="al-card">
            <div class="al-card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 14px;">
                    <i class="bi bi-clock-history me-1" style="color: var(--brand-blue);"></i>
                    {{ __('Activity History') }} — {{ $project->project_code }}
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
                                    'project.status_changed' => ['al-badge-verify', 'bi-toggle-on', 'Status'],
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
                                    @if(!empty($meta['period_number']))
                                        <span class="badge text-bg-light border text-secondary">P{{ $meta['period_number'] }}</span>
                                    @endif
                                    @if(!empty($meta['new_status']))
                                        <span class="badge text-bg-light border {{ $meta['new_status'] === 'active' ? 'text-success' : 'text-danger' }}">
                                            {{ $meta['new_status'] === 'active' ? __('Active') : __('Inactive') }}
                                        </span>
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
    @endif

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('activityLogFilterForm');
    const searchInput = document.getElementById('activityLogSearchInput');
    const switchProjectSelect = document.getElementById('switchProjectLogSelect');

    if (switchProjectSelect) {
        switchProjectSelect.addEventListener('change', function () {
            if (this.value) {
                window.location.href = this.value;
            }
        });
    }

    if (!form || !searchInput) return;

    let timer;
    searchInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            form.submit();
        }, 400);
    });

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(timer);
            form.submit();
        }
    });
});
</script>
@endpush
