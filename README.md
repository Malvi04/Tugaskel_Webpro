# SITOK — Sistem Informasi Tracking & Operasi Ketersediaan

**SITOK** (Sistem Informasi Tracking & Operasi Ketersediaan) adalah aplikasi web enterprise berbasis **Laravel 13** dan **MySQL** yang dirancang untuk mengelola siklus hidup aset fisik kantor serta manajemen persediaan barang habis pakai (BHP) secara akurat, real-time, dan terintegrasi. 

Aplikasi ini mengadopsi prinsip **Clean Code Architecture** (Thin Controllers, Dedicated Action/Service Classes, Form Request Validators, Policies & Gates, Audit Logging) dan mengintegrasikan template antarmuka profesional **Stack Admin (Bootstrap 4)** dari PIXINVENT.

---

## 🎯 Fitur & Modul Utama

### 1. Manajemen Hak Akses (Role-Based Access Control / RBAC)
Aplikasi mendukung 4 peran pengguna dengan hak akses terpisah:
- **Admin Gudang (`admin`)**: Mengelola data master, penerimaan barang masuk (Inbound), verifikasi dan pengeluaran barang (Outbound), registrasi aset, cetak label QR, serah terima & pengembalian pinjaman, mutasi aset, serta inisialisasi sesi Stock Opname.
- **Staf Operasional (`staff`)**: Mengajukan permintaan barang BHP kantor, mengajukan peminjaman aset kerja, dan melaporkan kerusakan aset.
- **Teknisi IT / Hardware (`technician`)**: Menangani laporan kerusakan, mendiagnosa dan mengeksekusi tiket perbaikan, menggunakan sparepart gudang (otomatis memotong stok), memberikan rekomendasi penghapusan aset (disposal) jika biaya servis melampaui nilai buku aset.
- **Owner / Pimpinan (`owner`)**: Memantau dashboard eksekutif, valuasi aset & stok persediaan, rekam jejak audit log, serta memegang otoritas tunggal untuk menyetujui (**Approval**) usulan penghapusan aset dan penyesuaian selisih Stock Opname.

### 2. Modul Stok (Barang Habis Pakai / BHP)
- **Katalog Barang**: Kode unik, kategori, satuan, lokasi rak, harga perolehan, batas stok minimum, dan stok terkini.
- **Inbound (Penerimaan)**: Pencatatan barang masuk dari supplier dengan multi-item dinamis.
- **Permintaan Barang (Item Request)**: Staf/Teknisi mengajukan kebutuhan barang; Admin Gudang melakukan verifikasi (approve parsial/reject) yang langsung mencatat Outbound secara otomatis.
- **Outbound (Pengeluaran)**: Pengurangan stok dengan surat jalan resmi (PDF).
- **Integritas Transaksi & Kartu Stok**: Setiap perubahan stok menggunakan `lockForUpdate()` dalam database transaction untuk mencegah *race condition* dan memastikan **stok tidak boleh negatif**. Dilengkapi buku besar mutasi (Kartu Stok) per barang dengan saldo berjalan (*running balance*) dan ekspor PDF.

### 3. Modul Siklus Hidup Aset (Asset Lifecycle & QR Code)
- **Registrasi & Penomoran Otomatis**: Format `AST-YYYY-XXXXX`.
- **QR Code Generator**: Otomatis menghasilkan file SVG resolusi tinggi murni berbasis server (`chillerlan/php-qrcode`) yang tersimpan di disk publik (`storage/app/public/assets/qrcodes/`).
- **Pencetakan Label QR**: Mendukung pratinjau dan cetak label batch siap tempel dengan ukuran label yang dapat disesuaikan.
- **Scanner Kamera Browser**: Fitur scan QR code langsung melalui kamera HP/laptop via HTML5-QRCode scanner, atau manual input kode aset. Dilengkapi halaman publik detail aset (`/scan/{asset_code}`).
- **Sirkulasi Peminjaman (Loan)**: Peminjaman aset hanya dapat dilakukan untuk aset yang berstatus **Tersedia**. Dilengkapi alur serah terima, pengembalian, dan pemeriksaan kondisi fisik.
- **Mutasi Aset & Berita Acara (BA)**: Mutasi antar ruangan/departemen serta Berita Acara resmi (PDF) untuk serah terima, pengembalian, dan transfer aset.

### 4. Modul Perawatan & Penghapusan Aset (Maintenance & Disposal)
- **Laporan Kerusakan**: Pelaporan kerusakan alat oleh staf dengan tingkat urgensi dan deskripsi kronologis.
- **Tiket Perbaikan (Maintenance Ticket)**: Diagnosa teknisi, estimasi pengerjaan, dan penggunaan sparepart yang langsung memotong stok gudang.
- **Rekomendasi Disposal**: Sistem mendeteksi kelayakan perbaikan berdasarkan perbandingan antara biaya servis versus nilai buku aset.
- **Usulan Penghapusan (Disposal Proposal)**: Pengajuan metode pelepasan aset (Jual/Hibah/Musnahkan) yang wajib menunggu persetujuan Owner.

### 5. Modul Audit & Approval
- **Stock Opname Terjadwal**: Sesi opname dengan snapshot otomatis stok sistem terkini berdasarkan filter lokasi atau kategori.
- **Pencatatan Fisik & Kalkulasi Selisih**: Formulir input fisik dengan kalkulasi varians (lebih/kurang) dan valuasi selisih rupiah secara instan.
- **Approval Center Owner**: Antrean persetujuan selisih Stock Opname dan proposal Disposal. 
- **Otomatisasi Penyesuaian**: Stok sistem **hanya** disesuaikan ke kartu stok setelah Owner menekan tombol Setujui (Approved).
- **Audit Log Lengkap**: Merekam jejak audit setiap aksi penting (*who, what, model, before/after JSON payload diff, IP address, user agent*).

