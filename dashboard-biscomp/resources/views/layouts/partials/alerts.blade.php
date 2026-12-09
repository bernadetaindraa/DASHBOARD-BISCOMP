@if(session('success') || session('error') || session('warning') || session('info') || $errors->any())
    <div class="bcomp-toast-stack" aria-live="polite" aria-atomic="true">
        @if(session('success'))
            <div class="alert alert-success bcomp-auto-alert js-auto-alert d-flex align-items-center gap-2" role="alert" data-duration="2800">
                <i class="bi bi-check-circle-fill flex-shrink-0" style="font-size: 14px;"></i>
                <div class="flex-grow-1">{{ session('success') }}</div>
                <button type="button" class="alert-close-btn js-alert-close" aria-label="{{ __('Close') }}">
                    <i class="bi bi-x-lg"></i>
                </button>
                <div class="alert-countdown-track"><div class="alert-countdown-fill"></div></div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger bcomp-auto-alert js-auto-alert d-flex align-items-center gap-2" role="alert" data-duration="3600">
                <i class="bi bi-exclamation-circle-fill flex-shrink-0" style="font-size: 14px;"></i>
                <div class="flex-grow-1">{{ session('error') }}</div>
                <button type="button" class="alert-close-btn js-alert-close" aria-label="{{ __('Close') }}">
                    <i class="bi bi-x-lg"></i>
                </button>
                <div class="alert-countdown-track"><div class="alert-countdown-fill"></div></div>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning bcomp-auto-alert js-auto-alert d-flex align-items-center gap-2" role="alert" data-duration="3200">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0" style="font-size: 14px;"></i>
                <div class="flex-grow-1">{{ session('warning') }}</div>
                <button type="button" class="alert-close-btn js-alert-close" aria-label="{{ __('Close') }}">
                    <i class="bi bi-x-lg"></i>
                </button>
                <div class="alert-countdown-track"><div class="alert-countdown-fill"></div></div>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info bcomp-auto-alert js-auto-alert d-flex align-items-center gap-2" role="alert" data-duration="2800">
                <i class="bi bi-info-circle-fill flex-shrink-0" style="font-size: 14px;"></i>
                <div class="flex-grow-1">{{ session('info') }}</div>
                <button type="button" class="alert-close-btn js-alert-close" aria-label="{{ __('Close') }}">
                    <i class="bi bi-x-lg"></i>
                </button>
                <div class="alert-countdown-track"><div class="alert-countdown-fill"></div></div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger bcomp-auto-alert js-auto-alert" role="alert" data-duration="3800">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1" style="font-size: 14px;"></i>
                    <div class="flex-grow-1">
                        @if($errors->count() === 1)
                            <div>{{ $errors->first() }}</div>
                        @else
                            <div class="fw-bold mb-1">{{ __('Please check the following errors:') }}</div>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <button type="button" class="alert-close-btn js-alert-close" aria-label="{{ __('Close') }}">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="alert-countdown-track"><div class="alert-countdown-fill"></div></div>
            </div>
        @endif
    </div>
@endif
