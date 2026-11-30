<style>

/* =========================================
   PROJECT MONITORING - LIGHT THEME
========================================= */

.monitoring-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    color: #334155;
}

.monitoring-card h5 {
    color: #1e293b;
    font-size: 14px;
    font-weight: 700;
}

.monitoring-card p {
    color: #64748b;
}

/* TOOLBAR */

.monitoring-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 12px;
}

.freeze-controls {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #475569;
    font-size: 11px;
}

.freeze-controls button {
    width: 27px;
    height: 25px;
    background: #fff;
    border: 1px solid #dbe3ed;
    border-radius: 5px;
    color: #334155;
    cursor: pointer;
}

.freeze-controls button:hover {
    background: #f1f5f9;
}

.freeze-count {
    min-width: 42px;
    text-align: center;
    font-weight: 600;
}

.table-options {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 13px;
    font-size: 10px;
    color: #475569;
}

.table-options label {
    display: flex;
    align-items: center;
    gap: 5px;
    margin: 0;
    cursor: pointer;
}

/* SEARCH */

.monitoring-search {
    width: 280px;
    max-width: 100%;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 9px;
    height: 32px;
    background: #fff;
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
    font-size: 11px;
}

.search-box input::placeholder {
    color: #94a3b8;
}

.search-box:focus-within {
    border-color: #64748b;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, .10);
}

/* TABLE WRAPPER */

.monitoring-table-wrapper {
    width: 100%;
    max-height: 75vh;
    overflow: auto;
    border: 1px solid #dbe3ed;
    border-radius: 4px;
    background: #fff;
    scrollbar-width: thin;
    scrollbar-color: #94a3b8 #f1f5f9;
}

.monitoring-table-wrapper::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}

.monitoring-table-wrapper::-webkit-scrollbar-track {
    background: #f1f5f9;
}

.monitoring-table-wrapper::-webkit-scrollbar-thumb {
    background: #94a3b8;
    border-radius: 10px;
}

/* TABLE */

.excel-table {
    width: max-content;
    min-width: 100%;
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
    table-layout: fixed;
    color: #334155;
    font-size: 12px;
}

.excel-table th,
.excel-table td {
    border-right: 1px solid #dbe3ed;
    border-bottom: 1px solid #dbe3ed;
    padding: 11px 9px;
    vertical-align: middle;
    font-size: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

/* HEADER */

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
    height: 40px;
}

.excel-table thead th:first-child {
    background: #e2e8f0;
}

/* BODY */

.excel-table tbody td {
    background: #fff;
    color: #475569;
    min-height: 60px;
    white-space: normal;
}

.excel-table tbody tr:hover td {
    background: #f8fafc;
}

/* COLUMN WIDTH */

.excel-table th:nth-child(1),
.excel-table td:nth-child(1) {
    width: 45px;
    min-width: 45px;
    text-align: center;
}

.excel-table th:nth-child(2),
.excel-table td:nth-child(2) {
    width: 170px;
    min-width: 170px;
}

.excel-table th:nth-child(3),
.excel-table td:nth-child(3) {
    width: 150px;
    min-width: 150px;
}

.excel-table th:nth-child(4),
.excel-table td:nth-child(4),
.excel-table th:nth-child(5),
.excel-table td:nth-child(5) {
    width: 95px;
    min-width: 95px;
}

.excel-table th:nth-child(6),
.excel-table td:nth-child(6),
.excel-table th:nth-child(7),
.excel-table td:nth-child(7) {
    width: 115px;
    min-width: 115px;
}

.excel-table th:nth-child(n+8):nth-child(-n+14),
.excel-table td:nth-child(n+8):nth-child(-n+14) {
    width: 100px;
    min-width: 100px;
    text-align: center;
}

.excel-table th:nth-child(15),
.excel-table td:nth-child(15) {
    width: 125px;
    min-width: 125px;
}

.excel-table th:nth-child(16),
.excel-table td:nth-child(16) {
    width: 70px;
    min-width: 70px;
    text-align: center;
}

/* FREEZE COLUMNS */

