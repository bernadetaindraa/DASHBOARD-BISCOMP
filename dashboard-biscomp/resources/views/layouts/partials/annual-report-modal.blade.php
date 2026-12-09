@if(auth()->check() && in_array(auth()->user()?->role?->code, ['ADMIN', 'UI'], true))
    @php
        $annualReportYears = \App\Models\ProjectPeriod::whereNotNull('year_entered')
            ->distinct()
            ->orderByDesc('year_entered')
            ->pluck('year_entered');

        $annualReportGroups = \App\Models\Project::whereNotNull('group_name')
            ->where('group_name', '!=', '')
            ->distinct()
            ->orderBy('group_name')
            ->pluck('group_name');

        $annualReportAms = \App\Models\User::whereIn(
            'id',
            \App\Models\ProjectPeriod::whereNotNull('ams_user_id')->distinct()->pluck('ams_user_id')
        )->orderBy('name')->get(['id', 'name']);

        $defaultReportYear = $annualReportYears->contains((int) date('Y'))
            ? (int) date('Y')
            : ($annualReportYears->first() ?? (int) date('Y'));
    @endphp

    <div class="modal fade" id="annualReportExportModal" tabindex="-1" aria-labelledby="annualReportExportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form method="GET" action="{{ route('reports.annual.export') }}">
                    <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                        <h6 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" id="annualReportExportModalLabel" style="color: var(--brand-navy); font-size: 14px;">
                            <i class="bi bi-file-earmark-spreadsheet text-success"></i>
                            <span>{{ __('Annual Report') }}</span>
                        </h6>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 py-3" style="font-size: 12px;">
                        <div class="row g-3">
                            <div class="col-6">
                                <label for="annualReportYear" class="form-label fw-semibold text-secondary mb-1" style="font-size: 11.5px;">
                                    {{ __('Year') }}
                                </label>
                                <select name="year" id="annualReportYear" class="form-select form-select-sm">
                                    @foreach($annualReportYears as $yr)
                                        <option value="{{ $yr }}" @selected((int) request('year', $defaultReportYear) === (int) $yr)>
                                            {{ $yr }}
                                        </option>
                                    @endforeach
                                    <option value="all">{{ __('All Years') }}</option>
                                </select>
                            </div>

                            <div class="col-6">
                                <label for="annualReportGroup" class="form-label fw-semibold text-secondary mb-1" style="font-size: 11.5px;">
                                    {{ __('Group') }}
                                </label>
                                <select name="group" id="annualReportGroup" class="form-select form-select-sm">
                                    <option value="">{{ __('All Groups') }}</option>
                                    @foreach($annualReportGroups as $grp)
                                        <option value="{{ $grp }}">{{ $grp }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="annualReportAms" class="form-label fw-semibold text-secondary mb-1" style="font-size: 11.5px;">
                                    {{ __('AMS') }}
                                </label>
                                <select name="ams_user_id" id="annualReportAms" class="form-select form-select-sm">
                                    <option value="">{{ __('All AMS') }}</option>
                                    @foreach($annualReportAms as $ams)
                                        <option value="{{ $ams->id }}">{{ $ams->name }}</option>
                                    @endforeach
                                    <option value="unassigned">{{ __('Unassigned') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top py-2 px-4" style="background: #F8FAFC;">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="bi bi-download"></i>
                            <span>{{ __('Download') }} (.xlsx)</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
