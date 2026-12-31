function formatCnpjMask(value) {
    const digits = (value || '').replace(/\D/g, '').slice(0, 14);
    if (digits.length <= 2) return digits;
    if (digits.length <= 5) return `${digits.slice(0, 2)}.${digits.slice(2)}`;
    if (digits.length <= 8) return `${digits.slice(0, 2)}.${digits.slice(2, 5)}.${digits.slice(5)}`;
    if (digits.length <= 12) return `${digits.slice(0, 2)}.${digits.slice(2, 5)}.${digits.slice(5, 8)}/${digits.slice(8)}`;
    return `${digits.slice(0, 2)}.${digits.slice(2, 5)}.${digits.slice(5, 8)}/${digits.slice(8, 12)}-${digits.slice(12)}`;
}

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

function initCnpjMasks() {
    document.querySelectorAll('[data-mask-cnpj]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = formatCnpjMask(input.value);
        });
    });
}

function syncEnquadramento(selectEl) {
    const wrapperId = selectEl.dataset.enqWrapper;
    const targetId = selectEl.dataset.enqField;
    const wrapper = wrapperId ? document.getElementById(wrapperId) : null;
    const field = targetId ? document.getElementById(targetId) : null;
    if (!wrapper || !field) return;

    const selectedOption = selectEl.options[selectEl.selectedIndex];
    const isSimples = (selectedOption?.dataset?.simples === '1');

    if (isSimples) {
        wrapper.classList.remove('hidden');
        field.required = true;
    } else {
        wrapper.classList.add('hidden');
        field.required = false;
        field.value = '';
    }
}

function initRegimeToggles() {
    document.querySelectorAll('[data-regime-toggle]').forEach((selectEl) => {
        syncEnquadramento(selectEl);
        selectEl.addEventListener('change', () => syncEnquadramento(selectEl));
    });
}

function initMobileMenu() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-menu');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {
        const isHidden = menu.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(!isHidden));
    });
}

function initToasts() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const closeBtn = toast.querySelector('[data-toast-close]');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => toast.remove());
        }
        window.setTimeout(() => {
            toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
            window.setTimeout(() => toast.remove(), 350);
        }, 5000);
    });
}

function initCompanyModal() {
    const modal = document.getElementById('company-modal');
    const searchInput = document.getElementById('modal-search-input');
    const listContainer = document.getElementById('modal-company-list');
    const searchUrl = modal?.dataset?.searchUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    if (!modal || !searchInput || !listContainer || !searchUrl) return;

    let debounceTimer = null;

    const renderList = (companies) => {
        if (!companies.length) {
            listContainer.innerHTML = `
                <div class="text-center py-10 px-4 text-sm text-slate-500">
                    Nenhuma empresa encontrada com esse critério.
                </div>
            `;
            return;
        }

        listContainer.innerHTML = companies.map((company) => `
            <form method="POST" action="${escapeHtml(company.selecionar_url)}" class="m-0">
                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" />
                <button type="submit"
                    class="w-full text-left p-3.5 rounded-xl border border-slate-200 hover:border-sercon-blue hover:bg-sercon-blue/5 transition-all flex items-center justify-between gap-3 cursor-pointer">
                    <div class="min-w-0">
                        <p class="font-bold text-sm text-sercon-charcoal truncate">${escapeHtml(company.razao_social)}</p>
                        <p class="text-xs text-slate-500 truncate mt-0.5">${escapeHtml(company.cnpj)} • ${escapeHtml(company.regime)}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sercon-blue/10 text-sercon-blue shrink-0">${escapeHtml(company.uf)}</span>
                </button>
            </form>
        `).join('');
    };

    const fetchCompanies = async (query = '') => {
        listContainer.innerHTML = `
            <div class="text-center py-10 text-xs text-slate-400">Buscando empresas...</div>
        `;
        try {
            const url = new URL(searchUrl, window.location.origin);
            if (query.trim() !== '') {
                url.searchParams.set('q', query.trim());
            }
            const response = await fetch(url.toString(), {
                headers: { Accept: 'application/json' },
            });
            const payload = await response.json();
            renderList(payload.data || []);
        } catch {
            listContainer.innerHTML = `
                <div class="text-center py-10 text-xs text-sercon-red">
                    Não foi possível carregar as empresas no momento.
                </div>
            `;
        }
    };

    const openModal = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        searchInput.value = '';
        fetchCompanies('');
        window.setTimeout(() => searchInput.focus(), 60);
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-open-company-modal]').forEach((btn) => {
        btn.addEventListener('click', openModal);
    });

    document.querySelectorAll('[data-close-company-modal]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    searchInput.addEventListener('input', () => {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => fetchCompanies(searchInput.value), 180);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function initTabs() {
    document.querySelectorAll('[data-tab-group]').forEach((group) => {
        const buttons = group.querySelectorAll('[data-tab-target]');
        const activate = (targetName) => {
            buttons.forEach((btn) => {
                const isActive = btn.dataset.tabTarget === targetName;
                btn.classList.toggle('border-sercon-blue', isActive);
                btn.classList.toggle('text-sercon-blue', isActive);
                btn.classList.toggle('bg-white', isActive);
                btn.classList.toggle('border-transparent', !isActive);
                btn.classList.toggle('text-slate-500', !isActive);
            });

            group.querySelectorAll('[data-tab-panel]').forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.tabPanel !== targetName);
            });
        };

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tabTarget;
                activate(target);
                const url = new URL(window.location.href);
                url.searchParams.set('tab', target);
                window.history.replaceState({}, '', url.toString());
            });
        });

        const initial = group.dataset.initialTab || buttons[0]?.dataset.tabTarget;
        if (initial) activate(initial);
    });
}

