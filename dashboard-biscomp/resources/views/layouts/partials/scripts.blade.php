<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    window.BCOMP_CONFIG = {
        globalSearchUrl: @json(route('global-search')),
        dashboardUrl: @json(route('dashboard')),
        i18n: {
            noResultsFor: @json(__('No results found for')),
            search: @json(__('Search')),
            inDashboard: @json(__('in Dashboard')),
            fileTooLarge: @json(__('File size exceeds the maximum limit of 20 MB.')),
            unsupportedFileFormat: @json(__('Unsupported file format.')),
            dragDropNotSupported: @json(__('Your browser does not support direct file drag & drop. Please click to choose a file.')),
            confirmAction: @json(__('Confirm Action')),
            confirm: @json(__('Confirm')),
        }
    };
</script>

<!-- Unified Layout Script -->
<script src="{{ asset('js/bcomp.js') }}?v={{ file_exists(public_path('js/bcomp.js')) ? filemtime(public_path('js/bcomp.js')) : '1' }}"></script>

@stack('scripts')
