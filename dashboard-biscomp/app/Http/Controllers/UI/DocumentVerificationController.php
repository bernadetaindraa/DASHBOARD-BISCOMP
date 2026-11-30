<?php

namespace App\Http\Controllers\UI;

use App\Http\Controllers\Controller;
use App\Models\ProjectPeriodDocument;
use Illuminate\Http\Request;

class DocumentVerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->input('status', 'pending');
        if (!in_array($status, ['pending', 'verified', 'rejected', 'all'], true)) {
            $status = 'pending';
        }

        $unit = strtoupper(trim((string) $request->input('unit', '')));
        if (!in_array($unit, ['AMS', 'US', 'UO'], true)) {
            $unit = '';
        }

        $search = trim((string) $request->input('search', ''));
        $focusDocumentId = $request->filled('document') ? (int) $request->input('document') : null;

        // Jika datang dari notifikasi dokumen tertentu dan dokumen itu sudah tidak pending,
        // otomatis sesuaikan tab status agar dokumen tetap terlihat.
        if ($focusDocumentId && !$request->has('status')) {
            $focusedDoc = ProjectPeriodDocument::query()->find($focusDocumentId);
            if ($focusedDoc && in_array($focusedDoc->status, ['pending', 'verified', 'rejected'], true)) {
                $status = $focusedDoc->status;
            }
        }

        $counts = [
            'pending' => ProjectPeriodDocument::where('status', 'pending')->count(),
            'verified' => ProjectPeriodDocument::where('status', 'verified')->count(),
            'rejected' => ProjectPeriodDocument::where('status', 'rejected')->count(),
        ];

        $query = ProjectPeriodDocument::query()
            ->with([
                'documentType',
                'period.project',
                'period.amsUser',
                'currentEvidence.uploader.role',
                'currentEvidence.verifications.verifier',
            ])
            ->whereHas('period.project');

        if ($status === 'all') {
            $query->whereIn('status', ['pending', 'verified', 'rejected']);
        } else {
            $query->where('status', $status);
        }

        if ($unit !== '') {
            $query->whereHas('documentType', function ($q) use ($unit) {
                $q->where('responsible_unit_code', $unit);
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('period.project', function ($pq) use ($search) {
                    $pq->where('project_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('group_name', 'like', "%{$search}%");
                })
                    ->orWhereHas('documentType', function ($dq) use ($search) {
                        $dq->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%")
                            ->orWhere('responsible_unit_code', 'like', "%{$search}%");
                    })
                    ->orWhereHas('currentEvidence.uploader', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $documents = $query
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('verifications.index', compact(
            'documents',
            'counts',
            'status',
            'unit',
            'search',
            'focusDocumentId'
        ));
    }
}