function initEditTributacaoModal() {
    const modal = document.getElementById('tributacao-edit-modal');
    const form = document.getElementById('tributacao-edit-form');
    const regimeSelect = document.getElementById('edit-trib-regime');
    const enqSelect = document.getElementById('edit-trib-enquadramento');
    const inicioInput = document.getElementById('edit-trib-inicio');
    const fimInput = document.getElementById('edit-trib-fim');

    if (!modal || !form) return;

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-edit-tributacao]').forEach((btn) => {
        btn.addEventListener('click', () => {
            form.action = btn.dataset.action || '';
            if (regimeSelect) regimeSelect.value = btn.dataset.regime || '';
            if (inicioInput) inicioInput.value = btn.dataset.inicio || '';
            if (fimInput) fimInput.value = btn.dataset.fim || '';
            if (regimeSelect) syncEnquadramento(regimeSelect);
            if (enqSelect) enqSelect.value = btn.dataset.enquadramento || '';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    document.querySelectorAll('[data-close-tributacao-modal]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function initMockNoteModal() {
    const modal = document.getElementById('mock-note-modal');
    if (!modal) return;

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-open-mock-note]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const setText = (id, value) => {
                const el = document.getElementById(id);
                if (el) el.textContent = value || '—';
            };
            setText('mock-note-title', trigger.dataset.nota);
            setText('mock-note-fornecedor', trigger.dataset.fornecedor);
            setText('mock-note-data', trigger.dataset.data);
            setText('mock-note-competencia', trigger.dataset.competencia);
            setText('mock-note-finalidade', trigger.dataset.finalidade);
            setText('mock-note-status', trigger.dataset.status);
            setText('mock-note-regra', trigger.dataset.regra);
            setText('mock-note-total', trigger.dataset.total);
            setText('mock-note-primeiro', trigger.dataset.primeiro);
            setText('mock-note-ultimo', trigger.dataset.ultimo);
            setText('mock-note-itens', trigger.dataset.itens);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    document.querySelectorAll('[data-close-mock-note]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initCnpjMasks();
    initRegimeToggles();
    initMobileMenu();
    initToasts();
    initCompanyModal();
    initTabs();
    initEditTributacaoModal();
    initMockNoteModal();
});
