@extends('layouts.app')

@section('title', __('Projects'))
@section('heading', __('Projects'))

@section('content')

<style>
    .pi-wrapper {
        font-size: 12px;
        line-height: 1.5;
        color: #334155;
    }

    .pi-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
        height: 100%;
    }

    .pi-kpi-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 4px;
    }

    .pi-kpi-value {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .pi-kpi-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .monitoring-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        color: #334155;
    }

    .monitoring-card h5 {
        color: #1e293b;
        font-size: 15px;
        font-weight: 700;
    }

    .monitoring-search {
        width: 260px;
        max-width: 100%;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 32px;
        background: #fff;
        border: 1px solid #dbe3ed;
        border-radius: 6px;
        padding: 0 10px;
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
        font-size: 12px;
    }

    .search-box input::placeholder {
        color: #94a3b8;
    }

    .search-box:focus-within {
        border-color: var(--brand-blue, #0052B4);
        box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.10);
    }

    .monitoring-table-wrapper {
        width: 100%;
        max-height: 70vh;
        overflow: auto;
        border: 1px solid #dbe3ed;
        border-radius: 4px;
        background: #fff;
    }

    .excel-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        color: #334155;
        font-size: 12px;
    }

    .excel-table th,
    .excel-table td {
        border-right: 1px solid #dbe3ed;
        border-bottom: 1px solid #dbe3ed;
        padding: 8px 12px;
        vertical-align: middle;
        font-size: 12px;
        line-height: 1.5;
    }

    .excel-table th:last-child,
    .excel-table td:last-child {
        border-right: none;
    }

    .excel-table tbody tr:last-child td {
        border-bottom: none;
    }

    .excel-table thead th {
        position: sticky;
        top: 0;
        z-index: 20;
        background: #e9eef5;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .excel-table thead th:first-child {
        background: #e2e8f0;
    }

    .excel-table tbody td {
        background: #fff;
        color: #475569;
    }

    .excel-table tbody tr:hover td {
        background: #f8fafc;
    }

    .sort-button {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        width: 100%;
        padding: 0;
        border: none;
        background: transparent;
        color: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-align: left;
    }

    .sort-button:hover {
        color: #1d4ed8;
    }

    .sort-icon {
        color: #94a3b8;
        font-size: 11px;
        flex-shrink: 0;
    }

    .sort-button.active .sort-icon {
        color: #1d4ed8;
    }

    .customer-cell {
        color: #1e293b !important;
        font-weight: 600;
    }

    .project-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #1d4ed8;
        font-weight: 600;
        font-size: 12px;
    }

    .pm-badge-soft-primary {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-weight: 600;
        font-size: 11px;
    }

    .pm-badge-soft-warning {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
        font-weight: 600;
        font-size: 11px;
    }

    .pm-badge-soft-secondary {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        font-size: 11px;
    }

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
        font-size: 14px;
        cursor: pointer;
    }

    .detail-button:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .action-menu {
        min-width: 150px;
        padding: 5px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    }

    .action-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 9px;
        border-radius: 5px;
        color: #334155;
        font-size: 12px;
    }

    .action-menu .dropdown-item:hover {
        background: #f1f5f9;
        color: #1e293b;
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

    .pagination-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .pagination-controls label {
        color: #64748b;
        font-size: 11px;
        margin: 0;
    }

    .per-page-select {
        background: #fff;
        border: 1px solid #dbe3ed;
        border-radius: 5px;
        padding: 4px 8px;
        color: #334155;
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

<div class="pi-wrapper">

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="pi-kpi-card">
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <div class="pi-kpi-label">{{ __('Total Projects') }}</div>
                        <div class="pi-kpi-value">{{ number_format($projects->total()) }}</div>
                    </div>
                    <div class="pi-kpi-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="pi-kpi-card">
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <div class="pi-kpi-label">{{ __('Project Periods') }}</div>
                        <div class="pi-kpi-value">{{ number_format(\App\Models\ProjectPeriod::count()) }}</div>
                    </div>
                    <div class="pi-kpi-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-calendar2-range"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="pi-kpi-card">
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <div class="pi-kpi-label">{{ __('Document Checklists') }}</div>
                        <div class="pi-kpi-value">{{ number_format(\App\Models\ProjectPeriodDocument::count()) }}</div>
                    </div>
                    <div class="pi-kpi-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-list-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card monitoring-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <h5 class="mb-0">{{ __('Project List') }}</h5>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="GET"
                      action="{{ route('projects.index') }}"
                      id="projectSearchForm"
                      class="monitoring-search">
                    <input type="hidden"
                           name="per_page"
                           value="{{ request('per_page', $perPage ?? 15) }}"
                           id="projectSearchPerPage">

                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               id="projectSearchInput"
                               value="{{ request('search') }}"
                               placeholder="{{ __('Search code, customer, group...') }}">
                    </div>
                </form>

                @if($permissions['create'] ?? false)
                    <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i>{{ __('Add Project') }}
                    </a>
                @endif
            </div>
        </div>

        <div class="monitoring-table-wrapper">
            <table class="table excel-table align-middle" id="projectsIndexTable">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">
                            <button type="button" class="sort-button justify-content-center" data-sort="number">
                                {{ __('No') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-button" data-sort="text">
                                {{ __('Project Code') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-button" data-sort="text">
                                {{ __('Group') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th>
                            <button type="button" class="sort-button" data-sort="text">
                                {{ __('Customer Name') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="text-center" style="width: 140px;">
                            <button type="button" class="sort-button justify-content-center" data-sort="number">
                                {{ __('Total Period') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                            </button>
                        </th>
                        <th class="text-center" style="width: 68px;">{{ __('Detail') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($projects as $index => $project)
                        @php
                            $periodCount = (int) ($project->periods_count ?? 0);
                            $rowNumber = ($projects->firstItem() ?? 1) + $index;
                        @endphp
                        <tr>
                            <td class="text-center text-secondary" data-sort-value="{{ $rowNumber }}">
                                {{ $rowNumber }}
                            </td>
                            <td data-sort-value="{{ $project->project_code }}">
                                <span class="project-code">{{ $project->project_code }}</span>
                            </td>
                            <td data-sort-value="{{ $project->group_name ?? '-' }}">
                                @if(!empty($project->group_name))
                                    <span class="badge rounded-pill pm-badge-soft-secondary px-2 py-1">
                                        {{ $project->group_name }}
                                    </span>
                                @else
                                    <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td class="customer-cell" data-sort-value="{{ $project->customer_name }}">
                                {{ $project->customer_name }}
                            </td>
                            <td class="text-center" data-sort-value="{{ $periodCount }}">
                                @if($periodCount > 1)
                                    <span class="badge rounded-pill pm-badge-soft-warning px-2 py-1">
                                        <i class="bi bi-arrow-repeat me-1"></i>{{ $periodCount }} Periods
                                    </span>
                                @else
                                    <span class="badge rounded-pill pm-badge-soft-primary px-2 py-1">
                                        {{ $periodCount }} Period
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="detail-button"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            title="Actions">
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

                                        @if($permissions['delete'] ?? false)
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button type="button"
                                                        class="dropdown-item text-danger js-delete-project-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteIndexProjectModal"
                                                        data-delete-url="{{ route('projects.destroy', $project) }}"
                                                        data-project-code="{{ $project->project_code }}"
                                                        data-customer-name="{{ $project->customer_name }}">
                                                    <i class="bi bi-trash"></i>
                                                    <span>{{ __('Delete') }}</span>
                                                </button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                <div class="fw-semibold text-dark mb-2">{{ __('No projects found.') }}</div>
                                @if($permissions['create'] ?? false)
                                    <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
                                        + {{ __('Add Project') }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="monitoring-pagination">
            <div class="pagination-info">
                {{ __('Showing') }} <strong>{{ $projects->firstItem() ?? 0 }}</strong>–<strong>{{ $projects->lastItem() ?? 0 }}</strong>
                {{ __('of') }} <strong>{{ $projects->total() }}</strong> {{ __('projects') }}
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

                {{ $projects->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>

</div>

@if($permissions['delete'] ?? false)
    <div class="modal fade" id="deleteIndexProjectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                    <h6 class="modal-title fw-bold mb-0 text-danger" style="font-size: 14px;">
                        <i class="bi bi-trash3-fill me-1"></i> {{ __('Delete Project') }}
                    </h6>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3" style="font-size: 12px;">
                    <p class="mb-2 text-secondary">{{ __('Are you sure you want to delete this project?') }}</p>
                    <div class="p-2 rounded-2 border" style="background: #F8FAFC;">
                        <div class="fw-bold text-dark" id="deleteModalProjectCode">-</div>
                        <div class="text-secondary" id="deleteModalCustomerName">-</div>
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <form id="deleteIndexProjectForm" action="" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> {{ __('Delete') }}
                        </button>
                    </form>
                </div>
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

    if (table) {
        const sortButtons = table.querySelectorAll('.sort-button');
        let currentSortColumn = -1;
        let currentSortDirection = 'asc';

        sortButtons.forEach((button, columnIndex) => {
            button.addEventListener('click', function () {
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
                    } else {
                        comparison = String(valueA).localeCompare(String(valueB), 'en', {
                            numeric: true,
                            sensitivity: 'base'
                        });
                    }

                    return currentSortDirection === 'asc' ? comparison : -comparison;
                });

                rows.forEach(row => tbody.appendChild(row));

                sortButtons.forEach((item, index) => {
                    const icon = item.querySelector('.sort-icon');
                    item.classList.remove('active');
                    if (index === currentSortColumn) {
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

    const deleteForm = document.getElementById('deleteIndexProjectForm');
    const deleteCode = document.getElementById('deleteModalProjectCode');
    const deleteCustomer = document.getElementById('deleteModalCustomerName');

    document.querySelectorAll('.js-delete-project-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (deleteForm) deleteForm.action = this.dataset.deleteUrl || '';
            if (deleteCode) deleteCode.textContent = this.dataset.projectCode || '-';
            if (deleteCustomer) deleteCustomer.textContent = this.dataset.customerName || '-';
        });
    });
});
</script>
@endpush
