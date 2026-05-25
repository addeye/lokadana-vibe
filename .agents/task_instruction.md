# Task Instruction & Agent Execution Guide

## Project: LokaDana (Household Financial Tracker)

Instruksi mutlak untuk AI Agent (OpenCode): Harap baca `prd.md` dan `design.md` secara utuh sebelum mengeksekusi runtutan langkah di bawah ini. Eksekusi harus dilakukan secara inkremental dan rapi.

---

## 📋 Implementation Checklist

### 1. Project Setup & Configuration

- [ ] Initialize Laravel 13 project with PHP 8.4 runtime settings.
- [ ] Configure TailwindCSS inside `tailwind.config.js` to index the explicit color tokens from `design.md`.
- [ ] Install and publish configuration for `HTMLPurifier` package.
- [ ] Initialize session base tracking to auto-generate `token_identifier` for first-time visitors.

### 2. Database & Migration Architecture

- [ ] Create migration file for `wallets` table including total balance cache fields.
- [ ] Create migration file for `budgets` table with multi-column unique constraints (`wallet_id`, `category`, `period`).
- [ ] Create migration file for `transactions` table with foreign key `ON DELETE CASCADE` links.

### 3. Models & Relationships Layer

- [ ] Build `Wallet` Model with structural mass assignment parameters and auto-generating uuid/token scopes.
- [ ] Build `Budget` Model with relation hooks connecting back to the core wallet infrastructure.
- [ ] Build `Transaction` Model ensuring sanitization hooks capture and clean description inputs before storage.

### 4. Backend Logic & Controller API Routing

- [ ] Create `DashboardController` executing optimization queries for financial caching aggregation.
- [ ] Create `TransactionController` handling dynamic asset sorting and transaction additions via AJAX.
- [ ] Create `BudgetController` to process threshold updates and percentage utilization calculations.
- [ ] Implement financial session locking verification inside a custom Route Middleware layer.

### 5. Security & Validation Hardening

- [ ] Wire up transaction payload rules (Amount: numeric/positive, Category: strictly whitelisted, Desc: max 100).
- [ ] Apply XSS protection blocks on all blade variable renderings.
- [ ] Configure Rate Limiter rules restricting rapid API ledger injections (max 3 transactions/sec).

### 6. Frontend Layout & Blade Views Construction

- [ ] Design structural master view incorporating `JetBrains Mono` and `Inter` font layers.
- [ ] Build Dashboard Interface housing the main balance component panel using `design.md` tokens.
- [ ] Create the uniform ledger transaction entry form using raw component tags.

### 7. Vanilla JavaScript & Realtime Polling Engine

- [ ] Program frontend text mask auto-formatting numeric entry values into readable currencies.
- [ ] Setup 5-second AJAX Short Polling to dynamically sync current spending levels across active sessions.
- [ ] Write asynchronous form dispatch hooks bypassing hard-reloads via native Axios commands.

### 8. Interactive Extras & Utilities

- [ ] Embed Web Audio engine capturing and triggering transaction completion sound effects.
- [ ] Integrate core toast notification modules adjusting alerts to flat palette aesthetics.
- [ ] Write dynamic data streams compiler processing memory contents down into download-ready CSV strings.

### 9. Automation Cleanup & Scheduling Task (Optional/Housekeeping)

- [ ] Create optional artisan maintenance commands to clear abandoned wallet hashes with zero items older than 90 days.

### 10. Final System Integration & Smoke Testing

- [ ] Verify arithmetic balance consistency under combined multi-category budget calculations.
- [ ] Validate alert system color changes when budget category metrics break the 80% boundary lines.

---

## ⚠️ Mandatory AI Agent Workflow Update Rule (PENTING!)

Setiap kali Anda selesai mengerjakan **satu sub-task** di atas, Anda **WAJIB** memperbarui file status pelacakan dengan tata cara berikut sebelum memberikan respon kepada pengguna:

1. Buka atau update file `.agents/tasklist.md` (Jika folder `.agents` belum ada, buat foldernya terlebih dahulu).
2. Ubah indikator task yang selesai dari `- [ ]` menjadi `- [x]`.
3. Tambahkan emoji ✅ tepat sebelum nama sub-task.
4. Perbarui baris metrik akumulasi kemajuan (Contoh: `Progress: 25% completed`).
5. Tambahkan baris log audit singkat di bagian bawah file berisi nama berkas yang baru saja Anda buat atau modifikasi.

### Contoh Format Log Status `.agents/tasklist.md`:

```markdown
## Current Project Status

Progress: 20% completed

### Checklist Status:

- [x] ✅ Task 2.1 - Create migration file for wallets table
- [x] ✅ Task 2.2 - Create migration file for budgets table
- [ ] Task 2.3 - Create migration file for transactions table

### Audit Log Change:

- Added: database/migrations/2026_05_25_000001_create_wallets_table.php
- Added: database/migrations/2026_05_25_000002_create_budgets_table.php
```
