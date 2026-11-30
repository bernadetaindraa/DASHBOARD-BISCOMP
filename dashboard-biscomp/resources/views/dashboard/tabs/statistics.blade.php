@php
    /*
    |--------------------------------------------------------------------------
    | STATISTICS DATA & FALLBACKS
    |--------------------------------------------------------------------------
    */

    $documentStatistics = collect($documentChart ?? [])->map(function ($item) {
        $total = (int) data_get($item, 'total', 0);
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
    $verifiedDocsMap = collect($verifiedDocumentsByType ?? []);
    $pendingDocsMap = collect($pendingDocumentsByType ?? []);

    // Persentase GI, PI, PA, RR yang sudah kecentang (checked)
    // Prioritas dari $checkedPercentages jika dikirim controller, lalu fallback ke $documentStatistics
    $defaultCheckedPct = [
        'GI' => 0,
        'PI' => 0,
        'PA' => 0,
        'RR' => 0,
    ];

    foreach (['GI', 'PI', 'PA', 'RR'] as $docCode) {
        if (isset($checkedPercentages[$docCode])) {
            $defaultCheckedPct[$docCode] = (float) $checkedPercentages[$docCode];
        } else {
            $foundDoc = $documentStatistics->first(function ($row) use ($docCode) {
                return strtoupper($row['code']) === $docCode;
            });
            if ($foundDoc) {
                $defaultCheckedPct[$docCode] = $foundDoc['checked_percentage'];
            }
        }
    }

    // Data perbandingan mingguan (9-Nov-26 vs 16-Nov-26 + Kenaikan) & Total Kode Project (Line)
    // Tetap mempertahankan nilai ini selama data baru belum diinput
    $weeklyComparisonData = collect($weeklyComparison ?? [
        [
            'doc' => 'GI',
            'prev_label' => '9-Nov-26',
            'prev_val' => 88,
            'curr_label' => '16-Nov-26',
            'curr_val' => 92,
            'kenaikan' => 4,
            'project_codes_prev' => 40,
            'project_codes_curr' => 45,
        ],
        [
            'doc' => 'RR',
            'prev_label' => '9-Nov-26',
            'prev_val' => 80,
            'curr_label' => '16-Nov-26',
            'curr_val' => 82,
            'kenaikan' => 2,
            'project_codes_prev' => 40,
            'project_codes_curr' => 45,
        ],
        [
            'doc' => 'PI',
            'prev_label' => '9-Nov-26',
            'prev_val' => 85,
            'curr_label' => '16-Nov-26',
            'curr_val' => 85,
            'kenaikan' => 0,
            'project_codes_prev' => 40,
            'project_codes_curr' => 45,
        ],
        [
            'doc' => 'PA',
            'prev_label' => '9-Nov-26',
            'prev_val' => 77,
            'curr_label' => '16-Nov-26',
            'curr_val' => 83,
            'kenaikan' => 6,
            'project_codes_prev' => 40,
            'project_codes_curr' => 45,
        ],
    ])->map(function ($row) {
        $prevVal = (float) data_get($row, 'prev_val', 0);
        $currVal = (float) data_get($row, 'curr_val', 0);
        $kenaikan = data_get($row, 'kenaikan');

        return [
            'doc' => strtoupper((string) data_get($row, 'doc', '-')),
            'prev_label' => data_get($row, 'prev_label', '9-Nov-26'),
            'prev_val' => $prevVal,
            'curr_label' => data_get($row, 'curr_label', '16-Nov-26'),
            'curr_val' => $currVal,
            'kenaikan' => is_null($kenaikan) ? round($currVal - $prevVal, 2) : $kenaikan,
            'project_codes_prev' => (int) data_get($row, 'project_codes_prev', 0),
            'project_codes_curr' => (int) data_get($row, 'project_codes_curr', 0),
        ];
    });

    // Total kategori Group dan Non Group per NAMA CUSTOMER (bukan per project code)
    $groupCustomerCount = (int) ($customerCategoryCounts['Group'] ?? $groupCustomerCount ?? 0);
    $nonGroupCustomerCount = (int) ($customerCategoryCounts['Non Group'] ?? $nonGroupCustomerCount ?? 0);
    $totalUniqueCustomers = $groupCustomerCount + $nonGroupCustomerCount;

    // Rata-rata persentase dokumen GI, PI, PA, RR yang sudah tercentang (bukan keseluruhan 7 dokumen)
    $fourDocCodes = ['GI', 'PI', 'PA', 'RR'];
    $fourDocRows = $documentStatistics->filter(
        fn ($row) => in_array($row['code'], $fourDocCodes, true)
    );
    $fourDocTotal = (int) $fourDocRows->sum('total');
    $fourDocVerified = (int) $fourDocRows->sum('verified');
    $fourDocIncomplete = max(0, $fourDocTotal - $fourDocVerified);

    $overallPercentage = count($defaultCheckedPct) > 0
        ? round(array_sum($defaultCheckedPct) / count($defaultCheckedPct), 2)
        : 0;

    $incompletePercentage = round(max(0, 100 - $overallPercentage), 2);
@endphp

<style>
/* =========================================
   STATISTICS
========================================= */

.statistics-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    height: 100%;
}

.statistics-title {
    color: #1e293b;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 5px;
}

.statistics-subtitle {
    color: #64748b;
    font-size: 11px;
    margin-bottom: 0;
}

/* FILTER */

.statistics-filter {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px 20px;
}

.statistics-filter label {
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
}

/* KPI */

.statistics-kpi {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 17px;
    height: 100%;
}

.kpi-label {
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 8px;
}

.kpi-value {
    color: #1e293b;
    font-size: 24px;
    font-weight: 700;
    line-height: 1.2;
}

.kpi-description {
    color: #94a3b8;
    font-size: 10px;
    margin-top: 7px;
}

.kpi-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    font-size: 17px;
}