### 6. Dashboard, Laporan & Ekspor Data
- **Dashboard Adaptif Peran**: Widget KPI real-time (Valuasi Aset, Nilai Stok, Peringatan Stok Minimum, Antrean Persetujuan).
- **Grafik Interaktif (Chart.js)**: Tren mutasi masuk vs keluar (6 bulan terakhir) dan komposisi status aset.
- **Pusat Laporan & Ekspor**:
  - Laporan Saldo & Nilai Persediaan Barang (PDF & Excel)
  - Laporan Mutasi In/Out Stok (PDF & Excel)
  - Laporan Buku Register & Status Inventaris Aset (PDF & Excel)
  - Laporan Biaya Perawatan & Servis (PDF & Excel)
  - Laporan Peminjaman Aset (PDF)

---

## 🔑 Kredensial Akun Pengguna Demo

Semua akun demo menggunakan kata sandi: **`password`**

| Peran (Role) | Email | Nama Pengguna | Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin Gudang** | `admin@sitok.com` | Budi Santoso | Master Data, Stok, Registrasi Aset, Peminjaman, Mutasi, SO |
| **Staf Operasional** | `staff@sitok.com` | Siti Rahma | Permintaan Barang, Peminjaman Aset, Lapor Kerusakan |
| **Teknisi** | `teknisi@sitok.com` | Joko Widodo | Laporan Kerusakan, Tiket Perbaikan, Usulan Disposal |
| **Owner / Direktur** | `owner@sitok.com` | Hendra Gunawan | Valuasi, Approval Center, Audit Trail, Laporan Eksekutif |

---

## 🛠️ Persyaratan Sistem & Instalasi

### Prasyarat
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `gd`/`xml`)
- Composer >= 2.0
- MySQL >= 8.0
- Node.js & NPM (opsional jika mengompilasi assets kustom)

### Langkah Instalasi

1. **Clone & Navigasi ke Direktori Proyek**:
   ```bash
   cd c:\Users\ASUS\Desktop\Project_webprog
   ```

2. **Instal Dependensi PHP (Composer)**:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (`.env`)**:
   Salin `.env.example` atau gunakan file `.env` yang sudah terpasang:
   ```env
   APP_NAME=SITOK
   APP_ENV=local
   APP_KEY=base64:...
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sitok_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Migrasi Database & Seeding Data Awal**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Hubungkan Symlink Storage Publik**:
   ```bash
   php artisan storage:link
   ```

6. **Menjalankan Automated Tests**:
   ```bash
   php artisan test
   ```

7. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Buka browser pada: `http://localhost:8000`

---

## 📂 Struktur Arsitektur Bersih (Clean Code Architecture)

```
app/
├── Exports/                     # Kelas Ekspor Excel (Maatwebsite Excel)
│   ├── AssetsExport.php
│   ├── ItemsStockExport.php
│   ├── MaintenanceCostExport.php
│   └── StockMovementsExport.php
├── Http/
│   ├── Controllers/             # Thin Controllers
│   │   ├── Asset/               # AssetController, AssetLoanController, Scanner, dll.
│   │   ├── Audit/               # StockOpnameController, ApprovalController, AuditLogController
│   │   ├── Maintenance/         # DamageReportController, MaintenanceTicketController, DisposalController
│   │   ├── Master/              # UserController, DepartmentController, CategoryController, dll.
│   │   ├── Report/              # ReportController (PDF & Excel generator)
│   │   └── Stock/               # ItemController, InboundController, ItemRequestController, dll.
│   ├── Middleware/
│   │   └── CheckRole.php        # Middleware pemeriksaan peran dinamis
│   └── Requests/                # Form Request Validation terisolasi
├── Models/                      # Eloquent Models & Relasi Lengkap
├── Notifications/               # Notifikasi sistem & peringatan stok menipis
└── Services/                    # Core Business Logic & Domain Services
    ├── AssetService.php         # Registrasi aset, generate SVG QR, alur pinjaman & Berita Acara
    ├── AuditService.php         # Perekaman log aktivitas & perubahan data
    ├── DocumentNumberService.php# Penomoran otomatis format standar
    └── StockService.php         # Transaksi stok aman, lockForUpdate, cegah stok negatif
```

---

## 📝 Format Dokumen Resmi
- **Aset**: `AST-YYYY-XXXXX` (Contoh: `AST-2026-00001`)
- **Barang Masuk (Inbound)**: `INB/YYYY/MM/XXXX`
- **Barang Keluar (Outbound)**: `OUT/YYYY/MM/XXXX`
- **Permintaan Barang**: `REQ/YYYY/MM/XXXX`
- **Peminjaman Aset**: `LND/YYYY/MM/XXXX`
- **Mutasi Aset**: `TRF/YYYY/MM/XXXX`
- **Berita Acara (BA)**: `BA/YYYY/MM/XXXX`
- **Laporan Kerusakan**: `LAP-RSK/YYYY/MM/XXXX`
- **Tiket Servis**: `TKT-SRV/YYYY/MM/XXXX`
- **Proposal Penghapusan**: `DSP/YYYY/MM/XXXX`
- **Stock Opname**: `SOP/YYYY/MM/XXXX`

---
© 2026 **SITOK** — Sistem Informasi Tracking & Operasi Ketersediaan. Dikembangkan dengan standar Clean Code dan keamanan enterprise.
