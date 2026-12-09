<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.partials.navbar', function ($view) {
            $user = auth()->user();
            $role = $user?->role?->code;
            $notifications = collect();
            $totalBadgeCount = 0;
            $pendingVerificationCount = 0;

            if ($user && $role) {
                $today = Carbon::today();
                $deadlineLimit = Carbon::today()->addDays(30)->toDateString();

                // 1. NOTIFIKASI UNTUK UI & ADMIN: Dokumen baru diunggah oleh UB (AMS), US, UO yang menunggu verifikasi
                if (in_array($role, ['UI', 'ADMIN'], true)) {
                    $pendingVerificationCount = (int) DB::table('project_period_documents')
                        ->where('status', 'pending')
                        ->count();

                    $totalBadgeCount += $pendingVerificationCount;

                    $pendingDocs = DB::table('project_period_documents as ppd')
                        ->join('document_types as dt', 'dt.id', '=', 'ppd.document_type_id')
                        ->join('project_periods as pp', 'pp.id', '=', 'ppd.project_period_id')
                        ->join('projects as p', 'p.id', '=', 'pp.project_id')
                        ->leftJoin('document_evidences as de', 'de.id', '=', 'ppd.current_evidence_id')
                        ->leftJoin('users as u', 'u.id', '=', 'de.uploaded_by')
                        ->where('ppd.status', 'pending')
                        ->select(
                            'ppd.id as doc_id',
                            'p.id as project_id',
                            'p.project_code',
                            'p.customer_name',
                            'pp.period_number',
                            'dt.name as doc_name',
                            'dt.responsible_unit_code as unit_code',
                            'u.name as uploader_name',
                            'de.uploaded_at',
                            'ppd.updated_at'
                        )
                        ->orderByDesc(DB::raw('COALESCE(de.uploaded_at, ppd.updated_at)'))
                        ->limit(10)
                        ->get();

                    foreach ($pendingDocs as $item) {
                        $isId = app()->getLocale() === 'id';
                        $when = $item->uploaded_at ?? $item->updated_at;
                        $timeText = $when ? Carbon::parse($when)->diffForHumans() : ($isId ? 'Baru saja' : 'Just now');
                        $uploaderText = $item->uploader_name
                            ? $item->uploader_name . ' (' . $item->unit_code . ')'
                            : 'Unit ' . $item->unit_code;

                        $notifications->push([
                            'type' => 'verify',
                            'icon' => 'bi-patch-check',
                            'color' => 'warning',
                            'title' => ($isId ? 'Verifikasi: ' : 'Verify: ') . $item->doc_name,
                            'message' => $item->project_code . ' (P' . $item->period_number . ') • ' . $item->customer_name,
                            'meta' => ($isId ? 'Diunggah oleh ' : 'Uploaded by ') . $uploaderText . ' • ' . $timeText,
                            'url' => route('verifications.index', ['document' => $item->doc_id]),
                        ]);
                    }
                }

                // 2. NOTIFIKASI UNTUK UB (AMS): Dokumen AMS yang ditolak UI atau belum diunggah mendekati deadline
                if (in_array($role, ['AMS', 'UB'], true)) {
                    $rejectedQuery = DB::table('project_period_documents as ppd')
                        ->join('document_types as dt', 'dt.id', '=', 'ppd.document_type_id')
                        ->join('project_periods as pp', 'pp.id', '=', 'ppd.project_period_id')
                        ->join('projects as p', 'p.id', '=', 'pp.project_id')
                        ->where('dt.responsible_unit_code', 'AMS')
                        ->where('ppd.status', 'rejected');

                    if ($role === 'AMS') {
                        $rejectedQuery->where('pp.ams_user_id', $user->id);
                    }

                    $rejectedDocs = $rejectedQuery
                        ->select(
                            'p.id as project_id',
                            'p.project_code',
                            'p.customer_name',
                            'pp.period_number',
                            'dt.name as doc_name',
                            'ppd.current_evidence_id',
                            'ppd.updated_at'
                        )
                        ->orderByDesc('ppd.updated_at')
                        ->limit(5)
                        ->get();

                    $latestNotes = $rejectedDocs->pluck('current_evidence_id')->filter()->isNotEmpty()
                        ? DB::table('document_verifications')
                            ->whereIn('document_evidence_id', $rejectedDocs->pluck('current_evidence_id')->filter())
                            ->orderByDesc('id')
                            ->get()
                            ->unique('document_evidence_id')
                            ->keyBy('document_evidence_id')
                        : collect();

                    foreach ($rejectedDocs as $item) {
                        $note = $item->current_evidence_id ? ($latestNotes->get($item->current_evidence_id)->notes ?? null) : null;
                        $notifications->push([
                            'type' => 'rejected',
                            'icon' => 'bi-x-circle',
                            'color' => 'danger',
                            'title' => __('Rejected by UI: :doc', ['doc' => $item->doc_name]),
                            'message' => $item->project_code . ' (P' . $item->period_number . ') • ' . $item->customer_name,
                            'meta' => $note
                                ? __('Notes: :note', ['note' => $note])
                                : __('Document re-upload required'),
                            'url' => route('projects.show', $item->project_id),
                        ]);
                    }

                    $amsQuery = DB::table('project_period_documents as ppd')
                        ->join('document_types as dt', 'dt.id', '=', 'ppd.document_type_id')
                        ->join('project_periods as pp', 'pp.id', '=', 'ppd.project_period_id')
                        ->join('projects as p', 'p.id', '=', 'pp.project_id')
                        ->where('dt.responsible_unit_code', 'AMS')
                        ->where('pp.status', 'active')
                        ->where('ppd.status', 'not_uploaded')
                        ->whereNotNull('pp.end_date')
                        ->whereDate('pp.end_date', '<=', $deadlineLimit);

                    if ($role === 'AMS') {
                        $amsQuery->where('pp.ams_user_id', $user->id);
                    }

                    $nearDeadlineRows = $amsQuery
                        ->select(
                            'p.id as project_id',
                            'p.project_code',
                            'p.customer_name',
                            'pp.period_number',
                            'pp.end_date',
                            DB::raw('COUNT(ppd.id) as missing_count')
                        )
                        ->groupBy('p.id', 'p.project_code', 'p.customer_name', 'pp.period_number', 'pp.end_date')
                        ->orderBy('pp.end_date')
                        ->limit(5)
                        ->get();

                    foreach ($nearDeadlineRows as $item) {
                        $endDate = Carbon::parse($item->end_date)->startOfDay();
                        $daysLeft = (int) $today->diffInDays($endDate, false);
                        $deadlineText = $daysLeft < 0
                            ? __(':days days overdue', ['days' => abs($daysLeft)])
                            : ($daysLeft === 0 ? __('Ends today') : __(':days days left', ['days' => $daysLeft]));

                        $notifications->push([
                            'type' => 'deadline',
                            'icon' => 'bi-cloud-arrow-up',
                            'color' => $daysLeft <= 7 ? 'danger' : 'primary',
                            'title' => __(':count AMS Documents Not Uploaded (:project)', [
                                'count' => $item->missing_count,
                                'project' => $item->project_code,
                            ]),
                            'message' => $item->customer_name . ' • ' . __('Period') . ' ' . $item->period_number,
                            'meta' => $deadlineText . ' (' . $endDate->translatedFormat('d M Y') . ')',
                            'url' => route('projects.show', $item->project_id),
                        ]);
                    }

                    $totalBadgeCount += $notifications->count();
                }

                // 3. NOTIFIKASI UNTUK US & UO: Dokumen unitnya yang ditolak UI atau belum diunggah
                if (in_array($role, ['US', 'UO'], true)) {
                    $unitRows = DB::table('project_period_documents as ppd')
                        ->join('document_types as dt', 'dt.id', '=', 'ppd.document_type_id')
                        ->join('project_periods as pp', 'pp.id', '=', 'ppd.project_period_id')
                        ->join('projects as p', 'p.id', '=', 'pp.project_id')
                        ->where('dt.responsible_unit_code', $role)
                        ->where('pp.status', 'active')
                        ->whereIn('ppd.status', ['not_uploaded', 'rejected'])
                        ->select(
                            'p.id as project_id',
                            'p.project_code',
                            'p.customer_name',
                            'pp.period_number',
                            'pp.end_date',
                            'dt.name as doc_name',
                            'ppd.status',
                            'ppd.current_evidence_id'
                        )
                        ->orderByRaw("CASE WHEN ppd.status = 'rejected' THEN 0 ELSE 1 END")
                        ->orderByRaw('CASE WHEN pp.end_date IS NULL THEN 1 ELSE 0 END, pp.end_date ASC')
                        ->limit(8)
                        ->get();

                    $rejectedEvIds = $unitRows->where('status', 'rejected')->pluck('current_evidence_id')->filter();
                    $unitNotes = $rejectedEvIds->isNotEmpty()
                        ? DB::table('document_verifications')
                            ->whereIn('document_evidence_id', $rejectedEvIds)
                            ->orderByDesc('id')
                            ->get()
                            ->unique('document_evidence_id')
                            ->keyBy('document_evidence_id')
                        : collect();

                    foreach ($unitRows as $item) {
                        $isRejected = $item->status === 'rejected';
                        $note = $isRejected && $item->current_evidence_id
                            ? ($unitNotes->get($item->current_evidence_id)->notes ?? null)
                            : null;

                        $meta = $isRejected
                            ? ($note ? __('UI Notes: :note', ['note' => $note]) : __('Rejected by UI — re-upload required'))
                            : ($item->end_date ? __('Ends :date', ['date' => Carbon::parse($item->end_date)->translatedFormat('d M Y')]) : __('Unit :unit', ['unit' => $role]));

                        $notifications->push([
                            'type' => 'unit_doc',
                            'icon' => $isRejected ? 'bi-x-circle' : 'bi-cloud-arrow-up',
                            'color' => $isRejected ? 'danger' : 'warning',
                            'title' => ($isRejected ? __('Rejected by UI') : __('Upload Required')) . ' (' . $role . '): ' . $item->doc_name,
                            'message' => $item->project_code . ' (P' . $item->period_number . ') • ' . $item->customer_name,
                            'meta' => $meta,
                            'url' => route('projects.show', $item->project_id),
                        ]);
                    }

                    $totalBadgeCount += $notifications->count();
                }

                // 4. NOTIFIKASI UNTUK AUDITOR & RISK
                if (in_array($role, ['Auditor', 'Risk'], true)) {
                    $riskRows = DB::table('project_period_documents as ppd')
                        ->join('document_types as dt', 'dt.id', '=', 'ppd.document_type_id')
                        ->join('project_periods as pp', 'pp.id', '=', 'ppd.project_period_id')
                        ->join('projects as p', 'p.id', '=', 'pp.project_id')
                        ->where('pp.status', 'active')
                        ->where(function ($q) use ($deadlineLimit) {
                            $q->where('ppd.status', 'rejected')
                                ->orWhere(function ($sub) use ($deadlineLimit) {
                                    $sub->where('ppd.status', '!=', 'verified')
                                        ->whereNotNull('pp.end_date')
                                        ->whereDate('pp.end_date', '<=', $deadlineLimit);
                                });
                        })
                        ->select(
                            'p.id as project_id',
                            'p.project_code',
                            'p.customer_name',
                            'pp.period_number',
                            'dt.name as doc_name',
                            'ppd.status'
                        )
                        ->orderByRaw("CASE WHEN ppd.status = 'rejected' THEN 0 ELSE 1 END")
                        ->orderBy('pp.end_date')
                        ->limit(8)
                        ->get();

                    foreach ($riskRows as $item) {
                        $statusLabel = match ($item->status) {
                            'rejected' => __('Rejected'),
                            'pending' => __('Pending'),
                            'not_uploaded' => __('Not Uploaded'),
                            default => __(ucfirst(str_replace('_', ' ', (string) $item->status))),
                        };
                        $notifications->push([
                            'type' => 'risk',
                            'icon' => 'bi-shield-exclamation',
                            'color' => $item->status === 'rejected' ? 'danger' : 'warning',
                            'title' => $item->doc_name . ' (' . $statusLabel . ')',
                            'message' => $item->project_code . ' (P' . $item->period_number . ') • ' . $item->customer_name,
                            'meta' => __('Compliance attention required'),
                            'url' => route('projects.show', $item->project_id),
                        ]);
                    }

                    $totalBadgeCount += $notifications->count();
                }
            }

            $view->with([
                'navbarNotifications' => $notifications->take(10)->values(),
                'navbarNotificationCount' => $totalBadgeCount,
                'navbarPendingVerificationCount' => $pendingVerificationCount,
                'navbarRoleCode' => $role,
            ]);
        });
    }
}