.kpi-blue {
    background: #eff6ff;
    color: #2563eb;
}

.kpi-green {
    background: #dcfce7;
    color: #16a34a;
}

.kpi-orange {
    background: #fff7ed;
    color: #ea580c;
}

.kpi-purple {
    background: #f5f3ff;
    color: #7c3aed;
}

/* CHART */

.statistics-chart-wrapper {
    position: relative;
    width: 100%;
    height: 290px;
}

.statistics-chart-wrapper.doughnut-wrapper {
    height: 210px;
}

/* DOCUMENT TABLE */

.document-statistics-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}

.document-statistics-table th {
    background: #f1f5f9;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    padding: 10px;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}

.document-statistics-table td {
    padding: 10px;
    color: #475569;
    border-bottom: 1px solid #edf0f4;
    font-size: 12px;
}

.document-statistics-table tr:hover td {
    background: #f8fafc;
}

.statistics-progress {
    width: 100%;
    height: 7px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.statistics-progress-bar {
    height: 100%;
    background: #2563eb;
    border-radius: 10px;
}

.statistics-percentage {
    font-weight: 700;
    color: #1e293b;
    white-space: nowrap;
}

.stat-clickable-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border: 1px solid transparent;
    background: transparent;
    padding: 3px 9px;
    border-radius: 6px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
    text-decoration: none;
}

.stat-clickable-pill:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
    transform: translateY(-1px);
}

.stat-clickable-pill.pill-success:hover {
    background: #dcfce7;
    border-color: #bbf7d0;
}

.stat-clickable-pill.pill-warning:hover {
    background: #fef3c7;
    border-color: #fde68a;
}

.stat-customer-trigger {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    cursor: pointer;
    transition: all 0.15s ease;
    text-align: left;
    flex: 1;
}

.stat-customer-trigger:hover {
    background: #eff6ff;
    border-color: #93c5fd;
}

@media (max-width: 768px) {
    .statistics-card,
    .statistics-filter {
        padding: 14px;
    }

    .kpi-value {
        font-size: 21px;
    }
}
</style>

