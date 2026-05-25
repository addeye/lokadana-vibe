@extends('layouts.master')

@section('content')
    {{-- ===================== TAB: BERANDA ===================== --}}
    <div class="tab-content" data-tab="beranda">
        <div class="px-4 pt-5 pb-4">
            <p class="font-mono text-[0.72rem] text-secondary uppercase tracking-wide mb-1">Total Saldo</p>
            <p id="balance-display" class="font-mono text-[2.8rem] sm:text-[3.2rem] font-medium tracking-[-0.02em] leading-none">Rp 0</p>
        </div>

        <div class="px-4 grid grid-cols-2 gap-3 mb-6">
            <section class="bg-surface text-primary rounded-[10px] p-4 border border-secondary/20">
                <p class="font-mono text-[0.65rem] text-secondary mb-1">Pemasukan</p>
                <p id="income-display" class="text-tertiary font-mono text-[0.92rem] font-medium">Rp 0</p>
            </section>
            <section class="bg-surface text-primary rounded-[10px] p-4 border border-secondary/20">
                <p class="font-mono text-[0.65rem] text-secondary mb-1">Pengeluaran</p>
                <p id="expense-display" class="text-primary font-mono text-[0.92rem] font-medium">Rp 0</p>
            </section>
        </div>

        <div class="px-4 mb-6">
            <h2 class="font-mono text-[0.85rem] font-medium mb-3 text-secondary uppercase tracking-wide">Anggaran Bulanan</h2>
            <div id="budgets-container" class="space-y-2.5"></div>
            <p id="budgets-empty" class="font-mono text-[0.82rem] text-secondary/50 text-center py-6 hidden">Belum ada anggaran</p>
        </div>
    </div>

    {{-- ===================== TAB: RIWAYAT ===================== --}}
    <div class="tab-content hidden" data-tab="riwayat">
        <div class="px-4 pt-5 pb-4">
            <h2 class="font-mono text-[1.1rem] font-medium">Riwayat Transaksi</h2>
        </div>
        <div class="px-4">
            <div id="transactions-container" class="space-y-1"></div>
            <p id="empty-state" class="text-secondary font-mono text-[0.92rem] text-center py-12">Belum ada transaksi</p>
        </div>
    </div>

    {{-- ===================== TAB: TAMBAH ===================== --}}
    <div class="tab-content hidden" data-tab="tambah">
        <div class="px-4 pt-5 pb-4">
            <h2 class="font-mono text-[1.1rem] font-medium">Transaksi Baru</h2>
        </div>
        <div class="px-4">
            <form id="transaction-form" class="space-y-4">
                @csrf
                <div>
                    <label class="font-mono text-[0.72rem] text-secondary block mb-1.5">Jumlah</label>
                    <input type="text" name="amount" id="amount-input" inputmode="numeric" required
                        class="w-full bg-surface text-primary border border-secondary/20 rounded-[10px] px-4 py-3.5 font-mono text-[1.1rem] focus:outline-none focus:border-tertiary transition-colors placeholder-secondary/40"
                        placeholder="Rp 0">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="font-mono text-[0.72rem] text-secondary block mb-1.5">Tipe</label>
                        <select name="type" required
                            class="w-full bg-surface text-primary border border-secondary/20 rounded-[10px] px-4 py-3.5 font-mono text-[0.92rem] focus:outline-none focus:border-tertiary transition-colors">
                            <option value="expense">Pengeluaran</option>
                            <option value="income">Pemasukan</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-mono text-[0.72rem] text-secondary block mb-1.5">Tanggal</label>
                        <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                            class="w-full bg-surface text-primary border border-secondary/20 rounded-[10px] px-4 py-3.5 font-mono text-[0.92rem] focus:outline-none focus:border-tertiary transition-colors">
                    </div>
                </div>
                <div>
                    <label class="font-mono text-[0.72rem] text-secondary block mb-1.5">Kategori</label>
                    <select name="category" required
                        class="w-full bg-surface text-primary border border-secondary/20 rounded-[10px] px-4 py-3.5 font-mono text-[0.92rem] focus:outline-none focus:border-tertiary transition-colors">
                        <option value="Makan/Minum">Makan/Minum</option>
                        <option value="Listrik/Air">Listrik/Air</option>
                        <option value="Gaji">Gaji</option>
                        <option value="Investasi">Investasi</option>
                        <option value="Transportasi">Transportasi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="font-mono text-[0.72rem] text-secondary block mb-1.5">Catatan (opsional)</label>
                    <input type="text" name="description" maxlength="100" placeholder="Tambahkan catatan..."
                        class="w-full bg-surface text-primary border border-secondary/20 rounded-[10px] px-4 py-3.5 font-mono text-[0.92rem] focus:outline-none focus:border-tertiary transition-colors placeholder-secondary/40">
                </div>
                <button type="submit"
                    class="w-full bg-tertiary text-on-primary rounded-[10px] py-3.5 font-mono text-[0.92rem] font-medium transition-all hover:opacity-90 duration-200">
                    Simpan Transaksi
                </button>
            </form>
        </div>
    </div>

    {{-- ===================== TAB: KATEGORI ===================== --}}
    <div class="tab-content hidden" data-tab="kategori">
        <div class="px-4 pt-5 pb-4">
            <h2 class="font-mono text-[1.1rem] font-medium">Atur Anggaran</h2>
        </div>
        <div class="px-4">
            <div id="budgets-full-container" class="space-y-2.5 mb-6"></div>
            <p id="budgets-full-empty" class="font-mono text-[0.82rem] text-secondary/50 text-center py-6 hidden">Belum ada anggaran kategori</p>

            <hr class="border-secondary/10 my-4">
            <button id="show-budget-form-btn"
                class="w-full text-left text-tertiary font-mono text-[0.92rem] py-3 hover:opacity-90 transition-opacity">
                + Tambah / Ubah Anggaran
            </button>
            <form id="budget-form" class="hidden space-y-4 mt-4">
                @csrf
                <div>
                    <label class="font-mono text-[0.72rem] text-secondary block mb-1.5">Kategori</label>
                    <select name="category" required
                        class="w-full bg-surface text-primary border border-secondary/20 rounded-[10px] px-4 py-3.5 font-mono text-[0.92rem] focus:outline-none focus:border-tertiary transition-colors">
                        <option value="Makan/Minum">Makan/Minum</option>
                        <option value="Listrik/Air">Listrik/Air</option>
                        <option value="Gaji">Gaji</option>
                        <option value="Investasi">Investasi</option>
                        <option value="Transportasi">Transportasi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="font-mono text-[0.72rem] text-secondary block mb-1.5">Batas Anggaran (Rp)</label>
                    <input type="text" name="amount_limit" inputmode="numeric" required placeholder="Rp 0"
                        class="w-full bg-surface text-primary border border-secondary/20 rounded-[10px] px-4 py-3.5 font-mono text-[0.92rem] focus:outline-none focus:border-tertiary transition-colors placeholder-secondary/40">
                </div>
                <div>
                    <label class="font-mono text-[0.72rem] text-secondary block mb-1.5">Periode (YYYY-MM)</label>
                    <input type="text" name="period" value="{{ date('Y-m') }}" required placeholder="{{ date('Y-m') }}"
                        class="w-full bg-surface text-primary border border-secondary/20 rounded-[10px] px-4 py-3.5 font-mono text-[0.92rem] focus:outline-none focus:border-tertiary transition-colors placeholder-secondary/40">
                </div>
                <button type="submit"
                    class="w-full bg-tertiary text-on-primary rounded-[10px] py-3.5 font-mono text-[0.92rem] font-medium transition-all hover:opacity-90 duration-200">
                    Simpan Anggaran
                </button>
            </form>
        </div>
    </div>

    {{-- ===================== TAB: PROFIL ===================== --}}
    <div class="tab-content hidden" data-tab="profil">
        <div class="px-4 pt-5 pb-4">
            <h2 class="font-mono text-[1.1rem] font-medium">Profil</h2>
        </div>
        <div class="px-4 space-y-3">
            <div class="bg-surface rounded-[10px] border border-secondary/20 divide-y divide-secondary/10">
                <div class="flex items-center justify-between px-4 py-3.5">
                    <span class="font-mono text-[0.85rem]">Efek Suara</span>
                    <button id="audio-toggle"
                        class="font-mono text-[0.82rem] bg-neutral px-3 py-1.5 rounded-[6px] border border-secondary/20 transition-colors">
                        Nyala
                    </button>
                </div>
                <a href="/export/csv" class="flex items-center justify-between px-4 py-3.5 text-primary hover:opacity-80 transition-opacity">
                    <span class="font-mono text-[0.85rem]">Export CSV</span>
                    <span class="font-mono text-[0.72rem] text-secondary">Bulan ini</span>
                </a>
            </div>
            <div class="text-center pt-6">
                <p class="font-mono text-[0.72rem] text-secondary/40">LokaDana v1.0</p>
                <p class="font-mono text-[0.65rem] text-secondary/30 mt-1">Household Financial Tracker</p>
            </div>
        </div>
    </div>
@endsection
