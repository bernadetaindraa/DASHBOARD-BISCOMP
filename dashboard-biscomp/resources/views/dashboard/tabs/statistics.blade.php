@php

    $totalProjectCodes = (int) ($totalPeriods ?? 0);

    $documentStatistics = collect($documentChart ?? [])->map(function ($item) use ($totalProjectCodes) {
        $total = $totalProjectCodes > 0 ? $totalProjectCodes : (int) data_get($item, 'total', 0);
        $verified = (int) data_get($item, 'verified', 0);
        $pending = (int) data_get($item, 'pending', 0);
        $checked = (int) data_get($item, 'checked', $verified);

        return [
            'code' => strtoupper((string) data_get($item, 'code', '-')),
            'name' => data_get($item, 'name', data_get($item, 'code', '-')),
            'total' => $total,
            'verified' => $verified,
            'pending' => $pending,
            'checked' => $checked,
            'percentage' => $total > 0
                ? round(($verified / $total) * 100, 2)
                : 0,
            'checked_percentage' => $total > 0
                ? round(($checked / $total) * 100, 2)
                : 0,
        ];
    });

    $groupCustomersList = collect($groupCustomers ?? []);
    $nonGroupCustomersList = collect($nonGroupCustomers ?? []);
    $activeProjectsList = collect($activeProjects ?? []);
    $inactiveProjectsList = collect($inactiveProjects ?? []);
    $verifiedDocsMap = collect($verifiedDocumentsByType ?? []);
    $pendingDocsMap = collect($pendingDocumentsByType ?? []);

    $defaultCheckedPct = [
        'GI' => 0,
        'PI' => 0,
        'PA' => 0,
        'RR' => 0,
    ];
    $defaultCheckedCounts = [
        'GI' => ['checked' => 0, 'total' => $totalProjectCodes],
        'PI' => ['checked' => 0, 'total' => $totalProjectCodes],
        'PA' => ['checked' => 0, 'total' => $totalProjectCodes],
        'RR' => ['checked' => 0, 'total' => $totalProjectCodes],
    ];

    foreach (['GI', 'PI', 'PA', 'RR'] as $docCode) {
        $foundDoc = $documentStatistics->first(function ($row) use ($docCode) {
            return strtoupper($row['code']) === $docCode;
        });

        if ($foundDoc) {
            $defaultCheckedCounts[$docCode] = [
                'checked' => (int) ($foundDoc['checked'] ?? $foundDoc['verified'] ?? 0),
                'total' => (int) ($foundDoc['total'] ?? $totalProjectCodes),
            ];
        }

        if (isset($checkedPercentages[$docCode])) {
            $defaultCheckedPct[$docCode] = (float) $checkedPercentages[$docCode];
        } elseif ($foundDoc) {
            $defaultCheckedPct[$docCode] = $foundDoc['checked_percentage'];
        }
    }

    $fallbackTotalProjects = (int) ($totalPeriods ?? $totalProjects ?? 0);
    $weeklyComparisonData = collect($weeklyComparison ?? [])->map(function ($row) use ($fallbackTotalProjects) {
        $prevVal = (int) data_get($row, 'prev_val', 0);
        $currVal = (int) data_get($row, 'curr_val', 0);
        $kenaikan = data_get($row, 'kenaikan');

        return [
            'doc' => strtoupper((string) data_get($row, 'doc', '-')),
            'prev_label' => (string) data_get($row, 'prev_label', __('Last Week')),
            'curr_label' => (string) data_get($row, 'curr_label', __('This Week')),
            'prev_val' => $prevVal,
            'curr_val' => $currVal,
            'kenaikan' => is_null($kenaikan) ? ($currVal - $prevVal) : (int) $kenaikan,
            'total' => (int) data_get($row, 'total', 0),
            'total_projects' => (int) data_get($row, 'total_projects', $fallbackTotalProjects),
            'checked_count' => (int) data_get($row, 'checked_count', 0),
            'checked_pct' => (float) data_get($row, 'checked_pct', 0),
        ];
    })->values();

    $prevWeekHeader = $weeklyComparisonData->first()['prev_label'] ?? __('Last Week');
    $currWeekHeader = $weeklyComparisonData->first()['curr_label'] ?? __('This Week');

    $groupCustomerCount = (int) ($customerCategoryCounts['Group'] ?? $groupCustomerCount ?? 0);
    $nonGroupCustomerCount = (int) ($customerCategoryCounts['Non Group'] ?? $nonGroupCustomerCount ?? 0);
    $totalUniqueCustomers = $groupCustomerCount + $nonGroupCustomerCount;

    $activeProjectCount = (int) ($projectStatusCounts['Active'] ?? $activeProjectCount ?? 0);
    $inactiveProjectCount = (int) ($projectStatusCounts['Inactive'] ?? $inactiveProjectCount ?? 0);
    $totalProjectStatusCount = $activeProjectCount + $inactiveProjectCount;
    $activeProjectPct = $totalProjectStatusCount > 0
        ? round(($activeProjectCount / $totalProjectStatusCount) * 100, 1)
        : 0;
    $inactiveProjectPct = $totalProjectStatusCount > 0
        ? round(($inactiveProjectCount / $totalProjectStatusCount) * 100, 1)
        : 0;

    $fourDocCodes = ['GI', 'PI', 'PA', 'RR'];
    $fourDocRows = $documentStatistics->filter(
        fn ($row) => in_array($row['code'], $fourDocCodes, true)
    );
    $fourDocTotal = $totalProjectCodes > 0
        ? ($totalProjectCodes * count($fourDocCodes))
        : (int) $fourDocRows->sum('total');
    $fourDocVerified = (int) $fourDocRows->sum('verified');
    $fourDocIncomplete = max(0, $fourDocTotal - $fourDocVerified);

    $overallPercentage = $fourDocTotal > 0
        ? round(($fourDocVerified / $fourDocTotal) * 100, 2)
        : 0;

    $incompletePercentage = round(max(0, 100 - $overallPercentage), 2);
@endphp

