<div class="content-card monitoring-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h5 class="mb-0">{{ __('Project Monitoring') }}</h5>
        </div>

        <form method="GET"
              action="{{ route('dashboard') }}"
              id="monitoringSearchForm"
              class="monitoring-search">

            <input type="hidden" name="tab" value="monitoring">

            @if(request('year'))
                <input type="hidden" name="year" value="{{ request('year') }}">
            @endif

            <input type="hidden"
                   name="per_page"
                   value="{{ request('per_page', 15) }}"
                   id="searchPerPage">

            <div class="search-box">
                <i class="bi bi-search"></i>

                <input type="text"
                       name="search"
                       id="monitoringSearch"
                       value="{{ request('search') }}"
                       placeholder="{{ __('Search project, customer, document...') }}">
            </div>
        </form>
    </div>


    {{-- TABLE TOOLBAR --}}
    <div class="monitoring-toolbar">

        <div class="freeze-controls">

            <span>{{ __('Freeze Panes:') }}</span>

            <button type="button" id="freezeMinus" title="-">
                <i class="bi bi-dash"></i>
            </button>

            <span class="freeze-count" id="freezeCount">
                3 cols
            </span>

            <button type="button" id="freezePlus" title="+">
                <i class="bi bi-plus"></i>
            </button>

        </div>

        <div class="table-options">

            <label>
                <input type="checkbox" id="freezeActions">
                {{ __('Freeze Actions (Right)') }}
            </label>

            <label>
                <input type="checkbox" id="stickyHeader" checked>
                {{ __('Sticky Header') }}
            </label>

            <label>
                <input type="checkbox" id="scrollBox" checked>
                {{ __('Scroll Box (Max 75vh)') }}
            </label>

        </div>

    </div>


    {{-- TABLE --}}
    <div class="monitoring-table-wrapper" id="monitoringTableWrapper">

        <table id="monitoringTable" class="table excel-table align-middle">
            
        <thead>
            <tr>
                <th>
                    <button type="button" class="sort-button" data-sort="number">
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

                <th>
                    <button type="button" class="sort-button" data-sort="number">
                        {{ __('Year') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="text">
                        {{ __('AMS') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="date">
                        {{ __('Start Date') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="date">
                        {{ __('End Date') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="text">
                        Proposal <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="text">
                        GI <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="text">
                        RR <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="text">
                        PA <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="text">
                        PI <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="text">
                        {{ __('Contract') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="text">
                        BoQ <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th>
                    <button type="button" class="sort-button" data-sort="number">
                        {{ __('Compliance') }} <i class="bi bi-arrow-down-up sort-icon"></i>
                    </button>
                </th>

                <th class="text-center">
                    {{ __('Detail') }}
                </th>
            </tr>
        </thead>


            <tbody>

                @forelse ($periods as $index => $period)

                    @php
                        $documentCodes = [
                            'PROPOSAL',
                            'GI',
                            'RR',
                            'PA',
                            'PI',
                            'KONTRAK',
                            'BOQ'
                        ];

                        $verified = $period->documents
                            ->where('status', 'verified')
                            ->count();

                        $total = count($documentCodes);

                        $percentage = $total > 0
                            ? round(($verified / $total) * 100)
                            : 0;
                    @endphp

                    <tr>

                        <td data-sort-value="{{ $periods->firstItem() + $index }}">
                            {{ $periods->firstItem() + $index }}
                        </td>

                        <td class="customer-cell">
                            {{ $period->project->customer_name ?? '-' }}
                        </td>

                        <td data-sort-value="{{ $period->project->project_code ?? '-' }}">
                            <span class="project-code">
                                {{ $period->project->project_code ?? '-' }}
                            </span>
                        </td>

                        <td data-sort-value="{{ $period->year_entered ?? 0 }}">
                            {{ $period->year_entered ?? '-' }}
                        </td>

                        <td data-sort-value="{{ $period->amsUser->name ?? '-' }}">
                            {{ $period->amsUser->name ?? '-' }}
                        </td>

                        <td data-sort-value="{{ $period->start_date ? $period->start_date->timestamp : 0 }}">
                            {{ $period->start_date
                                ? $period->start_date->translatedFormat('d M Y')
                                : '-' }}
                        </td>

                        <td data-sort-value="{{ $period->end_date ? $period->end_date->timestamp : 0 }}">
                            {{ $period->end_date
                                ? $period->end_date->translatedFormat('d M Y')
                                : '-' }}
                        </td>
 
                        {{-- DOCUMENT STATUS --}}
                        @foreach ($documentCodes as $code)

                            @php
                                $document = $period->documents->first(
                                    fn ($item) =>
                                        strtoupper($item->documentType->code ?? '') === $code
                                );

                                $status = $document->status ?? 'not_uploaded';

                                $statusLabel = match ($status) {
                                    'verified' => 'Verified',
                                    'pending' => 'Pending',
                                    'rejected' => 'Rejected',
                                    default => 'Not Uploaded',
                                };
                            @endphp

                            <td class="document-status-cell"
                                data-sort-value="{{ $statusLabel }}">

                                @if ($status === 'verified')

                                    <span class="document-status document-verified"
                                        title="Verified"
                                        aria-label="Verified">
                                        <i class="bi bi-check-lg"></i>
                                    </span>

                                @elseif ($status === 'pending')

                                    <span class="document-status document-pending"
                                        title="Pending"
                                        aria-label="Pending">
                                        <i class="bi bi-clock"></i>
                                    </span>

                                @elseif ($status === 'rejected')

                                    <span class="document-status document-rejected"
                                        title="Rejected"
                                        aria-label="Rejected">
                                        <i class="bi bi-x-lg"></i>
                                    </span>

                                @else

                                    <span class="document-status document-empty"
                                        title="Not Uploaded"
                                        aria-label="Not Uploaded">
                                        -
                                    </span>

                                @endif

                            </td>

                        @endforeach

                        {{-- COMPLIANCE --}}
                        <td data-sort-value="{{ $percentage }}">
                            <div class="compliance-cell">
                                <div class="compliance-progress">
                                    <div class="compliance-progress-bar"
                                        style="width: {{ $percentage }}%">
                                    </div>
                                </div>

                                <span>{{ $percentage }}%</span>
                            </div>
                        </td>

                        {{-- ACTION --}}
                        <td class="text-center">

                            <div class="dropdown">

                                <button class="detail-button"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                        title="Project actions">

                                    <i class="bi bi-three-dots-vertical"></i>

                                </button>

                                <ul class="dropdown-menu dropdown-menu-end action-menu">
                                    {{-- VIEW --}}
                                    @if($permissions['view_dashboard'])
                                        <li>
                                            <a class="dropdown-item"
                                            href="{{ route('projects.show', $period->project_id) }}">
                                                <i class="bi bi-eye"></i>
                                                <span>{{ __('View') }}</span>
                                            </a>
                                        </li>
                                    @endif

                                    {{-- EDIT --}}
                                    @if($permissions['edit_project'])
                                        <li>
                                            <a class="dropdown-item"
                                            href="{{ route('projects.edit', $period->project_id) }}">
                                                <i class="bi bi-pencil"></i>
                                                <span>{{ __('Edit') }}</span>
                                            </a>
                                        </li>
                                    @endif

                                    {{-- ACTIVITY LOG --}}
                                    @if($permissions['view_activity_log'])
                                        <li>
                                            <a class="dropdown-item"
                                            href="{{ route('projects.activity-log', $period->project_id) }}">
                                                <i class="bi bi-clock-history"></i>
                                                <span>{{ __('Activity Log') }}</span>
                                            </a>
                                        </li>
                                    @endif

                                    {{-- TOGGLE ACTIVE / INACTIVE STATUS (WITH CONFIRMATION MODAL) --}}
                                    @if($permissions['edit_project'])
                                        @php
                                            $isMonActive = strtolower(trim((string) ($period->status ?? 'active'))) === 'active';
                                        @endphp
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <button type="button"
                                                    class="dropdown-item {{ $isMonActive ? 'text-warning' : 'text-success' }} js-confirm-action"
                                                    data-confirm-url="{{ route('projects.periods.toggle-status', [$period->project_id, $period->id]) }}"
                                                    data-confirm-method="PATCH"
                                                    data-confirm-payload-name="status"
                                                    data-confirm-payload-value="{{ $isMonActive ? 'inactive' : 'active' }}"
                                                    data-confirm-title="{{ __('Change Project Status') }}"
                                                    data-confirm-icon="{{ $isMonActive ? 'bi-pause-circle text-warning' : 'bi-play-circle text-success' }}"
                                                    data-confirm-message="{{ $isMonActive ? __('Are you sure you want to set this project to Inactive?') : __('Are you sure you want to set this project to Active?') }}"
                                                    data-confirm-subject="{{ ($period->project->project_code ?? '-') . ' (P' . $period->period_number . ')' }}"
                                                    data-confirm-subtext="{{ $period->project->customer_name ?? '-' }}"
                                                    data-confirm-btn-text="{{ $isMonActive ? __('Set Inactive') : __('Set Active') }}"
                                                    data-confirm-btn-class="{{ $isMonActive ? 'btn-warning' : 'btn-success' }}"
                                                    data-confirm-btn-icon="{{ $isMonActive ? 'bi-pause-circle' : 'bi-play-circle' }}">
                                                <i class="bi {{ $isMonActive ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                                <span>{{ $isMonActive ? __('Set Inactive') : __('Set Active') }}</span>
                                            </button>
                                        </li>
                                    @endif

                                </ul>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="16" class="empty-state">
                            <i class="bi bi-inbox fs-3"></i>
                            <p class="mt-2 mb-0">
                                {{ __('No monitoring records found.') }}
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="monitoring-legend">
        <span class="legend-title">{{ __('Legend:') }}</span>

        <span class="legend-item">
            <span class="legend-dot dot-verified"></span>
            {{ __('Verified') }}
        </span>

        <span class="legend-item">
            <span class="legend-dot dot-pending"></span>
            {{ __('Pending') }}
        </span>

        <span class="legend-item">
            <span class="legend-dot dot-rejected"></span>
            {{ __('Rejected') }}
        </span>

        <span class="legend-item">
            <span class="legend-dot dot-empty"></span>
            {{ __('Not Uploaded') }}
        </span>

    </div>


    {{-- PAGINATION --}}
    <div class="monitoring-pagination">

        <!-- <div class="pagination-info">

            Showing

            <strong>{{ $periods->firstItem() ?? 0 }}</strong>

            to

            <strong>{{ $periods->lastItem() ?? 0 }}</strong>

            of

            <strong>{{ $periods->total() }}</strong>

            results

        </div> -->

        <div class="pagination-controls">

            <label for="perPageSelect">
                {{ __('Per page') }}
            </label>

            <select id="perPageSelect" class="per-page-select">

                @foreach ([10, 15, 25, 50, 100] as $size)

                    <option value="{{ $size }}"
                        {{ request('per_page', 15) == $size ? 'selected' : '' }}>

                        {{ $size }}

                    </option>

                @endforeach

            </select>

            {{ $periods->appends(array_merge(request()->query(), ['tab' => 'monitoring']))->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>


{{-- =========================================
     JAVASCRIPT
========================================= --}}

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const table = document.getElementById('monitoringTable');
    const wrapper = document.getElementById('monitoringTableWrapper');

    const freezeMinus = document.getElementById('freezeMinus');
    const freezePlus = document.getElementById('freezePlus');
    const freezeCount = document.getElementById('freezeCount');

    const freezeActions = document.getElementById('freezeActions');
    const stickyHeader = document.getElementById('stickyHeader');
    const scrollBox = document.getElementById('scrollBox');

    const searchInput = document.getElementById('monitoringSearch');
    const searchForm = document.getElementById('monitoringSearchForm');

    const perPageSelect = document.getElementById('perPageSelect');
    const searchPerPage = document.getElementById('searchPerPage');

    if (!table || !wrapper) return;


    // ======================================
    // 1. FREEZE COLUMNS
    // ======================================

    let frozenColumns = 3;

    function applyFreezeColumns() {

        const rows = table.querySelectorAll('tr');
        const headerCells = table.querySelectorAll('thead th');

        table.querySelectorAll('.sticky-col, .sticky-col-last')
            .forEach(cell => {

                cell.classList.remove(
                    'sticky-col',
                    'sticky-col-last'
                );

                cell.style.left = '';
            });

        let left = 0;

        for (let i = 0; i < frozenColumns; i++) {

            const header = headerCells[i];

            if (!header) break;

            const width = header.getBoundingClientRect().width;

            rows.forEach(row => {

                const cell = row.children[i];

                if (!cell) return;

                cell.classList.add('sticky-col');

                cell.style.left = left + 'px';

                if (i === frozenColumns - 1) {
                    cell.classList.add('sticky-col-last');
                }

            });

            left += width;

        }

        if (freezeCount) {
            freezeCount.textContent = frozenColumns + ' cols';
        }

    }


    freezeMinus?.addEventListener('click', function () {

        frozenColumns = Math.max(0, frozenColumns - 1);

        applyFreezeColumns();

    });


    freezePlus?.addEventListener('click', function () {

        frozenColumns = Math.min(6, frozenColumns + 1);

        applyFreezeColumns();

    });


    // ======================================
    // 2. FREEZE ACTION COLUMN
    // ======================================

    function applyFreezeAction() {

        const actionCells = table.querySelectorAll(
            'thead th:last-child, tbody td:last-child'
        );

        actionCells.forEach(cell => {

            cell.classList.toggle(
                'sticky-action',
                freezeActions.checked
            );

        });

    }


    freezeActions?.addEventListener('change', applyFreezeAction);


    // ======================================
    // 3. STICKY HEADER
    // ======================================

    function applyStickyHeader() {

        const headers = table.querySelectorAll('thead th');

        headers.forEach(th => {

            th.style.position = stickyHeader.checked
                ? 'sticky'
                : 'static';

            th.style.top = stickyHeader.checked
                ? '0'
                : '';

        });

        applyFreezeColumns();
        applyFreezeAction();

    }


    stickyHeader?.addEventListener('change', applyStickyHeader);


    // ======================================
    // 4. SCROLL BOX
    // ======================================

    scrollBox?.addEventListener('change', function () {

        wrapper.style.maxHeight = this.checked
            ? '75vh'
            : 'none';

        wrapper.style.overflow = this.checked
            ? 'auto'
            : 'visible';

    });


    // ======================================
    // 5. GLOBAL AUTO SEARCH
    // ======================================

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


    // ======================================
    // 6. AUTO CHANGE PER PAGE
    // ======================================

    perPageSelect?.addEventListener('change', function () {

        if (!searchForm || !searchPerPage) return;

        searchPerPage.value = this.value;

        searchForm.submit();

    });


    // ======================================
    // 7. TABLE COLUMN SORTING
    // ======================================

    const sortButtons = document.querySelectorAll('.sort-button');

    let currentSortColumn = -1;
    let currentSortDirection = 'asc';

    sortButtons.forEach((button, columnIndex) => {

        button.addEventListener('click', function () {

            const sortType = this.dataset.sort;

            // Toggle ascending / descending
            if (currentSortColumn === columnIndex) {
                currentSortDirection =
                    currentSortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortColumn = columnIndex;
                currentSortDirection = 'asc';
            }

            const tbody = table.querySelector('tbody');

            const rows = Array.from(
                tbody.querySelectorAll('tr')
            ).filter(row => row.children.length > 1);

            // Sorting data
            rows.sort((rowA, rowB) => {

                const cellA = rowA.children[columnIndex];
                const cellB = rowB.children[columnIndex];

                let valueA = cellA.dataset.sortValue ??
                    cellA.textContent.trim();

                let valueB = cellB.dataset.sortValue ??
                    cellB.textContent.trim();

                // Empty values placed at the bottom
                const emptyA = valueA === '' || valueA === '-';
                const emptyB = valueB === '' || valueB === '-';

                if (emptyA && !emptyB) return 1;
                if (!emptyA && emptyB) return -1;
                if (emptyA && emptyB) return 0;

                let comparison = 0;

                if (sortType === 'number') {

                    const numberA = parseFloat(
                        String(valueA).replace('%', '')
                    );

                    const numberB = parseFloat(
                        String(valueB).replace('%', '')
                    );

                    comparison = numberA - numberB;

                } else if (sortType === 'date') {

                    comparison = String(valueA).localeCompare(
                        String(valueB)
                    );

                } else {

                    comparison = String(valueA).localeCompare(
                        String(valueB),
                        'id',
                        {
                            numeric: true,
                            sensitivity: 'base'
                        }
                    );

                }

                return currentSortDirection === 'asc'
                    ? comparison
                    : -comparison;

            });

            // Update row order
            rows.forEach(row => tbody.appendChild(row));

            // Update sorting icons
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

            // Reapply freeze columns after sorting
            applyFreezeColumns();

            if (freezeActions) {
                applyFreezeAction();
            }

        });

    });


    // ======================================
    // INITIALIZE
    // ======================================

    applyFreezeColumns();
    applyFreezeAction();
    applyStickyHeader();

    window.addEventListener('resize', function () {

        applyFreezeColumns();

    });

    const monitoringTabBtn = document.getElementById('monitoring-tab');
    monitoringTabBtn?.addEventListener('shown.bs.tab', function () {
        applyFreezeColumns();
        applyFreezeAction();
        applyStickyHeader();
    });

});
</script>

@endpush
