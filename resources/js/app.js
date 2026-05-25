import axios from 'axios';
import.meta.glob(['../images/**']);

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// ============================================================
//  TAB SWITCHING
// ============================================================
let currentTab = 'beranda';

document.querySelectorAll('.nav-item').forEach((btn) => {
    btn.addEventListener('click', () => switchTab(btn.dataset.tab));
});

function switchTab(tab) {
    currentTab = tab;

    document.querySelectorAll('.tab-content').forEach((el) => {
        el.classList.toggle('hidden', el.dataset.tab !== tab);
    });

    document.querySelectorAll('.nav-item').forEach((btn) => {
        const isActive = btn.dataset.tab === tab;
        if (btn.closest('#sidebar') || btn.closest('#bottom-nav')) {
            btn.classList.toggle('text-tertiary', isActive);
            btn.classList.toggle('text-secondary', !isActive);
        }
    });
}

// ============================================================
//  CURRENCY INPUT MASK
// ============================================================
function formatCurrency(value) {
    const num = value.replace(/[^0-9]/g, '');
    if (!num) return '';
    return new Intl.NumberFormat('id-ID').format(parseInt(num, 10));
}

function parseCurrency(value) {
    return parseInt(value.replace(/[^0-9]/g, ''), 10) || 0;
}

document.querySelectorAll('input[inputmode="numeric"]').forEach((input) => {
    input.addEventListener('input', function () {
        const cursor = this.selectionStart;
        const raw = this.value.replace(/[^0-9]/g, '');
        this.value = formatCurrency(raw);
        const diff = this.value.length - raw.length;
        this.setSelectionRange(cursor + diff, cursor + diff);
    });
});

// ============================================================
//  TOAST NOTIFICATION
// ============================================================
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const colors = {
        success: 'bg-[#1a3a1a] border-[#2ecc71] text-[#2ecc71]',
        error: 'bg-[#3a1a1a] border-[#e74c3c] text-[#e74c3c]',
        info: 'bg-[#1a2a3a] border-tertiary text-tertiary',
    };

    const toast = document.createElement('div');
    toast.className = `${colors[type] || colors.info} border rounded-[8px] px-4 py-3 font-mono text-[0.82rem] shadow-lg transition-all duration-300 opacity-0 translate-x-4`;
    toast.textContent = message;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('opacity-0', 'translate-x-4');
    });

    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-x-4');
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// ============================================================
//  DASHBOARD RENDER
// ============================================================
function renderDashboard(data) {
    // --- Balance & Summary (Beranda tab) ---
    const balanceEl = document.getElementById('balance-display');
    const incomeEl = document.getElementById('income-display');
    const expenseEl = document.getElementById('expense-display');
    if (balanceEl) balanceEl.textContent = `Rp ${formatCurrency(String(Math.round(data.balance)))}`;
    if (incomeEl) incomeEl.textContent = `Rp ${formatCurrency(String(Math.round(data.income)))}`;
    if (expenseEl) expenseEl.textContent = `Rp ${formatCurrency(String(Math.round(data.expense)))}`;

    // --- Budgets (Beranda tab) ---
    const budgetsContainer = document.getElementById('budgets-container');
    const budgetsEmpty = document.getElementById('budgets-empty');
    if (budgetsContainer) {
        if (data.budgets.length === 0) {
            budgetsContainer.innerHTML = '';
            if (budgetsEmpty) { budgetsEmpty.classList.remove('hidden'); }
        } else {
            if (budgetsEmpty) { budgetsEmpty.classList.add('hidden'); }
            budgetsContainer.innerHTML = data.budgets.map((b) => {
                const warn = b.utilization > 80;
                return `
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-[0.75rem] w-24 shrink-0 ${warn ? 'text-orange-400' : 'text-primary'}">${b.category}</span>
                        <div class="flex-1 bg-neutral rounded-full h-1.5 overflow-hidden">
                            <div class="${warn ? 'bg-orange-400' : 'bg-tertiary'} h-full rounded-full transition-all duration-500" style="width:${Math.min(b.utilization, 100)}%"></div>
                        </div>
                        <span class="font-mono text-[0.65rem] text-secondary w-10 text-right shrink-0">${b.utilization}%</span>
                    </div>
                `;
            }).join('');
        }
    }

    // --- Riwayat tab ---
    const transactionsContainer = document.getElementById('transactions-container');
    const emptyState = document.getElementById('empty-state');
    if (transactionsContainer) {
        if (data.transactions.length === 0) {
            transactionsContainer.innerHTML = '';
            if (emptyState) emptyState.classList.remove('hidden');
        } else {
            if (emptyState) emptyState.classList.add('hidden');
            transactionsContainer.innerHTML = data.transactions.map((t) => {
                const isIncome = t.type === 'income';
                return `
                    <div class="flex items-center justify-between py-3 px-3 bg-surface rounded-[8px] border border-secondary/10">
                        <div class="flex flex-col min-w-0 gap-0.5">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-[0.65rem] text-secondary">${t.date}</span>
                                <span class="font-mono text-[0.65rem] text-secondary/50">${t.category}</span>
                            </div>
                            <span class="text-[0.82rem] truncate ${t.description ? '' : 'text-secondary/30'}">${t.description || '—'}</span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="font-mono text-[0.82rem] font-medium ${isIncome ? 'text-tertiary' : 'text-primary'}">${isIncome ? '+' : '-'} Rp ${formatCurrency(String(Math.round(t.amount)))}</span>
                            <button class="delete-transaction text-secondary/30 hover:text-[#e74c3c] transition-colors font-mono text-[0.7rem] p-1" data-id="${t.id}">✕</button>
                        </div>
                    </div>
                `;
            }).join('');

            transactionsContainer.querySelectorAll('.delete-transaction').forEach((btn) => {
                btn.addEventListener('click', function () {
                    deleteTransaction(this.dataset.id);
                });
            });
        }
    }

    // --- Kategori tab (full budgets) ---
    const budgetsFullContainer = document.getElementById('budgets-full-container');
    const budgetsFullEmpty = document.getElementById('budgets-full-empty');
    if (budgetsFullContainer) {
        if (data.budgets.length === 0) {
            budgetsFullContainer.innerHTML = '';
            if (budgetsFullEmpty) budgetsFullEmpty.classList.remove('hidden');
        } else {
            if (budgetsFullEmpty) budgetsFullEmpty.classList.add('hidden');
            budgetsFullContainer.innerHTML = data.budgets.map((b) => {
                const warn = b.utilization > 80;
                return `
                    <div class="bg-surface rounded-[10px] border border-secondary/20 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-mono text-[0.85rem] ${warn ? 'text-orange-400' : 'text-primary'}">${b.category}</span>
                            <span class="font-mono text-[0.72rem] text-secondary">Rp ${formatCurrency(String(Math.round(b.limit)))}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex-1 bg-neutral rounded-full h-2 overflow-hidden">
                                <div class="${warn ? 'bg-orange-400' : 'bg-tertiary'} h-full rounded-full transition-all duration-500" style="width:${Math.min(b.utilization, 100)}%"></div>
                            </div>
                            <span class="font-mono text-[0.72rem] text-secondary w-10 text-right">${b.utilization}%</span>
                        </div>
                    </div>
                `;
            }).join('');
        }
    }
}

