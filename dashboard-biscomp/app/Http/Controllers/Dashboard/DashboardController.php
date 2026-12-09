<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProjectPeriod;
use App\Models\ProjectPeriodDocument;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // ==================================================
    // 1. ROLE PERMISSIONS
    // ==================================================

    private function getPermissions()
    {
        $role = auth()->user()->role->code ?? null;

        return [
            'view_dashboard' => in_array($role, [
                'ADMIN', 'Auditor', 'Risk', 'AMS', 'UB', 'US', 'UO', 'UI'
            ]),

            'view_all_projects' => in_array($role, [
                'ADMIN', 'UI'
            ]),

            'view_activity_log' => in_array($role, [
                'ADMIN', 'UI'
            ]),

            'edit_project' => in_array($role, [
                'ADMIN', 'UI'
            ]),

            'create_project' => in_array($role, [
                'ADMIN', 'UI'
            ]),

            'delete_project' => false,
        ];
    }


    // ==================================================
    // 2. MAIN DASHBOARD
    // ==================================================

    public function dashboard(Request $request)
    {
        // Permissions
        $permissions = $this->getPermissions();


        // ==================================================
        // 3. KONFIGURASI DOKUMEN WAJIB
        // ==================================================

        $documentCodes = [
            'PROPOSAL',
            'GI',
            'RR',
            'PA',
            'PI',
            'KONTRAK',
            'BOQ',
        ];


        // ==================================================
        // 4. QUERY DASAR PROJECT PERIOD & FILTER
        // ==================================================

        $periodQuery = $this->buildFilteredPeriodQuery($request);


        // ==================================================
        // 6. ID PERIODE BERDASARKAN FILTER
        // ==================================================

        $periodIds = (clone $periodQuery)
            ->select('project_periods.id');


        // ==================================================
        // 7. KPI STATISTICS
        // ==================================================

        // Total project unik
        $totalProjects = (clone $periodQuery)
            ->distinct()
            ->count('project_id');


        // Total project periods
        $totalPeriods = (clone $periodQuery)->count();


        // Total kategori Group dan Non Group per nama customer unik (bukan per kode project)
        $customerProjects = DB::table('projects as p')
            ->join('project_periods as pp', 'pp.project_id', '=', 'p.id')
            ->whereIn('pp.id', $periodIds)
            ->select('p.id as project_id', 'p.project_code', 'p.customer_name', 'p.group_name')
            ->get();

        $customerCategoryMap = [];
        $customerDetailsMap = [];
        foreach ($customerProjects as $row) {
            $displayName = trim((string) ($row->customer_name ?? ''));
            $customerKey = mb_strtolower($displayName);
            if ($customerKey === '') {
                continue;
            }

            $rawGroup = mb_strtolower(trim((string) ($row->group_name ?? '')));
            $isNonGroup = $rawGroup === ''
                || in_array($rawGroup, ['nga', 'non group', 'non-group', 'nongroup', 'non ga', 'non-ga', '-'], true)
                || str_contains($rawGroup, 'non');

            $category = $isNonGroup ? 'Non Group' : 'Group';

            if (!isset($customerCategoryMap[$customerKey]) || $category === 'Group') {
                $customerCategoryMap[$customerKey] = $category;
            }

            if (!isset($customerDetailsMap[$customerKey])) {
                $customerDetailsMap[$customerKey] = [
                    'name' => $displayName,
                    'category' => $category,
                    'group_label' => trim((string) ($row->group_name ?? '')) ?: '-',
                    'projects' => [],
                ];
            } elseif ($category === 'Group') {
                $customerDetailsMap[$customerKey]['category'] = 'Group';
                if (trim((string) ($row->group_name ?? '')) !== '') {
                    $customerDetailsMap[$customerKey]['group_label'] = trim((string) $row->group_name);
                }
            }

            if (!empty($row->project_code) && !isset($customerDetailsMap[$customerKey]['projects'][$row->project_id])) {
                $customerDetailsMap[$customerKey]['projects'][$row->project_id] = [
                    'id' => $row->project_id,
                    'code' => $row->project_code,
                    'url' => route('projects.show', $row->project_id),
                ];
            }
        }

        $groupCustomers = collect($customerDetailsMap)
            ->filter(fn ($item) => $item['category'] === 'Group')
            ->map(fn ($item) => [
                'name' => $item['name'],
                'group_label' => $item['group_label'],
                'projects' => array_values($item['projects']),
            ])
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $nonGroupCustomers = collect($customerDetailsMap)
            ->filter(fn ($item) => $item['category'] === 'Non Group')
            ->map(fn ($item) => [
                'name' => $item['name'],
                'group_label' => $item['group_label'],
                'projects' => array_values($item['projects']),
            ])
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $groupCustomerCount = $groupCustomers->count();
        $nonGroupCustomerCount = $nonGroupCustomers->count();
        $customerCategoryCounts = [
            'Group' => $groupCustomerCount,
            'Non Group' => $nonGroupCustomerCount,
        ];

        // Status Project Aktif vs Tidak Aktif sesuai seluruh data project di Project List (per kode project / periode)
        $projectStatusRows = DB::table('projects as p')
            ->join('project_periods as pp', 'pp.project_id', '=', 'p.id')
            ->leftJoin('users as u', 'u.id', '=', 'pp.ams_user_id')
            ->whereIn('pp.id', $periodIds)
            ->select(
                'p.id as project_id',
                'p.project_code',
                'p.customer_name',
                'p.group_name',
                'pp.id as period_id',
                'pp.period_number',
                'pp.year_entered',
                'pp.status',
                'pp.end_date',
                'u.name as ams_name'
            )
            ->orderBy('p.project_code')
            ->orderBy('pp.period_number')
            ->get();

        $activeProjects = collect();
        $inactiveProjects = collect();

        foreach ($projectStatusRows as $row) {
            $statusNorm = strtolower(trim((string) ($row->status ?? 'active')));
            $isActive = $statusNorm === 'active';

            $item = [
                'project_id' => $row->project_id,
                'period_id' => $row->period_id,
                'project_code' => $row->project_code ?? '-',
                'customer_name' => $row->customer_name ?? '-',
                'group_name' => trim((string) ($row->group_name ?? '')) ?: '-',
                'period_number' => $row->period_number,
                'year_entered' => $row->year_entered ?? '-',
                'ams_name' => $row->ams_name ?? '-',
                'end_date' => $row->end_date ? Carbon::parse($row->end_date)->format('d M Y') : '-',
                'status' => $isActive ? 'active' : 'inactive',
                'url' => route('projects.show', ['project' => $row->project_id, 'period' => $row->period_id]),
            ];

            if ($isActive) {
                $activeProjects->push($item);
            } else {
                $inactiveProjects->push($item);
            }
        }

        $activeProjects = $activeProjects->values();
        $inactiveProjects = $inactiveProjects->values();

        $activeProjectCount = $activeProjects->count();
        $inactiveProjectCount = $inactiveProjects->count();
        $projectStatusCounts = [
            'Active' => $activeProjectCount,
            'Inactive' => $inactiveProjectCount,
        ];


        // Query dokumen hanya untuk 7 dokumen wajib
        $documentQuery = ProjectPeriodDocument::whereIn(
            'project_period_id',
            $periodIds
        )->whereHas('documentType', function ($query) use ($documentCodes) {

            $query->whereIn('code', $documentCodes);

        });


        // Total dokumen wajib
        $totalDocuments = (clone $documentQuery)->count();


        // Total dokumen verified
        $verifiedDocuments = (clone $documentQuery)
            ->where('status', 'verified')
            ->count();


        // Total dokumen belum verified
        $incompleteDocuments = $totalDocuments - $verifiedDocuments;


        // Overall compliance
        $compliancePercentage = $totalDocuments > 0
            ? round(
                ($verifiedDocuments / $totalDocuments) * 100,
                2
            )
            : 0;


        // ==================================================
        // 8. DOCUMENT COMPLIANCE CHART
        // ==================================================

        $documentChart = DB::table('project_period_documents as ppd')

            ->join(
                'document_types as dt',
                'dt.id',
                '=',
                'ppd.document_type_id'
            )

            ->whereIn('ppd.project_period_id', $periodIds)

            ->whereIn('dt.code', $documentCodes)

            ->select(
                'dt.code',
                'dt.name',

                DB::raw('COUNT(ppd.id) as total'),

                DB::raw("
                    SUM(
                        CASE
                            WHEN ppd.status = 'verified'
                            THEN 1
                            ELSE 0
                        END
                    ) as verified
                "),

                DB::raw("
                    SUM(
                        CASE
                            WHEN ppd.status = 'pending'
                            THEN 1
                            ELSE 0
                        END
                    ) as pending
                ")
            )

            ->groupBy(
                'dt.id',
                'dt.code',
                'dt.name',
                'dt.sort_order'
            )

            ->orderBy('dt.sort_order')

            ->get();


        // Daftar dokumen verified & pending per jenis dokumen (untuk modal drill-down)
        $statusDocRows = DB::table('project_period_documents as ppd')
            ->join('document_types as dt', 'dt.id', '=', 'ppd.document_type_id')
            ->join('project_periods as pp', 'pp.id', '=', 'ppd.project_period_id')
            ->join('projects as p', 'p.id', '=', 'pp.project_id')
            ->leftJoin('users as u', 'u.id', '=', 'pp.ams_user_id')
            ->whereIn('ppd.project_period_id', $periodIds)
            ->whereIn('dt.code', $documentCodes)
            ->whereIn('ppd.status', ['verified', 'pending'])
            ->select(
                DB::raw('UPPER(dt.code) as doc_code'),
                'ppd.status',
                'p.id as project_id',
                'p.project_code',
                'p.customer_name',
                'pp.period_number',
                'pp.year_entered',
                'u.name as ams_name'
            )
            ->orderBy('p.project_code')
            ->orderBy('pp.period_number')
            ->get();

        $verifiedDocumentsByType = $statusDocRows
            ->where('status', 'verified')
            ->groupBy('doc_code')
            ->map(fn ($items) => $items->map(fn ($item) => [
                'project_id' => $item->project_id,
                'project_code' => $item->project_code,
                'customer_name' => $item->customer_name,
                'period_number' => $item->period_number,
                'year_entered' => $item->year_entered,
                'ams_name' => $item->ams_name ?? '-',
                'url' => route('projects.show', $item->project_id),
            ])->values());

        $pendingDocumentsByType = $statusDocRows
            ->where('status', 'pending')
            ->groupBy('doc_code')
            ->map(fn ($items) => $items->map(fn ($item) => [
                'project_id' => $item->project_id,
                'project_code' => $item->project_code,
                'customer_name' => $item->customer_name,
                'period_number' => $item->period_number,
                'year_entered' => $item->year_entered,
                'ams_name' => $item->ams_name ?? '-',
                'url' => route('projects.show', $item->project_id),
            ])->values());

        // Perbandingan mingguan REAL dari database: dokumen terupload minggu sebelumnya vs minggu ini
        // serta persentase GI, PI, PA, RR yang sudah checked (verified).
        $weeklyComparison = $this->buildWeeklyComparison($periodIds, $totalProjects);


        // ==================================================
        // 9. TAB INCOMPLETE DATA
        // ==================================================

        $incompleteQuery = clone $periodQuery;

        $incompleteQuery->where(function ($query) use ($documentCodes) {

            // Ada dokumen wajib yang belum verified
            $query->whereHas('documents', function ($document) use ($documentCodes) {

                $document->whereIn('status', [
                    'not_uploaded',
                    'pending',
                    'rejected',
                ]);

                $document->whereHas('documentType', function ($type) use ($documentCodes) {

                    $type->whereIn('code', $documentCodes);

                });

            })

            // Jumlah dokumen wajib kurang dari 7
            ->orWhereRaw(
                "(
                    SELECT COUNT(*)
                    FROM project_period_documents ppd
                    INNER JOIN document_types dt
                        ON dt.id = ppd.document_type_id
                    WHERE ppd.project_period_id = project_periods.id
                    AND dt.code IN (
                        'PROPOSAL',
                        'GI',
                        'RR',
                        'PA',
                        'PI',
                        'KONTRAK',
                        'BOQ'
                    )
                ) < 7"
            );

        });


        // Rekap incomplete berdasarkan AMS
        $amsIncompleteSummary = (clone $incompleteQuery)

            ->select('ams_user_id')

            ->selectRaw('COUNT(*) as total')

            ->groupBy('ams_user_id')

            ->with('amsUser')

            ->get();


        // Daftar periode incomplete
        $incompletePeriods = (clone $incompleteQuery)

            ->latest()

            ->paginate(
                15,
                ['*'],
                'incomplete_page'
            )

            ->withQueryString();


        // Top 10 periode dengan persentase kepatuhan terendah dari SELURUH data (bukan hanya halaman aktif pagination)
        $mandatoryDocCount = count($documentCodes);

        $allPeriodsWithCompliance = (clone $periodQuery)
            ->get()
            ->map(function ($period) use ($documentCodes, $mandatoryDocCount) {
                $verified = $period->documents
                    ->filter(function ($doc) use ($documentCodes) {
                        return $doc->status === 'verified'
                            && in_array(strtoupper((string) ($doc->documentType?->code ?? '')), $documentCodes, true);
                    })
                    ->count();

                $period->compliance_verified_count = $verified;
                $period->compliance_total_count = $mandatoryDocCount;
                $period->compliance_ratio = $mandatoryDocCount > 0 ? ($verified / $mandatoryDocCount) * 100 : 0;
                $period->compliance_percentage = $mandatoryDocCount > 0 ? (int) round(($verified / $mandatoryDocCount) * 100) : 0;

                return $period;
            })
            ->sort(function ($a, $b) {
                $cmp = $a->compliance_ratio <=> $b->compliance_ratio;
                if ($cmp !== 0) {
                    return $cmp;
                }

                $codeCmp = strcmp((string) ($a->project?->project_code ?? ''), (string) ($b->project?->project_code ?? ''));
                if ($codeCmp !== 0) {
                    return $codeCmp;
                }

                return ($a->period_number ?? 0) <=> ($b->period_number ?? 0);
            })
            ->values();

        $lowestCompliancePeriods = $allPeriodsWithCompliance
            ->take(10)
            ->values();

        // Daftar seluruh proyek/periode dikelompokkan per AMS (untuk modal klik nama AMS)
        $projectsByAms = $allPeriodsWithCompliance
            ->groupBy(function ($period) {
                return $period->ams_user_id ? (string) $period->ams_user_id : 'unassigned';
            })
            ->map(function ($items) {
                return $items->map(function ($period) {
                    return [
                        'project_id' => $period->project_id,
                        'project_code' => $period->project?->project_code ?? '-',
                        'customer_name' => $period->project?->customer_name ?? '-',
                        'group_name' => $period->project?->group_name ?? '-',
                        'period_number' => $period->period_number,
                        'year_entered' => $period->year_entered ?? '-',
                        'verified' => (int) ($period->compliance_verified_count ?? 0),
                        'total' => (int) ($period->compliance_total_count ?? 7),
                        'percentage' => (int) ($period->compliance_percentage ?? 0),
                        'detail_url' => route('projects.show', $period->project_id),
                    ];
                })->values();
            });


        // ==================================================
        // 10. TAB MONITORING
        // ==================================================

        $allowedPerPage = [10, 15, 25, 50, 100];

        $perPage = (int) $request->input('per_page', 15);

        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 15;
        }


        $periods = (clone $periodQuery)

            ->latest()

            ->paginate(
                $perPage,
                ['*'],
                'monitoring_page'
            )

            ->withQueryString();


        // ==================================================
        // 11. PILIHAN TAHUN
        // ==================================================

        $years = ProjectPeriod::query()

            ->whereNotNull('year_entered')

            ->distinct()

            ->orderByDesc('year_entered')

            ->pluck('year_entered');


        // ==================================================
        // 12. RETURN VIEW
        // ==================================================

        return view('dashboard.index', compact(

            // Permissions
            'permissions',

            // KPI
            'totalProjects',
            'totalPeriods',
            'totalDocuments',
            'verifiedDocuments',
            'incompleteDocuments',
            'compliancePercentage',
            'customerCategoryCounts',
            'groupCustomerCount',
            'nonGroupCustomerCount',
            'groupCustomers',
            'nonGroupCustomers',
            'projectStatusCounts',
            'activeProjectCount',
            'inactiveProjectCount',
            'activeProjects',
            'inactiveProjects',

            // Grafik
            'documentChart',
            'verifiedDocumentsByType',
            'pendingDocumentsByType',
            'weeklyComparison',

            // Tab Incomplete
            'amsIncompleteSummary',
            'incompletePeriods',
            'lowestCompliancePeriods',
            'projectsByAms',

            // Tab Monitoring
            'periods',

            // Filter
            'years'

        ));
    }

    // ==================================================
    // 13. GLOBAL SEARCH (NAVBAR)
    // ==================================================
    public function globalSearch(Request $request)
    {
        $query = trim((string) $request->input('q', ''));
        if (mb_strlen($query) < 1) {
            return response()->json(['items' => []]);
        }

        $items = [];
        $lowerQuery = mb_strtolower($query);
        $role = auth()->user()?->role?->code;

        // 1. Quick Menu Pages
        $pages = [
            ['title' => 'Dashboard Overview', 'subtitle' => 'Main compliance dashboard & statistics', 'url' => route('dashboard'), 'icon' => 'bi-grid-1x2', 'badge' => 'Menu'],
            ['title' => 'Project List', 'subtitle' => 'View and manage monitored projects', 'url' => route('projects.index'), 'icon' => 'bi-folder2-open', 'badge' => 'Menu'],
            ['title' => 'Document Lead Time', 'subtitle' => 'Duration from project start to document upload', 'url' => route('projects.leadtime'), 'icon' => 'bi-stopwatch', 'badge' => 'Menu'],
        ];

        if (in_array($role, ['ADMIN', 'UI'], true)) {
            $pages[] = ['title' => 'Add New Project', 'subtitle' => 'Create a project with 7 checklist items', 'url' => route('projects.create'), 'icon' => 'bi-plus-circle', 'badge' => 'Action'];
        }

        foreach ($pages as $page) {
            if (str_contains(mb_strtolower($page['title'] . ' ' . $page['subtitle']), $lowerQuery)) {
                $items[] = $page;
            }
        }

        // 2. Projects
        $projects = DB::table('projects')
            ->where(function ($q) use ($query) {
                $q->where('project_code', 'like', "%{$query}%")
                    ->orWhere('customer_name', 'like', "%{$query}%")
                    ->orWhere('group_name', 'like', "%{$query}%");
            })
            ->orderBy('project_code')
            ->limit(6)
            ->get();

        foreach ($projects as $project) {
            $items[] = [
                'title' => $project->project_code . ' — ' . $project->customer_name,
                'subtitle' => 'Group: ' . ($project->group_name ?: '-'),
                'url' => route('projects.show', $project->id),
                'icon' => 'bi-folder-check',
                'badge' => 'Project',
            ];
        }

        // 3. Periods & AMS PIC
        $periodMatches = DB::table('project_periods as pp')
            ->join('projects as p', 'p.id', '=', 'pp.project_id')
            ->leftJoin('users as ams', 'ams.id', '=', 'pp.ams_user_id')
            ->where(function ($q) use ($query) {
                $q->where('ams.name', 'like', "%{$query}%")
                    ->orWhere('pp.year_entered', 'like', "%{$query}%");
            })
            ->select('p.id as project_id', 'p.project_code', 'p.customer_name', 'pp.period_number', 'pp.year_entered', 'ams.name as ams_name')
            ->limit(4)
            ->get();

        foreach ($periodMatches as $pm) {
            $items[] = [
                'title' => $pm->project_code . ' (P' . $pm->period_number . ' • ' . $pm->year_entered . ')',
                'subtitle' => $pm->customer_name . ($pm->ams_name ? ' • AMS: ' . $pm->ams_name : ''),
                'url' => route('projects.show', $pm->project_id),
                'icon' => 'bi-person-badge',
                'badge' => 'Period',
            ];
        }

        // 4. Documents
        $docMatches = DB::table('project_period_documents as ppd')
            ->join('document_types as dt', 'dt.id', '=', 'ppd.document_type_id')
            ->join('project_periods as pp', 'pp.id', '=', 'ppd.project_period_id')
            ->join('projects as p', 'p.id', '=', 'pp.project_id')
            ->where(function ($q) use ($query) {
                $q->where('dt.name', 'like', "%{$query}%")
                    ->orWhere('dt.code', 'like', "%{$query}%")
                    ->orWhere('ppd.status', 'like', "%{$query}%");
            })
            ->select('p.id as project_id', 'p.project_code', 'dt.name as doc_name', 'ppd.status', 'pp.period_number')
            ->limit(4)
            ->get();

        foreach ($docMatches as $dm) {
            $items[] = [
                'title' => $dm->doc_name . ' — ' . $dm->project_code,
                'subtitle' => 'Period ' . $dm->period_number . ' • Status: ' . ucfirst(str_replace('_', ' ', $dm->status)),
                'url' => route('projects.show', $dm->project_id),
                'icon' => 'bi-file-earmark-text',
                'badge' => 'Document',
            ];
        }

        return response()->json([
            'items' => array_slice($items, 0, 12),
        ]);
    }

    // ==================================================
    // 14. EXPORT DOCUMENT COMPLIANCE TO EXCEL (.XLSX)
    // ==================================================
    public function exportDocumentComplianceExcel(Request $request)
    {
        $periodQuery = $this->buildFilteredPeriodQuery($request);
        $periodIds = (clone $periodQuery)->select('project_periods.id');
        $totalProjects = (clone $periodQuery)->distinct('project_id')->count('project_id');
        $weeklyComparison = $this->buildWeeklyComparison($periodIds, $totalProjects);

        $yearFilter = $request->filled('year') ? (string) $request->year : __('All Years');
        $filename = 'document-compliance-' . now()->format('Y-m-d') . '.xlsx';
        $tmpPath = $this->generateDocumentComplianceXlsx($weeklyComparison, $yearFilter);

        return response()->download($tmpPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function buildFilteredPeriodQuery(Request $request)
    {
        $periodQuery = ProjectPeriod::with([
            'project',
            'amsUser',
            'documents.documentType',
        ]);

        if ($request->filled('year')) {
            $periodQuery->where('year_entered', $request->year);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $periodQuery->where(function ($query) use ($search) {
                $query->where('year_entered', 'like', "%{$search}%")
                    ->orWhere('period_number', 'like', "%{$search}%")
                    ->orWhereHas('project', function ($project) use ($search) {
                        $project->where('project_code', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%")
                            ->orWhere('group_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('amsUser', function ($ams) use ($search) {
                        $ams->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('start_date', 'like', "%{$search}%")
                    ->orWhere('end_date', 'like', "%{$search}%")
                    ->orWhereHas('documents', function ($document) use ($search) {
                        $document->where('status', 'like', "%{$search}%")
                            ->orWhereHas('documentType', function ($type) use ($search) {
                                $type->where('code', 'like', "%{$search}%")
                                    ->orWhere('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        return $periodQuery;
    }

    private function buildWeeklyComparison($periodIds, int $totalProjects)
    {
        $coreDocOrder = ['GI', 'PI', 'PA', 'RR'];
        $currWeekDate = Carbon::now();
        $prevWeekEnd = $currWeekDate->copy()->subWeek()->endOfDay();
        $prevWeekLabel = $prevWeekEnd->translatedFormat('d M Y');
        $currWeekLabel = $currWeekDate->translatedFormat('d M Y');

        $coreDocRows = DB::table('project_period_documents as ppd')
            ->join('document_types as dt', 'dt.id', '=', 'ppd.document_type_id')
            ->leftJoin('document_evidences as de', 'de.id', '=', 'ppd.current_evidence_id')
            ->whereIn('ppd.project_period_id', $periodIds)
            ->whereIn('dt.code', $coreDocOrder)
            ->select(
                DB::raw('UPPER(dt.code) as doc_code'),
                'ppd.status',
                'ppd.completed_at',
                'ppd.created_at',
                'ppd.updated_at',
                'de.uploaded_at'
            )
            ->get()
            ->groupBy('doc_code');

        return collect($coreDocOrder)->map(function (string $docCode) use ($coreDocRows, $prevWeekEnd, $prevWeekLabel, $currWeekLabel, $totalProjects) {
            $items = $coreDocRows->get($docCode, collect());
            $totalCount = $items->count();
            $verifiedCount = 0;
            $prevUploaded = 0;
            $currUploaded = 0;

            foreach ($items as $item) {
                if ($item->status === 'verified') {
                    $verifiedCount++;
                }

                $isUploaded = ($item->status !== 'not_uploaded')
                    || !empty($item->completed_at)
                    || !empty($item->uploaded_at);

                if (!$isUploaded) {
                    continue;
                }

                $currUploaded++;

                $uploadTimestamp = !empty($item->uploaded_at)
                    ? Carbon::parse($item->uploaded_at)
                    : (!empty($item->completed_at)
                        ? Carbon::parse($item->completed_at)->endOfDay()
                        : Carbon::parse($item->updated_at ?? $item->created_at));

                if ($uploadTimestamp->lte($prevWeekEnd)) {
                    $prevUploaded++;
                }
            }

            $checkedPct = $totalCount > 0
                ? round(($verifiedCount / $totalCount) * 100, 2)
                : 0.0;

            return [
                'doc' => $docCode,
                'prev_label' => $prevWeekLabel,
                'curr_label' => $currWeekLabel,
                'prev_val' => $prevUploaded,
                'curr_val' => $currUploaded,
                'kenaikan' => $currUploaded - $prevUploaded,
                'total' => $totalCount,
                'total_projects' => $totalProjects,
                'checked_count' => $verifiedCount,
                'checked_pct' => $checkedPct,
            ];
        })->values();
    }

    private function generateDocumentComplianceXlsx($weeklyComparison, string $yearFilter): string
    {
        $rows = collect($weeklyComparison)->values();
        $first = $rows->first();
        $prevLabel = $first['prev_label'] ?? __('Last Week');
        $currLabel = $first['curr_label'] ?? __('This Week');
        $totalProjects = (int) ($first['total_projects'] ?? 0);

        $xmlEsc = static fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $inlineCell = static function (string $ref, string $value, int $style) use ($xmlEsc): string {
            return '<c r="' . $ref . '" t="inlineStr" s="' . $style . '"><is><t>' . $xmlEsc($value) . '</t></is></c>';
        };

        $numCell = static function (string $ref, float|int $value, int $style): string {
            return '<c r="' . $ref . '" s="' . $style . '"><v>' . $value . '</v></c>';
        };

        $title = __('Document Compliance') . ' — ' . __('Weekly Uploaded Comparison');
        $meta = __('Year') . ': ' . $yearFilter
            . ' | ' . $prevLabel . ' vs ' . $currLabel
            . ' | ' . now()->format('d M Y H:i');

        $sheetRowsXml = '';
        $sheetRowsXml .= '<row r="1" ht="24" customHeight="1">' . $inlineCell('A1', $title, 1) . '</row>';
        $sheetRowsXml .= '<row r="2" ht="18" customHeight="1">' . $inlineCell('A2', $meta, 2) . '</row>';
        $sheetRowsXml .= '<row r="3" ht="10" customHeight="1"/>';

        $headers = [
            'A' => [__('Document'), 3],
            'B' => [__('Last Week') . ' (' . $prevLabel . ')', 4],
            'C' => [__('This Week') . ' (' . $currLabel . ')', 4],
            'D' => [__('Increase'), 4],
            'E' => [__('Total Projects'), 4],
            'F' => [__('Checked'), 4],
            'G' => [__('Total Documents'), 4],
            'H' => [__('Checked (%)'), 4],
        ];

        $headerXml = '<row r="4" ht="24" customHeight="1">';
        foreach ($headers as $col => [$label, $style]) {
            $headerXml .= $inlineCell($col . '4', $label, $style);
        }
        $headerXml .= '</row>';
        $sheetRowsXml .= $headerXml;

        $rowNum = 5;
        $sumPrev = 0;
        $sumCurr = 0;
        $sumIncrease = 0;
        $sumChecked = 0;
        $sumTotal = 0;
        $sumPct = 0.0;

        foreach ($rows as $row) {
            $prevVal = (int) ($row['prev_val'] ?? 0);
            $currVal = (int) ($row['curr_val'] ?? 0);
            $incVal = (int) ($row['kenaikan'] ?? ($currVal - $prevVal));
            $projVal = (int) ($row['total_projects'] ?? $totalProjects);
            $checkedVal = (int) ($row['checked_count'] ?? 0);
            $totalVal = (int) ($row['total'] ?? 0);
            $pctRatio = round(((float) ($row['checked_pct'] ?? 0)) / 100, 6);

            $sumPrev += $prevVal;
            $sumCurr += $currVal;
            $sumIncrease += $incVal;
            $sumChecked += $checkedVal;
            $sumTotal += $totalVal;
            $sumPct += (float) ($row['checked_pct'] ?? 0);

            $sheetRowsXml .= '<row r="' . $rowNum . '" ht="20" customHeight="1">'
                . $inlineCell('A' . $rowNum, (string) ($row['doc'] ?? '-'), 5)
                . $numCell('B' . $rowNum, $prevVal, 6)
                . $numCell('C' . $rowNum, $currVal, 6)
                . $numCell('D' . $rowNum, $incVal, $incVal > 0 ? 7 : 6)
                . $numCell('E' . $rowNum, $projVal, 6)
                . $numCell('F' . $rowNum, $checkedVal, 6)
                . $numCell('G' . $rowNum, $totalVal, 6)
                . $numCell('H' . $rowNum, $pctRatio, 8)
                . '</row>';

            $rowNum++;
        }

        $avgPctRatio = $rows->count() > 0 ? round(($sumPct / $rows->count()) / 100, 6) : 0;
        $sheetRowsXml .= '<row r="' . $rowNum . '" ht="22" customHeight="1">'
            . $inlineCell('A' . $rowNum, __('Total / Average'), 9)
            . $numCell('B' . $rowNum, $sumPrev, 10)
            . $numCell('C' . $rowNum, $sumCurr, 10)
            . $numCell('D' . $rowNum, $sumIncrease, 10)
            . $numCell('E' . $rowNum, $totalProjects, 10)
            . $numCell('F' . $rowNum, $sumChecked, 10)
            . $numCell('G' . $rowNum, $sumTotal, 10)
            . $numCell('H' . $rowNum, $avgPctRatio, 11)
            . '</row>';

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="18" customWidth="1"/>'
            . '<col min="2" max="3" width="24" customWidth="1"/>'
            . '<col min="4" max="4" width="14" customWidth="1"/>'
            . '<col min="5" max="7" width="17" customWidth="1"/>'
            . '<col min="8" max="8" width="16" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . $sheetRowsXml . '</sheetData>'
            . '<mergeCells count="2">'
            . '<mergeCell ref="A1:H1"/>'
            . '<mergeCell ref="A2:H2"/>'
            . '</mergeCells>'
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1">'
            . '<numFmt numFmtId="164" formatCode="+#,##0;-#,##0;0"/>'
            . '</numFmts>'
            . '<fonts count="6">'
            . '<font><sz val="11"/><color rgb="FF1E293B"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            . '<font><b/><sz val="14"/><color rgb="FF0F172A"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            . '<font><sz val="10"/><color rgb="FF64748B"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF1E293B"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF15803D"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF059669"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            . '</fonts>'
            . '<fills count="4">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDBEAFE"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFCBD5E1"/></left>'
            . '<right style="thin"><color rgb="FFCBD5E1"/></right>'
            . '<top style="thin"><color rgb="FFCBD5E1"/></top>'
            . '<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="12">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="4" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="10" fontId="5" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="3" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="10" fontId="5" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Document Compliance" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $tmpBase = tempnam(sys_get_temp_dir(), 'biscomp_xlsx_');
        $tmpPath = $tmpBase . '.xlsx';
        @unlink($tmpBase);

        $zip = new \ZipArchive();
        if ($zip->open($tmpPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Failed to generate Excel file.');
        }

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $rootRelsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        return $tmpPath;
    }
}