.excel-table .sticky-col {
    position: sticky;
    z-index: 10;
    background: #f1f5f9 !important;
}

.excel-table thead .sticky-col {
    z-index: 30;
    background: #e2e8f0 !important;
}

.excel-table .sticky-col-last {
    border-right: 2px solid #94a3b8 !important;
    box-shadow: 4px 0 6px rgba(15, 23, 42, .08);
}

/* FREEZE ACTION */

.excel-table .sticky-action {
    position: sticky;
    right: 0;
    z-index: 15;
    background: #fff !important;
    box-shadow: -4px 0 6px rgba(15, 23, 42, .06);
}

.excel-table thead .sticky-action {
    z-index: 35;
    background: #e9eef5 !important;
}

/* PROJECT INFO */

.customer-cell {
    color: #1e293b !important;
    font-weight: 600;
}

.project-code {
    color: #1d4ed8;
    font-weight: 600;
}

/* STATUS */

.status-badge {
    display: inline-block;
    padding: 4px 7px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.status-verified {
    background: #dcfce7;
    color: #166534;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
}

.status-rejected {
    background: #fee2e2;
    color: #991b1b;
}

.status-empty {
    background: #f1f5f9;
    color: #64748b;
}

/* COMPLIANCE */

.compliance-cell {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-width: 100px;
    font-size: 11px;
    font-weight: 700;
}

.compliance-progress {
    width: 55px;
    height: 6px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.compliance-progress-bar {
    height: 100%;
    background: #2563eb;
    border-radius: 10px;
}

/* ACTION MENU */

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
    min-width: 150px;
    padding: 5px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, .12);
}

.action-menu .dropdown-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 9px;
    border-radius: 5px;
    color: #334155;
    font-size: 11px;
}

.action-menu .dropdown-item:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.action-menu .dropdown-divider {
    border-color: #e2e8f0;
}

.action-menu .delete-item,
.action-menu .delete-item i {
    color: #dc2626;
}

/* EMPTY STATE */

.empty-state {
    color: #64748b !important;
    padding: 35px !important;
    text-align: center;
}

/* LEGEND */

.monitoring-legend {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    padding: 12px 2px;
    margin-top: 8px;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}

.legend-title {
    font-size: 11px;
    font-weight: 700;
    color: #334155;
}

