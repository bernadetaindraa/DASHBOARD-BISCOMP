<div class="page-header">
    <div class="container-fluid px-4 px-lg-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                @hasSection('breadcrumb')
                    <nav aria-label="breadcrumb" class="page-breadcrumb mb-1">
                        @yield('breadcrumb')
                    </nav>
                @endif
                <h4 class="fw-bold mb-1" style="color: var(--brand-navy);">
                    @yield('heading', __('Dashboard Overview'))
                </h4>
            </div>
            <div>
                @yield('header-actions')
            </div>
        </div>
    </div>
</div>
