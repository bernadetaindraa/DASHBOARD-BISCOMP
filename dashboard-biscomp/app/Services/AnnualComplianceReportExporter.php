<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class AnnualComplianceReportExporter
{
    public const MANDATORY_DOCS = [
        'PROPOSAL' => ['name' => 'Proposal', 'unit' => 'AMS'],
        'GI' => ['name' => 'General Information', 'unit' => 'AMS'],
        'RR' => ['name' => 'Risk Register', 'unit' => 'AMS'],
        'PA' => ['name' => 'Profitability Analysis', 'unit' => 'AMS'],
        'PI' => ['name' => 'Project Information', 'unit' => 'AMS'],
        'KONTRAK' => ['name' => 'Contract', 'unit' => 'US'],
        'BOQ' => ['name' => 'Material / BoQ', 'unit' => 'UO'],
    ];

    /**
     * Generate multi-sheet native Excel (.xlsx) annual compliance recap.
     */
    public function generate(Collection $periods, array $meta = []): string
    {
        $yearLabel = (string) ($meta['year_label'] ?? __('All Years'));
        $groupLabel = (string) ($meta['group_label'] ?? __('All Groups'));
        $amsLabel = (string) ($meta['ams_label'] ?? __('All AMS'));
        $generatedBy = (string) ($meta['generated_by'] ?? (auth()->user()?->name ?? 'UI'));
        $generatedAt = now()->format('d M Y H:i');

        $prepared = $this->prepareDataset($periods);

        $summaryResult = $this->buildExecutiveSummarySheet($prepared, $yearLabel, $groupLabel, $amsLabel, $generatedBy, $generatedAt);
        $sheet1Xml = $summaryResult['xml'];
        $chartRefs = $summaryResult['chart_refs'];

        $sheet2Xml = $this->buildAllProjectsSheet($prepared, $yearLabel, $generatedAt);
        $sheet3Xml = $this->buildDocumentsDetailSheet($prepared, $yearLabel, $generatedAt);
        $sheet4Xml = $this->buildAmsRecapSheet($prepared, $yearLabel, $generatedAt);

        $chart1Xml = $this->buildMonthlyRecapChartXml($prepared, $chartRefs, $yearLabel);
        $chart2Xml = $this->buildSevenDocsChartXml($prepared, $chartRefs, $yearLabel);
        $drawing1Xml = $this->buildSummaryDrawingXml();

        $tmpBase = tempnam(sys_get_temp_dir(), 'biscomp_annual_');
        $tmpPath = $tmpBase . '.xlsx';
        @unlink($tmpBase);

        $zip = new \ZipArchive();
        if ($zip->open($tmpPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Failed to generate annual Excel report.');
        }

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->buildRootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->buildWorkbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->buildWorkbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->buildStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);
        $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', $this->buildSheet1RelsXml());
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2Xml);
        $zip->addFromString('xl/worksheets/sheet3.xml', $sheet3Xml);
        $zip->addFromString('xl/worksheets/sheet4.xml', $sheet4Xml);
        $zip->addFromString('xl/drawings/drawing1.xml', $drawing1Xml);
        $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', $this->buildDrawing1RelsXml());
        $zip->addFromString('xl/charts/chart1.xml', $chart1Xml);
        $zip->addFromString('xl/charts/chart2.xml', $chart2Xml);
        $zip->close();

        return $tmpPath;
    }

    private function prepareDataset(Collection $periods): array
    {
        $docCodes = array_keys(self::MANDATORY_DOCS);

        $projectRows = [];
        $docDetailRows = [];

        $docStats = [];
        foreach (self::MANDATORY_DOCS as $code => $info) {
            $docStats[$code] = [
                'code' => $code,
                'name' => $info['name'],
                'unit' => $info['unit'],
                'total' => 0,
                'verified' => 0,
                'pending' => 0,
                'rejected' => 0,
                'not_uploaded' => 0,
                'leadtime_sum' => 0,
                'leadtime_count' => 0,
            ];
        }

        $monthlyStats = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyStats[$m] = [
                'label' => Carbon::createFromDate(2026, $m, 1)->translatedFormat('F'),
                'periods' => 0,
                'complete' => 0,
                'total_docs' => 0,
                'verified_docs' => 0,
            ];
        }
        $monthlyStats[0] = [
            'label' => __('No Start Date'),
            'periods' => 0,
            'complete' => 0,
            'total_docs' => 0,
            'verified_docs' => 0,
        ];

        $amsStats = [];
        $uniqueProjectIds = [];
        $groupCustomers = [];
        $nonGroupCustomers = [];
        $gaPeriodCount = 0;
        $ngaPeriodCount = 0;
        $activePeriods = 0;
        $inactivePeriods = 0;
        $completePeriods = 0;
        $incompletePeriods = 0;

        foreach ($periods as $period) {
            $project = $period->project;
            $projectId = (int) ($period->project_id ?? 0);
            if ($projectId > 0) {
                $uniqueProjectIds[$projectId] = true;
            }

            $projectCode = (string) ($project?->project_code ?? '-');
            $customerName = (string) ($project?->customer_name ?? '-');
            $groupRaw = trim((string) ($project?->group_name ?? ''));
            $groupDisplay = $groupRaw !== '' ? $groupRaw : '-';
            $isGa = strtoupper($groupRaw) === 'GA' || str_contains(strtoupper($groupRaw), 'GROUP') && !str_contains(strtoupper($groupRaw), 'NON') && strtoupper($groupRaw) !== 'NGA';

            if ($isGa) {
                $gaPeriodCount++;
                $groupCustomers[mb_strtolower(trim($customerName))] = true;
            } else {
                $ngaPeriodCount++;
                $nonGroupCustomers[mb_strtolower(trim($customerName))] = true;
            }

            $periodStatus = strtolower((string) ($period->status ?? 'active'));
            if ($periodStatus === 'active') {
                $activePeriods++;
            } else {
                $inactivePeriods++;
            }

            $amsKey = $period->ams_user_id ? (string) $period->ams_user_id : 'unassigned';
            $amsName = (string) ($period->amsUser?->name ?? __('Unassigned'));

            if (!isset($amsStats[$amsKey])) {
                $amsStats[$amsKey] = [
                    'name' => $amsName,
                    'periods' => 0,
                    'complete' => 0,
                    'incomplete' => 0,
                    'total_docs' => 0,
                    'verified' => 0,
                    'pending' => 0,
                    'rejected' => 0,
                    'not_uploaded' => 0,
                ];
            }

            $startDateCarbon = $period->start_date ? Carbon::parse($period->start_date) : null;
            $endDateCarbon = $period->end_date ? Carbon::parse($period->end_date) : null;
            $startDateStr = $startDateCarbon ? $startDateCarbon->format('Y-m-d') : '-';
            $endDateStr = $endDateCarbon ? $endDateCarbon->format('Y-m-d') : '-';

            $docsByCode = $period->documents->keyBy(
                fn ($d) => strtoupper((string) ($d->documentType?->code ?? ''))
            );

            $docStatuses = [];
            $docDetailsByCode = [];
            $rowLeadTimeSum = 0;
            $rowLeadTimeCount = 0;
            $pVerified = 0;
            $pPending = 0;
            $pRejected = 0;
            $pNotUploaded = 0;

            foreach ($docCodes as $code) {
                $doc = $docsByCode->get($code);
                $status = (string) ($doc?->status ?? 'not_uploaded');
                if (!in_array($status, ['verified', 'pending', 'rejected', 'not_uploaded'], true)) {
                    $status = 'not_uploaded';
                }

                $docStatuses[$code] = $status;
                $docStats[$code]['total']++;
                $docStats[$code][$status]++;

                if ($status === 'verified') {
                    $pVerified++;
                } elseif ($status === 'pending') {
                    $pPending++;
                } elseif ($status === 'rejected') {
                    $pRejected++;
                } else {
                    $pNotUploaded++;
                }

                $evidence = $doc?->currentEvidence;
                $docLink = '-';
                if ($evidence) {
                    if (!empty($evidence->external_url)) {
                        $docLink = (string) $evidence->external_url;
                    } elseif (!empty($evidence->original_file_name)) {
                        $docLink = (string) $evidence->original_file_name;
                    } elseif (!empty($evidence->file_path)) {
                        $docLink = basename((string) $evidence->file_path);
                    }
                }

                $uploaderName = (string) ($evidence?->uploader?->name ?? '-');

                $uploadDateCarbon = null;
                if (!empty($doc?->completed_at)) {
                    $uploadDateCarbon = Carbon::parse($doc->completed_at);
                } elseif (!empty($evidence?->uploaded_at)) {
                    $uploadDateCarbon = Carbon::parse($evidence->uploaded_at);
                }
                $uploadDateStr = $uploadDateCarbon ? $uploadDateCarbon->format('Y-m-d') : '-';

                $leadTimeDays = null;
                if ($startDateCarbon && $uploadDateCarbon) {
                    $leadTimeDays = (int) $startDateCarbon->copy()->startOfDay()
                        ->diffInDays($uploadDateCarbon->copy()->startOfDay(), false);
                    $docStats[$code]['leadtime_sum'] += $leadTimeDays;
                    $docStats[$code]['leadtime_count']++;
                    $rowLeadTimeSum += $leadTimeDays;
                    $rowLeadTimeCount++;
                }

                $latestVerification = $evidence?->verifications?->sortByDesc('id')->first();
                $verifiedBy = (string) ($latestVerification?->verifier?->name ?? '-');
                $verifiedAtStr = $latestVerification?->verified_at
                    ? Carbon::parse($latestVerification->verified_at)->format('Y-m-d H:i')
                    : '-';
                $notes = trim((string) ($latestVerification?->notes ?? ''));

                $docDetailsByCode[$code] = [
                    'status' => $status,
                    'link' => $docLink,
                    'upload_date' => $uploadDateStr,
                    'lead_time' => $leadTimeDays,
                    'uploaded_by' => $uploaderName,
                    'verified_by' => $verifiedBy,
                    'verified_at' => $verifiedAtStr,
                    'notes' => $notes !== '' ? $notes : '-',
                ];

                $docDetailRows[] = [
                    'project_code' => $projectCode,
                    'customer_name' => $customerName,
                    'group_name' => $groupDisplay,
                    'period_label' => 'P' . $period->period_number,
                    'year_entered' => (int) ($period->year_entered ?? 0),
                    'ams_name' => $amsName,
                    'start_date' => $startDateStr,
                    'doc_code' => $code,
                    'doc_name' => (string) ($doc?->documentType?->name ?? self::MANDATORY_DOCS[$code]['name']),
                    'unit' => (string) ($doc?->documentType?->responsible_unit_code ?? self::MANDATORY_DOCS[$code]['unit']),
                    'status' => $status,
                    'file_name' => $docLink,
                    'uploaded_by' => $uploaderName,
                    'upload_date' => $uploadDateStr,
                    'lead_time' => $leadTimeDays,
                    'verified_by' => $verifiedBy,
                    'verified_at' => $verifiedAtStr,
                    'notes' => $notes !== '' ? $notes : '-',
                ];
            }

            $totalMandatory = count($docCodes);
            $complianceRatio = $totalMandatory > 0 ? ($pVerified / $totalMandatory) : 0.0;
            $isComplete = $pVerified >= $totalMandatory;

            if ($isComplete) {
                $completePeriods++;
            } else {
                $incompletePeriods++;
            }

            $amsStats[$amsKey]['periods']++;
            $amsStats[$amsKey][$isComplete ? 'complete' : 'incomplete']++;
            $amsStats[$amsKey]['total_docs'] += $totalMandatory;
            $amsStats[$amsKey]['verified'] += $pVerified;
            $amsStats[$amsKey]['pending'] += $pPending;
            $amsStats[$amsKey]['rejected'] += $pRejected;
            $amsStats[$amsKey]['not_uploaded'] += $pNotUploaded;

            $monthKey = $startDateCarbon ? (int) $startDateCarbon->month : 0;
            $monthlyStats[$monthKey]['periods']++;
            if ($isComplete) {
                $monthlyStats[$monthKey]['complete']++;
            }
            $monthlyStats[$monthKey]['total_docs'] += $totalMandatory;
            $monthlyStats[$monthKey]['verified_docs'] += $pVerified;

            $projectRows[] = [
                'project_code' => $projectCode,
                'customer_name' => $customerName,
                'group_name' => $groupDisplay,
                'period_label' => 'P' . $period->period_number,
                'year_entered' => (int) ($period->year_entered ?? 0),
                'project_status' => ucfirst($periodStatus),
                'ams_name' => $amsName,
                'start_date' => $startDateStr,
                'end_date' => $endDateStr,
                'docs' => $docStatuses,
                'doc_details' => $docDetailsByCode,
                'total_lead_time' => $rowLeadTimeCount > 0 ? $rowLeadTimeSum : null,
                'avg_lead_time' => $rowLeadTimeCount > 0 ? round($rowLeadTimeSum / $rowLeadTimeCount, 1) : null,
                'verified' => $pVerified,
                'pending' => $pPending,
                'rejected' => $pRejected,
                'not_uploaded' => $pNotUploaded,
                'compliance_ratio' => round($complianceRatio, 6),
                'completeness' => $isComplete ? __('Complete') : __('Incomplete'),
                'created_at' => $project?->created_at ? Carbon::parse($project->created_at)->format('Y-m-d') : '-',
                'updated_at' => $period->updated_at ? Carbon::parse($period->updated_at)->format('Y-m-d') : '-',
            ];
        }

        // Urutkan AMS berdasarkan jumlah periode terbanyak lalu abjad
        uasort($amsStats, static function ($a, $b) {
            $cmp = $b['periods'] <=> $a['periods'];
            return $cmp !== 0 ? $cmp : strcmp($a['name'], $b['name']);
        });

        $totalDocsAll = array_sum(array_column($docStats, 'total'));
        $totalVerifiedAll = array_sum(array_column($docStats, 'verified'));
        $totalPendingAll = array_sum(array_column($docStats, 'pending'));
        $totalRejectedAll = array_sum(array_column($docStats, 'rejected'));
        $totalNotUploadedAll = array_sum(array_column($docStats, 'not_uploaded'));

        return [
            'summary' => [
                'unique_projects' => count($uniqueProjectIds),
                'total_periods' => $periods->count(),
                'active_periods' => $activePeriods,
                'inactive_periods' => $inactivePeriods,
                'complete_periods' => $completePeriods,
                'incomplete_periods' => $incompletePeriods,
                'ga_periods' => $gaPeriodCount,
                'nga_periods' => $ngaPeriodCount,
                'ga_customers' => count($groupCustomers),
                'nga_customers' => count($nonGroupCustomers),
                'total_docs' => $totalDocsAll,
                'verified_docs' => $totalVerifiedAll,
                'pending_docs' => $totalPendingAll,
                'rejected_docs' => $totalRejectedAll,
                'not_uploaded_docs' => $totalNotUploadedAll,
                'overall_compliance' => $totalDocsAll > 0 ? round($totalVerifiedAll / $totalDocsAll, 6) : 0.0,
            ],
            'doc_stats' => array_values($docStats),
            'monthly_stats' => $monthlyStats,
            'ams_stats' => array_values($amsStats),
            'project_rows' => $projectRows,
            'doc_detail_rows' => $docDetailRows,
        ];
    }

    private function buildExecutiveSummarySheet(
        array $data,
        string $yearLabel,
        string $groupLabel,
        string $amsLabel,
        string $generatedBy,
        string $generatedAt
    ): array {
        $s = $data['summary'];
        $rowsXml = '';
        $merges = [];

        // Banner Title
        $rowsXml .= '<row r="1" ht="28" customHeight="1">' . $this->strCell('A1', __('ANNUAL BUSINESS COMPLIANCE RECAP REPORT'), 1) . '</row>';
        $merges[] = 'A1:K1';

        $metaLine = __('Year') . ': ' . $yearLabel
            . '  |  ' . __('Group') . ': ' . $groupLabel
            . '  |  ' . __('AMS') . ': ' . $amsLabel
            . '  |  ' . __('Generated By') . ': ' . $generatedBy . ' (UI)'
            . '  |  ' . $generatedAt;
        $rowsXml .= '<row r="2" ht="19" customHeight="1">' . $this->strCell('A2', $metaLine, 2) . '</row>';
        $merges[] = 'A2:K2';
        $rowsXml .= '<row r="3" ht="10" customHeight="1"/>';

        // Section 1: KPI Overview
        $rowsXml .= '<row r="4" ht="22" customHeight="1">' . $this->strCell('A4', '1. ' . __('Executive KPI Overview'), 3) . '</row>';
        $merges[] = 'A4:K4';

        $kpiHeaders = [
            'A' => [__('Metric'), 4],
            'B' => [__('Value'), 5],
            'D' => [__('Document Summary'), 4],
            'E' => [__('Count'), 5],
            'G' => [__('Customer Category'), 4],
            'H' => [__('Unique Customers'), 5],
            'I' => [__('Project Periods'), 5],
        ];
        $rowsXml .= '<row r="5" ht="22" customHeight="1">';
        foreach ($kpiHeaders as $col => [$label, $style]) {
            $rowsXml .= $this->strCell($col . '5', $label, $style);
        }
        $rowsXml .= '</row>';

        $kpiRows = [
            [__('Total Unique Projects'), $s['unique_projects'], 7, __('Total Mandatory Documents'), $s['total_docs'], 7, 'Group (GA)', $s['ga_customers'], $s['ga_periods']],
            [__('Total Project Periods'), $s['total_periods'], 7, __('Verified'), $s['verified_docs'], 12, 'Non Group (NGA)', $s['nga_customers'], $s['nga_periods']],
            [__('Active Periods'), $s['active_periods'], 7, __('Pending'), $s['pending_docs'], 13, __('Total'), $s['ga_customers'] + $s['nga_customers'], $s['total_periods']],
            [__('Inactive Periods'), $s['inactive_periods'], 7, __('Rejected'), $s['rejected_docs'], 14, null, null, null],
            [__('Complete Projects (100%)'), $s['complete_periods'], 12, __('Not Uploaded'), $s['not_uploaded_docs'], 15, null, null, null],
            [__('Incomplete Projects'), $s['incomplete_periods'], 14, __('Overall Compliance (%)'), $s['overall_compliance'], 8, null, null, null],
        ];

        $r = 6;
        foreach ($kpiRows as $idx => $kr) {
            $rowsXml .= '<row r="' . $r . '" ht="20" customHeight="1">'
                . $this->strCell('A' . $r, $kr[0], 6)
                . $this->numCell('B' . $r, $kr[1], $kr[2])
                . $this->strCell('D' . $r, $kr[3], 6)
                . $this->numCell('E' . $r, $kr[4], $kr[5]);

            if ($kr[6] !== null) {
                $isTotalRow = $idx === 2;
                $rowsXml .= $this->strCell('G' . $r, $kr[6], $isTotalRow ? 9 : 6)
                    . $this->numCell('H' . $r, $kr[7], $isTotalRow ? 10 : 7)
                    . $this->numCell('I' . $r, $kr[8], $isTotalRow ? 10 : 7);
            }
            $rowsXml .= '</row>';
            $r++;
        }

        $r++;
        $rowsXml .= '<row r="' . $r . '" ht="10" customHeight="1"/>';
        $r++;

        // Section 2: 7 Mandatory Documents Recap
        $rowsXml .= '<row r="' . $r . '" ht="22" customHeight="1">' . $this->strCell('A' . $r, '2. ' . __('Recap by 7 Mandatory Documents'), 3) . '</row>';
        $merges[] = 'A' . $r . ':K' . $r;
        $r++;

        $docHeaders = [
            'A' => [__('No'), 5],
            'B' => [__('Code'), 5],
            'C' => [__('Document Name'), 4],
            'D' => [__('Unit'), 5],
            'E' => [__('Total'), 5],
            'F' => [__('Verified'), 5],
            'G' => [__('Pending'), 5],
            'H' => [__('Rejected'), 5],
            'I' => [__('Not Uploaded'), 5],
            'J' => [__('Compliance (%)'), 5],
            'K' => [__('Avg Lead Time (Days)'), 5],
        ];
        $docHeaderRow = $r;
        $rowsXml .= '<row r="' . $r . '" ht="24" customHeight="1">';
        foreach ($docHeaders as $col => [$label, $style]) {
            $rowsXml .= $this->strCell($col . $r, $label, $style);
        }
        $rowsXml .= '</row>';
        $r++;

        $docStartRow = $r;
        $sumTotal = 0;
        $sumVer = 0;
        $sumPen = 0;
        $sumRej = 0;
        $sumNot = 0;
        $sumLtDays = 0;
        $sumLtCount = 0;

        foreach ($data['doc_stats'] as $i => $ds) {
            $pct = $ds['total'] > 0 ? round($ds['verified'] / $ds['total'], 6) : 0.0;
            $avgLt = $ds['leadtime_count'] > 0 ? round($ds['leadtime_sum'] / $ds['leadtime_count'], 1) : null;

            $sumTotal += $ds['total'];
            $sumVer += $ds['verified'];
            $sumPen += $ds['pending'];
            $sumRej += $ds['rejected'];
            $sumNot += $ds['not_uploaded'];
            $sumLtDays += $ds['leadtime_sum'];
            $sumLtCount += $ds['leadtime_count'];

            $rowsXml .= '<row r="' . $r . '" ht="20" customHeight="1">'
                . $this->numCell('A' . $r, $i + 1, 7)
                . $this->strCell('B' . $r, $ds['code'], 16)
                . $this->strCell('C' . $r, $ds['name'], 6)
                . $this->strCell('D' . $r, $ds['unit'], 16)
                . $this->numCell('E' . $r, $ds['total'], 7)
                . $this->numCell('F' . $r, $ds['verified'], 12)
                . $this->numCell('G' . $r, $ds['pending'], 13)
                . $this->numCell('H' . $r, $ds['rejected'], 14)
                . $this->numCell('I' . $r, $ds['not_uploaded'], 15)
                . $this->numCell('J' . $r, $pct, 8)
                . ($avgLt !== null ? $this->numCell('K' . $r, $avgLt, 17) : $this->strCell('K' . $r, '-', 16))
                . '</row>';
            $r++;
        }
        $docEndRow = $r - 1;

        $overallDocPct = $sumTotal > 0 ? round($sumVer / $sumTotal, 6) : 0.0;
        $overallAvgLt = $sumLtCount > 0 ? round($sumLtDays / $sumLtCount, 1) : null;

        $rowsXml .= '<row r="' . $r . '" ht="22" customHeight="1">'
            . $this->strCell('A' . $r, '', 9)
            . $this->strCell('B' . $r, '', 9)
            . $this->strCell('C' . $r, __('Total / Average'), 9)
            . $this->strCell('D' . $r, '-', 10)
            . $this->numCell('E' . $r, $sumTotal, 10)
            . $this->numCell('F' . $r, $sumVer, 10)
            . $this->numCell('G' . $r, $sumPen, 10)
            . $this->numCell('H' . $r, $sumRej, 10)
            . $this->numCell('I' . $r, $sumNot, 10)
            . $this->numCell('J' . $r, $overallDocPct, 11)
            . ($overallAvgLt !== null ? $this->numCell('K' . $r, $overallAvgLt, 18) : $this->strCell('K' . $r, '-', 10))
            . '</row>';
        $r += 2;

        // Section 3: Monthly Breakdown (Jan - Dec)
        $rowsXml .= '<row r="' . $r . '" ht="22" customHeight="1">' . $this->strCell('A' . $r, '3. ' . __('Monthly Recap (by Start Date)'), 3) . '</row>';
        $merges[] = 'A' . $r . ':G' . $r;
        $r++;

        $monthHeaders = [
            'A' => [__('No'), 5],
            'B' => [__('Month'), 4],
            'C' => [__('Project Periods'), 5],
            'D' => [__('Complete (100%)'), 5],
            'E' => [__('Total Documents'), 5],
            'F' => [__('Verified Documents'), 5],
            'G' => [__('Compliance (%)'), 5],
        ];
        $monthHeaderRow = $r;
        $rowsXml .= '<row r="' . $r . '" ht="24" customHeight="1">';
        foreach ($monthHeaders as $col => [$label, $style]) {
            $rowsXml .= $this->strCell($col . $r, $label, $style);
        }
        $rowsXml .= '</row>';
        $r++;

        $monthStartRow = $r;
        $mIdx = 1;
        for ($m = 1; $m <= 12; $m++) {
            $ms = $data['monthly_stats'][$m];
            $mPct = $ms['total_docs'] > 0 ? round($ms['verified_docs'] / $ms['total_docs'], 6) : 0.0;
            $rowsXml .= '<row r="' . $r . '" ht="20" customHeight="1">'
                . $this->numCell('A' . $r, $mIdx++, 7)
                . $this->strCell('B' . $r, $ms['label'], 6)
                . $this->numCell('C' . $r, $ms['periods'], 7)
                . $this->numCell('D' . $r, $ms['complete'], 7)
                . $this->numCell('E' . $r, $ms['total_docs'], 7)
                . $this->numCell('F' . $r, $ms['verified_docs'], 12)
                . $this->numCell('G' . $r, $mPct, 8)
                . '</row>';
            $r++;
        }
        $monthEndRow = $r - 1;

        if ($data['monthly_stats'][0]['periods'] > 0) {
            $ms = $data['monthly_stats'][0];
            $mPct = $ms['total_docs'] > 0 ? round($ms['verified_docs'] / $ms['total_docs'], 6) : 0.0;
            $rowsXml .= '<row r="' . $r . '" ht="20" customHeight="1">'
                . $this->numCell('A' . $r, $mIdx, 7)
                . $this->strCell('B' . $r, $ms['label'], 6)
                . $this->numCell('C' . $r, $ms['periods'], 7)
                . $this->numCell('D' . $r, $ms['complete'], 7)
                . $this->numCell('E' . $r, $ms['total_docs'], 7)
                . $this->numCell('F' . $r, $ms['verified_docs'], 12)
                . $this->numCell('G' . $r, $mPct, 8)
                . '</row>';
            $r++;
        }

        $cols = [
            1 => 26,
            2 => 18,
            3 => 26,
            4 => 26,
            5 => 16,
            6 => 14,
            7 => 20,
            8 => 18,
            9 => 16,
            10 => 16,
            11 => 20,
        ];

        return [
            'xml' => $this->wrapWorksheetXml($rowsXml, $cols, $merges, null, null, 'rId1'),
            'chart_refs' => [
                'doc_header_row' => $docHeaderRow,
                'doc_start_row' => $docStartRow,
                'doc_end_row' => $docEndRow,
                'month_header_row' => $monthHeaderRow,
                'month_start_row' => $monthStartRow,
                'month_end_row' => $monthEndRow,
            ],
        ];
    }

    private function buildAllProjectsSheet(array $data, string $yearLabel, string $generatedAt): string
    {
        $rowsXml = '';
        $merges = ['A1:Y1', 'A2:Y2'];

        $rowsXml .= '<row r="1" ht="26" customHeight="1">' . $this->strCell('A1', __('ALL PROJECTS & 7 MANDATORY DOCUMENTS RECAP'), 1) . '</row>';
        $rowsXml .= '<row r="2" ht="18" customHeight="1">' . $this->strCell('A2', __('Year') . ': ' . $yearLabel . '  |  ' . __('Total Project Periods') . ': ' . count($data['project_rows']) . '  |  ' . $generatedAt, 2) . '</row>';
        $rowsXml .= '<row r="3" ht="8" customHeight="1"/>';

        $headers = [
            ['No', 5],
            [__('Project Code'), 4],
            [__('Customer Name'), 4],
            [__('Group'), 5],
            [__('Period'), 5],
            [__('Year Entered'), 5],
            [__('Project Status'), 5],
            [__('AMS PIC'), 4],
            [__('Start Date'), 5],
            [__('End Date'), 5],
            ['Proposal', 5],
            ['GI', 5],
            ['RR', 5],
            ['PA', 5],
            ['PI', 5],
            [__('Contract'), 5],
            ['BoQ', 5],
            [__('Verified'), 5],
            [__('Pending'), 5],
            [__('Rejected'), 5],
            [__('Not Uploaded'), 5],
            [__('Compliance (%)'), 5],
            [__('Completeness'), 5],
            [__('Created'), 5],
            [__('Last Updated'), 5],
        ];

        $rowsXml .= '<row r="4" ht="26" customHeight="1">';
        foreach ($headers as $idx => [$label, $style]) {
            $col = $this->colLetter($idx + 1);
            $rowsXml .= $this->strCell($col . '4', $label, $style);
        }
        $rowsXml .= '</row>';

        $r = 5;
        $sumVer = 0;
        $sumPen = 0;
        $sumRej = 0;
        $sumNot = 0;
        $sumPct = 0.0;

        foreach ($data['project_rows'] as $i => $pr) {
            $sumVer += $pr['verified'];
            $sumPen += $pr['pending'];
            $sumRej += $pr['rejected'];
            $sumNot += $pr['not_uploaded'];
            $sumPct += $pr['compliance_ratio'];

            $rowCells = ''
                . $this->numCell('A' . $r, $i + 1, 7)
                . $this->strCell('B' . $r, $pr['project_code'], 19)
                . $this->strCell('C' . $r, $pr['customer_name'], 6)
                . $this->strCell('D' . $r, $pr['group_name'], 16)
                . $this->strCell('E' . $r, $pr['period_label'], 16)
                . $this->numCell('F' . $r, $pr['year_entered'], 7)
                . $this->strCell('G' . $r, $pr['project_status'], strtolower($pr['project_status']) === 'active' ? 12 : 15)
                . $this->strCell('H' . $r, $pr['ams_name'], 6)
                . $this->strCell('I' . $r, $pr['start_date'], 16)
                . $this->strCell('J' . $r, $pr['end_date'], 16);

            $colIdx = 11;
            foreach (array_keys(self::MANDATORY_DOCS) as $code) {
                $st = $pr['docs'][$code] ?? 'not_uploaded';
                $cellText = $st === 'verified' ? '✓' : $this->statusLabel($st);
                $cellStyle = $st === 'verified' ? 20 : $this->statusStyle($st);
                $rowCells .= $this->strCell($this->colLetter($colIdx) . $r, $cellText, $cellStyle);
                $colIdx++;
            }

            $isComplete = $pr['verified'] >= count(self::MANDATORY_DOCS);
            $rowCells .= ''
                . $this->numCell('R' . $r, $pr['verified'], 7)
                . $this->numCell('S' . $r, $pr['pending'], 7)
                . $this->numCell('T' . $r, $pr['rejected'], 7)
                . $this->numCell('U' . $r, $pr['not_uploaded'], 7)
                . $this->numCell('V' . $r, $pr['compliance_ratio'], 8)
                . $this->strCell('W' . $r, $pr['completeness'], $isComplete ? 12 : 14)
                . $this->strCell('X' . $r, $pr['created_at'], 16)
                . $this->strCell('Y' . $r, $pr['updated_at'], 16);

            $rowsXml .= '<row r="' . $r . '" ht="20" customHeight="1">' . $rowCells . '</row>';
            $r++;
        }

        $lastDataRow = max(4, $r - 1);
        $avgPct = count($data['project_rows']) > 0 ? round($sumPct / count($data['project_rows']), 6) : 0.0;

        $summaryRow = '';
        for ($c = 1; $c <= 25; $c++) {
            $col = $this->colLetter($c);
            if ($c === 3) {
                $summaryRow .= $this->strCell($col . $r, __('Total / Average'), 9);
            } elseif ($c === 18) {
                $summaryRow .= $this->numCell($col . $r, $sumVer, 10);
            } elseif ($c === 19) {
                $summaryRow .= $this->numCell($col . $r, $sumPen, 10);
            } elseif ($c === 20) {
                $summaryRow .= $this->numCell($col . $r, $sumRej, 10);
            } elseif ($c === 21) {
                $summaryRow .= $this->numCell($col . $r, $sumNot, 10);
            } elseif ($c === 22) {
                $summaryRow .= $this->numCell($col . $r, $avgPct, 11);
            } else {
                $summaryRow .= $this->strCell($col . $r, '', 9);
            }
        }
        $rowsXml .= '<row r="' . $r . '" ht="22" customHeight="1">' . $summaryRow . '</row>';

        $cols = [
            1 => 6, 2 => 20, 3 => 34, 4 => 10, 5 => 9, 6 => 12, 7 => 13, 8 => 20,
            9 => 13, 10 => 13, 11 => 14, 12 => 14, 13 => 14, 14 => 14, 15 => 14,
            16 => 14, 17 => 14, 18 => 10, 19 => 10, 20 => 10, 21 => 13, 22 => 15,
            23 => 14, 24 => 13, 25 => 13,
        ];

        return $this->wrapWorksheetXml($rowsXml, $cols, $merges, 'A4:Y' . $lastDataRow, 'A5');
    }

    private function buildDocumentsDetailSheet(array $data, string $yearLabel, string $generatedAt): string
    {
        $docCodes = array_keys(self::MANDATORY_DOCS);
        $totalCols = 8 + (count($docCodes) * 3) + 2; // 8 info + 21 (7x3) + 2 summary = 31 (A..AE)
        $lastCol = $this->colLetter($totalCols);

        $rowsXml = '';
        $merges = [
            'A1:' . $lastCol . '1',
            'A2:' . $lastCol . '2',
        ];

        $rowsXml .= '<row r="1" ht="26" customHeight="1">' . $this->strCell('A1', __('7 DOCUMENTS LINK & LEAD TIME DETAIL (PER PROJECT)'), 1) . '</row>';
        $rowsXml .= '<row r="2" ht="18" customHeight="1">' . $this->strCell('A2', __('Year') . ': ' . $yearLabel . '  |  ' . __('Total Projects') . ': ' . count($data['project_rows']) . '  |  ' . $generatedAt, 2) . '</row>';
        $rowsXml .= '<row r="3" ht="8" customHeight="1"/>';

        $baseHeaders = [
            1 => ['No', 5],
            2 => [__('Project Code'), 4],
            3 => [__('Customer Name'), 4],
            4 => [__('Group'), 5],
            5 => [__('Period'), 5],
            6 => [__('Year'), 5],
            7 => [__('AMS PIC'), 4],
            8 => [__('Start Date'), 5],
        ];

        $row4Xml = '';
        $row5Xml = '';

        // Info project (merge vertikal baris 4-5)
        foreach ($baseHeaders as $colIdx => [$label, $style]) {
            $col = $this->colLetter($colIdx);
            $row4Xml .= $this->strCell($col . '4', $label, $style);
            $row5Xml .= $this->strCell($col . '5', '', $style);
            $merges[] = $col . '4:' . $col . '5';
        }

        // 7 dokumen menyamping: [Tgl Upload | Link / File Dokumen | Lead Time (Hari)]
        $colCursor = 9;
        foreach ($docCodes as $code) {
            $startCol = $this->colLetter($colCursor);
            $midCol = $this->colLetter($colCursor + 1);
            $endCol = $this->colLetter($colCursor + 2);

            $groupTitle = $code . ' (' . self::MANDATORY_DOCS[$code]['name'] . ')';
            $row4Xml .= $this->strCell($startCol . '4', $groupTitle, 5)
                . $this->strCell($midCol . '4', '', 5)
                . $this->strCell($endCol . '4', '', 5);
            $merges[] = $startCol . '4:' . $endCol . '4';

            $row5Xml .= $this->strCell($startCol . '5', __('Upload Date'), 5)
                . $this->strCell($midCol . '5', __('Document / Link'), 4)
                . $this->strCell($endCol . '5', __('Lead Time (Days)'), 5);

            $colCursor += 3;
        }

        // Kolom ringkasan total & rata-rata lead time di ujung kanan (merge vertikal baris 4-5)
        $totalLtCol = $this->colLetter($colCursor);
        $avgLtCol = $this->colLetter($colCursor + 1);

        $row4Xml .= $this->strCell($totalLtCol . '4', __('Total Lead Time (Days)'), 5)
            . $this->strCell($avgLtCol . '4', __('Avg Lead Time (Days)'), 5);
        $row5Xml .= $this->strCell($totalLtCol . '5', '', 5)
            . $this->strCell($avgLtCol . '5', '', 5);
        $merges[] = $totalLtCol . '4:' . $totalLtCol . '5';
        $merges[] = $avgLtCol . '4:' . $avgLtCol . '5';

        $rowsXml .= '<row r="4" ht="22" customHeight="1">' . $row4Xml . '</row>';
        $rowsXml .= '<row r="5" ht="22" customHeight="1">' . $row5Xml . '</row>';

        $r = 6;
        $overallTotalLtSum = 0;
        $overallTotalLtCount = 0;

        foreach ($data['project_rows'] as $i => $pr) {
            $rowCells = $this->numCell('A' . $r, $i + 1, 7)
                . $this->strCell('B' . $r, $pr['project_code'], 19)
                . $this->strCell('C' . $r, $pr['customer_name'], 6)
                . $this->strCell('D' . $r, $pr['group_name'], 16)
                . $this->strCell('E' . $r, $pr['period_label'], 16)
                . $this->numCell('F' . $r, $pr['year_entered'], 7)
                . $this->strCell('G' . $r, $pr['ams_name'], 6)
                . $this->strCell('H' . $r, $pr['start_date'], 16);

            $c = 9;
            foreach ($docCodes as $code) {
                $detail = $pr['doc_details'][$code] ?? [
                    'upload_date' => '-',
                    'link' => '-',
                    'lead_time' => null,
                ];

                $dateCol = $this->colLetter($c);
                $linkCol = $this->colLetter($c + 1);
                $ltCol = $this->colLetter($c + 2);

                $rowCells .= $this->strCell($dateCol . $r, $detail['upload_date'], 16)
                    . $this->strCell($linkCol . $r, $detail['link'], 6)
                    . ($detail['lead_time'] !== null
                        ? $this->numCell($ltCol . $r, $detail['lead_time'], 7)
                        : $this->strCell($ltCol . $r, '-', 16));

                $c += 3;
            }

            if ($pr['total_lead_time'] !== null) {
                $overallTotalLtSum += $pr['total_lead_time'];
                $overallTotalLtCount++;
                $rowCells .= $this->numCell($totalLtCol . $r, $pr['total_lead_time'], 10);
            } else {
                $rowCells .= $this->strCell($totalLtCol . $r, '-', 16);
            }

            if ($pr['avg_lead_time'] !== null) {
                $rowCells .= $this->numCell($avgLtCol . $r, $pr['avg_lead_time'], 17);
            } else {
                $rowCells .= $this->strCell($avgLtCol . $r, '-', 16);
            }

            $rowsXml .= '<row r="' . $r . '" ht="20" customHeight="1">' . $rowCells . '</row>';
            $r++;
        }

        $lastDataRow = max(5, $r - 1);

        // Baris Ringkasan Rata-rata Lead Time per Dokumen
        $summaryCells = '';
        for ($colIdx = 1; $colIdx <= 8; $colIdx++) {
            $col = $this->colLetter($colIdx);
            $summaryCells .= $colIdx === 3
                ? $this->strCell($col . $r, __('Average Lead Time (Days)'), 9)
                : $this->strCell($col . $r, '', 9);
        }

        $c = 9;
        foreach ($docCodes as $code) {
            $ds = $data['doc_stats'][$code] ?? ['leadtime_sum' => 0, 'leadtime_count' => 0];
            $docAvgLt = $ds['leadtime_count'] > 0 ? round($ds['leadtime_sum'] / $ds['leadtime_count'], 1) : null;

            $summaryCells .= $this->strCell($this->colLetter($c) . $r, '', 9)
                . $this->strCell($this->colLetter($c + 1) . $r, '', 9)
                . ($docAvgLt !== null
                    ? $this->numCell($this->colLetter($c + 2) . $r, $docAvgLt, 18)
                    : $this->strCell($this->colLetter($c + 2) . $r, '-', 10));
            $c += 3;
        }

        $avgProjectTotalLt = $overallTotalLtCount > 0 ? round($overallTotalLtSum / $overallTotalLtCount, 1) : null;
        $allLtSum = array_sum(array_column($data['doc_stats'], 'leadtime_sum'));
        $allLtCount = array_sum(array_column($data['doc_stats'], 'leadtime_count'));
        $overallDocAvgLt = $allLtCount > 0 ? round($allLtSum / $allLtCount, 1) : null;

        $summaryCells .= ($avgProjectTotalLt !== null ? $this->numCell($totalLtCol . $r, $avgProjectTotalLt, 18) : $this->strCell($totalLtCol . $r, '-', 10))
            . ($overallDocAvgLt !== null ? $this->numCell($avgLtCol . $r, $overallDocAvgLt, 18) : $this->strCell($avgLtCol . $r, '-', 10));

        $rowsXml .= '<row r="' . $r . '" ht="22" customHeight="1">' . $summaryCells . '</row>';

        $cols = [
            1 => 6, 2 => 20, 3 => 32, 4 => 10, 5 => 9, 6 => 9, 7 => 20, 8 => 13,
        ];
        $c = 9;
        foreach ($docCodes as $ignored) {
            $cols[$c] = 13;     // Upload Date
            $cols[$c + 1] = 30; // Document / Link
            $cols[$c + 2] = 15; // Lead Time (Days)
            $c += 3;
        }
        $cols[$c] = 18;     // Total Lead Time
        $cols[$c + 1] = 18; // Avg Lead Time

        return $this->wrapWorksheetXml($rowsXml, $cols, $merges, 'A5:' . $lastCol . $lastDataRow, 'D6');
    }

    private function buildAmsRecapSheet(array $data, string $yearLabel, string $generatedAt): string
    {
        $rowsXml = '';
        $merges = ['A1:K1', 'A2:K2'];

        $rowsXml .= '<row r="1" ht="26" customHeight="1">' . $this->strCell('A1', __('COMPLIANCE PERFORMANCE RECAP BY AMS PIC'), 1) . '</row>';
        $rowsXml .= '<row r="2" ht="18" customHeight="1">' . $this->strCell('A2', __('Year') . ': ' . $yearLabel . '  |  ' . $generatedAt, 2) . '</row>';
        $rowsXml .= '<row r="3" ht="8" customHeight="1"/>';

        $headers = [
            ['No', 5],
            [__('AMS Name'), 4],
            [__('Total Periods'), 5],
            [__('Complete (100%)'), 5],
            [__('Incomplete'), 5],
            [__('Total Documents'), 5],
            [__('Verified'), 5],
            [__('Pending'), 5],
            [__('Rejected'), 5],
            [__('Not Uploaded'), 5],
            [__('Compliance (%)'), 5],
        ];

        $rowsXml .= '<row r="4" ht="26" customHeight="1">';
        foreach ($headers as $idx => [$label, $style]) {
            $rowsXml .= $this->strCell($this->colLetter($idx + 1) . '4', $label, $style);
        }
        $rowsXml .= '</row>';

        $r = 5;
        $sumPeriods = 0;
        $sumComp = 0;
        $sumIncomp = 0;
        $sumDocs = 0;
        $sumVer = 0;
        $sumPen = 0;
        $sumRej = 0;
        $sumNot = 0;

        foreach ($data['ams_stats'] as $i => $ams) {
            $pct = $ams['total_docs'] > 0 ? round($ams['verified'] / $ams['total_docs'], 6) : 0.0;

            $sumPeriods += $ams['periods'];
            $sumComp += $ams['complete'];
            $sumIncomp += $ams['incomplete'];
            $sumDocs += $ams['total_docs'];
            $sumVer += $ams['verified'];
            $sumPen += $ams['pending'];
            $sumRej += $ams['rejected'];
            $sumNot += $ams['not_uploaded'];

            $rowsXml .= '<row r="' . $r . '" ht="20" customHeight="1">'
                . $this->numCell('A' . $r, $i + 1, 7)
                . $this->strCell('B' . $r, $ams['name'], 19)
                . $this->numCell('C' . $r, $ams['periods'], 7)
                . $this->numCell('D' . $r, $ams['complete'], 12)
                . $this->numCell('E' . $r, $ams['incomplete'], 14)
                . $this->numCell('F' . $r, $ams['total_docs'], 7)
                . $this->numCell('G' . $r, $ams['verified'], 12)
                . $this->numCell('H' . $r, $ams['pending'], 13)
                . $this->numCell('I' . $r, $ams['rejected'], 14)
                . $this->numCell('J' . $r, $ams['not_uploaded'], 15)
                . $this->numCell('K' . $r, $pct, 8)
                . '</row>';
            $r++;
        }

        $lastDataRow = max(4, $r - 1);
        $overallPct = $sumDocs > 0 ? round($sumVer / $sumDocs, 6) : 0.0;

        $rowsXml .= '<row r="' . $r . '" ht="22" customHeight="1">'
            . $this->strCell('A' . $r, '', 9)
            . $this->strCell('B' . $r, __('Total / Average'), 9)
            . $this->numCell('C' . $r, $sumPeriods, 10)
            . $this->numCell('D' . $r, $sumComp, 10)
            . $this->numCell('E' . $r, $sumIncomp, 10)
            . $this->numCell('F' . $r, $sumDocs, 10)
            . $this->numCell('G' . $r, $sumVer, 10)
            . $this->numCell('H' . $r, $sumPen, 10)
            . $this->numCell('I' . $r, $sumRej, 10)
            . $this->numCell('J' . $r, $sumNot, 10)
            . $this->numCell('K' . $r, $overallPct, 11)
            . '</row>';

        $cols = [
            1 => 6, 2 => 28, 3 => 15, 4 => 16, 5 => 14, 6 => 16,
            7 => 13, 8 => 13, 9 => 13, 10 => 15, 11 => 16,
        ];

        return $this->wrapWorksheetXml($rowsXml, $cols, $merges, 'A4:K' . $lastDataRow, 'A5');
    }

    private function wrapWorksheetXml(
        string $rowsXml,
        array $colWidths,
        array $merges,
        ?string $autoFilterRef,
        ?string $freezeCell,
        ?string $drawingRelId = null
    ): string {
        $viewsXml = '';
        if ($freezeCell !== null && preg_match('/^([A-Z]+)(\d+)$/', strtoupper($freezeCell), $m)) {
            $colStr = $m[1];
            $rowNum = (int) $m[2];
            $colIndex = 0;
            for ($i = 0; $i < strlen($colStr); $i++) {
                $colIndex = $colIndex * 26 + (ord($colStr[$i]) - 64);
            }
            $xSplit = max(0, $colIndex - 1);
            $ySplit = max(0, $rowNum - 1);

            $paneAttrs = '';
            if ($xSplit > 0) {
                $paneAttrs .= ' xSplit="' . $xSplit . '"';
            }
            if ($ySplit > 0) {
                $paneAttrs .= ' ySplit="' . $ySplit . '"';
            }
            $activePane = ($xSplit > 0 && $ySplit > 0)
                ? 'bottomRight'
                : ($xSplit > 0 ? 'topRight' : 'bottomLeft');

            $viewsXml = '<sheetViews><sheetView workbookViewId="0">'
                . '<pane' . $paneAttrs . ' topLeftCell="' . $freezeCell . '" activePane="' . $activePane . '" state="frozen"/>'
                . '</sheetView></sheetViews>';
        }

        $colsXml = '<cols>';
        foreach ($colWidths as $idx => $width) {
            $colsXml .= '<col min="' . $idx . '" max="' . $idx . '" width="' . $width . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $autoFilterXml = $autoFilterRef ? '<autoFilter ref="' . $autoFilterRef . '"/>' : '';

        $mergesXml = '';
        if (!empty($merges)) {
            $mergesXml = '<mergeCells count="' . count($merges) . '">';
            foreach ($merges as $ref) {
                $mergesXml .= '<mergeCell ref="' . $ref . '"/>';
            }
            $mergesXml .= '</mergeCells>';
        }

        $drawingXml = $drawingRelId ? '<drawing r:id="' . $drawingRelId . '"/>' : '';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . $viewsXml
            . $colsXml
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . $autoFilterXml
            . $mergesXml
            . $drawingXml
            . '</worksheet>';
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'verified' => __('Verified'),
            'pending' => __('Pending'),
            'rejected' => __('Rejected'),
            default => __('Not Uploaded'),
        };
    }

    private function statusStyle(string $status): int
    {
        return match ($status) {
            'verified' => 12,
            'pending' => 13,
            'rejected' => 14,
            default => 15,
        };
    }

    private function strCell(string $ref, string $value, int $style): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $value) ?? '';
        $escaped = htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<c r="' . $ref . '" t="inlineStr" s="' . $style . '"><is><t xml:space="preserve">' . $escaped . '</t></is></c>';
    }

    private function numCell(string $ref, int|float $value, int $style): string
    {
        return '<c r="' . $ref . '" s="' . $style . '"><v>' . $value . '</v></c>';
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $index = intdiv($index - 1, 26);
        }

        return $letter;
    }

    private function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1">'
            . '<numFmt numFmtId="165" formatCode="0.0"/>'
            . '</numFmts>'
            . '<fonts count="10">'
            // 0: Normal
            . '<font><sz val="10.5"/><color rgb="FF1E293B"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 1: Banner Title White Bold
            . '<font><b/><sz val="14"/><color rgb="FFFFFFFF"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 2: Subtitle Muted
            . '<font><sz val="10"/><color rgb="FF475569"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 3: Section Title Navy Bold
            . '<font><b/><sz val="11.5"/><color rgb="FF0F172A"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 4: Header Bold Navy
            . '<font><b/><sz val="10.5"/><color rgb="FF1E293B"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 5: Green Bold (Verified / Compliance)
            . '<font><b/><sz val="10.5"/><color rgb="FF166534"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 6: Amber Bold (Pending)
            . '<font><b/><sz val="10.5"/><color rgb="FF92400E"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 7: Red Bold (Rejected)
            . '<font><b/><sz val="10.5"/><color rgb="FF991B1B"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 8: Muted Slate (Not Uploaded)
            . '<font><sz val="10.5"/><color rgb="FF64748B"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            // 9: Green Checkmark Large Bold (✓)
            . '<font><b/><sz val="12"/><color rgb="FF166534"/><name val="Aptos Narrow"/><scheme val="minor"/></font>'
            . '</fonts>'
            . '<fills count="9">'
            // 0: None
            . '<fill><patternFill patternType="none"/></fill>'
            // 1: Gray125
            . '<fill><patternFill patternType="gray125"/></fill>'
            // 2: Deep Navy Banner (#0F295C)
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0F295C"/><bgColor indexed="64"/></patternFill></fill>'
            // 3: Soft Blue Table Header (#DBEAFE)
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDBEAFE"/><bgColor indexed="64"/></patternFill></fill>'
            // 4: Soft Slate Summary Row (#F1F5F9)
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/><bgColor indexed="64"/></patternFill></fill>'
            // 5: Soft Green (#DCFCE7)
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/><bgColor indexed="64"/></patternFill></fill>'
            // 6: Soft Amber (#FEF3C7)
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFEF3C7"/><bgColor indexed="64"/></patternFill></fill>'
            // 7: Soft Red (#FEE2E2)
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/><bgColor indexed="64"/></patternFill></fill>'
            // 8: Soft Meta Bar (#F8FAFC)
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>'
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
            . '<cellXfs count="21">'
            // 0: Default
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            // 1: Banner Title
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="left" vertical="center" indent="1"/></xf>'
            // 2: Subtitle Meta
            . '<xf numFmtId="0" fontId="2" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" indent="1"/></xf>'
            // 3: Section Heading
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 4: Table Header Left
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            // 5: Table Header Center
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 6: Data Left
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 7: Data Integer Center
            . '<xf numFmtId="3" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 8: Data Percentage Center (Green Bold)
            . '<xf numFmtId="10" fontId="5" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 9: Summary Text Bold Left
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 10: Summary Integer Bold Center
            . '<xf numFmtId="3" fontId="4" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 11: Summary Percentage Bold Center
            . '<xf numFmtId="10" fontId="5" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 12: Status Verified (Green fill & text)
            . '<xf numFmtId="3" fontId="5" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 13: Status Pending (Amber fill & text)
            . '<xf numFmtId="3" fontId="6" fillId="6" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 14: Status Rejected (Red fill & text)
            . '<xf numFmtId="3" fontId="7" fillId="7" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 15: Status Not Uploaded (Slate fill & muted text)
            . '<xf numFmtId="3" fontId="8" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 16: Data Text Center
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 17: Decimal 1dp Center
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 18: Summary Decimal 1dp Bold Center
            . '<xf numFmtId="165" fontId="4" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 19: Bold Left (Project Code / AMS Name)
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 20: Checkmark Verified (✓ Green Bold Center)
            . '<xf numFmtId="0" fontId="9" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    private function buildMonthlyRecapChartXml(array $data, array $refs, string $yearLabel): string
    {
        $sheetRef = "'Summary'";
        $mHeader = $refs['month_header_row'];
        $mStart = $refs['month_start_row'];
        $mEnd = $refs['month_end_row'];

        $categories = [];
        $totalVals = [];
        $verifiedVals = [];
        for ($m = 1; $m <= 12; $m++) {
            $categories[] = $data['monthly_stats'][$m]['label'];
            $totalVals[] = (int) $data['monthly_stats'][$m]['total_docs'];
            $verifiedVals[] = (int) $data['monthly_stats'][$m]['verified_docs'];
        }

        $title = __('Annual Document Recap (Jan–Dec)') . ' — ' . $yearLabel;

        return $this->buildClusteredColumnChartXml(
            $title,
            $sheetRef . '!$B$' . $mStart . ':$B$' . $mEnd,
            $categories,
            [
                [
                    'title_ref' => $sheetRef . '!$E$' . $mHeader,
                    'title' => __('Total Documents'),
                    'val_ref' => $sheetRef . '!$E$' . $mStart . ':$E$' . $mEnd,
                    'values' => $totalVals,
                    'color' => '0F5A78',
                ],
                [
                    'title_ref' => $sheetRef . '!$F$' . $mHeader,
                    'title' => __('Verified Documents'),
                    'val_ref' => $sheetRef . '!$F$' . $mStart . ':$F$' . $mEnd,
                    'values' => $verifiedVals,
                    'color' => '10B981',
                ],
            ]
        );
    }

    private function buildSevenDocsChartXml(array $data, array $refs, string $yearLabel): string
    {
        $sheetRef = "'Summary'";
        $dHeader = $refs['doc_header_row'];
        $dStart = $refs['doc_start_row'];
        $dEnd = $refs['doc_end_row'];

        $categories = [];
        $totalVals = [];
        $verifiedVals = [];
        $pendingVals = [];
        $rejectedVals = [];

        foreach ($data['doc_stats'] as $ds) {
            $categories[] = (string) $ds['code'];
            $totalVals[] = (int) $ds['total'];
            $verifiedVals[] = (int) $ds['verified'];
            $pendingVals[] = (int) $ds['pending'];
            $rejectedVals[] = (int) $ds['rejected'];
        }

        $title = __('7 Mandatory Documents Annual Recap') . ' — ' . $yearLabel;

        return $this->buildClusteredColumnChartXml(
            $title,
            $sheetRef . '!$B$' . $dStart . ':$B$' . $dEnd,
            $categories,
            [
                [
                    'title_ref' => $sheetRef . '!$E$' . $dHeader,
                    'title' => __('Total'),
                    'val_ref' => $sheetRef . '!$E$' . $dStart . ':$E$' . $dEnd,
                    'values' => $totalVals,
                    'color' => '1E3A8A',
                ],
                [
                    'title_ref' => $sheetRef . '!$F$' . $dHeader,
                    'title' => __('Verified'),
                    'val_ref' => $sheetRef . '!$F$' . $dStart . ':$F$' . $dEnd,
                    'values' => $verifiedVals,
                    'color' => '10B981',
                ],
                [
                    'title_ref' => $sheetRef . '!$G$' . $dHeader,
                    'title' => __('Pending'),
                    'val_ref' => $sheetRef . '!$G$' . $dStart . ':$G$' . $dEnd,
                    'values' => $pendingVals,
                    'color' => 'F59E0B',
                ],
                [
                    'title_ref' => $sheetRef . '!$H$' . $dHeader,
                    'title' => __('Rejected'),
                    'val_ref' => $sheetRef . '!$H$' . $dStart . ':$H$' . $dEnd,
                    'values' => $rejectedVals,
                    'color' => 'EF4444',
                ],
            ]
        );
    }

    private function buildClusteredColumnChartXml(
        string $chartTitle,
        string $catRef,
        array $categories,
        array $seriesList
    ): string {
        $esc = static fn (string $v): string => htmlspecialchars(
            preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v) ?? '',
            ENT_XML1 | ENT_QUOTES,
            'UTF-8'
        );

        $catCacheXml = '<c:strCache><c:ptCount val="' . count($categories) . '"/>';
        foreach ($categories as $idx => $cat) {
            $catCacheXml .= '<c:pt idx="' . $idx . '"><c:v>' . $esc((string) $cat) . '</c:v></c:pt>';
        }
        $catCacheXml .= '</c:strCache>';

        $seriesXml = '';
        foreach ($seriesList as $sIdx => $ser) {
            $valCacheXml = '<c:numCache><c:formatCode>#,##0</c:formatCode><c:ptCount val="' . count($ser['values']) . '"/>';
            foreach ($ser['values'] as $vIdx => $val) {
                $valCacheXml .= '<c:pt idx="' . $vIdx . '"><c:v>' . $val . '</c:v></c:pt>';
            }
            $valCacheXml .= '</c:numCache>';

            $seriesXml .= '<c:ser>'
                . '<c:idx val="' . $sIdx . '"/>'
                . '<c:order val="' . $sIdx . '"/>'
                . '<c:tx><c:strRef><c:f>' . $esc($ser['title_ref']) . '</c:f><c:strCache><c:ptCount val="1"/><c:pt idx="0"><c:v>' . $esc($ser['title']) . '</c:v></c:pt></c:strCache></c:strRef></c:tx>'
                . '<c:spPr><a:solidFill><a:srgbClr val="' . $ser['color'] . '"/></a:solidFill><a:ln><a:noFill/></a:ln></c:spPr>'
                . '<c:invertIfNegative val="0"/>'
                . '<c:dLbls>'
                . '<c:showLegendKey val="0"/>'
                . '<c:showVal val="1"/>'
                . '<c:showCatName val="0"/>'
                . '<c:showSerName val="0"/>'
                . '<c:showPercent val="0"/>'
                . '<c:showBubbleSize val="0"/>'
                . '</c:dLbls>'
                . '<c:cat><c:strRef><c:f>' . $esc($catRef) . '</c:f>' . $catCacheXml . '</c:strRef></c:cat>'
                . '<c:val><c:numRef><c:f>' . $esc($ser['val_ref']) . '</c:f>' . $valCacheXml . '</c:numRef></c:val>'
                . '</c:ser>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<c:chartSpace xmlns:c="http://schemas.openxmlformats.org/drawingml/2006/chart" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<c:date1904 val="0"/>'
            . '<c:lang val="en-US"/>'
            . '<c:roundedCorners val="0"/>'
            . '<c:chart>'
            . '<c:title>'
            . '<c:tx><c:rich>'
            . '<a:bodyPr/>'
            . '<a:lstStyle/>'
            . '<a:p><a:pPr><a:defRPr sz="1200" b="1"><a:solidFill><a:srgbClr val="0F172A"/></a:solidFill><a:latin typeface="Aptos Narrow"/></a:defRPr></a:pPr>'
            . '<a:r><a:rPr lang="en-US" sz="1200" b="1"><a:solidFill><a:srgbClr val="0F172A"/></a:solidFill><a:latin typeface="Aptos Narrow"/></a:rPr><a:t>' . $esc($chartTitle) . '</a:t></a:r>'
            . '</a:p>'
            . '</c:rich></c:tx>'
            . '<c:overlay val="0"/>'
            . '</c:title>'
            . '<c:autoTitleDeleted val="0"/>'
            . '<c:plotArea>'
            . '<c:layout/>'
            . '<c:barChart>'
            . '<c:barDir val="col"/>'
            . '<c:grouping val="clustered"/>'
            . '<c:varyColors val="0"/>'
            . $seriesXml
            . '<c:gapWidth val="85"/>'
            . '<c:overlap val="-15"/>'
            . '<c:axId val="1001"/>'
            . '<c:axId val="1002"/>'
            . '</c:barChart>'
            . '<c:catAx>'
            . '<c:axId val="1001"/>'
            . '<c:scaling><c:orientation val="minMax"/></c:scaling>'
            . '<c:delete val="0"/>'
            . '<c:axPos val="b"/>'
            . '<c:majorTickMark val="none"/>'
            . '<c:minorTickMark val="none"/>'
            . '<c:tickLblPos val="nextTo"/>'
            . '<c:spPr><a:ln w="9525"><a:solidFill><a:srgbClr val="CBD5E1"/></a:solidFill></a:ln></c:spPr>'
            . '<c:txPr><a:bodyPr/><a:lstStyle/><a:p><a:pPr><a:defRPr sz="900"><a:solidFill><a:srgbClr val="475569"/></a:solidFill><a:latin typeface="Aptos Narrow"/></a:defRPr></a:pPr><a:endParaRPr lang="en-US"/></a:p></c:txPr>'
            . '<c:crossAx val="1002"/>'
            . '<c:crosses val="autoZero"/>'
            . '<c:auto val="1"/>'
            . '<c:lblAlgn val="ctr"/>'
            . '<c:lblOffset val="100"/>'
            . '</c:catAx>'
            . '<c:valAx>'
            . '<c:axId val="1002"/>'
            . '<c:scaling><c:orientation val="minMax"/></c:scaling>'
            . '<c:delete val="0"/>'
            . '<c:axPos val="l"/>'
            . '<c:majorGridlines><c:spPr><a:ln w="9525"><a:solidFill><a:srgbClr val="E2E8F0"/></a:solidFill></a:ln></c:spPr></c:majorGridlines>'
            . '<c:numFmt formatCode="#,##0" sourceLinked="0"/>'
            . '<c:majorTickMark val="none"/>'
            . '<c:minorTickMark val="none"/>'
            . '<c:tickLblPos val="nextTo"/>'
            . '<c:spPr><a:ln><a:noFill/></a:ln></c:spPr>'
            . '<c:txPr><a:bodyPr/><a:lstStyle/><a:p><a:pPr><a:defRPr sz="900"><a:solidFill><a:srgbClr val="475569"/></a:solidFill><a:latin typeface="Aptos Narrow"/></a:defRPr></a:pPr><a:endParaRPr lang="en-US"/></a:p></c:txPr>'
            . '<c:crossAx val="1001"/>'
            . '<c:crosses val="autoZero"/>'
            . '<c:crossBetween val="between"/>'
            . '</c:valAx>'
            . '</c:plotArea>'
            . '<c:legend>'
            . '<c:legendPos val="b"/>'
            . '<c:overlay val="0"/>'
            . '<c:txPr><a:bodyPr/><a:lstStyle/><a:p><a:pPr><a:defRPr sz="950"><a:solidFill><a:srgbClr val="334155"/></a:solidFill><a:latin typeface="Aptos Narrow"/></a:defRPr></a:pPr><a:endParaRPr lang="en-US"/></a:p></c:txPr>'
            . '</c:legend>'
            . '<c:plotVisOnly val="1"/>'
            . '<c:dispBlanksAs val="gap"/>'
            . '</c:chart>'
            . '<c:spPr><a:solidFill><a:srgbClr val="FFFFFF"/></a:solidFill><a:ln w="9525"><a:solidFill><a:srgbClr val="CBD5E1"/></a:solidFill></a:ln></c:spPr>'
            . '</c:chartSpace>';
    }

    private function buildSummaryDrawingXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">'
            // Chart 2: Rekap 7 Dokumen Wajib (posisi L4:T23)
            . '<xdr:twoCellAnchor>'
            . '<xdr:from><xdr:col>11</xdr:col><xdr:colOff>152400</xdr:colOff><xdr:row>3</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:from>'
            . '<xdr:to><xdr:col>19</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>23</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:to>'
            . '<xdr:graphicFrame macro="">'
            . '<xdr:nvGraphicFramePr><xdr:cNvPr id="2" name="Seven Documents Recap Chart"/><xdr:cNvGraphicFramePr/></xdr:nvGraphicFramePr>'
            . '<xdr:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/></xdr:xfrm>'
            . '<a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/chart">'
            . '<c:chart xmlns:c="http://schemas.openxmlformats.org/drawingml/2006/chart" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" r:id="rId2"/>'
            . '</a:graphicData></a:graphic>'
            . '</xdr:graphicFrame>'
            . '<xdr:clientData/>'
            . '</xdr:twoCellAnchor>'
            // Chart 1: Rekap Bulanan Total Setahun Jan-Des (posisi H25:S42)
            . '<xdr:twoCellAnchor>'
            . '<xdr:from><xdr:col>7</xdr:col><xdr:colOff>152400</xdr:colOff><xdr:row>24</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:from>'
            . '<xdr:to><xdr:col>19</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>41</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:to>'
            . '<xdr:graphicFrame macro="">'
            . '<xdr:nvGraphicFramePr><xdr:cNvPr id="3" name="Annual Monthly Recap Chart"/><xdr:cNvGraphicFramePr/></xdr:nvGraphicFramePr>'
            . '<xdr:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/></xdr:xfrm>'
            . '<a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/chart">'
            . '<c:chart xmlns:c="http://schemas.openxmlformats.org/drawingml/2006/chart" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" r:id="rId1"/>'
            . '</a:graphicData></a:graphic>'
            . '</xdr:graphicFrame>'
            . '<xdr:clientData/>'
            . '</xdr:twoCellAnchor>'
            . '</xdr:wsDr>';
    }

    private function buildSheet1RelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
            . '</Relationships>';
    }

    private function buildDrawing1RelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/chart" Target="../charts/chart1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/chart" Target="../charts/chart2.xml"/>'
            . '</Relationships>';
    }

    private function buildContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet3.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet4.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>'
            . '<Override PartName="/xl/charts/chart1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawingml.chart+xml"/>'
            . '<Override PartName="/xl/charts/chart2.xml" ContentType="application/vnd.openxmlformats-officedocument.drawingml.chart+xml"/>'
            . '</Types>';
    }

    private function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function buildWorkbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Executive Summary" sheetId="1" r:id="rId1"/>'
            . '<sheet name="All Projects &amp; 7 Docs" sheetId="2" r:id="rId2"/>'
            . '<sheet name="7 Documents Detail" sheetId="3" r:id="rId3"/>'
            . '<sheet name="AMS Recap" sheetId="4" r:id="rId4"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private function buildWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet3.xml"/>'
            . '<Relationship Id="rId4" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet4.xml"/>'
            . '<Relationship Id="rId5" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }
}
