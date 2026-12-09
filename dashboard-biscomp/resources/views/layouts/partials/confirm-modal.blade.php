@auth
    <div class="modal fade" id="globalConfirmModal" tabindex="-1" aria-labelledby="globalConfirmModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4" style="background: #F8FAFC;">
                    <h6 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" id="globalConfirmModalTitle" style="color: var(--brand-navy); font-size: 14px;">
                        <i class="bi bi-question-circle text-primary" id="globalConfirmModalIcon"></i>
                        <span id="globalConfirmModalTitleText">{{ __('Confirm Action') }}</span>
                    </h6>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 py-3" style="font-size: 12.5px;">
                    <p class="mb-2 text-secondary" id="globalConfirmModalMessage">-</p>
                    <div class="p-2.5 px-3 py-2 rounded-3 border d-none" id="globalConfirmModalSubjectBox" style="background: #F8FAFC;">
                        <div class="fw-bold text-dark" id="globalConfirmModalSubject">-</div>
                        <div class="text-secondary" id="globalConfirmModalSubtext" style="font-size: 11.5px;">-</div>
                    </div>
                </div>

                <div class="modal-footer border-top py-2 px-4" style="background: #F8FAFC;">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <form id="globalConfirmModalForm" action="" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="_method" id="globalConfirmModalMethod" value="POST">
                        <input type="hidden" id="globalConfirmModalPayload" name="" value="">
                        <button type="submit" class="btn btn-sm btn-primary" id="globalConfirmModalSubmitBtn">
                            {{ __('Confirm') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endauth
