/**
 * RS ORANGETECH ERP — Modular Admin UI Controller
 * Handles sidebar accordion state, desktop collapse, mobile drawer,
 * dropdowns, global quick-search, confirmation modal, and table helpers.
 */
(() => {
    const STORAGE_COLLAPSED = 'rs_erp_sidebar_collapsed';
    const STORAGE_GROUPS = 'rs_erp_open_nav_groups';

    const shell = document.querySelector('[data-admin-shell]');
    const sidebar = document.querySelector('[data-admin-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');

    // 1. Desktop Sidebar Collapse + Mobile Off-Canvas Drawer
    const syncCollapsedState = (collapsed) => {
        if (!shell) return;
        shell.classList.toggle('is-collapsed', collapsed);
        try {
            localStorage.setItem(STORAGE_COLLAPSED, collapsed ? '1' : '0');
        } catch (_) {}
    };

    if (shell && window.innerWidth > 1024) {
        try {
            if (localStorage.getItem(STORAGE_COLLAPSED) === '1') {
                shell.classList.add('is-collapsed');
            }
        } catch (_) {}
    }

    const openMobileSidebar = () => {
        if (!sidebar) return;
        sidebar.classList.add('is-mobile-open');
        backdrop?.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    };

    const closeMobileSidebar = () => {
        if (!sidebar) return;
        sidebar.classList.remove('is-mobile-open');
        backdrop?.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (window.innerWidth <= 1024) {
                if (sidebar?.classList.contains('is-mobile-open')) {
                    closeMobileSidebar();
                } else {
                    openMobileSidebar();
                }
            } else {
                syncCollapsedState(!shell?.classList.contains('is-collapsed'));
            }
        });
    });

    backdrop?.addEventListener('click', closeMobileSidebar);
    document.querySelectorAll('[data-sidebar-close]').forEach((el) => {
        el.addEventListener('click', closeMobileSidebar);
    });

    // 2. Hierarchical Parent-Child Nav Accordion + Persistence
    const loadSavedGroups = () => {
        try {
            const raw = localStorage.getItem(STORAGE_GROUPS);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (_) {
            return [];
        }
    };

    const saveGroups = (ids) => {
        try {
            localStorage.setItem(STORAGE_GROUPS, JSON.stringify(ids));
        } catch (_) {}
    };

    const savedGroups = new Set(loadSavedGroups());
    const navGroups = document.querySelectorAll('[data-nav-group]');

    navGroups.forEach((group) => {
        const key = group.getAttribute('data-nav-group') || '';
        const hasActiveChild = group.getAttribute('data-has-active') === '1';

        if (hasActiveChild || savedGroups.has(key)) {
            group.classList.add('is-open');
            savedGroups.add(key);
        }

        const trigger = group.querySelector(':scope > [data-nav-trigger]');
        trigger?.addEventListener('click', (e) => {
            // If sidebar is desktop-collapsed, expand it on parent click so children are visible
            if (window.innerWidth > 1024 && shell?.classList.contains('is-collapsed')) {
                syncCollapsedState(false);
                group.classList.add('is-open');
                savedGroups.add(key);
                saveGroups(Array.from(savedGroups));
                return;
            }

            e.preventDefault();
            const isOpen = group.classList.toggle('is-open');
            if (isOpen) {
                savedGroups.add(key);
            } else {
                savedGroups.delete(key);
            }
            saveGroups(Array.from(savedGroups));
        });
    });

    // 2b. Nested Sub-Group Accordions (e.g., HR Management -> Document Management)
    document.querySelectorAll('[data-nav-subgroup]').forEach((subgroup) => {
        const subKey = 'sub:' + (subgroup.getAttribute('data-nav-subgroup') || '');
        const hasActiveSub = subgroup.getAttribute('data-has-active') === '1';

        if (hasActiveSub || savedGroups.has(subKey)) {
            subgroup.classList.add('is-open');
            savedGroups.add(subKey);
        }

        const trigger = subgroup.querySelector(':scope > [data-nav-subtrigger]');
        trigger?.setAttribute('aria-expanded', subgroup.classList.contains('is-open') ? 'true' : 'false');
        trigger?.addEventListener('click', (e) => {
            e.preventDefault();
            const isOpen = subgroup.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen) {
                savedGroups.add(subKey);
            } else {
                savedGroups.delete(subKey);
            }
            saveGroups(Array.from(savedGroups));
        });
    });

    // 3. Generic Accessible Dropdowns (Notifications, Profile, Row Actions)
    const closeAllDropdowns = (except = null) => {
        document.querySelectorAll('[data-dropdown].is-open').forEach((dd) => {
            if (dd !== except) {
                dd.classList.remove('is-open');
                dd.querySelector('[data-dropdown-toggle]')?.setAttribute('aria-expanded', 'false');
            }
        });
    };

    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('[data-dropdown-toggle]');
        if (toggle) {
            e.preventDefault();
            e.stopPropagation();
            const dd = toggle.closest('[data-dropdown]');
            if (!dd) return;
            const willOpen = !dd.classList.contains('is-open');
            closeAllDropdowns(dd);
            dd.classList.toggle('is-open', willOpen);
            toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            return;
        }

        if (!e.target.closest('[data-dropdown-menu]')) {
            closeAllDropdowns();
        }
    });

    // 4. Global Quick-Jump Navigation Search (Topbar)
    const searchInput = document.querySelector('[data-global-nav-search]');
    const searchResults = document.querySelector('[data-global-nav-results]');

    if (searchInput && searchResults) {
        const collectMenuItems = () => {
            const seen = new Set();
            const items = [];
            document.querySelectorAll('.erp-nav-child, .erp-nav-single').forEach((link) => {
                const href = link.getAttribute('href');
                const label = (link.textContent || '').trim().replace(/\s+/g, ' ');
                const group = link.closest('[data-nav-group]')?.querySelector('.erp-nav-label')?.textContent?.trim() || 'Workspace';
                if (href && label && !seen.has(href)) {
                    seen.add(href);
                    items.push({ href, label, group });
                }
            });
            return items;
        };

        const menuItems = collectMenuItems();

        const renderSearchResults = (query) => {
            const q = query.trim().toLowerCase();
            if (!q) {
                searchResults.hidden = true;
                searchResults.innerHTML = '';
                return;
            }

            const matches = menuItems
                .filter((it) => it.label.toLowerCase().includes(q) || it.group.toLowerCase().includes(q))
                .slice(0, 8);

            if (matches.length === 0) {
                searchResults.innerHTML = '<div class="erp-search-empty">No matching admin pages found</div>';
            } else {
                searchResults.innerHTML = matches
                    .map((it) => `<a class="erp-search-hit" href="${it.href}"><strong>${it.label}</strong><span>${it.group}</span></a>`)
                    .join('');
            }
            searchResults.hidden = false;
        };

        searchInput.addEventListener('input', () => renderSearchResults(searchInput.value));
        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim()) renderSearchResults(searchInput.value);
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.erp-global-search')) {
                searchResults.hidden = true;
            }
        });

        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
    }

    // 5. Confirmation Modal Dialog for forms/buttons with [data-confirm]
    const confirmModal = document.querySelector('[data-confirm-modal]');
    let pendingForm = null;

    if (confirmModal) {
        const msgEl = confirmModal.querySelector('[data-confirm-message]');
        const titleEl = confirmModal.querySelector('[data-confirm-title]');
        const proceedBtn = confirmModal.querySelector('[data-confirm-proceed]');

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            const message = form.getAttribute('data-confirm');
            if (!message || form.dataset.confirmed === '1') return;

            e.preventDefault();
            pendingForm = form;
            if (titleEl) titleEl.textContent = form.getAttribute('data-confirm-title') || 'Confirm Action';
            if (msgEl) msgEl.textContent = message;
            confirmModal.hidden = false;
            proceedBtn?.focus();
        });

        proceedBtn?.addEventListener('click', () => {
            if (!pendingForm) return;
            pendingForm.dataset.confirmed = '1';
            confirmModal.hidden = true;
            pendingForm.submit();
            pendingForm = null;
        });

        confirmModal.querySelectorAll('[data-confirm-cancel]').forEach((btn) => {
            btn.addEventListener('click', () => {
                confirmModal.hidden = true;
                pendingForm = null;
            });
        });
    }

    // Escape key closes mobile drawer, dropdowns, search, and modals
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMobileSidebar();
            closeAllDropdowns();
            if (searchResults) searchResults.hidden = true;
            if (confirmModal) {
                confirmModal.hidden = true;
                pendingForm = null;
            }
        }
    });

    // 6. Client-side sortable column headers (`<th data-sort-col="idx">`)
    document.querySelectorAll('table th[data-sort-col]').forEach((th) => {
        th.classList.add('is-sortable');
        th.addEventListener('click', () => {
            const table = th.closest('table');
            const tbody = table?.querySelector('tbody');
            if (!tbody) return;

            const idx = Number(th.getAttribute('data-sort-col'));
            const asc = th.getAttribute('data-sort-dir') !== 'asc';
            table.querySelectorAll('th[data-sort-col]').forEach((h) => h.removeAttribute('data-sort-dir'));
            th.setAttribute('data-sort-dir', asc ? 'asc' : 'desc');

            const rows = Array.from(tbody.querySelectorAll('tr')).filter((r) => r.children.length > 1);
            rows.sort((a, b) => {
                const av = (a.children[idx]?.textContent || '').trim();
                const bv = (b.children[idx]?.textContent || '').trim();
                const an = parseFloat(av.replace(/[^\d.-]/g, ''));
                const bn = parseFloat(bv.replace(/[^\d.-]/g, ''));
                if (!Number.isNaN(an) && !Number.isNaN(bn) && /^[\s₹$€£,\d.-]+$/.test(av) && /^[\s₹$€£,\d.-]+$/.test(bv)) {
                    return asc ? an - bn : bn - an;
                }
                return asc ? av.localeCompare(bv) : bv.localeCompare(av);
            });
            rows.forEach((r) => tbody.appendChild(r));
        });
    });
})();