<div class="row g-3">

    <div class="col-12">
        <div class="statistics-filter">
            <form method="GET" action="{{ route('dashboard') }}" id="statisticsFilterForm">
                <input type="hidden" name="tab" value="statistics">

                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="al-toolbar justify-content-end">
                    <div class="al-toolbar-left justify-content-end ms-auto">
                        @if(request()->filled('year'))
                            <a href="{{ route('dashboard', ['tab' => 'statistics']) }}" class="btn btn-sm lt-reset-btn">
                                <i class="bi bi-arrow-counterclockwise"></i> {{ __('Reset') }}
                            </a>
                        @endif

                        <select id="statisticsYearFilter"
                                name="year"
                                class="form-select form-select-sm pi-filter-select"
                                aria-label="{{ __('Year') }}"
                                onchange="this.form.submit()">
                            <option value="">{{ __('All Years') }}</option>
                            @foreach($years ?? [] as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-12">
        <div class="row g-3">
            <div class="col-xl-3 col-md-6">
                <div class="statistics-kpi">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="kpi-label">GI CHECKED</div>
                            <div class="kpi-value">{{ number_format($defaultCheckedPct['GI'], 2) }}%</div>
                            <div class="text-muted mt-1" style="font-size: 11px;">
                                {{ number_format($defaultCheckedCounts['GI']['checked']) }} / {{ number_format($defaultCheckedCounts['GI']['total']) }} {{ __('Checked') }}
                            </div>
                        </div>
                        <div class="kpi-icon kpi-blue">
                            <i class="bi bi-check2-square"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="statistics-kpi">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="kpi-label">PI CHECKED</div>
                            <div class="kpi-value">{{ number_format($defaultCheckedPct['PI'], 2) }}%</div>
                            <div class="text-muted mt-1" style="font-size: 11px;">
                                {{ number_format($defaultCheckedCounts['PI']['checked']) }} / {{ number_format($defaultCheckedCounts['PI']['total']) }} {{ __('Checked') }}
                            </div>
                        </div>
                        <div class="kpi-icon kpi-purple">
                            <i class="bi bi-check2-square"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="statistics-kpi">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="kpi-label">PA CHECKED</div>
                            <div class="kpi-value">{{ number_format($defaultCheckedPct['PA'], 2) }}%</div>
                            <div class="text-muted mt-1" style="font-size: 11px;">
                                {{ number_format($defaultCheckedCounts['PA']['checked']) }} / {{ number_format($defaultCheckedCounts['PA']['total']) }} {{ __('Checked') }}
                            </div>
                        </div>
                        <div class="kpi-icon kpi-green">
                            <i class="bi bi-check2-square"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="statistics-kpi">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="kpi-label">RR CHECKED</div>
                            <div class="kpi-value">{{ number_format($defaultCheckedPct['RR'], 2) }}%</div>
                            <div class="text-muted mt-1" style="font-size: 11px;">
                                {{ number_format($defaultCheckedCounts['RR']['checked']) }} / {{ number_format($defaultCheckedCounts['RR']['total']) }} {{ __('Checked') }}
                            </div>
                        </div>
                        <div class="kpi-icon kpi-orange">
                            <i class="bi bi-check2-square"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="statistics-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="statistics-title mb-0">{{ __('Average Document Compliance (GI, PI, PA, RR)') }}</h5>
                <span class="badge bg-light text-primary border">{{ __('4 Core Documents') }}</span>
            </div>

            <div class="row align-items-center g-3">
                <div class="col-md-4">
                    <div class="d-flex align-items-baseline gap-1">
                        <span style="font-size: 32px; font-weight: 700; color: #1e3a8a;">
                            {{ number_format($overallPercentage, 2) }}%
                        </span>
                    </div>
                    <p class="statistics-subtitle">{{ __('Average Checked Rate') }}</p>
                </div>

                <div class="col-md-8">
                    <div class="d-flex justify-content-between mb-2" style="font-size: 11px;">
                        <span class="text-muted">{{ __('Checked') }}: {{ number_format($fourDocVerified) }}</span>
                        <span class="text-muted">{{ __('Total') }}: {{ number_format($fourDocTotal) }}</span>
                    </div>

                    <div class="progress" style="height: 12px; background: #e2e8f0; border-radius: 10px;">
                        <div class="progress-bar bg-primary"
                             role="progressbar"
                             style="width: {{ $overallPercentage }}%"
                             aria-valuenow="{{ $overallPercentage }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-2" style="font-size: 11px;">
                        <span style="color: #16a34a;">{{ number_format($overallPercentage, 2) }}% {{ __('Checked') }}</span>
                        <span style="color: #ea580c;">{{ number_format($incompletePercentage, 2) }}% {{ __('Unchecked') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="statistics-card" id="documentComplianceCard">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="statistics-title mb-1">{{ __('Document Compliance') }}</h5>
                    <p class="statistics-subtitle">{{ __('Uploaded (Last Week vs This Week) & Checked (%)') }}</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('dashboard.document-compliance.excel', request()->only(['year', 'search'])) }}"
                       class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-excel"></i>
                        <span>Excel</span>
                    </a>
                    <div class="dropdown">
                        <button type="button"
                                class="btn btn-sm btn-primary dropdown-toggle"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            <i class="bi bi-image"></i>
                            <span>{{ __('Image') }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="font-size: 12px;">
                            <li>
                                <button type="button" id="downloadChartImageBtn" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                    <i class="bi bi-bar-chart-line text-primary"></i>
                                    <span>{{ __('Chart Only (PNG)') }}</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" id="downloadTableImageBtn" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                    <i class="bi bi-table text-secondary"></i>
                                    <span>{{ __('Table Only (PNG)') }}</span>
                                </button>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <button type="button" id="downloadCombinedImageBtn" class="dropdown-item d-flex align-items-center gap-2 py-2 fw-semibold">
                                    <i class="bi bi-file-earmark-image text-success"></i>
                                    <span>{{ __('Chart & Table (PNG)') }}</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="statistics-chart-wrapper">
                <canvas id="documentChart"></canvas>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-2 pt-2 border-top">
                <span class="fw-bold text-secondary" style="font-size: 12px;">
                    <i class="bi bi-table me-1"></i>{{ __('Weekly Uploaded Comparison') }}
                </span>
                <span class="badge bg-light text-muted border" style="font-size: 10.5px;">
                    {{ $prevWeekHeader }} vs {{ $currWeekHeader }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="document-statistics-table text-center">
                    <thead>
                        <tr>
                            <th class="text-start">{{ __('Document') }}</th>
                            <th>{{ __('Last Week') }} ({{ $prevWeekHeader }})</th>
                            <th>{{ __('This Week') }} ({{ $currWeekHeader }})</th>
                            <th>{{ __('Increase') }}</th>
                            <th>{{ __('Checked (%)') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($weeklyComparisonData as $w)
                            <tr>
                                <td class="text-start fw-bold">{{ $w['doc'] }}</td>
                                <td>{{ number_format($w['prev_val']) }}</td>
                                <td class="fw-semibold text-dark">{{ number_format($w['curr_val']) }}</td>
                                <td class="fw-bold {{ $w['kenaikan'] > 0 ? 'text-success' : 'text-muted' }}">
                                    {{ $w['kenaikan'] > 0 ? '+' . $w['kenaikan'] : $w['kenaikan'] }}
                                </td>
                                <td class="fw-bold text-success">
                                    {{ number_format($w['checked_pct'], 2) }}%
                                    <span class="text-muted fw-normal" style="font-size: 10.5px;">({{ $w['checked_count'] }}/{{ $w['total'] }})</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4 d-flex flex-column gap-3">
        <div class="statistics-card statistics-card-stack">
            <div class="mb-3">
                <h5 class="statistics-title mb-0">{{ __('Customer Category') }}</h5>
            </div>

            <div class="statistics-chart-wrapper doughnut-wrapper doughnut-wrapper-compact">
                <canvas id="statusChart"></canvas>
            </div>

            <div class="d-flex justify-content-between gap-2 mt-3">
                <button type="button"
                        class="stat-customer-trigger js-open-customer-modal"
                        data-bs-toggle="modal"
                        data-bs-target="#customerListModal"
                        data-category="group"
                        style="font-size: 11px;">
                    <div class="d-flex align-items-center">
                        <span style="color: #2563eb;"><i class="bi bi-circle-fill me-1"></i></span>
                        <span class="text-muted stat-customer-label">{{ __('Group (GA)') }}</span>
                    </div>
                    <div class="fw-bold mt-1 fs-6 text-dark stat-customer-value">{{ number_format($groupCustomerCount) }}</div>
                </button>

                <button type="button"
                        class="stat-customer-trigger js-open-customer-modal"
                        data-bs-toggle="modal"
                        data-bs-target="#customerListModal"
                        data-category="non_group"
                        style="font-size: 11px;">
                    <div class="d-flex align-items-center">
                        <span style="color: #f59e0b;"><i class="bi bi-circle-fill me-1"></i></span>
                        <span class="text-muted stat-customer-label">{{ __('Non Group (Non GA)') }}</span>
                    </div>
                    <div class="fw-bold mt-1 fs-6 text-dark stat-customer-value">{{ number_format($nonGroupCustomerCount) }}</div>
                </button>
            </div>

            <hr class="my-3">

            <div class="d-flex justify-content-between align-items-center" style="font-size: 11.5px;">
                <span class="text-muted">{{ __('Total Unique Customers') }}</span>
                <span class="fw-bold text-dark">{{ number_format($totalUniqueCustomers) }} {{ __('Customers') }}</span>
            </div>
        </div>

        <div class="statistics-card statistics-card-stack">
            <div class="mb-3">
                <h5 class="statistics-title mb-0">{{ __('Project Status') }}</h5>
            </div>

            <div class="statistics-chart-wrapper doughnut-wrapper doughnut-wrapper-compact">
                <canvas id="projectStatusChart"></canvas>
            </div>

            <div class="d-flex justify-content-between gap-2 mt-3">
                <button type="button"
                        class="stat-customer-trigger js-open-project-status-modal"
                        data-bs-toggle="modal"
                        data-bs-target="#projectStatusListModal"
                        data-status="active"
                        style="font-size: 11px;">
                    <div class="d-flex align-items-center">
                        <span style="color: #10b981;"><i class="bi bi-circle-fill me-1"></i></span>
                        <span class="text-muted stat-customer-label">{{ __('Active') }}</span>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between gap-1 mt-1">
                        <span class="fw-bold fs-6 text-dark stat-customer-value">{{ number_format($activeProjectCount) }}</span>
                        <span class="text-success fw-semibold" style="font-size: 10.5px;">{{ number_format($activeProjectPct, 1) }}%</span>
                    </div>
                </button>

                <button type="button"
                        class="stat-customer-trigger js-open-project-status-modal"
                        data-bs-toggle="modal"
                        data-bs-target="#projectStatusListModal"
                        data-status="inactive"
                        style="font-size: 11px;">
                    <div class="d-flex align-items-center">
                        <span style="color: #ef4444;"><i class="bi bi-circle-fill me-1"></i></span>
                        <span class="text-muted stat-customer-label">{{ __('Inactive') }}</span>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between gap-1 mt-1">
                        <span class="fw-bold fs-6 text-dark stat-customer-value">{{ number_format($inactiveProjectCount) }}</span>
                        <span class="text-danger fw-semibold" style="font-size: 10.5px;">{{ number_format($inactiveProjectPct, 1) }}%</span>
                    </div>
                </button>
            </div>

            <hr class="my-3">

            <div class="d-flex justify-content-between align-items-center" style="font-size: 11.5px;">
                <span class="text-muted">{{ __('Total Projects') }}</span>
                <span class="fw-bold text-dark">{{ number_format($totalProjectStatusCount) }} {{ __('Projects') }}</span>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="statistics-card">
            <div class="mb-3">
                <h5 class="statistics-title mb-0">{{ __('Document Compliance Breakdown') }}</h5>
            </div>

            <div class="table-responsive">
                <table class="document-statistics-table">
                    <thead>
                        <tr>
                            <th>{{ __('No') }}</th>
                            <th>{{ __('Document Type') }}</th>
                            <th class="text-center">{{ __('Total Data') }}</th>
                            <th class="text-center">{{ __('Verified') }}</th>
                            <th class="text-center">{{ __('Pending') }}</th>
                            <th style="min-width: 180px;">{{ __('Compliance') }}</th>
                            <th class="text-end">{{ __('Percentage') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documentStatistics as $index => $document)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $document['name'] }}</td>
                                <td class="text-center">{{ number_format($document['total']) }}</td>
                                <td class="text-center">
                                    <button type="button"
                                            class="stat-clickable-pill pill-success text-success js-open-doc-list-modal"
                                            data-bs-toggle="modal"
                                            data-bs-target="#documentListModal"
                                            data-doc-code="{{ $document['code'] }}"
                                            data-doc-name="{{ $document['name'] }}"
                                            data-doc-status="verified">
                                        <span>{{ number_format($document['verified']) }}</span>
                                    </button>
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="stat-clickable-pill pill-warning text-warning js-open-doc-list-modal"
                                            data-bs-toggle="modal"
                                            data-bs-target="#documentListModal"
                                            data-doc-code="{{ $document['code'] }}"
                                            data-doc-name="{{ $document['name'] }}"
                                            data-doc-status="pending">
                                        <span>{{ number_format($document['pending']) }}</span>
                                    </button>
                                </td>
                                <td>
                                    <div class="statistics-progress">
                                        <div class="statistics-progress-bar" style="width: {{ $document['percentage'] }}%"></div>
                                    </div>
                                </td>
                                <td class="text-end statistics-percentage">{{ number_format($document['percentage'], 2) }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">{{ __('No document data available.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="customerListModal" tabindex="-1" aria-labelledby="customerListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="customerListModalLabel" style="color: var(--brand-navy, #1E2229); font-size: 14px;">
                        {{ __('Customer List') }}
                    </h6>
                    <small class="text-muted" id="customerListModalSubtitle" style="font-size: 11.5px;">-</small>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-white text-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="customerModalSearch" class="form-control" placeholder="{{ __('Search customer or project code...') }}">
                </div>
                <div class="table-responsive">
                    <table class="document-statistics-table" id="customerModalTable">
                        <thead>
                            <tr>
                                <th style="width: 45px;">{{ __('No') }}</th>
                                <th>{{ __('Customer Name') }}</th>
                                <th>{{ __('Group') }}</th>
                                <th>{{ __('Project Codes') }}</th>
                            </tr>
                        </thead>
                        <tbody id="customerModalTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="documentListModal" tabindex="-1" aria-labelledby="documentListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="documentListModalLabel" style="color: var(--brand-navy, #1E2229); font-size: 14px;">
                        {{ __('Document List') }}
                    </h6>
                    <small class="text-muted" id="documentListModalSubtitle" style="font-size: 11.5px;">-</small>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-white text-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="documentModalSearch" class="form-control" placeholder="{{ __('Search project code, customer, or AMS...') }}">
                </div>
                <div class="table-responsive">
                    <table class="document-statistics-table" id="documentModalTable">
                        <thead>
                            <tr>
                                <th style="width: 45px;">{{ __('No') }}</th>
                                <th>{{ __('Project Code') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th class="text-center">{{ __('Period') }}</th>
                                <th>{{ __('AMS') }}</th>
                                <th class="text-end">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody id="documentModalTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="projectStatusListModal" tabindex="-1" aria-labelledby="projectStatusListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="projectStatusListModalLabel" style="color: var(--brand-navy, #1E2229); font-size: 14px;">
                        {{ __('Project Status') }}
                    </h6>
                    <small class="text-muted" id="projectStatusListModalSubtitle" style="font-size: 11.5px;">-</small>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-white text-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="projectStatusModalSearch" class="form-control" placeholder="{{ __('Search project code, customer, or AMS...') }}">
                </div>
                <div class="table-responsive">
                    <table class="document-statistics-table" id="projectStatusModalTable">
                        <thead>
                            <tr>
                                <th style="width: 45px;">{{ __('No') }}</th>
                                <th>{{ __('Project Code') }}</th>
                                <th>{{ __('Customer Name') }}</th>
                                <th>{{ __('Group') }}</th>
                                <th>{{ __('AMS') }}</th>
                                <th class="text-center">{{ __('End Date') }}</th>
                            </tr>
                        </thead>
                        <tbody id="projectStatusModalTableBody"></tbody>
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
    if (typeof Chart === 'undefined') {
        return;
    }

    const weeklyData = @json($weeklyComparisonData->values());
    const groupCustomerCount = Number(@json($groupCustomerCount));
    const nonGroupCustomerCount = Number(@json($nonGroupCustomerCount));
    const groupCustomersData = @json($groupCustomersList);
    const nonGroupCustomersData = @json($nonGroupCustomersList);
    const activeProjectCount = Number(@json($activeProjectCount));
    const inactiveProjectCount = Number(@json($inactiveProjectCount));
    const activeProjectsData = @json($activeProjectsList);
    const inactiveProjectsData = @json($inactiveProjectsList);
    const verifiedDocsMap = @json($verifiedDocsMap);
    const pendingDocsMap = @json($pendingDocsMap);

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    const documentCanvas = document.getElementById('documentChart');
    let documentChartInstance = null;

    const chartLabelsI18n = {
        lastWeek: @json(__('Last Week')),
        thisWeek: @json(__('This Week')),
        totalProjects: @json(__('Total Projects')),
        checkedPct: @json(__('Checked (%)')),
        uploadedDocs: @json(__('Uploaded Documents')),
        increase: @json(__('Increase')),
        checked: @json(__('Checked')),
        document: @json(__('Document')),
        docCompliance: @json(__('Document Compliance')),
        weeklySubtitle: @json(__('Uploaded (Last Week vs This Week) & Checked (%)')),
    };

    const barLineDataLabelsPlugin = {
        id: 'barLineDataLabels',
        afterDatasetsDraw(chart) {
            const { ctx, chartArea } = chart;
            if (!chartArea) return;

            ctx.save();

            const bar0Meta = chart.getDatasetMeta(0);
            const bar1Meta = chart.getDatasetMeta(1);

            function drawBoxLabel(text, centerX, centerY, bgColor, textColor, padX, boxH, font) {
                ctx.font = font;
                const textW = ctx.measureText(text).width;
                const boxW = Math.max(28, textW + padX * 2);
                const x = centerX - boxW / 2;
                const y = centerY - boxH / 2;

                ctx.fillStyle = bgColor;
                ctx.fillRect(x, y, boxW, boxH);

                ctx.fillStyle = textColor;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(text, centerX, centerY + 0.5);

                return { x: x, y: y, w: boxW, h: boxH };
            }

            chart.data.datasets.forEach(function (dataset, datasetIndex) {
                const meta = chart.getDatasetMeta(datasetIndex);
                if (!meta || meta.hidden) return;

                if (dataset.type === 'bar') {
                    const bgColor = datasetIndex === 0 ? '#f3d6ea' : '#df8ed0';
                    meta.data.forEach(function (element, index) {
                        const rawVal = dataset.data[index];
                        if (rawVal === null || rawVal === undefined) return;
                        const pos = element.tooltipPosition();
                        const barHeight = Math.abs(chartArea.bottom - pos.y);
                        const boxH = 19;
                        const labelY = barHeight >= 30 ? (pos.y + 13) : (pos.y - 12);
                        drawBoxLabel(
                            String(rawVal),
                            pos.x,
                            labelY,
                            bgColor,
                            '#1e293b',
                            6,
                            boxH,
                            '700 10.5px "Plus Jakarta Sans", Arial, sans-serif'
                        );
                    });
                    return;
                }

                if (dataset.customKey === 'total_projects') {
                    meta.data.forEach(function (element, index) {
                        const rawVal = dataset.data[index];
                        if (rawVal === null || rawVal === undefined) return;
                        const pos = element.tooltipPosition();
                        const boxH = 19;
                        const labelY = Math.max(chartArea.top + boxH / 2 + 1, pos.y - boxH / 2 - 5);
                        drawBoxLabel(
                            String(rawVal),
                            pos.x,
                            labelY,
                            '#e86f2c',
                            '#ffffff',
                            6,
                            boxH,
                            '700 10.5px "Plus Jakarta Sans", Arial, sans-serif'
                        );
                    });
                    return;
                }

                if (dataset.customKey === 'checked_pct') {
                    const totalPoints = meta.data.length;
                    meta.data.forEach(function (element, index) {
                        const rawVal = dataset.data[index];
                        if (rawVal === null || rawVal === undefined) return;

                        const dot = element.tooltipPosition();
                        const pctText = Math.round(Number(rawVal)) + '%';
                        const font = '700 11px "Plus Jakarta Sans", Arial, sans-serif';
                        ctx.font = font;
                        const boxW = Math.max(36, ctx.measureText(pctText).width + 12);
                        const boxH = 21;

                        const b0 = bar0Meta && bar0Meta.data && bar0Meta.data[index] ? bar0Meta.data[index] : null;
                        const b1 = bar1Meta && bar1Meta.data && bar1Meta.data[index] ? bar1Meta.data[index] : null;
                        const barLeftEdge = b0 ? (b0.x - (b0.width || 24) / 2) : (dot.x - 28);
                        const barRightEdge = b1 ? (b1.x + (b1.width || 24) / 2) : (dot.x + 28);

                        const isRightSide = index === totalPoints - 1;
                        let boxX;
                        if (isRightSide) {
                            boxX = Math.min(chartArea.right - boxW - 2, barRightEdge + 10);
                        } else {
                            boxX = Math.max(chartArea.left + 2, barLeftEdge - boxW - 10);
                        }

                        const boxCenterY = Math.min(
                            chartArea.bottom - boxH / 2 - 8,
                            Math.max(chartArea.top + boxH / 2 + 26, dot.y + 34)
                        );
                        const boxY = boxCenterY - boxH / 2;

                        ctx.save();
                        ctx.strokeStyle = '#94a3b8';
                        ctx.lineWidth = 1.2;
                        ctx.beginPath();
                        if (isRightSide) {
                            const startX = boxX;
                            const elbowX = startX - 5;
                            ctx.moveTo(startX, boxCenterY);
                            ctx.lineTo(elbowX, boxCenterY);
                            ctx.lineTo(dot.x, dot.y);
                        } else {
                            const startX = boxX + boxW;
                            const elbowX = startX + 5;
                            ctx.moveTo(startX, boxCenterY);
                            ctx.lineTo(elbowX, boxCenterY);
                            ctx.lineTo(dot.x, dot.y);
                        }
                        ctx.stroke();
                        ctx.restore();

                        ctx.fillStyle = '#002060';
                        ctx.fillRect(boxX, boxY, boxW, boxH);

                        ctx.fillStyle = '#ffffff';
                        ctx.font = font;
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(pctText, boxX + boxW / 2, boxCenterY + 0.5);
                    });
                }
            });

            ctx.restore();
        }
    };

    if (documentCanvas && weeklyData.length > 0) {
        const labels = weeklyData.map(item => item.doc);
        const prevValues = weeklyData.map(item => Number(item.prev_val));
        const currValues = weeklyData.map(item => Number(item.curr_val));
        const totalProjectsLine = weeklyData.map(item => Number(item.total_projects || 0));
        const checkedPcts = weeklyData.map(item => Number(item.checked_pct || 0));

        const maxBarVal = Math.max(...prevValues, ...currValues, 10);
        const maxPctVal = Math.max(...checkedPcts, 0);
        const totalProjectsVal = totalProjectsLine[0] || 0;

        const visualTotalVal = Math.max(totalProjectsVal, maxBarVal + 8, maxPctVal + 4);
        const yTickMax = Math.max(100, Math.ceil(visualTotalVal / 10) * 10);
        const yAxisMax = yTickMax + 14;
        const yTotalMax = totalProjectsVal > 0 ? (totalProjectsVal * yAxisMax) / visualTotalVal : yAxisMax;

        const prevLabel = weeklyData[0].prev_label || chartLabelsI18n.lastWeek;
        const currLabel = weeklyData[0].curr_label || chartLabelsI18n.thisWeek;

        documentChartInstance = new Chart(documentCanvas, {
            plugins: [barLineDataLabelsPlugin],
            data: {
                labels: labels,
                datasets: [
                    {
                        type: 'bar',
                        label: prevLabel,
                        data: prevValues,
                        backgroundColor: '#0f5a78',
                        borderRadius: 0,
                        barPercentage: 1.0,
                        categoryPercentage: 0.40,
                        yAxisID: 'y',
                        order: 3
                    },
                    {
                        type: 'bar',
                        label: currLabel,
                        data: currValues,
                        backgroundColor: '#e86f2c',
                        borderRadius: 0,
                        barPercentage: 1.0,
                        categoryPercentage: 0.40,
                        yAxisID: 'y',
                        order: 3
                    },
                    {
                        type: 'line',
                        customKey: 'checked_pct',
                        label: chartLabelsI18n.checkedPct,
                        data: checkedPcts,
                        borderColor: '#14532d',
                        backgroundColor: '#14532d',
                        borderWidth: 2.2,
                        tension: 0,
                        pointRadius: 2.5,
                        pointHoverRadius: 5,
                        yAxisID: 'y1',
                        order: 2
                    },
                    {
                        type: 'line',
                        customKey: 'total_projects',
                        label: chartLabelsI18n.totalProjects,
                        data: totalProjectsLine,
                        borderColor: '#0099d8',
                        backgroundColor: '#0099d8',
                        borderWidth: 2.2,
                        tension: 0,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        yAxisID: 'yTotal',
                        order: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 8,
                        left: 6,
                        right: 12,
                        bottom: 0
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 11.5 },
                            boxWidth: 18,
                            boxHeight: 8,
                            padding: 16
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                if (ctx.dataset.customKey === 'checked_pct') {
                                    return ctx.dataset.label + ': ' + Number(ctx.raw).toFixed(2) + '%';
                                }
                                return ctx.dataset.label + ': ' + ctx.raw;
                            },
                            afterBody: function (items) {
                                if (!items.length) return '';
                                const idx = items[0].dataIndex;
                                const row = weeklyData[idx];
                                const diff = Number(row.kenaikan);
                                const sign = diff > 0 ? '+' : '';
                                return [
                                    chartLabelsI18n.increase + ': ' + sign + diff,
                                    chartLabelsI18n.totalProjects + ': ' + row.total_projects,
                                    chartLabelsI18n.checked + ': ' + row.checked_count + '/' + row.total + ' (' + Number(row.checked_pct).toFixed(2) + '%)'
                                ];
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        min: 0,
                        max: yAxisMax,
                        ticks: {
                            stepSize: 10,
                            precision: 0,
                            color: '#475569',
                            font: { size: 11 },
                            callback: function (value) {
                                return value <= yTickMax ? value : '';
                            }
                        },
                        grid: { color: '#e2e8f0' },
                        border: { display: false }
                    },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        display: false,
                        min: 0,
                        max: yAxisMax
                    },
                    yTotal: {
                        type: 'linear',
                        position: 'left',
                        display: false,
                        min: 0,
                        max: yTotalMax
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#334155',
                            font: { size: 11.5, weight: '600' }
                        }
                    }
                }
            }
        });
    }

    function drawRoundedBadge(ctx, text, rightX, topY) {
        ctx.font = '600 11px "Plus Jakarta Sans", Arial, sans-serif';
        const badgeW = ctx.measureText(text).width + 20;
        const badgeX = rightX - badgeW;
        ctx.fillStyle = '#f8fafc';
        ctx.strokeStyle = '#e2e8f0';
        ctx.beginPath();
        if (typeof ctx.roundRect === 'function') {
            ctx.roundRect(badgeX, topY, badgeW, 24, 6);
        } else {
            ctx.rect(badgeX, topY, badgeW, 24);
        }
        ctx.fill();
        ctx.stroke();
        ctx.fillStyle = '#475569';
        ctx.textAlign = 'center';
        ctx.fillText(text, badgeX + badgeW / 2, topY + 16);
        ctx.textAlign = 'left';
    }

    const downloadChartBtn = document.getElementById('downloadChartImageBtn');
    if (downloadChartBtn && documentCanvas && weeklyData.length > 0) {
        downloadChartBtn.addEventListener('click', function () {
            if (!documentChartInstance || documentCanvas.width === 0 || documentCanvas.height === 0) {
                return;
            }

            const width = 960;
            const padding = 28;
            const contentWidth = width - padding * 2;
            const headerHeight = 56;
            const chartAspect = documentCanvas.height / documentCanvas.width;
            const chartHeight = Math.round(contentWidth * Math.max(0.34, Math.min(0.55, chartAspect)));
            const totalHeight = padding + headerHeight + chartHeight + padding;

            const scale = 2;
            const exportCanvas = document.createElement('canvas');
            exportCanvas.width = width * scale;
            exportCanvas.height = totalHeight * scale;

            const ctx = exportCanvas.getContext('2d');
            ctx.scale(scale, scale);

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, width, totalHeight);
            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 1;
            ctx.strokeRect(0.5, 0.5, width - 1, totalHeight - 1);

            ctx.fillStyle = '#1e293b';
            ctx.font = '700 18px "Plus Jakarta Sans", Arial, sans-serif';
            ctx.fillText(chartLabelsI18n.docCompliance, padding, padding + 20);

            ctx.fillStyle = '#64748b';
            ctx.font = '400 12px "Plus Jakarta Sans", Arial, sans-serif';
            ctx.fillText(chartLabelsI18n.weeklySubtitle, padding, padding + 40);

            const badgeText = (weeklyData[0].prev_label || '-') + ' vs ' + (weeklyData[0].curr_label || '-');
            drawRoundedBadge(ctx, badgeText, width - padding, padding + 4);

            ctx.drawImage(documentCanvas, padding, padding + headerHeight, contentWidth, chartHeight);

            const link = document.createElement('a');
            link.download = 'document-compliance-chart-' + new Date().toISOString().slice(0, 10) + '.png';
            link.href = exportCanvas.toDataURL('image/png', 1.0);
            link.click();
        });
    }

    function drawWeeklyTableOnCanvas(ctx, padding, tableY, contentWidth) {
        const prevLabel = chartLabelsI18n.lastWeek + ' (' + (weeklyData[0].prev_label || '-') + ')';
        const currLabel = chartLabelsI18n.thisWeek + ' (' + (weeklyData[0].curr_label || '-') + ')';
        const tableHeaderHeight = 38;
        const rowHeight = 36;
        const tableHeight = tableHeaderHeight + weeklyData.length * rowHeight;

        const colWidths = [
            contentWidth * 0.16,
            contentWidth * 0.24,
            contentWidth * 0.24,
            contentWidth * 0.14,
            contentWidth * 0.22
        ];

        ctx.fillStyle = '#f1f5f9';
        ctx.fillRect(padding, tableY, contentWidth, tableHeaderHeight);
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 1;
        ctx.strokeRect(padding, tableY, contentWidth, tableHeight);
        ctx.beginPath();
        ctx.moveTo(padding, tableY + tableHeaderHeight);
        ctx.lineTo(padding + contentWidth, tableY + tableHeaderHeight);
        ctx.stroke();

        const headers = [chartLabelsI18n.document, prevLabel, currLabel, chartLabelsI18n.increase, chartLabelsI18n.checkedPct];
        ctx.fillStyle = '#475569';
        ctx.font = '700 11.5px "Plus Jakarta Sans", Arial, sans-serif';

        let colX = padding;
        headers.forEach(function (label, idx) {
            if (idx === 0) {
                ctx.textAlign = 'left';
                ctx.fillText(label, colX + 14, tableY + 23);
            } else {
                ctx.textAlign = 'center';
                ctx.fillText(label, colX + colWidths[idx] / 2, tableY + 23);
            }
            colX += colWidths[idx];
        });

        weeklyData.forEach(function (row, rowIdx) {
            const ry = tableY + tableHeaderHeight + rowIdx * rowHeight;
            if (rowIdx < weeklyData.length - 1) {
                ctx.strokeStyle = '#edf0f4';
                ctx.beginPath();
                ctx.moveTo(padding, ry + rowHeight);
                ctx.lineTo(padding + contentWidth, ry + rowHeight);
                ctx.stroke();
            }

            const diff = Number(row.kenaikan);
            const diffText = diff > 0 ? '+' + diff : String(diff);
            const checkedText = Number(row.checked_pct || 0).toFixed(2) + '% (' + row.checked_count + '/' + row.total + ')';
            const cells = [String(row.doc), String(row.prev_val), String(row.curr_val), diffText, checkedText];

            let cx = padding;
            cells.forEach(function (val, cIdx) {
                if (cIdx === 0) {
                    ctx.fillStyle = '#1e293b';
                    ctx.font = '700 12px "Plus Jakarta Sans", Arial, sans-serif';
                    ctx.textAlign = 'left';
                    ctx.fillText(val, cx + 14, ry + 22);
                } else if (cIdx === 3) {
                    ctx.fillStyle = diff > 0 ? '#16a34a' : '#64748b';
                    ctx.font = '700 12px "Plus Jakarta Sans", Arial, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText(val, cx + colWidths[cIdx] / 2, ry + 22);
                } else if (cIdx === 4) {
                    ctx.fillStyle = '#059669';
                    ctx.font = '700 11.5px "Plus Jakarta Sans", Arial, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText(val, cx + colWidths[cIdx] / 2, ry + 22);
                } else {
                    ctx.fillStyle = '#475569';
                    ctx.font = '500 12px "Plus Jakarta Sans", Arial, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText(val, cx + colWidths[cIdx] / 2, ry + 22);
                }
                cx += colWidths[cIdx];
            });
        });

        ctx.textAlign = 'left';
        return tableHeight;
    }

    const downloadTableBtn = document.getElementById('downloadTableImageBtn');
    if (downloadTableBtn && weeklyData.length > 0) {
        downloadTableBtn.addEventListener('click', function () {
            const width = 840;
            const padding = 28;
            const contentWidth = width - padding * 2;
            const headerHeight = 52;
            const tableHeight = 38 + weeklyData.length * 36;
            const totalHeight = padding + headerHeight + tableHeight + padding;

            const scale = 2;
            const exportCanvas = document.createElement('canvas');
            exportCanvas.width = width * scale;
            exportCanvas.height = totalHeight * scale;

            const ctx = exportCanvas.getContext('2d');
            ctx.scale(scale, scale);

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, width, totalHeight);
            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 1;
            ctx.strokeRect(0.5, 0.5, width - 1, totalHeight - 1);

            ctx.fillStyle = '#1e293b';
            ctx.font = '700 17px "Plus Jakarta Sans", Arial, sans-serif';
            ctx.fillText(chartLabelsI18n.docCompliance, padding, padding + 18);

            ctx.fillStyle = '#64748b';
            ctx.font = '400 12px "Plus Jakarta Sans", Arial, sans-serif';
            ctx.fillText(chartLabelsI18n.weeklySubtitle, padding, padding + 36);

            const badgeText = (weeklyData[0].prev_label || '-') + ' vs ' + (weeklyData[0].curr_label || '-');
            drawRoundedBadge(ctx, badgeText, width - padding, padding + 2);

            drawWeeklyTableOnCanvas(ctx, padding, padding + headerHeight, contentWidth);

            const link = document.createElement('a');
            link.download = 'document-compliance-table-' + new Date().toISOString().slice(0, 10) + '.png';
            link.href = exportCanvas.toDataURL('image/png', 1.0);
            link.click();
        });
    }

    const downloadCombinedBtn = document.getElementById('downloadCombinedImageBtn');
    if (downloadCombinedBtn && documentCanvas && weeklyData.length > 0) {
        downloadCombinedBtn.addEventListener('click', function () {
            if (!documentChartInstance || documentCanvas.width === 0 || documentCanvas.height === 0) {
                return;
            }

            const width = 960;
            const padding = 28;
            const contentWidth = width - padding * 2;
            const headerHeight = 56;
            const chartAspect = documentCanvas.height / documentCanvas.width;
            const chartHeight = Math.round(contentWidth * Math.max(0.34, Math.min(0.55, chartAspect)));
            const gapBetween = 22;
            const tableHeight = 38 + weeklyData.length * 36;
            const totalHeight = padding + headerHeight + chartHeight + gapBetween + tableHeight + padding;

            const scale = 2;
            const exportCanvas = document.createElement('canvas');
            exportCanvas.width = width * scale;
            exportCanvas.height = totalHeight * scale;

            const ctx = exportCanvas.getContext('2d');
            ctx.scale(scale, scale);

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, width, totalHeight);
            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 1;
            ctx.strokeRect(0.5, 0.5, width - 1, totalHeight - 1);

            ctx.fillStyle = '#1e293b';
            ctx.font = '700 18px "Plus Jakarta Sans", Arial, sans-serif';
            ctx.fillText(chartLabelsI18n.docCompliance, padding, padding + 20);

            ctx.fillStyle = '#64748b';
            ctx.font = '400 12px "Plus Jakarta Sans", Arial, sans-serif';
            ctx.fillText(chartLabelsI18n.weeklySubtitle, padding, padding + 40);

            const badgeText = (weeklyData[0].prev_label || '-') + ' vs ' + (weeklyData[0].curr_label || '-');
            drawRoundedBadge(ctx, badgeText, width - padding, padding + 4);

            const chartY = padding + headerHeight;
            ctx.drawImage(documentCanvas, padding, chartY, contentWidth, chartHeight);

            const tableY = chartY + chartHeight + gapBetween;
            drawWeeklyTableOnCanvas(ctx, padding, tableY, contentWidth);

            const link = document.createElement('a');
            link.download = 'document-compliance-' + new Date().toISOString().slice(0, 10) + '.png';
            link.href = exportCanvas.toDataURL('image/png', 1.0);
            link.click();
        });
    }

    const customerModalTitle = document.getElementById('customerListModalLabel');
    const customerModalSubtitle = document.getElementById('customerListModalSubtitle');
    const customerModalBody = document.getElementById('customerModalTableBody');
    const customerModalSearch = document.getElementById('customerModalSearch');

    function renderCustomerRows(list, keyword) {
        if (!customerModalBody) return;
        const kw = (keyword || '').toLowerCase().trim();
        const filtered = list.filter(function (item) {
            if (!kw) return true;
            const codesText = (item.projects || []).map(p => p.code).join(' ');
            return (item.name + ' ' + item.group_label + ' ' + codesText).toLowerCase().includes(kw);
        });

        if (filtered.length === 0) {
            customerModalBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">No customers found.</td></tr>';
            return;
        }

        customerModalBody.innerHTML = filtered.map(function (item, idx) {
            const projectLinks = (item.projects || []).map(function (p) {
                return '<a href="' + escapeHtml(p.url) + '" class="badge text-bg-light border text-primary text-decoration-none me-1 mb-1">' +
                    escapeHtml(p.code) + '</a>';
            }).join('');

            return '<tr>' +
                '<td>' + (idx + 1) + '</td>' +
                '<td class="fw-semibold text-dark">' + escapeHtml(item.name) + '</td>' +
                '<td><span class="badge text-bg-light border text-dark">' + escapeHtml(item.group_label || '-') + '</span></td>' +
                '<td>' + (projectLinks || '-') + '</td>' +
                '</tr>';
        }).join('');
    }

    let activeCustomerList = [];
    document.querySelectorAll('.js-open-customer-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const isGroup = this.dataset.category === 'group';
            activeCustomerList = isGroup ? groupCustomersData : nonGroupCustomersData;

            if (customerModalTitle) {
                customerModalTitle.textContent = isGroup
                    ? 'Group Customers (GA)'
                    : 'Non Group Customers (Non GA)';
            }
            if (customerModalSubtitle) {
                customerModalSubtitle.textContent = activeCustomerList.length + ' unique customers';
            }
            if (customerModalSearch) customerModalSearch.value = '';
            renderCustomerRows(activeCustomerList, '');
        });
    });

    if (customerModalSearch) {
        customerModalSearch.addEventListener('input', function () {
            renderCustomerRows(activeCustomerList, this.value);
        });
    }

    const docModalTitle = document.getElementById('documentListModalLabel');
    const docModalSubtitle = document.getElementById('documentListModalSubtitle');
    const docModalBody = document.getElementById('documentModalTableBody');
    const docModalSearch = document.getElementById('documentModalSearch');

    function renderDocRows(list, keyword) {
        if (!docModalBody) return;
        const kw = (keyword || '').toLowerCase().trim();
        const filtered = list.filter(function (item) {
            if (!kw) return true;
            return (item.project_code + ' ' + item.customer_name + ' ' + item.ams_name + ' ' + item.year_entered)
                .toLowerCase().includes(kw);
        });

        if (filtered.length === 0) {
            docModalBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No documents found.</td></tr>';
            return;
        }

        docModalBody.innerHTML = filtered.map(function (item, idx) {
            return '<tr>' +
                '<td>' + (idx + 1) + '</td>' +
                '<td class="fw-semibold text-primary">' + escapeHtml(item.project_code) + '</td>' +
                '<td class="text-dark">' + escapeHtml(item.customer_name) + '</td>' +
                '<td class="text-center"><span class="badge text-bg-light border text-dark">P' + escapeHtml(item.period_number) + ' (' + escapeHtml(item.year_entered) + ')</span></td>' +
                '<td>' + escapeHtml(item.ams_name || '-') + '</td>' +
                '<td class="text-end"><a href="' + escapeHtml(item.url) + '" class="btn btn-sm btn-secondary">View</a></td>' +
                '</tr>';
        }).join('');
    }

    let activeDocList = [];
    document.querySelectorAll('.js-open-doc-list-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const code = (this.dataset.docCode || '').toUpperCase();
            const docName = this.dataset.docName || code;
            const status = this.dataset.docStatus || 'verified';
            const isVerified = status === 'verified';

            activeDocList = isVerified
                ? (verifiedDocsMap[code] || [])
                : (pendingDocsMap[code] || []);

            if (docModalTitle) {
                docModalTitle.textContent = docName + (isVerified ? ' — Verified' : ' — Pending Verification');
            }
            if (docModalSubtitle) {
                docModalSubtitle.textContent = activeDocList.length + ' document items';
            }
            if (docModalSearch) docModalSearch.value = '';
            renderDocRows(activeDocList, '');
        });
    });

    if (docModalSearch) {
        docModalSearch.addEventListener('input', function () {
            renderDocRows(activeDocList, this.value);
        });
    }

    const statusCanvas = document.getElementById('statusChart');

    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Group (Customer)', 'Non Group (Customer)'],
                datasets: [{
                    data: [groupCustomerCount, nonGroupCustomerCount],
                    backgroundColor: ['#2563eb', '#f59e0b'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = groupCustomerCount + nonGroupCustomerCount;
                                const pct = total > 0
                                    ? ((context.raw / total) * 100).toFixed(2)
                                    : 0;
                                return context.label + ': ' +
                                    context.raw.toLocaleString('id-ID') +
                                    ' customer (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    const projectStatusCanvas = document.getElementById('projectStatusChart');

    if (projectStatusCanvas) {
        new Chart(projectStatusCanvas, {
            type: 'doughnut',
            data: {
                labels: [@json(__('Active')), @json(__('Inactive'))],
                datasets: [{
                    data: [activeProjectCount, inactiveProjectCount],
                    backgroundColor: ['#10b981', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = activeProjectCount + inactiveProjectCount;
                                const pct = total > 0
                                    ? ((context.raw / total) * 100).toFixed(2)
                                    : 0;
                                return context.label + ': ' +
                                    context.raw.toLocaleString('id-ID') +
                                    ' ' + @json(strtolower(__('Projects'))) + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    const projectStatusModalTitle = document.getElementById('projectStatusListModalLabel');
    const projectStatusModalSubtitle = document.getElementById('projectStatusListModalSubtitle');
    const projectStatusModalBody = document.getElementById('projectStatusModalTableBody');
    const projectStatusModalSearch = document.getElementById('projectStatusModalSearch');

    function renderProjectStatusRows(list, keyword) {
        if (!projectStatusModalBody) return;
        const kw = (keyword || '').toLowerCase().trim();
        const filtered = list.filter(function (item) {
            if (!kw) return true;
            return (item.project_code + ' ' + item.customer_name + ' ' + item.group_name + ' ' + item.ams_name)
                .toLowerCase().includes(kw);
        });

        if (filtered.length === 0) {
            projectStatusModalBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">' + escapeHtml(@json(__('No project data found.'))) + '</td></tr>';
            return;
        }

        projectStatusModalBody.innerHTML = filtered.map(function (item, idx) {
            return '<tr>' +
                '<td>' + (idx + 1) + '</td>' +
                '<td>' +
                    '<a href="' + escapeHtml(item.url) + '" class="fw-semibold text-primary hover-underline">' + escapeHtml(item.project_code) + '</a>' +
                    ' <span class="badge text-bg-light border text-secondary ms-1" style="font-size: 10px;">P' + escapeHtml(item.period_number) + '</span>' +
                '</td>' +
                '<td class="text-dark">' + escapeHtml(item.customer_name) + '</td>' +
                '<td><span class="badge text-bg-light border text-dark">' + escapeHtml(item.group_name || '-') + '</span></td>' +
                '<td>' + escapeHtml(item.ams_name || '-') + '</td>' +
                '<td class="text-center text-muted">' + escapeHtml(item.end_date || '-') + '</td>' +
                '</tr>';
        }).join('');
    }

    let activeProjectStatusList = [];
    document.querySelectorAll('.js-open-project-status-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const isActive = this.dataset.status === 'active';
            activeProjectStatusList = isActive ? activeProjectsData : inactiveProjectsData;

            if (projectStatusModalTitle) {
                projectStatusModalTitle.textContent = isActive
                    ? (@json(__('Project Status')) + ' — ' + @json(__('Active')))
                    : (@json(__('Project Status')) + ' — ' + @json(__('Inactive')));
            }
            if (projectStatusModalSubtitle) {
                projectStatusModalSubtitle.textContent = activeProjectStatusList.length + ' ' + @json(strtolower(__('Projects')));
            }
            if (projectStatusModalSearch) projectStatusModalSearch.value = '';
            renderProjectStatusRows(activeProjectStatusList, '');
        });
    });

    if (projectStatusModalSearch) {
        projectStatusModalSearch.addEventListener('input', function () {
            renderProjectStatusRows(activeProjectStatusList, this.value);
        });
    }
});
</script>
@endpush
