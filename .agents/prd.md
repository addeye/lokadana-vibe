# Product Requirement Document (PRD)

## Project Name: LokaDana (Household Financial Tracker)

### 1. Overview & Objectives

LokaDana adalah aplikasi web pencatatan keuangan rumah tangga (personal/family finance tracker) yang instan, efisien, dan berfokus pada privasi. Tanpa alur registrasi yang rumit di awal, aplikasi ini memungkinkan pengguna langsung mengelola anggaran bulanan, mencatat pengeluaran/pemasukan, dan melihat performa finansial secara _realtime_ dengan visualisasi yang tajam.

### 2. Tech Stack & Environment Target

- **Framework:** Laravel 13
- **Language:** PHP 8.4
- **Database:** MySQL
- **Frontend Utility:** TailwindCSS
- **Scripting:** Vanilla JavaScript (ES6+) + Axios

### 3. Core Features & Specifications

#### 3.1 Dashboard & Financial Summary

- Menampilkan metrik utama dalam format kartu ringkasan:
    - Total Saldo Saat Ini (Pemasukan - Pengeluaran)
    - Total Pemasukan Bulan Ini
    - Total Pengeluaran Bulan Ini
- Indikator visual statis alokasi anggaran (Persentase sisa budget).
- Desain minimalis modern bertema dark mode secara default.

#### 3.2 Transaksi Ledger (Pemasukan & Pengeluaran)

- **Input Transaksi Cepat:** Pengguna dapat menambahkan transaksi baru dengan komponen data:
    - Jumlah Uang (Input numerik otomatis terformat ribuan/Rupiah di frontend)
    - Tipe Transaksi (Enum: `income`, `expense`)
    - Kategori (Dropdown: Makan/Minum, Listrik/Air, Gaji, Investasi, Transportasi, Lainnya)
    - Tanggal Transaksi (Default ke hari ini)
    - Catatan/Deskripsi (Maksimal 100 karakter, opsional)
- **Log Riwayat:** Daftar transaksi terbaru dalam bentuk tabel minimalis dengan fitur hapus instan via AJAX.

#### 3.3 Alokasi Anggaran Bulanan (Budgeting Rules)

- Fitur untuk menetapkan batas atas pengeluaran per kategori (Contoh: Kategori "Makan/Minum" dibatasi Rp 2.000.000/bulan).
- **Sistem Warning Berubah Warna:** Jika pengeluaran pada suatu kategori sudah mencapai `>80%` dari anggaran, warna indikator teks kategori tersebut berubah menjadi warna peringatan (Aksen sekunder yang kontras).

#### 3.4 Live Reporting & Analytics (Polling Driven)

- Grafik batang atau bar-indicator horizontal sederhana yang menunjukkan perbandingan pengeluaran antar kategori.
- Data dashboard diperbarui secara _realtime_ sederhana menggunakan mekanisme Polling AJAX setiap 5 detik jika ada perubahan data di tab/perangkat lain (atau pasca-input tanpa _full page reload_).

#### 3.5 Session & Local Identity Lock

- Menggunakan session/cookie berbasis token enkripsi unik untuk mengunci kepemilikan data ledger keuangan, sehingga pengguna tidak diwajibkan membuat akun dengan password (anonymous household ledger).

#### 3.6 Security, Data Sanitization & Constraints

- Wajib melakukan sanitasi ketat terhadap input catatan/deskripsi transaksi menggunakan `HTMLPurifier` untuk mencegah XSS.
- Validasi Batasan Payload: Jumlah uang tidak boleh negatif, catatan maksimal 100 karakter.
- Penerapan Middleware CSRF Protection untuk seluruh request POST/DELETE transaksi.
- Rate Limiting: Maksimal 3 kali input transaksi per detik untuk mencegah _spamming_ database.

#### 3.7 Export & Utility Features

- **Tombol Export Data:** Fitur mengunduh ringkasan laporan keuangan bulanan berformat CSV secara instan.
- **Toggle Audio:** Efek suara kasir instan ("cha-ching") setiap kali transaksi berhasil diinput (bisa dinonaktifkan via tombol toggle).
- Toast Notification global untuk respons _Success_ (Transaksi Tersimpan), _Error_ (Gagal Validasi), dan _Info_.

### 4. Database Schema Structure

```sql
CREATE TABLE wallets (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    token_identifier VARCHAR(64) UNIQUE NOT NULL, -- Pengunci data berbasis session/cookie
    balance_cache DECIMAL(15, 2) DEFAULT 0.00,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE budgets (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    wallet_id BIGINT NOT NULL,
    category VARCHAR(50) NOT NULL,
    amount_limit DECIMAL(15, 2) NOT NULL,
    period VARCHAR(7) NOT NULL, -- Format: YYYY-MM
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (wallet_id) REFERENCES wallets(id) ON DELETE CASCADE,
    UNIQUE KEY wallet_category_period (wallet_id, category, period)
);

CREATE TABLE transactions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    wallet_id BIGINT NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    category VARCHAR(50) NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    description VARCHAR(100) NULL,
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (wallet_id) REFERENCES wallets(id) ON DELETE CASCADE
);
```