.legend-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 10px;
    color: #64748b;
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.dot-verified { background: #22c55e; }
.dot-pending { background: #f59e0b; }
.dot-rejected { background: #ef4444; }
.dot-empty { background: #94a3b8; }

/* PAGINATION */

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
    font-size: 11px;
}

.pagination-controls {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.pagination-controls label {
    color: #64748b;
    font-size: 10px;
    margin: 0;
}

.per-page-select {
    background: #fff;
    border: 1px solid #dbe3ed;
    border-radius: 5px;
    padding: 5px 8px;
    color: #334155;
    font-size: 11px;
}

.monitoring-pagination .pagination {
    margin: 0;
    gap: 3px;
}

.monitoring-pagination .page-link {
    background: #fff;
    border: 1px solid #dbe3ed;
    color: #475569;
    font-size: 11px;
    border-radius: 5px;
}

.monitoring-pagination .page-item.active .page-link {
    background: #1e3a8a;
    border-color: #1e3a8a;
    color: #fff;
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .monitoring-card {
        padding: 12px;
    }

    .monitoring-toolbar {
        align-items: flex-start;
    }

    .table-options {
        gap: 8px;
    }

    .monitoring-search {
        width: 100%;
    }

    .monitoring-pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}

/* =========================================
   PROJECT MONITORING - LIGHT THEME
========================================= */

.monitoring-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    color: #334155;
}

.monitoring-card h5 {
    color: #1e293b;
    font-size: 14px;
    font-weight: 700;
}

.monitoring-card p {
    color: #64748b;
}

/* TOOLBAR */

.monitoring-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 12px;
}

.freeze-controls {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #475569;
    font-size: 11px;
}

.freeze-controls button {
    width: 27px;
    height: 25px;
    background: #fff;
    border: 1px solid #dbe3ed;
    border-radius: 5px;
    color: #334155;
    cursor: pointer;
}

.freeze-controls button:hover {
    background: #f1f5f9;
}

.freeze-count {
    min-width: 42px;
    text-align: center;
    font-weight: 600;
}

.table-options {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 13px;
    font-size: 10px;
    color: #475569;
}

.table-options label {
    display: flex;
    align-items: center;
    gap: 5px;
    margin: 0;
    cursor: pointer;
}

/* SEARCH */

.monitoring-search {
    width: 280px;
    max-width: 100%;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 9px;
    height: 32px;
    background: #fff;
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
    font-size: 11px;
}

.search-box input::placeholder {
    color: #94a3b8;
}

.search-box:focus-within {
    border-color: #64748b;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, .10);
}

/* TABLE WRAPPER */

.monitoring-table-wrapper {
    width: 100%;
    max-height: 75vh;
    overflow: auto;
    border: 1px solid #dbe3ed;
    border-radius: 4px;
    background: #fff;
    scrollbar-width: thin;
    scrollbar-color: #94a3b8 #f1f5f9;
}

.monitoring-table-wrapper::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}

.monitoring-table-wrapper::-webkit-scrollbar-track {
    background: #f1f5f9;
}

.monitoring-table-wrapper::-webkit-scrollbar-thumb {
    background: #94a3b8;
    border-radius: 10px;
}

/* TABLE */

.excel-table {
    width: max-content;
    min-width: 100%;
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
    table-layout: fixed;
    color: #334155;
    font-size: 12px;
}

.excel-table th,
.excel-table td {
    border-right: 1px solid #dbe3ed;
    border-bottom: 1px solid #dbe3ed;
    padding: 11px 9px;
    vertical-align: middle;
    font-size: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

/* HEADER */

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
    height: 40px;
}

.excel-table thead th:first-child {
    background: #e2e8f0;
}

/* BODY */

.excel-table tbody td {
    background: #fff;
    color: #475569;
    min-height: 60px;
    white-space: normal;
}

.excel-table tbody tr:hover td {
    background: #f8fafc;
}

/* COLUMN WIDTH */

.excel-table th:nth-child(1),
.excel-table td:nth-child(1) {
    width: 45px;
    min-width: 45px;
    text-align: center;
}

.excel-table th:nth-child(2),
.excel-table td:nth-child(2) {
    width: 170px;
    min-width: 170px;
}

.excel-table th:nth-child(3),
.excel-table td:nth-child(3) {
    width: 150px;
    min-width: 150px;
}

.excel-table th:nth-child(4),
.excel-table td:nth-child(4),
.excel-table th:nth-child(5),
.excel-table td:nth-child(5) {
    width: 95px;
    min-width: 95px;
}

.excel-table th:nth-child(6),
.excel-table td:nth-child(6),
.excel-table th:nth-child(7),
.excel-table td:nth-child(7) {
    width: 115px;
    min-width: 115px;
}

.excel-table th:nth-child(n+8):nth-child(-n+14),
.excel-table td:nth-child(n+8):nth-child(-n+14) {
    width: 100px;
    min-width: 100px;
    text-align: center;
}

.excel-table th:nth-child(15),
.excel-table td:nth-child(15) {
    width: 125px;
    min-width: 125px;
}

.excel-table th:nth-child(16),
.excel-table td:nth-child(16) {
    width: 70px;
    min-width: 70px;
    text-align: center;
}

/* FREEZE COLUMNS */

.excel-table .sticky-col {
    position: sticky;
    z-index: 10;
    background: #f1f5f9 !important;
}

.excel-table thead .sticky-col {
    z-index: 30;
    background: #e2e8f0 !important;
}

.excel-table .sticky-col-last {
    border-right: 2px solid #94a3b8 !important;
    box-shadow: 4px 0 6px rgba(15, 23, 42, .08);
}

/* FREEZE ACTION */

.excel-table .sticky-action {
    position: sticky;
    right: 0;
    z-index: 15;
    background: #fff !important;
    box-shadow: -4px 0 6px rgba(15, 23, 42, .06);
}

.excel-table thead .sticky-action {
    z-index: 35;
    background: #e9eef5 !important;
}

/* PROJECT INFO */

.customer-cell {
    color: #1e293b !important;
    font-weight: 600;
}

.project-code {
    color: #1d4ed8;
    font-weight: 600;
}

/* STATUS */

.status-badge {
    display: inline-block;
    padding: 4px 7px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.status-verified {
    background: #dcfce7;
    color: #166534;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
}

.status-rejected {
    background: #fee2e2;
    color: #991b1b;
}

.status-empty {
    background: #f1f5f9;
    color: #64748b;
}

/* COMPLIANCE */

.compliance-cell {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-width: 100px;
    font-size: 11px;
    font-weight: 700;
}

.compliance-progress {
    width: 55px;
    height: 6px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.compliance-progress-bar {
    height: 100%;
    background: #2563eb;
    border-radius: 10px;
}

/* ACTION MENU */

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
    min-width: 150px;
    padding: 5px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, .12);
}

.action-menu .dropdown-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 9px;
    border-radius: 5px;
    color: #334155;
    font-size: 11px;
}

