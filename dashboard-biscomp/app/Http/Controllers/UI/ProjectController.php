<?php

namespace App\Http\Controllers\UI;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DocumentEvidence;
use App\Models\DocumentType;
use App\Models\DocumentVerification;
use App\Models\Project;
use App\Models\ProjectPeriod;
use App\Models\ProjectPeriodDocument;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private function getPermissions()
    {
        $role = auth()->user()->role->code ?? null;

        return [
            'view' => in_array($role, [
                'ADMIN', 'Auditor', 'Risk', 'AMS', 'UB', 'US', 'UO', 'UI'
            ]),

            'create' => in_array($role, [
                'ADMIN', 'UI'
            ]),

            'edit' => in_array($role, [
                'ADMIN', 'UI'
            ]),

            'activity_log' => in_array($role, [
                'ADMIN', 'UI'
            ]),

            'delete' => in_array($role, [
                'ADMIN', 'Auditor'
            ]),

            'verify' => in_array($role, [
                'ADMIN', 'UI', 'Auditor'
            ]),

            'checklist_toggle' => $role === 'Auditor',

            'edit_leadtime' => in_array($role, [
                'ADMIN', 'UI'
            ]),

            'upload' => in_array($role, [
                'ADMIN', 'UI', 'AMS', 'UB', 'US', 'UO'
            ]),

            'role' => $role,
        ];
    }

    private function recordActivity(string $action, Model $subject, string $description, array $metadata = []): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => get_class($subject),
            'subject_id' => $subject->getKey(),
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }

    private function saveDocumentEvidence(
        Project $project,
        ProjectPeriodDocument $document,
        ?\Illuminate\Http\UploadedFile $uploadedFile,
        ?string $externalUrl
    ): DocumentEvidence {
        $filePath = null;
        $originalFileName = null;
        $mimeType = null;
        $fileSize = null;

        if ($uploadedFile) {
            $filePath = $uploadedFile->store(
                "evidences/project-{$project->id}/period-{$document->project_period_id}",
                'local'
            );
            $originalFileName = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getClientMimeType();
            $fileSize = $uploadedFile->getSize();
        }

        $evidence = $document->evidences()->create([
            'uploaded_by' => auth()->id(),
            'file_path' => $filePath,
            'external_url' => $externalUrl,
            'original_file_name' => $originalFileName,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'uploaded_at' => now(),
        ]);

        $document->update([
            'current_evidence_id' => $evidence->id,
            'status' => 'pending',
            'completed_at' => ($document->status === 'rejected' || !$document->completed_at)
                ? now()->toDateString()
                : $document->completed_at,
        ]);

        $docName = $document->documentType?->name ?? 'Dokumen';
        $this->recordActivity(
            'document.uploaded',
            $document,
            "Mengupload dokumen {$docName} pada proyek {$project->project_code}",
            [
                'project_id' => $project->id,
                'project_code' => $project->project_code,
                'project_period_id' => $document->project_period_id,
                'document_type_code' => $document->documentType?->code,
                'document_name' => $docName,
                'file_name' => $originalFileName ?: ($externalUrl ? 'External URL' : '-'),
            ]
        );

        return $evidence;
    }

    public function index(Request $request)
    {
        $allowedPerPage = [10, 15, 25, 50, 100];
        $perPage = (int) $request->input('per_page', 15);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 15;
        }

        $query = ProjectPeriod::with([
            'project',
            'amsUser',
            'documents.documentType',
            'documents.currentEvidence.uploader',
            'documents.currentEvidence.verifications',
        ]);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('year_entered', 'like', "%{$search}%")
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
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($request->filled('year')) {
            $query->where('year_entered', $request->year);
        }

        if ($request->filled('group')) {
            $group = trim((string) $request->group);
            $query->whereHas('project', function ($project) use ($group) {
                $project->where('group_name', $group);
            });
        }

        if ($request->filled('ams_user_id')) {
            if ($request->ams_user_id === 'unassigned') {
                $query->whereNull('ams_user_id');
            } else {
                $query->where('ams_user_id', (int) $request->ams_user_id);
            }
        }

        if ($request->filled('status')) {
            $statusFilter = strtolower(trim((string) $request->status));
            if ($statusFilter === 'active') {
                $query->where(function ($q) {
                    $q->where('status', 'active')->orWhereNull('status');
                });
            } elseif ($statusFilter === 'inactive') {
                $query->where('status', '!=', 'active');
            }
        }

        if ($request->filled('compliance')) {
            $verifiedSubquery = "(
                SELECT COUNT(*)
                FROM project_period_documents ppd
                INNER JOIN document_types dt ON dt.id = ppd.document_type_id
                WHERE ppd.project_period_id = project_periods.id
                  AND ppd.status = 'verified'
                  AND UPPER(dt.code) IN ('PROPOSAL','GI','RR','PA','PI','KONTRAK','BOQ')
            )";

            if ($request->compliance === 'complete') {
                $query->whereRaw("{$verifiedSubquery} >= 7");
            } elseif ($request->compliance === 'incomplete') {
                $query->whereRaw("{$verifiedSubquery} < 7");
            }
        }

        $periods = $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $years = ProjectPeriod::whereNotNull('year_entered')
            ->distinct()
            ->orderByDesc('year_entered')
            ->pluck('year_entered');

        $groups = Project::whereNotNull('group_name')
            ->where('group_name', '!=', '')
            ->distinct()
            ->orderBy('group_name')
            ->pluck('group_name');

        $amsUsers = User::whereIn(
            'id',
            ProjectPeriod::whereNotNull('ams_user_id')->distinct()->pluck('ams_user_id')
        )->orderBy('name')->get(['id', 'name']);

        $activeFilterCount = collect(['year', 'group', 'ams_user_id', 'status', 'compliance'])
            ->filter(fn ($key) => $request->filled($key))
            ->count();

        $permissions = $this->getPermissions();

        return view('projects.index', compact(
            'periods',
            'years',
            'groups',
            'amsUsers',
            'activeFilterCount',
            'permissions',
            'perPage'
        ));
    }

    public function leadtime(Request $request)
    {
        $allDocDefs = [
            'RR' => [
                'code' => 'RR',
                'name' => 'Risk Register',
                'short' => 'RR',
                'date_label' => 'Tgl Upload RR',
            ],
            'PA' => [
                'code' => 'PA',
                'name' => 'Profitability Analisis',
                'short' => 'PA',
                'date_label' => 'Tgl Upload PA',
            ],
            'GI' => [
                'code' => 'GI',
                'name' => 'General Information',
                'short' => 'GI',
                'date_label' => 'Tgl Upload GI',
            ],
            'PI' => [
                'code' => 'PI',
                'name' => 'Project Information',
                'short' => 'PI',
                'date_label' => 'Tgl Upload PI',
            ],
        ];

        $monthNames = [
            1 => __('January'),
            2 => __('February'),
            3 => __('March'),
            4 => __('April'),
            5 => __('May'),
            6 => __('June'),
            7 => __('July'),
            8 => __('August'),
            9 => __('September'),
            10 => __('October'),
            11 => __('November'),
            12 => __('December'),
        ];

        $selectedDocCode = strtoupper(trim((string) $request->input('doc_code', '')));
        $visibleDocs = isset($allDocDefs[$selectedDocCode])
            ? [$selectedDocCode => $allDocDefs[$selectedDocCode]]
            : $allDocDefs;

        $query = ProjectPeriod::query()
            ->join('projects as p', 'p.id', '=', 'project_periods.project_id')
            ->select('project_periods.*')
            ->with([
                'project',
                'amsUser',
                'documents' => function ($q) {
                    $q->whereHas('documentType', function ($dt) {
                        $dt->whereIn('code', ['RR', 'PA', 'GI', 'PI']);
                    })->with(['documentType', 'currentEvidence']);
                },
            ]);

        if ($request->filled('year') && ctype_digit((string) $request->year)) {
            $yearVal = (int) $request->year;
            $query->where(function ($q) use ($yearVal) {
                $q->whereYear('project_periods.start_date', $yearVal)
                    ->orWhere(function ($sub) use ($yearVal) {
                        $sub->whereNull('project_periods.start_date')
                            ->where('project_periods.year_entered', $yearVal);
                    });
            });
        }

        if ($request->filled('month')) {
            $monthParam = (string) $request->input('month');
            if ($monthParam === 'none') {
                $query->whereNull('project_periods.start_date');
            } elseif (ctype_digit($monthParam) && (int) $monthParam >= 1 && (int) $monthParam <= 12) {
                $query->whereMonth('project_periods.start_date', (int) $monthParam);
            }
        }

        if ($request->filled('ams_id')) {
            $query->where('project_periods.ams_user_id', $request->ams_id);
        }

        if ($request->filled('status')) {
            $statusFilter = strtolower(trim((string) $request->status));
            if ($statusFilter === 'active') {
                $query->where(function ($q) {
                    $q->where('project_periods.status', 'active')
                        ->orWhereNull('project_periods.status');
                });
            } elseif ($statusFilter === 'inactive') {
                $query->where('project_periods.status', '!=', 'active');
            }
        }

        $periods = $query
            ->orderByRaw('CASE WHEN project_periods.start_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('project_periods.start_date')
            ->orderBy('p.customer_name')
            ->orderBy('p.project_code')
            ->orderBy('project_periods.period_number')
            ->get();

        $completionState = (string) $request->input('completion_state', '');
        $docCodesToCheck = array_keys($visibleDocs);
        $searchTokens = collect(preg_split('/\s+/', mb_strtolower(trim((string) $request->input('search', '')))))
            ->filter(fn ($token) => $token !== '')
            ->values();

        $rows = collect();

        foreach ($periods as $period) {
            $docsByCode = $period->documents->keyBy(
                fn ($d) => strtoupper((string) ($d->documentType?->code ?? ''))
            );

            $startDate = $period->start_date ? Carbon::parse($period->start_date)->startOfDay() : null;
            $endDate = $period->end_date ? Carbon::parse($period->end_date)->startOfDay() : null;

            $docMetrics = [];
            foreach (['RR', 'PA', 'GI', 'PI'] as $code) {
                $doc = $docsByCode->get($code);
                $completedDate = null;

                if ($doc?->completed_at) {
                    $completedDate = Carbon::parse($doc->completed_at)->startOfDay();
                } elseif ($doc?->currentEvidence?->uploaded_at) {
                    $completedDate = Carbon::parse($doc->currentEvidence->uploaded_at)->startOfDay();
                } elseif ($doc?->currentEvidence?->created_at) {
                    $completedDate = Carbon::parse($doc->currentEvidence->created_at)->startOfDay();
                }

                $isDone = $completedDate !== null
                    || ($doc?->status === 'verified')
                    || !empty($doc?->current_evidence_id);

                $leadDays = ($startDate && $completedDate)
                    ? (int) $startDate->diffInDays($completedDate, false)
                    : null;

                $docMetrics[$code] = [
                    'is_done' => $isDone,
                    'status' => $doc?->status ?? 'not_uploaded',
                    'completed_date' => $completedDate,
                    'lead_days' => $leadDays,
                ];
            }

            if ($completionState === 'complete') {
                $allComplete = collect($docCodesToCheck)->every(
                    fn ($code) => $docMetrics[$code]['is_done']
                );
                if (!$allComplete) {
                    continue;
                }
            } elseif ($completionState === 'incomplete') {
                $hasIncomplete = collect($docCodesToCheck)->contains(
                    fn ($code) => !$docMetrics[$code]['is_done']
                );
                if (!$hasIncomplete) {
                    continue;
                }
            }

            if ($searchTokens->isNotEmpty()) {
                $startMonthId = $startDate ? ($monthNames[$startDate->month] ?? '') : '';
                $endMonthId = $endDate ? ($monthNames[$endDate->month] ?? '') : '';
                $haystack = mb_strtolower(implode(' ', array_filter([
                    $period->project?->project_code,
                    $period->project?->customer_name,
                    $period->project?->group_name,
                    $period->amsUser?->name,
                    $period->status,
                    $period->year_entered,
                    $startDate?->format('Y-m-d'),
                    $startDate?->format('Y'),
                    $startDate?->format('F'),
                    $startDate?->format('M'),
                    $startMonthId,
                    $endDate?->format('Y-m-d'),
                    $endDate?->format('Y'),
                    $endDate?->format('F'),
                    $endMonthId,
                ])));

                $matchesAllTokens = $searchTokens->every(
                    fn ($token) => str_contains($haystack, $token)
                );

                if (!$matchesAllTokens) {
                    continue;
                }
            }

            $rows->push([
                'project_id' => $period->project_id,
                'project_code' => $period->project?->project_code ?? '-',
                'customer_name' => $period->project?->customer_name ?? '-',
                'group_name' => $period->project?->group_name,
                'period_id' => $period->id,
                'period_number' => $period->period_number,
                'year_entered' => $period->year_entered,
                'period_status' => $period->status,
                'ams_name' => $period->amsUser?->name,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'docs' => $docMetrics,
            ]);
        }

        $rows = $rows->values()->map(function ($row, $idx) {
            $row['row_no'] = $idx + 1;
            return $row;
        });

        $docSummary = [];
        $allMeasuredDays = collect();

        foreach (array_keys($allDocDefs) as $code) {
            $doneCount = $rows->filter(fn ($r) => $r['docs'][$code]['is_done'])->count();
            $leadValues = $rows
                ->map(fn ($r) => $r['docs'][$code]['lead_days'])
                ->filter(fn ($v) => $v !== null)
                ->values();

            if (isset($visibleDocs[$code])) {
                $allMeasuredDays = $allMeasuredDays->merge($leadValues);
            }

            $docSummary[$code] = [
                'done_count' => $doneCount,
                'measured_count' => $leadValues->count(),
                'avg_days' => $leadValues->isNotEmpty() ? $leadValues->avg() : null,
                'min_days' => $leadValues->isNotEmpty() ? $leadValues->min() : null,
                'max_days' => $leadValues->isNotEmpty() ? $leadValues->max() : null,
            ];
        }

        $stats = [
            'total_periods' => $rows->count(),
            'measured_count' => $allMeasuredDays->count(),
            'avg_days' => $allMeasuredDays->isNotEmpty() ? $allMeasuredDays->avg() : null,
            'min_days' => $allMeasuredDays->isNotEmpty() ? $allMeasuredDays->min() : null,
            'max_days' => $allMeasuredDays->isNotEmpty() ? $allMeasuredDays->max() : null,
        ];

        $startYears = ProjectPeriod::query()
            ->whereNotNull('start_date')
            ->selectRaw('DISTINCT YEAR(start_date) as yr')
            ->pluck('yr');

        $enteredYears = ProjectPeriod::query()
            ->whereNotNull('year_entered')
            ->distinct()
            ->pluck('year_entered');

        $years = $startYears
            ->merge($enteredYears)
            ->map(fn ($y) => (int) $y)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $amsUsers = User::whereHas('role', function ($q) {
            $q->where('code', 'AMS');
        })->orderBy('name')->get(['id', 'name']);

        $permissions = $this->getPermissions();
        $canEditLeadtime = (bool) ($permissions['edit_leadtime'] ?? false);
        $canEditProject = (bool) ($permissions['edit'] ?? false);

        return view('projects.leadtime', compact(
            'rows',
            'allDocDefs',
            'visibleDocs',
            'docSummary',
            'stats',
            'years',
            'monthNames',
            'amsUsers',
            'canEditLeadtime',
            'canEditProject'
        ));
    }

    public function updateLeadtime(Request $request, ProjectPeriod $period)
    {
        if (!($this->getPermissions()['edit_leadtime'] ?? false)) {
            abort(403, __('Only ADMIN and UI roles are allowed to edit lead time.'));
        }

        $validated = $request->validate([
            'dates' => ['nullable', 'array'],
            'dates.RR' => ['nullable', 'date'],
            'dates.PA' => ['nullable', 'date'],
            'dates.GI' => ['nullable', 'date'],
            'dates.PI' => ['nullable', 'date'],
        ]);

        $period->load(['project', 'documents.documentType']);

        DB::transaction(function () use ($validated, $period) {
            $docTypes = DocumentType::query()
                ->whereIn('code', ['RR', 'PA', 'GI', 'PI'])
                ->get()
                ->keyBy('code');

            $docsByTypeId = $period->documents->keyBy('document_type_id');
            $datesInput = $validated['dates'] ?? [];
            $savedDates = [];

            foreach (['RR', 'PA', 'GI', 'PI'] as $code) {
                $docType = $docTypes->get($code);
                if (!$docType) {
                    continue;
                }

                $completedAt = !empty($datesInput[$code]) ? $datesInput[$code] : null;
                $savedDates[$code] = $completedAt;

                $doc = $docsByTypeId->get($docType->id);
                if ($doc) {
                    $doc->update(['completed_at' => $completedAt]);
                } else {
                    $period->documents()->create([
                        'document_type_id' => $docType->id,
                        'status' => 'not_uploaded',
                        'completed_at' => $completedAt,
                    ]);
                }
            }

            $projectCode = $period->project?->project_code ?? '-';
            $this->recordActivity(
                'leadtime.updated',
                $period,
                "Memperbarui tanggal upload dokumen lead time proyek {$projectCode} (Periode {$period->period_number})",
                [
                    'project_id' => $period->project_id,
                    'project_code' => $projectCode,
                    'project_period_id' => $period->id,
                    'period_number' => $period->period_number,
                    'completed_dates' => $savedDates,
                ]
            );
        });

        $projectCode = $period->project?->project_code ?? __('Project');

        return redirect()
            ->back()
            ->with('success', __('Document upload dates for :project (Period :period) updated successfully.', [
                'project' => $projectCode,
                'period' => $period->period_number,
            ]));
    }

    public function create()
    {
        $amsUsers = User::whereHas('role', function ($query) {
            $query->where('code', 'AMS');
        })->orderBy('name')->get();

        $documentTypes = DocumentType::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('projects.create', compact('amsUsers', 'documentTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_code' => ['required', 'string', 'max:255', 'unique:projects,project_code'],
            'group_name' => ['nullable', 'string', 'max:255'],
            'customer_name' => ['required', 'string', 'max:255'],
            'year_entered' => ['required', 'integer', 'min:2000', 'max:2100'],
            'ams_user_id' => ['nullable', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'documents' => ['nullable', 'array'],
            'documents.*.file' => ['nullable', 'file', 'max:20480'],
            'documents.*.external_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $uploadedCount = 0;

        DB::transaction(function () use ($request, $validated, &$uploadedCount) {
            $project = Project::create([
                'project_code' => $validated['project_code'],
                'group_name' => $validated['group_name'] ?? null,
                'customer_name' => $validated['customer_name'],
            ]);

            $period = $project->periods()->create([
                'period_number' => 1,
                'year_entered' => $validated['year_entered'],
                'ams_user_id' => $validated['ams_user_id'] ?? null,
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'status' => 'active',
            ]);

            $this->recordActivity(
                'project.created',
                $project,
                "Membuat proyek baru {$project->project_code} ({$project->customer_name}) dengan Periode 1",
                [
                    'project_id' => $project->id,
                    'project_code' => $project->project_code,
                    'customer_name' => $project->customer_name,
                    'group_name' => $project->group_name,
                    'project_period_id' => $period->id,
                ]
            );

            $period->load('documents.documentType');
            $docInputs = $request->input('documents', []);

            foreach ($period->documents as $periodDoc) {
                $code = strtoupper((string) ($periodDoc->documentType?->code ?? ''));
                if ($code === '') {
                    continue;
                }

                $uploadedFile = $request->file("documents.{$code}.file");
                $externalUrl = trim((string) data_get($docInputs, "{$code}.external_url", ''));

                if ($uploadedFile || $externalUrl !== '') {
                    $this->saveDocumentEvidence(
                        $project,
                        $periodDoc,
                        $uploadedFile,
                        $externalUrl !== '' ? $externalUrl : null
                    );
                    $uploadedCount++;
                }
            }
        });

        $msg = $uploadedCount > 0
            ? __('Project, 7 checklist items, and :count document files created successfully.', ['count' => $uploadedCount])
            : __('Project and 7 checklist items created successfully.');

        return redirect()
            ->route('projects.index')
            ->with('success', $msg);
    }

    public function show(Project $project)
    {
        $project->load([
            'periods.amsUser',
            'periods.documents.documentType',
            'periods.documents.currentEvidence.uploader',
            'periods.documents.currentEvidence.verifications.verifier',
        ]);

        $permissions = $this->getPermissions();

        return view('projects.show', compact(
            'project',
            'permissions'
        ));
    }

    private function authorizeProjectEvidence(Project $project, DocumentEvidence $evidence): void
    {
        $evidence->loadMissing('periodDocument.period');

        if ($evidence->periodDocument?->period?->project_id !== $project->id) {
            abort(404, __('Document not found for this project.'));
        }
    }

    private function findEvidenceDisk(DocumentEvidence $evidence): ?string
    {
        if (empty($evidence->file_path)) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($evidence->file_path)) {
                return $disk;
            }
        }

        return null;
    }

    public function previewEvidence(Project $project, DocumentEvidence $evidence)
    {
        $this->authorizeProjectEvidence($project, $evidence);

        $disk = $this->findEvidenceDisk($evidence);
        if ($disk !== null) {
            $fileName = $evidence->original_file_name ?: basename($evidence->file_path);

            return Storage::disk($disk)->response($evidence->file_path, $fileName);
        }

        if (!empty($evidence->external_url)) {
            return redirect()->away($evidence->external_url);
        }

        abort(404, __('Document file is not available.'));
    }

    public function downloadEvidence(Project $project, DocumentEvidence $evidence)
    {
        $this->authorizeProjectEvidence($project, $evidence);

        $disk = $this->findEvidenceDisk($evidence);
        if ($disk !== null) {
            $fileName = $evidence->original_file_name ?: basename($evidence->file_path);

            return Storage::disk($disk)->download($evidence->file_path, $fileName);
        }

        if (!empty($evidence->external_url)) {
            return redirect()->away($evidence->external_url);
        }

        abort(404, __('Document file is not available.'));
    }

    public function storePeriod(Request $request, Project $project)
    {
        $validated = $request->validate([
            'year_entered' => ['required', 'integer', 'min:2000', 'max:2100'],
            'ams_user_id' => ['nullable', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $period = DB::transaction(function () use ($validated, $project) {
            $nextPeriodNumber = $project->periods()->max('period_number') + 1;

            $createdPeriod = $project->periods()->create([
                'period_number' => $nextPeriodNumber,
                'year_entered' => $validated['year_entered'],
                'ams_user_id' => $validated['ams_user_id'] ?? null,
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'status' => 'active',
            ]);

            $this->recordActivity(
                'period.created',
                $createdPeriod,
                "Menambahkan Periode {$nextPeriodNumber} (Tahun {$validated['year_entered']}) pada proyek {$project->project_code}",
                [
                    'project_id' => $project->id,
                    'project_code' => $project->project_code,
                    'project_period_id' => $createdPeriod->id,
                    'period_number' => $nextPeriodNumber,
                ]
            );

            return $createdPeriod;
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('success', __('Period :period created with 7 checklist items.', ['period' => $period->period_number]));
    }

    public function activityLog(Request $request, Project $project)
    {
        $project->load('periods');
        $periodIds = $project->periods->pluck('id');
        $documentIds = $periodIds->isNotEmpty()
            ? ProjectPeriodDocument::whereIn('project_period_id', $periodIds)->pluck('id')
            : collect();

        $logsQuery = ActivityLog::with('user')
            ->where(function ($q) use ($project, $periodIds, $documentIds) {
                $q->where(function ($sub) use ($project) {
                    $sub->where('subject_type', Project::class)
                        ->where('subject_id', $project->id);
                });

                if ($periodIds->isNotEmpty()) {
                    $q->orWhere(function ($sub) use ($periodIds) {
                        $sub->where('subject_type', ProjectPeriod::class)
                            ->whereIn('subject_id', $periodIds);
                    });
                }

                if ($documentIds->isNotEmpty()) {
                    $q->orWhere(function ($sub) use ($documentIds) {
                        $sub->where('subject_type', ProjectPeriodDocument::class)
                            ->whereIn('subject_id', $documentIds);
                    });
                }

                $q->orWhere('metadata->project_id', $project->id);
            });

        if ($request->filled('action')) {
            $logsQuery->where('action', $request->action);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $logsQuery->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $logs = $logsQuery->latest()->paginate(20)->withQueryString();

        $allProjects = Project::orderBy('project_code')->get(['id', 'project_code', 'customer_name']);

        return view('projects.activity-log', [
            'project' => $project,
            'logs' => $logs,
            'allProjects' => $allProjects,
            'projectLogsSummary' => null,
            'isGlobal' => false,
        ]);
    }

    public function allActivityLogs(Request $request)
    {
        if ($request->filled('project_id')) {
            $selectedProject = Project::find((int) $request->project_id);
            if ($selectedProject) {
                return redirect()->route('projects.activity-log', $selectedProject);
            }
        }

        $projectsQuery = Project::with(['periods' => function ($q) {
            $q->orderByDesc('period_number')->orderByDesc('id');
        }]);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $projectsQuery->where(function ($q) use ($search) {
                $q->where('project_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('group_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $statusFilter = strtolower(trim((string) $request->status));
            if ($statusFilter === 'active') {
                $projectsQuery->whereHas('periods', function ($q) {
                    $q->where('status', 'active')->orWhereNull('status');
                });
            } elseif ($statusFilter === 'inactive') {
                $projectsQuery->whereDoesntHave('periods', function ($q) {
                    $q->where('status', 'active')->orWhereNull('status');
                });
            }
        }

        $projects = $projectsQuery->orderBy('project_code')->get();

        $allLogs = ActivityLog::with('user')
            ->latest('id')
            ->get(['id', 'user_id', 'action', 'subject_type', 'subject_id', 'description', 'metadata', 'created_at']);

        $periodToProject = ProjectPeriod::pluck('project_id', 'id');
        $docToPeriod = ProjectPeriodDocument::pluck('project_period_id', 'id');

        $logStatsByProject = [];
        foreach ($allLogs as $log) {
            $projectId = null;

            if ($log->subject_type === Project::class) {
                $projectId = (int) $log->subject_id;
            } elseif ($log->subject_type === ProjectPeriod::class) {
                $projectId = isset($periodToProject[$log->subject_id]) ? (int) $periodToProject[$log->subject_id] : null;
            } elseif ($log->subject_type === ProjectPeriodDocument::class) {
                $periodId = $docToPeriod[$log->subject_id] ?? null;
                $projectId = ($periodId && isset($periodToProject[$periodId])) ? (int) $periodToProject[$periodId] : null;
            }

            if (!$projectId && is_array($log->metadata) && !empty($log->metadata['project_id'])) {
                $projectId = (int) $log->metadata['project_id'];
            }

            if (!$projectId) {
                continue;
            }

            if (!isset($logStatsByProject[$projectId])) {
                $logStatsByProject[$projectId] = [
                    'count' => 0,
                    'last_log' => $log,
                ];
            }
            $logStatsByProject[$projectId]['count']++;
        }

        $projectLogsSummary = $projects->map(function (Project $proj) use ($logStatsByProject) {
            $stat = $logStatsByProject[$proj->id] ?? ['count' => 0, 'last_log' => null];
            $latestPeriod = $proj->periods->first();
            $isActive = strtolower(trim((string) ($latestPeriod?->status ?? 'active'))) === 'active';

            return [
                'project' => $proj,
                'is_active' => $isActive,
                'period_count' => $proj->periods->count(),
                'log_count' => $stat['count'],
                'last_log' => $stat['last_log'],
            ];
        })->sortByDesc(function (array $row) {
            return $row['last_log']?->created_at?->timestamp ?? 0;
        })->values();

        return view('projects.activity-log', [
            'project' => null,
            'logs' => null,
            'allProjects' => Project::orderBy('project_code')->get(['id', 'project_code', 'customer_name']),
            'projectLogsSummary' => $projectLogsSummary,
            'isGlobal' => true,
        ]);
    }

    public function edit(Project $project)
    {
        $project->load([
            'periods.amsUser',
            'periods.documents.documentType',
        ]);

        $amsUsers = User::whereHas('role', function ($query) {
            $query->where('code', 'AMS');
        })->orderBy('name')->get();

        return view('projects.edit', compact('project', 'amsUsers'));
    }

    public function uploadDocument(Request $request, Project $project, ProjectPeriodDocument $document)
    {
        $document->loadMissing(['period', 'documentType']);

        if ($document->period?->project_id !== $project->id) {
            abort(404, __('Document not found for this project.'));
        }

        $role = strtoupper((string) (auth()->user()?->role?->code ?? ''));
        $unitCode = strtoupper((string) ($document->documentType?->responsible_unit_code ?? ''));

        $allowedUnitForRole = match ($role) {
            'AMS', 'UB' => 'AMS',
            'US' => 'US',
            'UO' => 'UO',
            default => null,
        };

        if ($allowedUnitForRole !== null && $unitCode !== $allowedUnitForRole) {
            abort(403, __('Role :role can only upload documents for unit :unit.', [
                'role' => $role,
                'unit' => $allowedUnitForRole,
            ]));
        }

        $validated = $request->validate([
            'file' => ['nullable', 'file', 'max:20480', 'required_without:external_url'],
            'external_url' => ['nullable', 'url', 'max:2048', 'required_without:file'],
        ], [
            'file.required_without' => __('Please select a document file or enter an external URL.'),
            'external_url.required_without' => __('Please enter an external URL or select a document file.'),
        ]);

        DB::transaction(function () use ($request, $validated, $project, $document) {
            $this->saveDocumentEvidence(
                $project,
                $document,
                $request->file('file'),
                $validated['external_url'] ?? null
            );
        });

        $docName = $document->documentType?->name ?? __('Document');
        $successMsg = __(':doc uploaded successfully. Status is now Pending and notification has been sent to UI for verification.', [
            'doc' => $docName,
        ]);

        if ($request->input('redirect_to') === 'edit' && ($this->getPermissions()['edit'] ?? false)) {
            return redirect()
                ->route('projects.edit', ['project' => $project, 'period' => $document->project_period_id])
                ->with('success', $successMsg);
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', $successMsg);
    }

    public function verifyDocument(Request $request, Project $project, ProjectPeriodDocument $document)
    {
        if (!($this->getPermissions()['verify'] ?? false)) {
            abort(403, __('Only ADMIN, UI, and Auditor roles can verify documents.'));
        }

        $document->loadMissing(['period', 'documentType', 'currentEvidence']);

        if ($document->period?->project_id !== $project->id) {
            abort(404, __('Document not found for this project.'));
        }

        $validated = $request->validate([
            'status' => ['required', 'in:verified,rejected'],
            'notes' => ['nullable', 'string', 'max:1000', 'required_if:status,rejected'],
        ], [
            'notes.required_if' => __('Revision notes are required when a document is rejected.'),
        ]);

        DB::transaction(function () use ($validated, $project, $document) {
            if ($document->current_evidence_id) {
                DocumentVerification::create([
                    'document_evidence_id' => $document->current_evidence_id,
                    'verified_by' => auth()->id(),
                    'status' => $validated['status'],
                    'notes' => $validated['notes'] ?? null,
                    'verified_at' => now(),
                ]);
            }

            if ($validated['status'] === 'verified') {
                $docUpdate = [
                    'status' => 'verified',
                ];
                if (!$document->completed_at) {
                    $docUpdate['completed_at'] = now()->toDateString();
                }
            } else {
                $docUpdate = [
                    'status' => 'not_uploaded',
                    'current_evidence_id' => null,
                    'completed_at' => null,
                ];
            }
            $document->update($docUpdate);

            $docName = $document->documentType?->name ?? 'Dokumen';
            $action = $validated['status'] === 'verified' ? 'document.verified' : 'document.rejected';
            $statusLabel = $validated['status'] === 'verified' ? 'memverifikasi' : 'menolak';

            $this->recordActivity(
                $action,
                $document,
                ucfirst($statusLabel) . " dokumen {$docName} pada proyek {$project->project_code}",
                [
                    'project_id' => $project->id,
                    'project_code' => $project->project_code,
                    'project_period_id' => $document->project_period_id,
                    'document_name' => $docName,
                    'status' => $validated['status'],
                    'notes' => $validated['notes'] ?? null,
                ]
            );
        });

        $docName = $document->documentType?->name ?? __('Document');
        $msg = $validated['status'] === 'verified'
            ? __(':doc (:project) verified successfully.', [
                'doc' => $docName,
                'project' => $project->project_code,
            ])
            : __(':doc (:project) rejected and reset to Not Uploaded.', [
                'doc' => $docName,
                'project' => $project->project_code,
            ]);

        if ($request->input('redirect_to') === 'verifications') {
            $queryParams = array_filter([
                'status' => $request->input('return_status'),
                'unit' => $request->input('return_unit'),
                'search' => $request->input('return_search'),
            ], fn ($v) => $v !== null && $v !== '');

            return redirect()
                ->route('verifications.index', $queryParams)
                ->with('success', $msg);
        }

        if ($request->input('redirect_to') === 'projects.index') {
            return redirect()
                ->back()
                ->with('success', $msg);
        }

        return redirect()
            ->route('projects.show', ['project' => $project, 'period' => $document->project_period_id])
            ->with('success', $msg);
    }

    public function toggleDocumentChecklist(Request $request, Project $project, ProjectPeriodDocument $document)
    {
        if (!($this->getPermissions()['checklist_toggle'] ?? false)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => __('Only Auditor role can toggle document checklist.')], 403);
            }
            abort(403, __('Only Auditor role can toggle document checklist.'));
        }

        $document->loadMissing(['period.documents.documentType', 'documentType', 'currentEvidence']);

        if ($document->period?->project_id !== $project->id) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => __('Document not found for this project.')], 404);
            }
            abort(404, __('Document not found for this project.'));
        }

        $evidence = $document->currentEvidence;
        $hasFile = $evidence && (!empty($evidence->file_path) || !empty($evidence->external_url));

        if ($hasFile) {
            $errMsg = __('This document has an uploaded file and must be Verified or Rejected.');
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'requires_review' => true, 'message' => $errMsg], 422);
            }

            return redirect()->back()->with('error', $errMsg);
        }

        $checked = $request->boolean('checked');
        $docName = $document->documentType?->name ?? __('Document');

        DB::transaction(function () use ($checked, $project, $document, $docName) {
            if ($checked) {
                $docUpdate = ['status' => 'verified'];
                if (!$document->completed_at) {
                    $docUpdate['completed_at'] = now()->toDateString();
                }
                $document->update($docUpdate);

                $this->recordActivity(
                    'document.verified',
                    $document,
                    "Memverifikasi dokumen {$docName} pada proyek {$project->project_code} melalui checklist (tanpa file)",
                    [
                        'project_id' => $project->id,
                        'project_code' => $project->project_code,
                        'project_period_id' => $document->project_period_id,
                        'document_name' => $docName,
                        'status' => 'verified',
                        'via_checklist' => true,
                        'has_file' => false,
                    ]
                );
            } else {
                $document->update([
                    'status' => 'not_uploaded',
                    'completed_at' => null,
                ]);

                $this->recordActivity(
                    'document.unverified',
                    $document,
                    "Membatalkan verifikasi checklist dokumen {$docName} pada proyek {$project->project_code}",
                    [
                        'project_id' => $project->id,
                        'project_code' => $project->project_code,
                        'project_period_id' => $document->project_period_id,
                        'document_name' => $docName,
                        'status' => 'not_uploaded',
                        'via_checklist' => true,
                    ]
                );
            }
        });

        $msg = $checked
            ? __(':doc (:project) verified successfully.', [
                'doc' => $docName,
                'project' => $project->project_code,
            ])
            : __('Verification checklist removed for :doc (:project).', [
                'doc' => $docName,
                'project' => $project->project_code,
            ]);

        if ($request->expectsJson()) {
            $mandatoryCodes = ['PROPOSAL', 'GI', 'RR', 'PA', 'PI', 'KONTRAK', 'BOQ'];
            $verifiedCount = ProjectPeriodDocument::where('project_period_id', $document->project_period_id)
                ->where('status', 'verified')
                ->whereHas('documentType', fn ($q) => $q->whereIn('code', $mandatoryCodes))
                ->count();
            $compliancePct = (int) round(($verifiedCount / 7) * 100);

            return response()->json([
                'ok' => true,
                'status' => $checked ? 'verified' : 'not_uploaded',
                'checked' => $checked,
                'compliance_percentage' => $compliancePct,
                'message' => $msg,
            ]);
        }

        if ($request->input('redirect_to') === 'verifications') {
            $queryParams = array_filter([
                'status' => $request->input('return_status'),
                'unit' => $request->input('return_unit'),
                'search' => $request->input('return_search'),
            ], fn ($v) => $v !== null && $v !== '');

            return redirect()
                ->route('verifications.index', $queryParams)
                ->with('success', $msg);
        }

        return redirect()
            ->route('projects.show', ['project' => $project, 'period' => $document->project_period_id])
            ->with('success', $msg);
    }

    public function update(Request $request, Project $project)
    {
        $project->load('periods');

        $rules = [
            'project_code' => ['required', 'string', 'max:255', 'unique:projects,project_code,' . $project->id],
            'group_name' => ['nullable', 'string', 'max:255'],
            'customer_name' => ['required', 'string', 'max:255'],
            'periods' => ['nullable', 'array'],
        ];

        $messages = [];
        $periodsInput = $request->input('periods', []);

        if (is_array($periodsInput)) {
            foreach ($project->periods as $period) {
                $pid = (string) $period->id;
                if (!array_key_exists($pid, $periodsInput)) {
                    continue;
                }

                $rules["periods.{$pid}.year_entered"] = ['required', 'integer', 'min:2000', 'max:2100'];
                $rules["periods.{$pid}.ams_user_id"] = ['nullable', 'exists:users,id'];
                $rules["periods.{$pid}.start_date"] = ['nullable', 'date'];
                $endDateRule = ['nullable', 'date'];
                if (!empty($periodsInput[$pid]['start_date'])) {
                    $endDateRule[] = "after_or_equal:periods.{$pid}.start_date";
                }
                $rules["periods.{$pid}.end_date"] = $endDateRule;
                $rules["periods.{$pid}.status"] = ['required', 'in:active,inactive'];

                $messages["periods.{$pid}.end_date.after_or_equal"] =
                    __('End Date on Period :period must be on or after Start Date.', ['period' => $period->period_number]);
            }
        }

        $validated = $request->validate($rules, $messages);

        DB::transaction(function () use ($validated, $project) {
            $project->update([
                'project_code' => $validated['project_code'],
                'group_name' => $validated['group_name'] ?? null,
                'customer_name' => $validated['customer_name'],
            ]);

            $updatedPeriods = [];
            $periodsData = $validated['periods'] ?? [];

            foreach ($project->periods as $period) {
                $pid = (string) $period->id;
                if (!array_key_exists($pid, $periodsData)) {
                    continue;
                }

                $pData = $periodsData[$pid];
                $period->update([
                    'year_entered' => $pData['year_entered'],
                    'ams_user_id' => !empty($pData['ams_user_id']) ? $pData['ams_user_id'] : null,
                    'start_date' => !empty($pData['start_date']) ? $pData['start_date'] : null,
                    'end_date' => !empty($pData['end_date']) ? $pData['end_date'] : null,
                    'status' => $pData['status'],
                ]);

                $updatedPeriods[$period->period_number] = [
                    'year_entered' => (int) $pData['year_entered'],
                    'ams_user_id' => !empty($pData['ams_user_id']) ? (int) $pData['ams_user_id'] : null,
                    'start_date' => !empty($pData['start_date']) ? $pData['start_date'] : null,
                    'end_date' => !empty($pData['end_date']) ? $pData['end_date'] : null,
                    'status' => $pData['status'],
                ];
            }

            $this->recordActivity(
                'project.updated',
                $project,
                "Updated project {$project->project_code} ({$project->customer_name})",
                [
                    'project_id' => $project->id,
                    'project_code' => $project->project_code,
                    'customer_name' => $project->customer_name,
                    'group_name' => $project->group_name,
                    'periods' => $updatedPeriods,
                ]
            );
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('success', __('Project and period details updated successfully.'));
    }

    public function togglePeriodStatus(Request $request, Project $project, ProjectPeriod $period)
    {
        if (!($this->getPermissions()['edit'] ?? false)) {
            abort(403, __('Only UI and ADMIN roles can change project status.'));
        }

        if ($period->project_id !== $project->id) {
            abort(404, __('Period not found for this project.'));
        }

        $oldStatus = strtolower(trim((string) ($period->status ?? 'active'))) === 'active' ? 'active' : 'inactive';
        $requestedStatus = $request->input('status');
        $newStatus = in_array($requestedStatus, ['active', 'inactive'], true)
            ? $requestedStatus
            : ($oldStatus === 'active' ? 'inactive' : 'active');

        $period->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 'active' ? __('Active') : __('Inactive');

        $this->recordActivity(
            'project.status_changed',
            $period,
            "Mengubah status proyek {$project->project_code} (Period {$period->period_number}) menjadi " . ($newStatus === 'active' ? 'Aktif' : 'Tidak Aktif'),
            [
                'project_id' => $project->id,
                'project_code' => $project->project_code,
                'project_period_id' => $period->id,
                'period_number' => $period->period_number,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]
        );

        return redirect()
            ->back()
            ->with('success', __('Project :project (P:period) status updated to :status.', [
                'project' => $project->project_code,
                'period' => $period->period_number,
                'status' => $statusLabel,
            ]));
    }

    public function destroy(Request $request, Project $project)
    {
        if (!($this->getPermissions()['delete'] ?? false)) {
            abort(403, __('Only ADMIN and Auditor roles can delete projects.'));
        }

        $project->load('periods.documents.evidences');

        $projectId = $project->id;
        $projectCode = (string) ($project->project_code ?? '-');
        $customerName = (string) ($project->customer_name ?? '-');
        $periodIds = $project->periods->pluck('id')->all();
        $periodCount = count($periodIds);

        $filePaths = [];
        foreach ($project->periods as $period) {
            foreach ($period->documents as $doc) {
                foreach ($doc->evidences as $ev) {
                    if (!empty($ev->file_path)) {
                        $filePaths[] = $ev->file_path;
                    }
                }
            }
        }

        DB::transaction(function () use ($project, $projectId, $projectCode, $customerName, $periodIds, $periodCount) {
            $this->recordActivity(
                'project.deleted',
                $project,
                "Menghapus proyek {$projectCode} ({$customerName}) beserta {$periodCount} periode",
                [
                    'project_id' => $projectId,
                    'project_code' => $projectCode,
                    'customer_name' => $customerName,
                    'periods_count' => $periodCount,
                ]
            );

            if (!empty($periodIds)) {
                ProjectPeriodDocument::whereIn('project_period_id', $periodIds)
                    ->update(['current_evidence_id' => null]);
            }

            $project->delete();
        });

        foreach (array_unique($filePaths) as $path) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($path)) {
                    Storage::disk($disk)->delete($path);
                }
            }
        }

        $previousUrl = (string) url()->previous();
        $redirectToIndex = (bool) preg_match('#/projects/' . preg_quote((string) $projectId, '#') . '(/|$|\?)#', $previousUrl);

        $redirect = $redirectToIndex
            ? redirect()->route('projects.index')
            : redirect()->back();

        return $redirect->with('success', __('Project :project (:customer) deleted successfully.', [
            'project' => $projectCode,
            'customer' => $customerName,
        ]));
    }

    public function destroyPeriod(Project $project, ProjectPeriod $period)
    {
        return redirect()
            ->back()
            ->with('error', __('Project periods cannot be deleted. Please change the status to Inactive instead.'));
    }
}