<div class="row g-3">

    <div class="col-12">
        <div class="statistics-filter">
            <form method="GET" action="{{ route('dashboard') }}">
                <input type="hidden" name="tab" value="statistics">

                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('YEAR FILTER') }}</label>
                        <select name="year" class="form-select form-select-sm">
                            <option value="">{{ __('All Years') }}</option>
                            @foreach($years ?? [] as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-funnel"></i> {{ __('Apply') }}
                        </button>

                        <a href="{{ route('dashboard', ['tab' => 'statistics']) }}" class="btn btn-secondary btn-sm">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-12">
        <div class="row g-3">
            <div class="col-xl-3 col-md-6">
                <div class="statistics-kpi">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="kpi-label">GI CHECKED</div>
                            <div class="kpi-value">{{ number_format($defaultCheckedPct['GI'], 2) }}%</div>
                        </div>
                        <div class="kpi-icon kpi-blue">
                            <i class="bi bi-check2-square"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="statistics-kpi">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="kpi-label">PI CHECKED</div>
                            <div class="kpi-value">{{ number_format($defaultCheckedPct['PI'], 2) }}%</div>
                        </div>
                        <div class="kpi-icon kpi-purple">
                            <i class="bi bi-check2-square"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="statistics-kpi">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="kpi-label">PA CHECKED</div>
                            <div class="kpi-value">{{ number_format($defaultCheckedPct['PA'], 2) }}%</div>
                        </div>
                        <div class="kpi-icon kpi-green">
                            <i class="bi bi-check2-square"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="statistics-kpi">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="kpi-label">RR CHECKED</div>
                            <div class="kpi-value">{{ number_format($defaultCheckedPct['RR'], 2) }}%</div>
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
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="statistics-title mb-0">{{ __('Document Compliance') }}</h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-muted border">2026 • Bar vs Line</span>
                    <button type="button"
                            id="downloadChartImageBtn"
                            class="btn btn-sm btn-primary">
                        <i class="bi bi-image"></i>
                        <span>{{ __('Download Chart') }}</span>
                    </button>
                </div>
            </div>

            <div class="statistics-chart-wrapper">
                <canvas id="documentChart"></canvas>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-2 pt-2 border-top">
                <span class="fw-bold text-secondary" style="font-size: 12px;">
                    <i class="bi bi-table me-1"></i>{{ __('Weekly Comparison') }}
                </span>
                <button type="button"
                        id="downloadTableImageBtn"
                        class="btn btn-sm btn-secondary">
                    <i class="bi bi-download"></i>
                    <span>{{ __('Download Table') }}</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="document-statistics-table text-center">
                    <thead>
                        <tr>
                            <th class="text-start">2026</th>
                            <th>9-Nov-26</th>
                            <th>16-Nov-26</th>
                            <th>{{ __('Increase') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($weeklyComparisonData as $w)
                            <tr>
                                <td class="text-start fw-bold">{{ $w['doc'] }}</td>
                                <td>{{ $w['prev_val'] }}</td>
                                <td>{{ $w['curr_val'] }}</td>
                                <td class="fw-bold {{ $w['kenaikan'] > 0 ? 'text-success' : 'text-muted' }}">
                                    {{ $w['kenaikan'] > 0 ? '+' . $w['kenaikan'] : $w['kenaikan'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="statistics-card">
            <div class="mb-3">
                <h5 class="statistics-title mb-0">{{ __('Customer Category') }}</h5>
            </div>

            <div class="statistics-chart-wrapper doughnut-wrapper">
                <canvas id="statusChart"></canvas>
            </div>

            <div class="d-flex justify-content-between gap-2 mt-3">
                <button type="button"
                        class="stat-customer-trigger js-open-customer-modal"
                        data-bs-toggle="modal"
                        data-bs-target="#customerListModal"
                        data-category="group"
                        style="font-size: 11px;">
                    <div class="d-flex align-items-center justify-content-between">
                        <span>
                            <span style="color: #2563eb;"><i class="bi bi-circle-fill me-1"></i></span>
                            <span class="text-muted">{{ __('Group (GA)') }}</span>
                        </span>
                        <i class="bi bi-box-arrow-up-right text-primary" style="font-size: 10px;"></i>
                    </div>
                    <div class="fw-bold mt-1 fs-6 text-dark">{{ number_format($groupCustomerCount) }}</div>
                </button>

                <button type="button"
                        class="stat-customer-trigger js-open-customer-modal"
                        data-bs-toggle="modal"
                        data-bs-target="#customerListModal"
                        data-category="non_group"
                        style="font-size: 11px;">
                    <div class="d-flex align-items-center justify-content-between">
                        <span>
                            <span style="color: #f59e0b;"><i class="bi bi-circle-fill me-1"></i></span>
                            <span class="text-muted">{{ __('Non Group (Non GA)') }}</span>
                        </span>
                        <i class="bi bi-box-arrow-up-right text-warning" style="font-size: 10px;"></i>
                    </div>
                    <div class="fw-bold mt-1 fs-6 text-dark">{{ number_format($nonGroupCustomerCount) }}</div>
                </button>
            </div>

            <hr class="my-3">

            <div class="d-flex justify-content-between align-items-center" style="font-size: 11.5px;">
                <span class="text-muted">{{ __('Total Unique Customers') }}</span>
                <span class="fw-bold text-dark">{{ number_format($totalUniqueCustomers) }} {{ __('Customers') }}</span>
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
                                        <i class="bi bi-box-arrow-up-right" style="font-size: 10px;"></i>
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
                                        <i class="bi bi-box-arrow-up-right" style="font-size: 10px;"></i>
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
    const verifiedDocsMap = @json($verifiedDocsMap);
    const pendingDocsMap = @json($pendingDocsMap);

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    // ======================================
    // 1. DOCUMENT COMPLIANCE (BAR MINGGUAN + LINE TOTAL KODE PROJECT + ANGKA)
    // ======================================
    const documentCanvas = document.getElementById('documentChart');
    let documentChartInstance = null;

    const barLineDataLabelsPlugin = {
        id: 'barLineDataLabels',
        afterDatasetsDraw(chart) {
            const { ctx } = chart;
            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';

            chart.data.datasets.forEach(function (dataset, datasetIndex) {
                const meta = chart.getDatasetMeta(datasetIndex);
                if (!meta || meta.hidden) return;

                meta.data.forEach(function (element, index) {
                    const rawVal = dataset.data[index];
                    if (rawVal === null || rawVal === undefined) return;

                    const pos = element.tooltipPosition();
                    const text = String(rawVal);

                    if (dataset.type === 'line') {
                        ctx.font = '700 11px "Plus Jakarta Sans", Arial, sans-serif';
                        ctx.lineWidth = 3;
                        ctx.strokeStyle = '#ffffff';
                        ctx.strokeText(text, pos.x, pos.y - 8);
                        ctx.fillStyle = '#dc2626';
                        ctx.fillText(text, pos.x, pos.y - 8);
                    } else {
                        ctx.font = '700 10.5px "Plus Jakarta Sans", Arial, sans-serif';
                        ctx.fillStyle = datasetIndex === 1 ? '#1e3a8a' : '#334155';
                        ctx.fillText(text, pos.x, pos.y - 4);
                    }
                });
            });

            ctx.restore();
        }
    };

    if (documentCanvas && weeklyData.length > 0) {
        const labels = weeklyData.map(item => item.doc);
        const prevValues = weeklyData.map(item => Number(item.prev_val));
        const currValues = weeklyData.map(item => Number(item.curr_val));
        const projectCodeTotals = weeklyData.map(item => Number(item.project_codes_curr || item.project_codes_prev || 0));

        const prevLabel = weeklyData[0].prev_label || '9-Nov-26';
        const currLabel = weeklyData[0].curr_label || '16-Nov-26';

        documentChartInstance = new Chart(documentCanvas, {
            plugins: [barLineDataLabelsPlugin],
            data: {
                labels: labels,
                datasets: [
                    {
                        type: 'bar',
                        label: prevLabel,
                        data: prevValues,
                        backgroundColor: '#93c5fd',
                        borderRadius: 4,
                        yAxisID: 'y',
                        order: 2
                    },
                    {
                        type: 'bar',
                        label: currLabel,
                        data: currValues,
                        backgroundColor: '#2563eb',
                        borderRadius: 4,
                        yAxisID: 'y',
                        order: 2
                    },
                    {
                        type: 'line',
                        label: 'Total Project Codes',
                        data: projectCodeTotals,
                        borderColor: '#ef4444',
                        backgroundColor: '#ef4444',
                        borderWidth: 2.5,
                        tension: 0.25,
                        pointRadius: 4,
                        yAxisID: 'y1',
                        order: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            afterBody: function(items) {
                                if (!items.length) return '';
                                const idx = items[0].dataIndex;
                                const row = weeklyData[idx];
                                const diff = Number(row.kenaikan);
                                const sign = diff > 0 ? '+' : '';
                                return [
                                    'Increase: ' + sign + diff,
                                    'Total Project Codes: ' + row.project_codes_curr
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
                        suggestedMax: 110,
                        grace: '12%',
                        title: {
                            display: true,
                            text: 'Achievement / Percentage',
                            font: { size: 11 }
                        },
                        grid: { color: '#edf0f4' }
                    },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        grace: '15%',
                        ticks: { precision: 0 },
                        title: {
                            display: true,
                            text: 'Total Project Codes',
                            font: { size: 11 }
                        },
                        grid: { drawOnChartArea: false }
                    },
                    x: {
                        grid: { display: false }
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
            ctx.fillText('Document Compliance', padding, padding + 20);

            ctx.fillStyle = '#64748b';
            ctx.font = '400 12px "Plus Jakarta Sans", Arial, sans-serif';
            ctx.fillText(
                'Weekly comparison & total project codes trend',
                padding,
                padding + 40
            );

            drawRoundedBadge(ctx, '2026 • Bar vs Line', width - padding, padding + 4);

            ctx.drawImage(documentCanvas, padding, padding + headerHeight, contentWidth, chartHeight);

            const link = document.createElement('a');
            link.download = 'document-compliance-chart-' + new Date().toISOString().slice(0, 10) + '.png';
            link.href = exportCanvas.toDataURL('image/png', 1.0);
            link.click();
        });
    }

    const downloadTableBtn = document.getElementById('downloadTableImageBtn');
    if (downloadTableBtn && weeklyData.length > 0) {
        downloadTableBtn.addEventListener('click', function () {
            const prevLabel = weeklyData[0].prev_label || '9-Nov-26';
            const currLabel = weeklyData[0].curr_label || '16-Nov-26';

            const width = 760;
            const padding = 28;
            const contentWidth = width - padding * 2;
            const headerHeight = 52;
            const tableHeaderHeight = 38;
            const rowHeight = 36;
            const tableHeight = tableHeaderHeight + weeklyData.length * rowHeight;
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
            ctx.fillText('Document Compliance Table', padding, padding + 18);

            ctx.fillStyle = '#64748b';
            ctx.font = '400 12px "Plus Jakarta Sans", Arial, sans-serif';
            ctx.fillText('Weekly comparison summary', padding, padding + 36);

            drawRoundedBadge(ctx, '2026 • Weekly Summary', width - padding, padding + 2);

            const tableY = padding + headerHeight;
            const colWidths = [
                contentWidth * 0.25,
                contentWidth * 0.25,
                contentWidth * 0.25,
                contentWidth * 0.25
            ];

            ctx.fillStyle = '#f1f5f9';
            ctx.fillRect(padding, tableY, contentWidth, tableHeaderHeight);
            ctx.strokeStyle = '#e2e8f0';
            ctx.strokeRect(padding, tableY, contentWidth, tableHeight);
            ctx.beginPath();
            ctx.moveTo(padding, tableY + tableHeaderHeight);
            ctx.lineTo(padding + contentWidth, tableY + tableHeaderHeight);
            ctx.stroke();

            const headers = ['2026', prevLabel, currLabel, 'Increase'];
            ctx.fillStyle = '#475569';
            ctx.font = '700 12px "Plus Jakarta Sans", Arial, sans-serif';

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
                const cells = [String(row.doc), String(row.prev_val), String(row.curr_val), diffText];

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
                    } else {
                        ctx.fillStyle = '#475569';
                        ctx.font = '500 12px "Plus Jakarta Sans", Arial, sans-serif';
                        ctx.textAlign = 'center';
                        ctx.fillText(val, cx + colWidths[cIdx] / 2, ry + 22);
                    }
                    cx += colWidths[cIdx];
                });
            });

            const link = document.createElement('a');
            link.download = 'document-compliance-table-' + new Date().toISOString().slice(0, 10) + '.png';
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
});
</script>
@endpush