.action-menu .dropdown-item:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.action-menu .dropdown-divider {
    border-color: #e2e8f0;
}

.action-menu .delete-item,
.action-menu .delete-item i {
    color: #dc2626;
}

/* EMPTY STATE */

.empty-state {
    color: #64748b !important;
    padding: 35px !important;
    text-align: center;
}

/* LEGEND */

.monitoring-legend {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    padding: 12px 2px;
    margin-top: 8px;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}

.legend-title {
    font-size: 11px;
    font-weight: 700;
    color: #334155;
}

.legend-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 10px;
    color: #64748b;
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.dot-verified { background: #22c55e; }
.dot-pending { background: #f59e0b; }
.dot-rejected { background: #ef4444; }
.dot-empty { background: #94a3b8; }

/* PAGINATION */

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
    font-size: 11px;
}

.pagination-controls {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.pagination-controls label {
    color: #64748b;
    font-size: 10px;
    margin: 0;
}

.per-page-select {
    background: #fff;
    border: 1px solid #dbe3ed;
    border-radius: 5px;
    padding: 5px 8px;
    color: #334155;
    font-size: 11px;
}

.monitoring-pagination .pagination {
    margin: 0;
    gap: 3px;
}

.monitoring-pagination .page-link {
    background: #fff;
    border: 1px solid #dbe3ed;
    color: #475569;
    font-size: 11px;
    border-radius: 5px;
}

.monitoring-pagination .page-item.active .page-link {
    background: #1e3a8a;
    border-color: #1e3a8a;
    color: #fff;
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .monitoring-card {
        padding: 12px;
    }

    .monitoring-toolbar {
        align-items: flex-start;
    }

    .table-options {
        gap: 8px;
    }

    .monitoring-search {
        width: 100%;
    }

    .monitoring-pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}


/* =========================================
   SORTABLE TABLE HEADER
========================================= */

.excel-table thead th {
    white-space: nowrap;
}

.sort-button {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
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

/* =========================================
   DOCUMENT STATUS ICONS
========================================= */

.document-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 23px;
    height: 23px;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 700;
}

.document-verified {
    background: #dcfce7;
    color: #16a34a;
}

.document-pending {
    background: #fef3c7;
    color: #d97706;
}

.document-rejected {
    background: #fee2e2;
    color: #dc2626;
}

.document-empty {
    background: #f1f5f9;
    color: #94a3b8;
}

.document-status-cell {
    text-align: center;
    vertical-align: middle;
}

.document-status-cell .document-status {
    margin: auto;
}

</style>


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

                                    {{-- DELETE --}}
                                    @if($permissions['delete_project'])
                                        <li>
                                            <a class="dropdown-item text-danger" href="#">
                                                <i class="bi bi-trash"></i>
                                                <span>{{ __('Delete') }}</span>
                                            </a>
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

            {{ $periods->appends(request()->query())->links('pagination::bootstrap-5') }}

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

});
</script>

@endpush
