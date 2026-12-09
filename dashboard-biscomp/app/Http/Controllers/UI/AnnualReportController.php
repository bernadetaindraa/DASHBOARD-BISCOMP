<?php

namespace App\Http\Controllers\UI;

use App\Http\Controllers\Controller;
use App\Models\ProjectPeriod;
use App\Models\User;
use App\Services\AnnualComplianceReportExporter;
use Illuminate\Http\Request;

class AnnualReportController extends Controller
{
    public function export(Request $request, AnnualComplianceReportExporter $exporter)
    {
        $yearParam = trim((string) $request->input('year', ''));
        $groupParam = trim((string) $request->input('group', ''));
        $amsParam = trim((string) $request->input('ams_user_id', ''));

        $query = ProjectPeriod::with([
            'project',
            'amsUser',
            'documents.documentType',
            'documents.currentEvidence.uploader',
            'documents.currentEvidence.verifications.verifier',
        ]);

        if ($yearParam !== '' && strtolower($yearParam) !== 'all') {
            $query->where('year_entered', (int) $yearParam);
        }

        if ($groupParam !== '') {
            $query->whereHas('project', function ($q) use ($groupParam) {
                $q->where('group_name', $groupParam);
            });
        }

        if ($amsParam !== '') {
            if ($amsParam === 'unassigned') {
                $query->whereNull('ams_user_id');
            } else {
                $query->where('ams_user_id', (int) $amsParam);
            }
        }

        $periods = $query
            ->orderByDesc('year_entered')
            ->orderBy('start_date')
            ->orderBy('id')
            ->get();

        $amsLabel = __('All AMS');
        if ($amsParam === 'unassigned') {
            $amsLabel = __('Unassigned');
        } elseif ($amsParam !== '') {
            $amsLabel = User::find((int) $amsParam)?->name ?? __('All AMS');
        }

        $yearLabel = ($yearParam !== '' && strtolower($yearParam) !== 'all')
            ? $yearParam
            : __('All Years');

        $tmpPath = $exporter->generate($periods, [
            'year_label' => $yearLabel,
            'group_label' => $groupParam !== '' ? $groupParam : __('All Groups'),
            'ams_label' => $amsLabel,
            'generated_by' => auth()->user()?->name ?? 'UI',
        ]);

        $yearSlug = ($yearParam !== '' && strtolower($yearParam) !== 'all')
            ? preg_replace('/[^0-9]/', '', $yearParam)
            : 'all-years';

        $filename = "rekap-tahunan-compliance-{$yearSlug}-" . now()->format('Y-m-d') . '.xlsx';

        return response()->download($tmpPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
