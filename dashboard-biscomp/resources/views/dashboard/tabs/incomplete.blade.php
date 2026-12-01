<!-- <div class="content-card p-3 mb-4">
    <div class="d-flex align-items-center mb-3">
        <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 14pt;">
            <i class="bi bi-funnel me-2"></i>Project Filters
        </h6>
    </div>

    <form method="GET" action="{{ route('dashboard') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold text-secondary" style="font-size: 11pt;">Year</label>
                <select name="year" class="form-select form-select-sm py-2">
                    <option value="">All Years</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold text-secondary" style="font-size: 11pt;">Search Project</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        class="form-control py-2"
                        value="{{ request('search') }}"
                        placeholder="Project Code / Customer / Group">
                </div>
            </div>

            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm flex-fill">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </div>
    </form>
</div> -->


<style>
    .incomplete-code-link {
        color: var(--brand-blue, #0052B4);
        text-decoration: none;
        font-weight: 700;
        transition: color 0.15s ease;
    }

    .incomplete-code-link:hover {
        color: #003b82;
        text-decoration: underline;
    }

    .incomplete-ams-link {
        background: transparent;
        border: none;
        padding: 0;
        margin: 0;
        color: #1e293b;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.15s ease;
    }

    .incomplete-ams-link:hover {
        color: var(--brand-blue, #0052B4);
        text-decoration: underline;
    }
</style>

{{-- ==========================================
     SUMMARY STATISTICS CARDS
========================================== --}}
<div class="row g-3 mb-4">

    {{-- CARD 1: BUSINESS COMPLIANCE --}}
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-card-primary h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label text-uppercase text-white-50" style="font-size: 10pt; letter-spacing: 0.5px;">
                        {{ __('Business Compliance') }}
                    </div>
                    <div class="stat-value text-white fw-bold my-1" style="font-size: 18pt;">
                        {{ number_format($compliancePercentage, 2) }}%
                    </div>
                </div>
                <div class="stat-icon fs-4 text-white-50">
                    <i class="bi bi-shield-fill-check"></i>
                </div>
            </div>
            <div class="stat-description text-white-50" style="font-size: 10pt;">
                {{ __('Percentage of verified documents') }}
            </div>
        </div>
    </div>

    {{-- CARD 2: TOTAL PROJECT --}}
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-card-accent-blue h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label text-uppercase text-muted" style="font-size: 10pt; letter-spacing: 0.5px;">
                        {{ __('Total Projects') }}
                    </div>
                    <div class="stat-value fw-bold my-1" style="font-size: 18pt;">
                        {{ number_format($totalProjects) }}
                    </div>
                </div>
                <div class="stat-icon fs-4 text-muted">
                    <i class="bi bi-folder2-open"></i>
                </div>
            </div>
            <div class="stat-description text-muted" style="font-size: 10pt;">
                <strong>{{ number_format($totalPeriods) }}</strong> {{ __('project periods') }}
            </div>
        </div>
    </div>

    {{-- CARD 3: VERIFIED DOCUMENTS --}}
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-card-teal h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label text-uppercase text-white-50" style="font-size: 10pt; letter-spacing: 0.5px;">
                        {{ __('Verified Documents') }}
                    </div>
                    <div class="stat-value text-white fw-bold my-1" style="font-size: 18pt;">
                        {{ number_format($verifiedDocuments) }}
                    </div>
                </div>
                <div class="stat-icon fs-4 text-white-50">
                    <i class="bi bi-file-earmark-check-fill"></i>
                </div>
            </div>
            <div class="stat-description text-white-50" style="font-size: 10pt;">
                {{ __('Out of :count total documents', ['count' => number_format($totalDocuments)]) }}
            </div>
        </div>
    </div>

    {{-- CARD 4: UNVERIFIED DOCUMENTS --}}
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-card-accent-teal h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label text-uppercase text-muted" style="font-size: 10pt; letter-spacing: 0.5px;">
                        {{ __('Unverified Documents') }}
                    </div>
                    <div class="stat-value text-danger fw-bold my-1" style="font-size: 18pt;">
                        {{ number_format($incompleteDocuments) }}
                    </div>
                </div>
                <div class="stat-icon fs-4 text-danger">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                </div>
            </div>
            <div class="stat-description text-muted" style="font-size: 10pt;">
                {{ __('Pending or rejected documents') }}
            </div>
        </div>
    </div>

</div>

<div class="row g-3">

    <div class="col-xl-7">
        <div class="content-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 13pt;">
                    <i class="bi bi-graph-up me-2 text-primary"></i>
                    {{ __('Document Completion Comparison') }}
                </h6>

                <span class="badge bg-light text-secondary border" style="font-size: 9pt;">
                    {{ __('Verified vs Total') }}
                </span>
            </div>

            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="documentComparisonChart"></canvas>
            </div>
        </div>
    </div>


    {{-- KANAN: JUMLAH PROJECT BELUM LENGKAP PER AMS --}}
    <div class="col-xl-5">
        <div class="content-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 13pt;">
                    <i class="bi bi-people-fill me-2 text-danger"></i>
                    {{ __('Incomplete Projects by AMS') }}
                </h6>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 9pt;">{{ __('Needs Attention') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 10pt;">
                    <thead class="table-light">
                        <tr>
                            <th class="py-2">{{ __('AMS Name') }}</th>
                            <th class="text-center py-2">{{ __('Incomplete Projects') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($amsIncompleteSummary ?? [] as $row)
                            @php
                                $amsName = $row->amsUser ? $row->amsUser->name : __('Unassigned AMS');
                                $amsKey = $row->ams_user_id ? (string) $row->ams_user_id : 'unassigned';
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-initials" style="width: 28px; height: 28px; font-size: 0.75rem; background: #475569; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                            {{ strtoupper(substr($amsName, 0, 2)) }}
                                        </div>
                                        <button type="button"
                                                class="incomplete-ams-link js-open-ams-projects-modal"
                                                data-bs-toggle="modal"
                                                data-bs-target="#amsProjectsModal"
                                                data-ams-key="{{ $amsKey }}"
                                                data-ams-name="{{ $amsName }}"
                                                title="{{ __('View all projects for this AMS') }}">
                                            <span>{{ $amsName }}</span>
                                        </button>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger px-2 py-1" style="font-size: 9pt;">
                                        {{ $row->total }} {{ __('Projects') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">
                                    <i class="bi bi-check-circle text-success fs-5 d-block mb-1"></i>
                                    {{ __('No incomplete projects assigned to AMS.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- BAWAH: 10 PROJECT DENGAN PERSENTASE KEPATUHAN TERENDAH --}}
    <div class="col-xl-12">
        <div class="content-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: var(--brand-navy); font-size: 13pt;">
                    <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>
                    {{ __('Lowest Compliance Projects (Top 10)') }}
                </h6>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 9pt;">{{ __('Needs Attention') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 10pt;">
                    <thead class="table-light">
                        <tr>
                            <th class="py-2">{{ __('Project Code / Customer') }}</th>
                            <th class="py-2">{{ __('AMS') }}</th>
                            <th class="text-center py-2">{{ __('Compliance') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowestCompliancePeriods ?? [] as $period)
                            @php
                                $verified = $period->compliance_verified_count
                                    ?? $period->documents->where('status', 'verified')->count();
                                $total = $period->compliance_total_count ?? 7;
                                $percentage = $period->compliance_percentage
                                    ?? ($total > 0 ? round(($verified / $total) * 100) : 0);
                                $amsKey = $period->ams_user_id ? (string) $period->ams_user_id : 'unassigned';
                                $amsName = $period->amsUser->name ?? __('Unassigned AMS');
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('projects.show', $period->project_id) }}"
                                       class="incomplete-code-link"
                                       title="{{ __('View project detail') }}">
                                        {{ $period->project->project_code ?? '-' }}
                                    </a>
                                    <div class="text-muted" style="font-size: 8.5pt;">{{ $period->project->customer_name ?? '-' }} ({{ __('Period') }} {{ $period->period_number }})</div>
                                </td>
                                <td>
                                    <button type="button"
                                            class="incomplete-ams-link js-open-ams-projects-modal"
                                            data-bs-toggle="modal"
                                            data-bs-target="#amsProjectsModal"
                                            data-ams-key="{{ $amsKey }}"
                                            data-ams-name="{{ $amsName }}"
                                            title="{{ __('View all projects for this AMS') }}">
                                        <span>{{ $amsName }}</span>
                                    </button>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-bold" style="font-size: 9pt;">
                                        {{ $percentage }}%
                                    </span>
                                    <div class="text-muted mt-1" style="font-size: 8pt;">{{ $verified }}/{{ $total }} {{ __('docs') }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">
                                    <i class="bi bi-check-circle text-success fs-5 d-block mb-1"></i>
                                    {{ __('No projects found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- MODAL: DAFTAR PROJECT PER AMS --}}
<div class="modal fade" id="amsProjectsModal" tabindex="-1" aria-labelledby="amsProjectsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="amsProjectsModalLabel" style="color: var(--brand-navy, #1E2229); font-size: 14px;">
                        {{ __('Projects by AMS') }}
                    </h6>
                    <small class="text-muted" id="amsProjectsModalSubtitle" style="font-size: 11.5px;">-</small>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-white text-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="amsProjectsModalSearch" class="form-control" placeholder="{{ __('Search project code or customer...') }}">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 12px;">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 45px;">{{ __('No') }}</th>
                                <th>{{ __('Project Code') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th class="text-center">{{ __('Period') }}</th>
                                <th class="text-center">{{ __('Year') }}</th>
                                <th class="text-center">{{ __('Compliance') }}</th>
                            </tr>
                        </thead>
                        <tbody id="amsProjectsModalTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const projectsByAmsMap = @json($projectsByAms ?? []);
    const amsModalTitle = document.getElementById('amsProjectsModalLabel');
    const amsModalSubtitle = document.getElementById('amsProjectsModalSubtitle');
    const amsModalSearch = document.getElementById('amsProjectsModalSearch');
    const amsModalBody = document.getElementById('amsProjectsModalTableBody');

    const amsModalI18n = {
        titlePrefix: @json(__('Projects by AMS')),
        projects: @json(__('Projects')),
        incomplete: @json(__('Incomplete')),
        complete: @json(__('Complete')),
        docs: @json(__('docs')),
        empty: @json(__('No projects found for this AMS.')),
        viewDetail: @json(__('View project detail')),
    };

    let activeAmsProjects = [];

    function escapeAmsHtml(text) {
        const div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    function renderAmsProjectsTable(filterText) {
        if (!amsModalBody) return;

        const keyword = String(filterText || '').trim().toLowerCase();
        const filtered = activeAmsProjects.filter(function (item) {
            if (!keyword) return true;
            const hay = [
                item.project_code,
                item.customer_name,
                item.group_name,
                item.year_entered,
                'p' + item.period_number
            ].join(' ').toLowerCase();
            return hay.includes(keyword);
        });

        if (!filtered.length) {
            amsModalBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">' + escapeAmsHtml(amsModalI18n.empty) + '</td></tr>';
            return;
        }

        amsModalBody.innerHTML = filtered.map(function (item, index) {
            const pct = Number(item.percentage || 0);
            let badgeClass = 'bg-danger-subtle text-danger border-danger-subtle';
            if (pct >= 100) {
                badgeClass = 'bg-success-subtle text-success border-success-subtle';
            } else if (pct >= 50) {
                badgeClass = 'bg-warning-subtle text-warning border-warning-subtle';
            }

            return '<tr>' +
                '<td class="text-muted">' + (index + 1) + '</td>' +
                '<td><a href="' + escapeAmsHtml(item.detail_url) + '" class="incomplete-code-link" title="' + escapeAmsHtml(amsModalI18n.viewDetail) + '">' + escapeAmsHtml(item.project_code) + '</a></td>' +
                '<td>' + escapeAmsHtml(item.customer_name) + '</td>' +
                '<td class="text-center">P' + escapeAmsHtml(item.period_number) + '</td>' +
                '<td class="text-center">' + escapeAmsHtml(item.year_entered) + '</td>' +
                '<td class="text-center">' +
                    '<span class="badge border px-2 py-1 fw-bold ' + badgeClass + '">' + pct + '%</span>' +
                    '<div class="text-muted" style="font-size: 10.5px;">' + escapeAmsHtml(item.verified) + '/' + escapeAmsHtml(item.total) + ' ' + escapeAmsHtml(amsModalI18n.docs) + '</div>' +
                '</td>' +
            '</tr>';
        }).join('');
    }

    document.querySelectorAll('.js-open-ams-projects-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const amsKey = this.getAttribute('data-ams-key') || 'unassigned';
            const amsName = this.getAttribute('data-ams-name') || '-';
            const rows = Array.isArray(projectsByAmsMap[amsKey]) ? projectsByAmsMap[amsKey] : [];

            activeAmsProjects = rows;

            const totalCount = rows.length;
            const completeCount = rows.filter(function (r) { return Number(r.percentage || 0) >= 100; }).length;
            const incompleteCount = totalCount - completeCount;

            if (amsModalTitle) {
                amsModalTitle.textContent = amsModalI18n.titlePrefix + ' — ' + amsName;
            }
            if (amsModalSubtitle) {
                amsModalSubtitle.textContent = totalCount + ' ' + amsModalI18n.projects + ' • ' + incompleteCount + ' ' + amsModalI18n.incomplete + ' • ' + completeCount + ' ' + amsModalI18n.complete;
            }
            if (amsModalSearch) {
                amsModalSearch.value = '';
            }

            renderAmsProjectsTable('');
        });
    });

    if (amsModalSearch) {
        amsModalSearch.addEventListener('input', function () {
            renderAmsProjectsTable(this.value);
        });
    }
});
</script>
@endpush