document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Sidebar Drawer Toggle
    const topNavbar = document.getElementById('topNavbar') || document.querySelector('.top-navbar');
    const navMenu = document.getElementById('topNavMenu');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    function setSidebarOpen(isOpen) {
        if (!navMenu || !sidebarBackdrop) return;
        navMenu.classList.toggle('show', isOpen);
        sidebarBackdrop.classList.toggle('show', isOpen);
        if (topNavbar) topNavbar.classList.toggle('sidebar-open', isOpen);
        document.body.classList.toggle('overflow-hidden', isOpen);
    }

    function toggleSidebar() {
        if (!navMenu) return;
        setSidebarOpen(!navMenu.classList.contains('show'));
    }

    if (sidebarToggle) sidebarToggle.addEventListener('click', toggleSidebar);
    if (sidebarClose) sidebarClose.addEventListener('click', function () { setSidebarOpen(false); });
    if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', function () { setSidebarOpen(false); });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && navMenu?.classList.contains('show')) {
            setSidebarOpen(false);
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992 && navMenu?.classList.contains('show')) {
            setSidebarOpen(false);
        }
    });

    // 2. Global Search (Ctrl+K)
    const config = window.BCOMP_CONFIG || {};
    const globalSearchInput = document.getElementById('globalSearchInput');
    const globalSearchResults = document.getElementById('globalSearchResults');
    const globalSearchUrl = config.globalSearchUrl || '/global-search';
    const dashboardUrl = config.dashboardUrl || '/dashboard';
    const i18n = config.i18n || {};
    let searchTimer = null;

    function escapeSearchHtml(str) {
        const div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    function hideSearchResults() {
        if (globalSearchResults) {
            globalSearchResults.classList.add('d-none');
        }
    }

    async function performGlobalSearch(keyword) {
        if (!globalSearchResults) return;
        const q = keyword.trim();
        if (q.length === 0) {
            hideSearchResults();
            return;
        }

        try {
            const res = await fetch(globalSearchUrl + '?q=' + encodeURIComponent(q), {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            const items = data.items || [];

            if (items.length === 0) {
                globalSearchResults.innerHTML =
                    '<div class="text-center py-3 px-2 text-muted small">' +
                        '<i class="bi bi-search me-1"></i>' + escapeSearchHtml(i18n.noResultsFor || 'No results found for') + ' "' + escapeSearchHtml(q) + '"' +
                    '</div>';
            } else {
                globalSearchResults.innerHTML = items.map(function (item) {
                    return '<a href="' + escapeSearchHtml(item.url) + '" class="search-result-item">' +
                        '<div class="mt-1 text-primary"><i class="bi ' + escapeSearchHtml(item.icon || 'bi-search') + '"></i></div>' +
                        '<div class="flex-grow-1 min-w-0">' +
                            '<div class="fw-semibold text-truncate" style="font-size: 12.5px;">' + escapeSearchHtml(item.title) + '</div>' +
                            '<div class="text-muted text-truncate" style="font-size: 11px;">' + escapeSearchHtml(item.subtitle || '') + '</div>' +
                        '</div>' +
                        '<span class="badge text-bg-light border text-secondary flex-shrink-0" style="font-size: 10px;">' + escapeSearchHtml(item.badge || '') + '</span>' +
                    '</a>';
                }).join('') +
                '<div class="border-top mt-1 pt-1 px-2 pb-1 text-end">' +
                    '<a href="' + dashboardUrl + '?search=' + encodeURIComponent(q) + '" class="small fw-semibold text-decoration-none" style="color: var(--brand-blue); font-size: 11px;">' +
                        escapeSearchHtml(i18n.search || 'Search') + ' "' + escapeSearchHtml(q) + '" ' + escapeSearchHtml(i18n.inDashboard || 'in Dashboard') + ' <i class="bi bi-arrow-right"></i>' +
                    '</a>' +
                '</div>';
            }

            globalSearchResults.classList.remove('d-none');
        } catch (e) {
            console.error(e);
        }
    }

    if (globalSearchInput) {
        globalSearchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            const val = this.value;
            searchTimer = setTimeout(function () {
                performGlobalSearch(val);
            }, 220);
        });

        globalSearchInput.addEventListener('focus', function () {
            if (this.value.trim().length > 0) {
                performGlobalSearch(this.value);
            }
        });

        globalSearchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                hideSearchResults();
                this.blur();
            } else if (e.key === 'Enter') {
                e.preventDefault();
                const firstLink = globalSearchResults?.querySelector('.search-result-item');
                if (firstLink) {
                    window.location.href = firstLink.getAttribute('href');
                } else if (this.value.trim().length > 0) {
                    window.location.href = dashboardUrl + '?search=' + encodeURIComponent(this.value.trim());
                }
            }
        });

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                globalSearchInput.focus();
                globalSearchInput.select();
            }
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.navbar-search-wrapper')) {
                hideSearchResults();
            }
        });
    }

    // 3. Reusable Drag & Drop Upload Dropzones
    const MAX_UPLOAD_BYTES = 20 * 1024 * 1024; // 20 MB

    function formatUploadBytes(bytes) {
        if (!bytes || bytes <= 0) return '0 B';
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
        if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return bytes + ' B';
    }

    document.querySelectorAll('.js-upload-dropzone').forEach(function (zone) {
        const input = zone.querySelector('.upload-dropzone-input');
        const emptyEl = zone.querySelector('.js-dropzone-empty');
        const fileEl = zone.querySelector('.js-dropzone-file');
        const nameEl = zone.querySelector('.js-dropzone-filename');
        const sizeEl = zone.querySelector('.js-dropzone-filesize');
        const clearBtn = zone.querySelector('.js-dropzone-clear');
        const errorEl = zone.querySelector('.js-dropzone-error');

        if (!input) return;

        const allowedExts = (input.getAttribute('accept') || '')
            .split(',')
            .map(function (s) { return s.trim().toLowerCase(); })
            .filter(Boolean);

        function showError(msg) {
            if (!errorEl) return;
            errorEl.textContent = msg;
            errorEl.classList.remove('d-none');
        }

        function clearError() {
            if (!errorEl) return;
            errorEl.textContent = '';
            errorEl.classList.add('d-none');
        }

        function renderState() {
            const file = input.files && input.files[0] ? input.files[0] : null;
            if (file) {
                zone.classList.add('has-file');
                if (emptyEl) emptyEl.classList.add('d-none');
                if (fileEl) fileEl.classList.remove('d-none');
                if (nameEl) nameEl.textContent = file.name;
                if (sizeEl) sizeEl.textContent = formatUploadBytes(file.size);
            } else {
                zone.classList.remove('has-file');
                if (emptyEl) emptyEl.classList.remove('d-none');
                if (fileEl) fileEl.classList.add('d-none');
                if (nameEl) nameEl.textContent = '-';
                if (sizeEl) sizeEl.textContent = '-';
            }
        }

        function validateFile(file) {
            if (!file) return false;
            if (file.size > MAX_UPLOAD_BYTES) {
                showError(i18n.fileTooLarge || 'File size exceeds the maximum limit of 20 MB.');
                return false;
            }
            if (allowedExts.length > 0) {
                const lowerName = (file.name || '').toLowerCase();
                const isAllowed = allowedExts.some(function (ext) {
                    return lowerName.endsWith(ext);
                });
                if (!isAllowed) {
                    showError(i18n.unsupportedFileFormat || 'Unsupported file format.');
                    return false;
                }
            }
            return true;
        }

        function resetDropzone() {
            input.value = '';
            clearError();
            zone.classList.remove('is-dragover');
            renderState();
        }

        zone.addEventListener('dropzone:reset', resetDropzone);

        zone.addEventListener('click', function (e) {
            if (e.target.closest('.js-dropzone-clear') || e.target === input) return;
            input.click();
        });

        input.addEventListener('change', function () {
            clearError();
            const file = this.files && this.files[0] ? this.files[0] : null;
            if (file && !validateFile(file)) {
                this.value = '';
            }
            renderState();
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                resetDropzone();
            });
        }

        ['dragenter', 'dragover'].forEach(function (evtName) {
            zone.addEventListener(evtName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                zone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'dragend'].forEach(function (evtName) {
            zone.addEventListener(evtName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (!zone.contains(e.relatedTarget)) {
                    zone.classList.remove('is-dragover');
                }
            });
        });

        zone.addEventListener('drop', function (e) {
            e.preventDefault();
            e.stopPropagation();
            zone.classList.remove('is-dragover');
            clearError();

            const files = e.dataTransfer && e.dataTransfer.files ? e.dataTransfer.files : null;
            if (!files || files.length === 0) return;

            const file = files[0];
            if (!validateFile(file)) {
                input.value = '';
                renderState();
                return;
            }

            try {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
            } catch (err) {
                showError(i18n.dragDropNotSupported || 'Your browser does not support direct file drag & drop. Please click to choose a file.');
                return;
            }

            renderState();
        });
    });

    // 4. Shared Global Confirmation Modal (.js-confirm-action)
    const confirmModalEl = document.getElementById('globalConfirmModal');
    if (confirmModalEl) {
        const confirmForm = document.getElementById('globalConfirmModalForm');
        const confirmMethod = document.getElementById('globalConfirmModalMethod');
        const confirmPayload = document.getElementById('globalConfirmModalPayload');
        const confirmTitleText = document.getElementById('globalConfirmModalTitleText');
        const confirmIcon = document.getElementById('globalConfirmModalIcon');
        const confirmMessage = document.getElementById('globalConfirmModalMessage');
        const confirmSubjectBox = document.getElementById('globalConfirmModalSubjectBox');
        const confirmSubject = document.getElementById('globalConfirmModalSubject');
        const confirmSubtext = document.getElementById('globalConfirmModalSubtext');
        const confirmSubmitBtn = document.getElementById('globalConfirmModalSubmitBtn');

        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('.js-confirm-action');
            if (!trigger) return;

            e.preventDefault();

            const d = trigger.dataset;
            if (confirmForm) confirmForm.action = d.confirmUrl || '';
            if (confirmMethod) {
                const method = (d.confirmMethod || 'POST').toUpperCase();
                confirmMethod.value = method;
                confirmMethod.disabled = (method === 'POST');
            }
            if (confirmPayload) {
                if (d.confirmPayloadName) {
                    confirmPayload.name = d.confirmPayloadName;
                    confirmPayload.value = d.confirmPayloadValue || '';
                    confirmPayload.disabled = false;
                } else {
                    confirmPayload.name = '';
                    confirmPayload.value = '';
                    confirmPayload.disabled = true;
                }
            }
            if (confirmTitleText) confirmTitleText.textContent = d.confirmTitle || i18n.confirmAction || 'Confirm Action';
            if (confirmIcon) confirmIcon.className = 'bi ' + (d.confirmIcon || 'bi-question-circle text-primary');
            if (confirmMessage) confirmMessage.textContent = d.confirmMessage || '';

            if (confirmSubjectBox && confirmSubject && confirmSubtext) {
                if (d.confirmSubject && d.confirmSubject.trim() !== '') {
                    confirmSubject.textContent = d.confirmSubject;
                    confirmSubtext.textContent = d.confirmSubtext || '';
                    confirmSubtext.classList.toggle('d-none', !d.confirmSubtext);
                    confirmSubjectBox.classList.remove('d-none');
                } else {
                    confirmSubjectBox.classList.add('d-none');
                }
            }

            if (confirmSubmitBtn) {
                confirmSubmitBtn.className = 'btn btn-sm ' + (d.confirmBtnClass || 'btn-primary');
                const btnIcon = d.confirmBtnIcon ? '<i class="bi ' + d.confirmBtnIcon + '"></i> ' : '';
                confirmSubmitBtn.innerHTML = btnIcon + escapeSearchHtml(d.confirmBtnText || i18n.confirm || 'Confirm');
            }

            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(confirmModalEl).show();
            }
        });
    }

    // 5. Auto-Dismiss Alerts with Countdown Line (pause on hover)
    document.querySelectorAll('.js-auto-alert').forEach(function (alertEl) {
        const duration = Math.max(1200, parseInt(alertEl.dataset.duration || '2800', 10));
        alertEl.style.setProperty('--alert-duration', duration + 'ms');

        let remaining = duration;
        let startedAt = Date.now();
        let dismissed = false;
        let timerId = null;

        function dismissAlert() {
            if (dismissed) return;
            dismissed = true;
            clearTimeout(timerId);
            alertEl.classList.add('is-dismissing');
            setTimeout(function () {
                alertEl.remove();
            }, 300);
        }

        function startTimer() {
            if (dismissed) return;
            startedAt = Date.now();
            alertEl.classList.remove('is-paused');
            timerId = setTimeout(dismissAlert, remaining);
        }

        function pauseTimer() {
            if (dismissed) return;
            clearTimeout(timerId);
            remaining = Math.max(0, remaining - (Date.now() - startedAt));
            alertEl.classList.add('is-paused');
        }

        alertEl.addEventListener('mouseenter', pauseTimer);
        alertEl.addEventListener('mouseleave', startTimer);

        const closeBtn = alertEl.querySelector('.js-alert-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', dismissAlert);
        }

        startTimer();
    });
});
