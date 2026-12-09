<nav class="navbar navbar-expand-lg top-navbar sticky-top" id="topNavbar">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <div class="container-fluid px-4 px-lg-5">

        <div class="d-flex align-items-center gap-2">
            <button class="navbar-toggler border-0 p-1 shadow-none" type="button" id="sidebarToggle" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2 text-dark"></i>
            </button>

            <a class="navbar-brand me-lg-5" href="{{ route('dashboard') }}">
                <div class="brand-logo-wrapper">
                    <img src="{{ asset('images/gdps-icon.webp') }}" alt="GDPS Logo">
                </div>
                <span style="letter-spacing: 0.8px;">BCOMP</span>
            </a>
        </div>

        <div class="collapse navbar-collapse order-3 order-lg-2" id="topNavMenu">

            <div class="sidebar-header-mobile">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <div class="brand-logo-wrapper">
                        <img src="{{ asset('images/gdps-icon.webp') }}" alt="GDPS Logo">
                    </div>
                    <span style="letter-spacing: 0.8px;">BCOMP</span>
                </a>
                <button type="button" class="btn-close shadow-none" id="sidebarClose" aria-label="Close"></button>
            </div>

            <ul class="navbar-nav me-auto mb-3 mb-lg-0 gap-1 gap-lg-4">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i> {{ __('Dashboard') }}
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a href="{{ route('projects.index') }}"
                       class="nav-link dropdown-toggle {{ request()->routeIs('projects.*', 'activity-logs.*', 'verifications.*') ? 'active' : '' }}"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        {{ __('Projects') }}
                    </a>
                    <ul class="dropdown-menu navbar-submenu">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('projects.index', 'projects.show', 'projects.edit', 'projects.create', 'projects.activity-log') ? 'active' : '' }}"
                               href="{{ route('projects.index') }}">
                                <i class="bi bi-folder2-open"></i>
                                <span>{{ __('Project List') }}</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('projects.leadtime') ? 'active' : '' }}"
                               href="{{ route('projects.leadtime') }}">
                                <i class="bi bi-stopwatch"></i>
                                <span>{{ __('Lead Time') }}</span>
                            </a>
                        </li>
                        @if(in_array(auth()->user()?->role?->code, ['ADMIN', 'UI']))
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('verifications.*') ? 'active' : '' }}"
                                   href="{{ route('verifications.index') }}">
                                    <i class="bi bi-patch-check"></i>
                                    <span>{{ __('Verification') }}</span>
                                    @if(($navbarPendingVerificationCount ?? 0) > 0)
                                        <span class="badge rounded-pill ms-auto" style="background: #FEF3C7; color: #92400E; font-size: 10px; font-weight: 700; padding: 2px 6px;">
                                            {{ $navbarPendingVerificationCount > 99 ? '99+' : $navbarPendingVerificationCount }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 gap-lg-3 me-lg-3 mt-auto mt-lg-0 pt-3 pt-lg-0 border-top border-lg-0">
                <div class="navbar-search-wrapper">
                    <div class="navbar-search">
                        <i class="bi bi-search text-muted"></i>
                        <input type="text"
                               id="globalSearchInput"
                               placeholder="{{ __('Search projects, customers, docs...') }}"
                               autocomplete="off">
                        <kbd class="d-none d-lg-inline">Ctrl K</kbd>
                    </div>
                    <div id="globalSearchResults" class="navbar-search-results d-none"></div>
                </div>

                <div class="module-badge justify-content-center justify-content-lg-start">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                    <span>BComp</span>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-sm-3 order-2 order-lg-3">

            @php
                $notifItems = $navbarNotifications ?? collect();
                $notifCount = (int) ($navbarNotificationCount ?? 0);
                $roleLabel = $navbarRoleCode ?? (auth()->user()?->role?->code ?? 'User');
                $sessionLocale = session('app_locale');
                $activeLocale = app()->getLocale();
            @endphp

            {{-- LANGUAGE SWITCHER (DI NAVBAR, TANPA BACKGROUND) --}}
            <div class="dropdown">
                <button type="button"
                        class="nav-lang-btn"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        title="{{ __('Language') }} ({{ strtoupper($activeLocale) }})">
                    <i class="bi bi-translate"></i>
                    <span>{{ strtoupper($activeLocale) }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 mt-2" style="min-width: 185px;">
                    <li>
                        <h6 class="dropdown-header py-1" style="font-size: 11px;">
                            <i class="bi bi-translate me-1"></i> {{ __('Language') }}
                        </h6>
                    </li>
                    <li>
                        <a class="dropdown-item py-1 d-flex justify-content-between align-items-center" style="font-size: 12.5px;" href="{{ route('locale.switch', 'auto') }}">
                            <span>{{ __('Auto (Device)') }}</span>
                            @if(empty($sessionLocale))<i class="bi bi-check2 text-primary"></i>@endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-1 d-flex justify-content-between align-items-center" style="font-size: 12.5px;" href="{{ route('locale.switch', 'id') }}">
                            <span>Bahasa Indonesia</span>
                            @if($sessionLocale === 'id')<i class="bi bi-check2 text-primary"></i>@endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-1 d-flex justify-content-between align-items-center" style="font-size: 12.5px;" href="{{ route('locale.switch', 'en') }}">
                            <span>English</span>
                            @if($sessionLocale === 'en')<i class="bi bi-check2 text-primary"></i>@endif
                        </a>
                    </li>
                </ul>
            </div>

            {{-- NOTIFICATION (TANPA BACKGROUND) --}}
            <div class="dropdown">
                <button type="button"
                        class="nav-icon-btn"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        title="{{ __('Notifications') }} ({{ $roleLabel }})">
                    <i class="bi bi-bell"></i>
                    @if($notifCount > 0)
                        <span class="notif-badge-count">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
                    @endif
                </button>

                <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0 mt-2">
                    <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom" style="background: #F8FAFC;">
                        <div class="fw-bold" style="color: var(--brand-navy); font-size: 12.5px;">
                            <i class="bi bi-bell me-1 text-primary"></i>{{ __('Notifications') }}
                        </div>
                        <span class="badge text-bg-light border text-secondary" style="font-size: 10px;">
                            {{ $roleLabel }} ({{ $notifCount }})
                        </span>
                    </div>

                    <div class="notif-list">
                        @forelse($notifItems as $notif)
                            @php
                                $iconStyles = match ($notif['color'] ?? 'primary') {
                                    'danger' => 'background: #FEE2E2; color: #DC2626;',
                                    'warning' => 'background: #FEF3C7; color: #D97706;',
                                    default => 'background: #EFF6FF; color: #0052B4;',
                                };
                            @endphp
                            <a href="{{ $notif['url'] }}" class="notif-item">
                                <div class="notif-icon" style="{{ $iconStyles }}">
                                    <i class="bi {{ $notif['icon'] }}"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size: 12px; color: var(--brand-navy);">
                                        {{ $notif['title'] }}
                                    </div>
                                    <div class="text-secondary text-truncate" style="font-size: 11px;">
                                        {{ $notif['message'] }}
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 10.5px;">
                                        <i class="bi bi-clock me-1"></i>{{ $notif['meta'] }}
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-4 px-3 text-secondary">
                                <i class="bi bi-check2-circle fs-4 text-success d-block mb-1"></i>
                                <div class="fw-semibold text-dark" style="font-size: 12px;">{{ __('All caught up') }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ __('No pending alerts for :role.', ['role' => $roleLabel]) }}</div>
                            </div>
                        @endforelse
                    </div>

                    @if($notifCount > 0 || in_array($roleLabel, ['ADMIN', 'UI']))
                        <div class="px-3 py-2 border-top text-center" style="background: #FCFCFD;">
                            @if(in_array($roleLabel, ['ADMIN', 'UI']))
                                <a href="{{ route('verifications.index') }}" class="text-decoration-none fw-semibold" style="font-size: 11.5px; color: var(--brand-blue);">
                                    {{ __('Open Verification Page') }} <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="text-decoration-none fw-semibold" style="font-size: 11.5px; color: var(--brand-blue);">
                                    {{ __('Open Dashboard') }} <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-initials">
                        {{ auth()->check() ? strtoupper(substr(auth()->user()->name ?? 'GD', 0, 2)) : 'GD' }}
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 mt-2" style="min-width: 200px;">
                    <li>
                        <h6 class="dropdown-header">
                            {{ auth()->user()->name ?? 'Garuda Daya Pratama' }}
                            @if(auth()->user()?->role?->code)
                                <span class="badge text-bg-light border text-secondary ms-1" style="font-size: 10px;">
                                    {{ auth()->user()->role->code }}
                                </span>
                            @endif
                        </h6>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="#"><i class="bi bi-person-circle me-2"></i> {{ __('My Profile') }}</a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <button type="button"
                                class="dropdown-item text-danger py-2 js-confirm-action"
                                data-confirm-url="{{ route('logout') }}"
                                data-confirm-method="POST"
                                data-confirm-title="{{ __('Confirm Sign Out') }}"
                                data-confirm-icon="bi-box-arrow-right text-danger"
                                data-confirm-message="{{ __('Are you sure you want to sign out from your account?') }}"
                                data-confirm-subject="{{ auth()->user()->name ?? '' }}"
                                data-confirm-subtext="{{ auth()->user()->email ?? '' }}"
                                data-confirm-btn-text="{{ __('Sign Out') }}"
                                data-confirm-btn-class="btn-danger"
                                data-confirm-btn-icon="bi-box-arrow-right">
                            <i class="bi bi-box-arrow-right me-2"></i> {{ __('Sign Out') }}
                        </button>
                    </li>
                </ul>
            </div>

        </div>

    </div>
</nav>