// ============================================================
//  FETCH DASHBOARD DATA
// ============================================================
async function fetchDashboard() {
    try {
        const { data } = await axios.get('/api/dashboard');
        renderDashboard(data);
    } catch (err) {
        console.error('Dashboard poll error:', err);
    }
}

// ============================================================
//  DELETE TRANSACTION
// ============================================================
async function deleteTransaction(id) {
    try {
        const { data } = await axios.delete(`/transactions/${id}`);
        showToast(data.message, 'success');
        await fetchDashboard();
    } catch (err) {
        const msg = err.response?.data?.message || 'Gagal menghapus transaksi';
        showToast(msg, 'error');
    }
}

// ============================================================
//  TRANSACTION FORM
// ============================================================
const transactionForm = document.getElementById('transaction-form');
if (transactionForm) {
    transactionForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.set('amount', parseCurrency(formData.get('amount')));

        try {
            const { data } = await axios.post('/transactions', formData);
            showToast(data.message, 'success');
            this.reset();
            this.querySelector('[name="transaction_date"]').value = new Date().toISOString().split('T')[0];
            this.querySelector('[name="amount"]').value = '';
            switchTab('riwayat');
            await fetchDashboard();
        } catch (err) {
            const msg = err.response?.data?.message || 'Gagal menyimpan transaksi';
            showToast(msg, 'error');
        }
    });
}

// ============================================================
//  BUDGET FORM
// ============================================================
const showBudgetBtn = document.getElementById('show-budget-form-btn');
const budgetForm = document.getElementById('budget-form');
if (showBudgetBtn && budgetForm) {
    showBudgetBtn.addEventListener('click', function () {
        budgetForm.classList.toggle('hidden');
        this.classList.toggle('hidden');
    });
}

if (budgetForm) {
    budgetForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.set('amount_limit', parseCurrency(formData.get('amount_limit')));

        try {
            const { data } = await axios.post('/budgets', formData);
            showToast(data.message, 'success');
            this.classList.add('hidden');
            if (showBudgetBtn) showBudgetBtn.classList.remove('hidden');
            this.reset();
            this.querySelector('[name="period"]').value = new Date().toISOString().slice(0, 7);
            await fetchDashboard();
        } catch (err) {
            const msg = err.response?.data?.message || 'Gagal menyimpan anggaran';
            showToast(msg, 'error');
        }
    });
}

// ============================================================
//  AUDIO TOGGLE & CHA-CHING
// ============================================================
let audioEnabled = localStorage.getItem('audioEnabled') !== 'false';
const audioToggle = document.getElementById('audio-toggle');
if (audioToggle) {
    audioToggle.textContent = audioEnabled ? 'Nyala' : 'Mati';
    audioToggle.addEventListener('click', function () {
        audioEnabled = !audioEnabled;
        localStorage.setItem('audioEnabled', audioEnabled);
        this.textContent = audioEnabled ? 'Nyala' : 'Mati';
    });
}

function playChaChing() {
    if (!audioEnabled) return;
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.frequency.setValueAtTime(800, ctx.currentTime);
        osc.frequency.setValueAtTime(1200, ctx.currentTime + 0.1);
        gain.gain.setValueAtTime(0.3, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + 0.3);
    } catch (e) { /* silent */ }
}

const originalShowToast = showToast;
showToast = function (message, type = 'success') {
    originalShowToast(message, type);
    if (type === 'success') playChaChing();
};

// ============================================================
//  INIT
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    switchTab('beranda');
    fetchDashboard();
    setInterval(fetchDashboard, 5000);
});
