@extends('layouts.app')

@php
    $requestedTab = request('tab');
    if (!in_array($requestedTab, ['incomplete', 'statistics', 'monitoring'], true)) {
        if (request()->filled('monitoring_page') || request()->filled('per_page') || request()->filled('search')) {
            $requestedTab = 'monitoring';
        } elseif (request()->filled('year')) {
            $requestedTab = 'statistics';
        } else {
            $requestedTab = 'incomplete';
        }
    }
    $activeTab = $requestedTab;

    $activeTabLabel = match ($activeTab) {
        'statistics' => __('Statistics & Charts'),
        'monitoring' => __('Monitoring Checklist'),
        default => __('Incomplete Data'),
    };
@endphp

@section('title', __('Dashboard') . ' BComp - Garuda Daya Pratama Sejahtera')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    <i class="bi bi-chevron-right crumb-sep"></i>
    <span class="crumb-current" id="dashboardBreadcrumbCurrent">{{ $activeTabLabel }}</span>
@endsection

@section('heading', __('Business Compliance Dashboard'))

@section('header-actions')
    @if(in_array(auth()->user()?->role?->code, ['ADMIN', 'UI'], true))
        <button type="button"
                class="btn btn-success btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#annualReportExportModal">
            <i class="bi bi-file-earmark-spreadsheet"></i>
            <span>{{ __('Annual Report') }}</span>
        </button>
    @endif
@endsection

@section('content')

    {{-- Custom Styling for Centered Tabs & Hover Effects --}}
    <div class="container-fluid px-0 dashboard-wrapper">

        {{-- CENTERED NAV TABS --}}
        <div class="dashboard-tabs-wrapper">
            <ul class="nav nav-pills dashboard-tabs" id="dashboardTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'incomplete' ? 'active' : '' }}" id="incomplete-tab" data-bs-toggle="tab" data-bs-target="#incomplete" data-tab-key="incomplete" type="button" role="tab" aria-controls="incomplete" aria-selected="{{ $activeTab === 'incomplete' ? 'true' : 'false' }}">
                        <i class="bi bi-exclamation-circle fs-6"></i> {{ __('Incomplete Data') }}
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'statistics' ? 'active' : '' }}" id="statistics-tab" data-bs-toggle="tab" data-bs-target="#statistics" data-tab-key="statistics" type="button" role="tab" aria-controls="statistics" aria-selected="{{ $activeTab === 'statistics' ? 'true' : 'false' }}">
                        <i class="bi bi-bar-chart-fill fs-6"></i> {{ __('Statistics & Charts') }}
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'monitoring' ? 'active' : '' }}" id="monitoring-tab" data-bs-toggle="tab" data-bs-target="#monitoring" data-tab-key="monitoring" type="button" role="tab" aria-controls="monitoring" aria-selected="{{ $activeTab === 'monitoring' ? 'true' : 'false' }}">
                        <i class="bi bi-check2-square fs-6"></i> {{ __('Monitoring Checklist') }}
                    </button>
                </li>
            </ul>
        </div>

        {{-- TAB CONTENT CONTAINER --}}
        <div class="tab-content" id="dashboardTabContent">

            {{-- TAB 1: INCOMPLETE DATA --}}
            <div class="tab-pane fade {{ $activeTab === 'incomplete' ? 'show active' : '' }}" id="incomplete" role="tabpanel" aria-labelledby="incomplete-tab" tabindex="0">
                <div class="dashboard-card-container">
                    @include('dashboard.tabs.incomplete')
                </div>
            </div>

            {{-- TAB 2: STATISTICS & CHARTS --}}
            <div class="tab-pane fade {{ $activeTab === 'statistics' ? 'show active' : '' }}" id="statistics" role="tabpanel" aria-labelledby="statistics-tab" tabindex="0">
                <div class="dashboard-card-container">
                    @include('dashboard.tabs.statistics')
                </div>
            </div>

            {{-- TAB 3: MONITORING CHECKLIST --}}
            <div class="tab-pane fade {{ $activeTab === 'monitoring' ? 'show active' : '' }}" id="monitoring" role="tabpanel" aria-labelledby="monitoring-tab" tabindex="0">
                <div class="dashboard-card-container">
                    @include('dashboard.tabs.monitoring')
                </div>
            </div>

        </div>

    </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Update breadcrumb & sinkronkan query ?tab=... saat berpindah tab dashboard
    const crumbCurrent = document.getElementById('dashboardBreadcrumbCurrent');
    const tabLabels = {
        'incomplete-tab': @json(__('Incomplete Data')),
        'statistics-tab': @json(__('Statistics & Charts')),
        'monitoring-tab': @json(__('Monitoring Checklist')),
    };
    document.querySelectorAll('#dashboardTab button[data-bs-toggle="tab"]').forEach(function (tabBtn) {
        tabBtn.addEventListener('shown.bs.tab', function (e) {
            if (crumbCurrent && tabLabels[e.target.id]) {
                crumbCurrent.textContent = tabLabels[e.target.id];
            }

            const tabKey = e.target.dataset.tabKey;
            if (tabKey && window.history && window.history.replaceState) {
                const url = new URL(window.location.href);
                const hasOtherParams = ['monitoring_page', 'per_page', 'search', 'year'].some(function (key) {
                    return url.searchParams.has(key);
                });
                if (tabKey === 'incomplete' && !hasOtherParams) {
                    url.searchParams.delete('tab');
                } else {
                    url.searchParams.set('tab', tabKey);
                }
                window.history.replaceState({}, '', url.toString());
            }

            window.dispatchEvent(new Event('resize'));
        });
    });

    const documentData = @json($documentChart);

    // Singkatan nama dokumen pada sumbu X
    const labels = documentData.map(item => {
        const abbreviations = {
            'PROPOSAL': 'PROP',
            'KONTRAK': 'KON'
        };

        return abbreviations[item.code] || item.code;
    });

    const totalData = documentData.map(item => Number(item.total));
    const verifiedData = documentData.map(item => Number(item.verified));

    const canvas = document.getElementById('documentComparisonChart');

    if (!canvas) return;

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: labels,

            datasets: [
                {
                    label: @json(__('Total Data')),
                    data: totalData,
                    borderColor: '#1e3a8a',
                    backgroundColor: 'rgba(30, 58, 138, 0.08)',
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#1e3a8a',
                    tension: 0.35,
                    fill: false
                },
                {
                    label: @json(__('Fulfilled')),
                    data: verifiedData,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.08)',
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#10b981',
                    tension: 0.35,
                    fill: false
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 11
                        }
                    }
                },

                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    displayColors: true
                }
            },

            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: @json(__('Document Type'))
                    }
                },

                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: @json(__('Number of Documents'))
                    }
                }
            }
        }
    });

});
</script>

@endsection