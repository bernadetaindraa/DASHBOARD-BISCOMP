<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProjectPeriod;
use App\Models\ProjectPeriodDocument;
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

            'delete_project' => in_array($role, [
                'ADMIN', 'UI'
            ]),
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
        // 4. QUERY DASAR PROJECT PERIOD
        // ==================================================

        $periodQuery = ProjectPeriod::with([
            'project',
            'amsUser',
            'documents.documentType',
        ]);


        // FILTER TAHUN
        if ($request->filled('year')) {

            $periodQuery->where(
                'year_entered',
                $request->year
            );

        }


        // ==================================================
        // 5. GLOBAL SEARCH
        // ==================================================

        if ($request->filled('search')) {

            $search = trim($request->search);

            $periodQuery->where(function ($query) use ($search) {

                $query->where('year_entered', 'like', "%{$search}%")
                    ->orWhere('period_number', 'like', "%{$search}%");

                // Informasi project
                $query->orWhereHas('project', function ($project) use ($search) {

                    $project->where('project_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('group_name', 'like', "%{$search}%");

                });

                // AMS
                $query->orWhereHas('amsUser', function ($ams) use ($search) {

                    $ams->where('name', 'like', "%{$search}%");

                });

                // Tanggal
                $query->orWhere('start_date', 'like', "%{$search}%")
                    ->orWhere('end_date', 'like', "%{$search}%");

                // Dokumen dan status
                $query->orWhereHas('documents', function ($document) use ($search) {

                    $document->where('status', 'like', "%{$search}%")

                        ->orWhereHas('documentType', function ($type) use ($search) {

                            $type->where('code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");

                        });

                });

            });

        }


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

        $lowestCompliancePeriods = (clone $periodQuery)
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
            ->take(10)
            ->values();


        // ==================================================
        // 10. TAB MONITORING
        // ==================================================

        $allowedPerPage = [15, 25, 50, 100];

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

            // Grafik
            'documentChart',
            'verifiedDocumentsByType',
            'pendingDocumentsByType',

            // Tab Incomplete
            'amsIncompleteSummary',
            'incompletePeriods',
            'lowestCompliancePeriods',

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
}
