# Design System & UI/UX Guidelines
## Theme Profile: Zed Dev (Warmer Than Pitch, Glyph-Sharp)

Dokumen ini adalah acuan mutlak bagi AI Agent dalam menyusun tata letak HTML dan kelas utilitas TailwindCSS untuk aplikasi LokaDana. Desain bersifat flat tanpa gradasi.

### 1. Color Palette Matrix
Komposisi visual harus didominasi oleh ruang negatif gelap (`neutral`).

| Token Name | Hex Code | Applied To | Description |
| :--- | :--- | :--- | :--- |
| `primary` | `#E5E4DF` | Core Text, Angka Nominal Besar, Icons | High contrast light-gray |
| `secondary`| `#7B7A74` | Borders, Kategori Muted, Label Form | Medium muted gray |
| `tertiary` | `#5FB5D6` | Tombol "Simpan Transaksi", Garis Progress Aktif | Cyan Accent (Satu driver interaction) |
| `neutral`   | `#161614` | Body Background, Fondasi Utama | Warm near-black |
| `surface`   | `#1D1D1B` | Kartu Saldo, Baris Tabel Ledger, Modals | Elevation container layer |
| `on-primary`| `#161614` | Teks di dalam tombol Tertiary | Dark font untuk kontras tinggi |

### 2. Typography Rules
- **Display Font (Nominal Saldo):** `JetBrains Mono`, Size: `3.2rem`, Weight: `500`, Letter Spacing: `-0.02em`
- **Heading 1 (H1 - Judul Modul):** `JetBrains Mono`, Size: `1.75rem`, Weight: `500`
- **Body Text (Daftar Catatan):** `Inter`, Size: `0.92rem`, Line Height: `1.55`
- **Label / Small Tag / Angka Rupiah:** `JetBrains Mono`, Size: `0.72rem` atau `0.92rem` bergantung penempatan.

### 3. Component Styling Tokens

#### 3.1 Primary Action Button (`button-primary`)
- **Tailwind Classes:** `bg-[#5FB5D6] text-[#161614] rounded-[6px] px-5 py-3 font-mono text-[0.92rem] font-medium transition-all hover:opacity-90 duration-200`

#### 3.2 Financial Cards (Container Layer)
- **Tailwind Classes:** `bg-[#1D1D1B] text-[#E5E4DF] rounded-[10px] p-6 border border-[#7B7A74]/20`

#### 3.3 Transaction Row Split Styles
- **Tipe Income (Pemasukan):** Angka nominal diberi penanda khusus tanpa merusak struktur dasar palette.
  - Class Teks: `text-[#5FB5D6] font-mono font-medium`
- **Tipe Expense (Pengeluaran):** Angka nominal menggunakan warna dasar teks primer atau border jika overbudget.
  - Class Teks Overbudget: `text-orange-400 font-mono` (Gunakan pengecualian orange ini secara ketat hanya jika budget `>80%`).

### 4. Layout Constraints (Do's and Don'ts)
- **DO:** Biarkan warna dasar `#161614` mendominasi halaman. Manfaatkan *negative space* untuk memisahkan antar komponen data keuangan agar tidak terasa padat.
- **DO:** Semua komponen form input (angka rupiah) wajib menggunakan `font-mono` agar pelurusan desimal presisi secara vertikal.
- **DON'T:** Jangan gunakan gradasi warna hijau untuk pemasukan atau merah untuk pengeluaran secara mencolok. Tetap pertahankan esensi *flat developer-style design* sesuai koridor palet warna di atas.
