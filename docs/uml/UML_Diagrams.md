# Dokumentasi UML — Sistem Inventaris & Manajemen Aset

Dokumen ini berisi 6 jenis diagram UML untuk **Sistem Inventaris & Manajemen Aset**. Penamaan dan alurnya dibuat ringkas serta mudah dibaca agar cocok untuk laporan tugas kuliah, dokumentasi proyek, maupun bahan presentasi.

**Peran Pengguna (Aktor) dalam Sistem:**
1. **Staff** — Pegawai yang dapat meminjam aset, meminta barang habis pakai, dan melaporkan kerusakan.
2. **Teknisi** — Petugas yang menangani diagnosa, perbaikan aset, serta mengajukan penghapusan aset yang rusak berat.
3. **Admin Gudang** — Pengelola stok barang, peminjaman/mutasi aset, berita acara, dan pelaksanaan stock opname.
4. **Owner** — Pimpinan yang memantau laporan dan memberikan persetujuan (*approval*) untuk stock opname maupun penghapusan aset.

---

## 1. Use Case Diagram

Diagram ini menggambarkan fitur apa saja yang bisa diakses oleh masing-masing peran pengguna.

```mermaid
flowchart LR
    Staff(["👤 Staff"])
    Tech(["👤 Teknisi"])
    Admin(["👤 Admin Gudang"])
    Owner(["👤 Owner"])

    subgraph SYS["Sistem Inventaris & Manajemen Aset"]
        direction TB
        UC0(("Scan QR Aset"))
        UC1(("Login & Logout"))
        UC2(("Kelola Profil"))
        UC3(("Lihat Dashboard & Notifikasi"))

        subgraph M["Master Data"]
            UC4(("Kelola Data Master<br/>User, Dept, Kategori, Lokasi, Supplier"))
        end

        subgraph S["Manajemen Stok"]
            UC5(("Kelola Katalog Barang"))
            UC6(("Lihat Kartu Stok"))
            UC7(("Catat Barang Masuk"))
            UC8(("Catat Barang Keluar"))
            UC9(("Ajukan Permintaan Barang"))
            UC10(("Verifikasi Permintaan Barang"))
        end

        subgraph A["Manajemen Aset"]
            UC11(("Registrasi Aset & QR Code"))
            UC12(("Ajukan Peminjaman Aset"))
            UC13(("Setujui / Tolak Peminjaman"))
            UC14(("Serah Terima & Pengembalian"))
            UC15(("Mutasi Lokasi / PIC Aset"))
            UC16(("Cetak Berita Acara"))
        end

        subgraph MT["Perbaikan & Penghapusan"]
            UC17(("Laporkan Kerusakan Aset"))
            UC18(("Proses Tiket Perbaikan"))
            UC19(("Ajukan Penghapusan Aset"))
        end

        subgraph AU["Audit & Persetujuan"]
            UC20(("Lakukan Stock Opname"))
            UC21(("Setujui Stock Opname"))
            UC22(("Setujui Penghapusan Aset"))
            UC23(("Lihat Riwayat Aktivitas"))
        end

        UC24(("Cetak Laporan PDF / Excel"))
    end

    Staff --- UC0 & UC1 & UC2 & UC3 & UC6 & UC9 & UC12 & UC17
    Tech  --- UC0 & UC1 & UC3 & UC9 & UC12 & UC17 & UC18 & UC19
    Admin --- UC4 & UC5 & UC7 & UC8 & UC10 & UC11 & UC13 & UC14 & UC15 & UC18 & UC19 & UC20 & UC23 & UC24
    Owner --- UC4 & UC21 & UC22 & UC23 & UC24

    UC10 -. "«include»" .-> UC8
    UC18 -. "«extend» (pakai suku cadang)" .-> UC8
    UC17 -. "«include»" .-> UC18
    UC14 -. "«include»" .-> UC16
    UC15 -. "«include»" .-> UC16
    UC20 -. "«include»" .-> UC21
```

> [!TIP]
> **Catatan baca:** Fitur umum seperti Login, Kelola Profil, Dashboard, Scan QR, Lihat Kartu Stok, Ajukan Peminjaman, dan Lapor Kerusakan bisa dipakai oleh semua peran yang sudah login. Garisnya hanya ditarik dari Staff/Teknisi agar diagram tetap rapi.

---

## 2. Activity Diagram

Activity diagram menunjukkan alur langkah demi langkah dari proses bisnis utama, lengkap dengan pembagian tugas tiap pihak (*swimlane*).

### 2.1 Proses Login

```mermaid
flowchart TD
    S((●)) --> A[Buka halaman login]
    A --> B[Masukkan email dan password]
    B --> C{Kredensial valid?}
    C -- Tidak --> E[Tampilkan pesan login gagal] --> B
    C -- Ya --> D{Status akun aktif?}
    D -- Tidak --> F[Tolak akses & tampilkan<br/>pesan akun nonaktif] --> B
    D -- Ya --> G[Buat sesi login & catat log] --> H[Masuk ke halaman Dashboard] --> X((◉))
```

### 2.2 Permintaan Barang sampai Barang Keluar

```mermaid
flowchart TD
    subgraph PEMOHON["Staff / Teknisi"]
        S((●)) --> A1[Buka menu Permintaan Barang]
        A1 --> A2[Pilih barang, jumlah, dan tujuan]
        A2 --> A3[Kirim pengajuan]
        R1[Terima notifikasi ditolak] --> X1((◉))
        R2[Terima notifikasi barang siap diambil] --> X2((◉))
    end
    subgraph SISTEM["Sistem"]
        B1[Simpan pengajuan dengan status Menunggu]
        B2{Stok barang mencukupi?}
        B3[Kurangi stok & catat mutasi keluar]
        B4{Stok di bawah batas minimum?}
        B5[Kirim peringatan stok menipis ke Admin]
        B6[Ubah status permintaan menjadi Selesai]
        B7[Batalkan proses & tampilkan pesan stok kurang]
    end
    subgraph ADMIN["Admin Gudang"]
        C1[Periksa daftar permintaan masuk]
        C2{Setujui permintaan?}
        C3[Tulis alasan penolakan]
        C4[Tentukan jumlah yang disetujui]
    end
    A3 --> B1 --> C1 --> C2
    C2 -- Tolak --> C3 --> R1
    C2 -- Setuju --> C4 --> B2
    B2 -- Tidak --> B7 --> C1
    B2 -- Ya --> B3 --> B4
    B4 -- Ya --> B5 --> B6
    B4 -- Tidak --> B6
    B6 --> R2
```

### 2.3 Peminjaman dan Pengembalian Aset

```mermaid
flowchart TD
    subgraph PEMINJAM["Peminjam (Staff / Teknisi)"]
        S((●)) --> P1[Pilih aset yang berstatus Tersedia]
        P1 --> P2[Isi tanggal pinjam, rencana kembali, & keperluan]
        P2 --> P3[Kirim pengajuan pinjam]
        P4[Terima notifikasi penolakan] --> X1((◉))
        P5[Ambil aset di gudang]
        P6[Kembalikan aset ke gudang]
    end
    subgraph SISTEM["Sistem"]
        Q0{Aset masih tersedia?}
        Q1[Simpan peminjaman berstatus Diajukan]
        Q2[Ubah status aset & pinjaman jadi Dipinjam]
        Q3[Buat Berita Acara Serah Terima]
        Q4[Ubah status aset jadi Tersedia & catat kondisi]
        Q5[Buat Berita Acara Pengembalian]
        QE[Tampilkan peringatan aset tidak tersedia]
    end
    subgraph ADMIN["Admin Gudang"]
        A1{Setujui peminjaman?}
        A2[Tolak pengajuan & beri catatan]
        A3[Setujui pengajuan]
        A4[Lakukan serah terima aset]
        A5[Periksa kondisi fisik aset]
    end
    P3 --> Q0
    Q0 -- Tidak --> QE --> P1
    Q0 -- Ya --> Q1 --> A1
    A1 -- Tolak --> A2 --> P4
    A1 -- Setuju --> A3 --> P5 --> A4 --> Q2 --> Q3 --> P6 --> A5 --> Q4 --> Q5 --> X2((◉))
```

### 2.4 Pelaporan Kerusakan, Perbaikan, hingga Penghapusan Aset

```mermaid
flowchart TD
    subgraph PELAPOR["Pelapor"]
        S((●)) --> L1[Pilih aset, tingkat urgensi,<br/>deskripsi, & foto kerusakan]
        L1 --> L2[Kirim laporan kerusakan]
    end
    subgraph SISTEM["Sistem"]
        M1[Ubah status aset menjadi Rusak]
        M2[Buat Laporan Kerusakan & Tiket Perbaikan]
        M3[Ubah status aset jadi Dalam Perbaikan]
        M4[Catat pemakaian suku cadang & kurangi stok]
        M5[Kembalikan status aset jadi Tersedia]
        M6[Tandai aset sebagai Rusak Berat]
        M7[Ubah status aset menjadi Dihapuskan]
    end
    subgraph TEKNISI["Teknisi / Admin"]
        T1[Lakukan diagnosa kerusakan]
        T2[Mulai perbaikan aset]
        T3{Perlu suku cadang?}
        T4{Berhasil diperbaiki?}
        T5[Ajukan proposal penghapusan aset]
    end
    subgraph OWNER["Owner"]
        O1{Setujui penghapusan?}
        O2[Tolak proposal & beri catatan]
    end
    L2 --> M1 --> M2 --> T1 --> T2 --> M3 --> T3
    T3 -- Ya --> M4 --> T4
    T3 -- Tidak --> T4
    T4 -- Ya --> M5 --> X1((◉))
    T4 -- Tidak --> M6 --> T5 --> O1
    O1 -- Ya --> M7 --> X2((◉))
    O1 -- Tidak --> O2 --> X3((◉))
```

### 2.5 Pelaksanaan Stock Opname

```mermaid
flowchart TD
    subgraph ADMIN["Admin Gudang"]
        S((●)) --> A1[Buat sesi Stock Opname baru]
        A2[Hitung fisik barang di gudang & input hasilnya]
        A3[Ajukan hasil opname ke Owner]
    end
    subgraph SISTEM["Sistem"]
        B1[Catat stok sistem saat ini sebagai pembanding]
        B2[Hitung selisih fisik vs sistem]
        B3[Ubah status menjadi Menunggu Approval]
        B4[Sesuaikan stok barang sesuai hasil hitung fisik]
        B5[Tandai opname Disetujui]
        B6[Tandai opname Ditolak]
    end
    subgraph OWNER["Owner"]
        O1{Setujui hasil opname?}
    end
    A1 --> B1 --> A2 --> B2 --> A3 --> B3 --> O1
    O1 -- Ya --> B4 --> B5 --> X1((◉))
    O1 -- Tidak --> B6 --> X2((◉))
```

---

## 3. Sequence Diagram

Sequence diagram menggambarkan urutan interaksi pesan antara pengguna, antarmuka, logika sistem, dan database.

### 3.1 Sequence Login

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant UI as Halaman Login
    participant S as Sistem Auth
    participant DB as Database

    U->>UI: Buka halaman login
    U->>UI: Isi email & password lalu klik Masuk
    UI->>S: Kirim data login
    S->>DB: Cari data user berdasarkan email
    DB-->>S: Data user ditemukan / kosong
    alt Email atau password salah
        S-->>UI: Kembalikan pesan error
        UI-->>U: Tampilkan "Email atau password salah"
    else Kredensial cocok
        alt Akun tidak aktif
            S-->>UI: Tolak login
            UI-->>U: Tampilkan "Akun dinonaktifkan"
        else Akun aktif
            S->>DB: Simpan riwayat aktivitas login
            S-->>UI: Arahkan ke Dashboard
            UI-->>U: Tampilkan halaman Dashboard
        end
    end
```

### 3.2 Sequence Verifikasi Permintaan Barang

```mermaid
sequenceDiagram
    actor Adm as Admin Gudang
    participant UI as Halaman Verifikasi
    participant Sys as Sistem Stok
    participant DB as Database
    participant Notif as Notifikasi

    Adm->>UI: Pilih "Setujui" & isi jumlah disetujui
    UI->>Sys: Proses persetujuan permintaan
    Sys->>DB: Periksa ketersediaan stok tiap barang
    alt Stok tidak mencukupi
        DB-->>Sys: Jumlah stok kurang
        Sys-->>UI: Batalkan transaksi & kirim pesan error
        UI-->>Adm: Tampilkan peringatan stok kurang
    else Stok mencukupi
        Sys->>DB: Simpan dokumen Barang Keluar (Outbound)
        Sys->>DB: Kurangi stok & catat Kartu Stok
        opt Stok di bawah minimum
            Sys->>Notif: Kirim peringatan stok menipis ke Admin
        end
        Sys->>DB: Ubah status permintaan jadi Selesai
        Sys->>Notif: Beritahu pemohon barang sudah diproses
        Sys-->>UI: Proses berhasil
        UI-->>Adm: Tampilkan notifikasi sukses
    end
```

### 3.3 Sequence Peminjaman & Pengembalian Aset

```mermaid
sequenceDiagram
    actor P as Peminjam
    actor Adm as Admin Gudang
    participant Sys as Sistem Aset
    participant DB as Database
    participant Notif as Notifikasi

    P->>Sys: Ajukan peminjaman aset (tanggal & keperluan)
    Sys->>DB: Cek apakah aset berstatus Tersedia
    Sys->>DB: Simpan pengajuan (status: Diajukan)
    Sys-->>P: Tampilkan detail pengajuan

    Adm->>Sys: Setujui pengajuan peminjaman
    Sys->>DB: Ubah status menjadi Disetujui
    Sys->>Notif: Kirim notifikasi disetujui ke Peminjam

    Adm->>Sys: Proses serah terima barang
    Sys->>DB: Ubah status aset & pinjaman jadi Dipinjam
    Sys->>DB: Buat Berita Acara Serah Terima
    Sys-->>Adm: Tampilkan Berita Acara (siap cetak)

    P->>Adm: Kembalikan aset fisik ke gudang
    Adm->>Sys: Input kondisi aset & konfirmasi pengembalian
    Sys->>DB: Kembalikan status aset jadi Tersedia
    Sys->>DB: Ubah status pinjaman jadi Dikembalikan
    Sys->>DB: Buat Berita Acara Pengembalian
    Sys-->>Adm: Tampilkan Berita Acara Pengembalian
```

### 3.4 Sequence Laporan Kerusakan & Perbaikan

```mermaid
sequenceDiagram
    actor R as Pelapor
    actor T as Teknisi
    participant Sys as Sistem Maintenance
    participant DB as Database

    R->>Sys: Kirim laporan kerusakan aset + foto
    Sys->>DB: Ubah status aset menjadi Rusak
    Sys->>DB: Simpan Laporan Kerusakan & Tiket Perbaikan
    Sys-->>R: Tampilkan nomor tiket perbaikan

    T->>Sys: Update diagnosa & mulai perbaikan
    Sys->>DB: Ubah status aset menjadi Dalam Perbaikan
    opt Menggunakan suku cadang dari gudang
        Sys->>DB: Catat pemakaian suku cadang & kurangi stok
    end
    alt Perbaikan berhasil
        T->>Sys: Tandai tiket Selesai
        Sys->>DB: Ubah status aset menjadi Tersedia (Kondisi: Baik)
    else Tidak dapat diperbaiki
        T->>Sys: Tandai Tidak Dapat Diperbaiki
        Sys->>DB: Tetapkan kondisi aset Rusak Berat
    end
    Sys-->>T: Tampilkan ringkasan biaya & status tiket
```

### 3.5 Sequence Approval Stock Opname oleh Owner

```mermaid
sequenceDiagram
    actor Adm as Admin Gudang
    actor O as Owner
    participant Sys as Sistem Audit
    participant DB as Database
    participant Notif as Notifikasi

    Adm->>Sys: Buat sesi Stock Opname
    Sys->>DB: Simpan daftar barang beserta stok sistem
    Adm->>Sys: Input hasil hitung fisik barang
    Sys->>DB: Hitung selisih & simpan (status: Selesai Hitung)
    Adm->>Sys: Ajukan ke Owner untuk persetujuan
    Sys->>DB: Ubah status menjadi Menunggu Approval
    Sys->>Notif: Kirim notifikasi ke Owner

    O->>Sys: Review selisih & pilih Setuju / Tolak
    alt Disetujui Owner
        Sys->>DB: Sesuaikan stok barang sesuai hasil hitung fisik
        Sys->>DB: Catat penyesuaian di Kartu Stok
        Sys->>DB: Ubah status opname menjadi Disetujui
    else Ditolak Owner
        Sys->>DB: Ubah status opname menjadi Ditolak
    end
    Sys->>DB: Simpan catatan approval & log audit
    Sys->>Notif: Beritahu Admin hasil keputusan Owner
    Sys-->>O: Tampilkan pesan proses selesai
```

---

## 4. Timing Diagram

Timing diagram menunjukkan perubahan status objek seiring berjalannya waktu. Karena Mermaid belum mendukung timing diagram secara bawaan, di sini disajikan dalam bentuk **tabel linimasa**, sedangkan versi diagram grafis standar UML tersedia pada file [timing_diagram.puml](file:///c:/Users/ASUS/Desktop/Project_webprog/docs/uml/timing_diagram.puml).

### 4.1 Linimasa Peminjaman Aset (Contoh: Pinjam Laptop 3 Hari)

| Waktu | Hari 1 (09:00) | Hari 1 (10:00) | Hari 1 (13:00) | Hari 4 (15:00) | Hari 4 (15:10) |
|---|---|---|---|---|---|
| **Peminjam** | Mengajukan pinjam | Menunggu | Mengambil laptop | Mengembalikan | Selesai |
| **Admin Gudang** | Belum memeriksa | Menyetujui | Serah terima | Cek kondisi | Selesai |
| **Status Pinjaman** | `Diajukan` | `Disetujui` | `Dipinjam` | `Dipinjam` | `Dikembalikan` |
| **Status Aset** | `Tersedia` | `Tersedia` | `Dipinjam` | `Dipinjam` | `Tersedia` |
| **Dokumen** | – | – | Berita Acara Pinjam | – | Berita Acara Kembali |

> **Aturan waktu:** Jika melewati `tanggal rencana kembali` tetapi status masih `Dipinjam`, sistem otomatis menandai peminjaman sebagai **Terlambat (Overdue)**.

### 4.2 Linimasa Perbaikan Aset (Contoh: Perbaikan Printer)

| Waktu | Hari 1 (Pagi) | Hari 1 (Siang) | Hari 2 | Hari 3 |
|---|---|---|---|---|
| **Laporan Kerusakan** | `Dilaporkan` | `Diproses` | `Diproses` | `Selesai` |
| **Tiket Perbaikan** | `Dilaporkan` | `Diagnosa` | `Dalam Perbaikan` | `Selesai` |
| **Status Aset** | `Rusak` | `Rusak` | `Dalam Perbaikan` | `Tersedia` |
| **Stok Tinta/Sparepart** | 10 unit | 10 unit | 8 unit *(terpakai 2)* | 8 unit |

---

## 5. State Transition Diagram

Diagram ini menggambarkan perubahan status (*state*) pada data-data penting di dalam sistem.

### 5.1 Siklus Hidup Status Aset

```mermaid
stateDiagram-v2
    [*] --> Tersedia : Aset didaftarkan
    Tersedia --> Dipinjam : Diserahterimakan ke peminjam
    Dipinjam --> Tersedia : Dikembalikan
    Tersedia --> Rusak : Ada laporan kerusakan
    Dipinjam --> Rusak : Rusak saat dipinjam
    Rusak --> DalamPerbaikan : Teknisi mulai memperbaiki
    DalamPerbaikan --> Tersedia : Perbaikan berhasil
    DalamPerbaikan --> RusakBerat : Tidak dapat diperbaiki
    Rusak --> RusakBerat : Tidak dapat diperbaiki
    RusakBerat --> MenungguDisposal : Diajukan penghapusan
    MenungguDisposal --> Dihapuskan : Disetujui Owner
    MenungguDisposal --> RusakBerat : Ditolak Owner
    Dihapuskan --> [*]

    DalamPerbaikan : Dalam Perbaikan
    RusakBerat : Rusak Berat
    MenungguDisposal : Menunggu Disposal
```

### 5.2 Status Peminjaman Aset

```mermaid
stateDiagram-v2
    [*] --> Diajukan : Staff mengajukan
    Diajukan --> Disetujui : Admin setuju
    Diajukan --> Ditolak : Admin tolak
    Disetujui --> Dipinjam : Serah terima barang
    Dipinjam --> Dikembalikan : Barang dikembalikan
    Ditolak --> [*]
    Dikembalikan --> [*]

    state Dipinjam {
        [*] --> TepatWaktu
        TepatWaktu --> Terlambat : Melewati batas tanggal kembali
    }
```

### 5.3 Status Permintaan Barang Habis Pakai

```mermaid
stateDiagram-v2
    [*] --> pending : Permintaan dikirim
    pending --> rejected : Ditolak Admin
    pending --> completed : Disetujui & stok dikeluarkan
    rejected --> [*]
    completed --> [*]
```

### 5.4 Status Tiket Perbaikan

```mermaid
stateDiagram-v2
    [*] --> Dilaporkan : Laporan kerusakan masuk
    Dilaporkan --> Diagnosa : Teknisi mengecek aset
    Diagnosa --> DalamPerbaikan : Mulai perbaikan
    DalamPerbaikan --> Selesai : Aset kembali normal
    Diagnosa --> TidakDapatDiperbaiki : Kerusakan terlalu parah
    DalamPerbaikan --> TidakDapatDiperbaiki : Gagal diperbaiki
    Selesai --> [*]
    TidakDapatDiperbaiki --> [*]

    DalamPerbaikan : Dalam Perbaikan
    TidakDapatDiperbaiki : Tidak Dapat Diperbaiki
```

### 5.5 Status Stock Opname & Proposal Penghapusan

```mermaid
stateDiagram-v2
    state "Stock Opname" as SO {
        [*] --> Draft : Sesi dibuat
        Draft --> SelesaiHitung : Input stok fisik
        SelesaiHitung --> MenungguApproval : Ajukan ke Owner
        MenungguApproval --> Disetujui : Owner setuju (stok disesuaikan)
        MenungguApproval --> Ditolak : Owner tolak
    }

    state "Proposal Penghapusan" as DP {
        [*] --> Diajukan_D : Teknisi/Admin mengajukan
        Diajukan_D --> Disetujui_D : Owner setuju (aset dihapuskan)
        Diajukan_D --> Ditolak_D : Owner tolak
    }
```

---

## 6. Class Diagram

Agar mudah dibaca dan jelas saat dimasukkan ke dalam laporan atau makalah, Class Diagram dibagi menjadi **4 modul utama**.

### 6.1 Modul Pengguna & Data Master

```mermaid
classDiagram
    direction LR
    class User {
        +string name
        +string email
        +enum role
        +bool is_active
        +isAdmin() bool
        +isStaff() bool
        +isTechnician() bool
        +isOwner() bool
    }
    class Department {
        +string code
        +string name
    }
    class Category {
        +string code
        +string name
        +enum type
    }
    class Unit {
        +string code
        +string name
    }
    class Location {
        +string code
        +string name
        +string building
        +string room
        +getFullLocation() string
    }
    class Supplier {
        +string code
        +string name
        +string phone
        +string address
    }

    Department "1" --> "*" User : memiliki
```

### 6.2 Modul Stok Barang Habis Pakai

```mermaid
classDiagram
    direction LR
    class Item {
        +string code
        +string name
        +decimal min_stock
        +decimal current_stock
        +decimal price
        +isLowStock() bool
    }
    class Inbound {
        +string document_number
        +date date
        +decimal total_amount
    }
    class InboundItem {
        +decimal quantity
        +decimal unit_price
        +decimal subtotal
    }
    class Outbound {
        +string document_number
        +date date
        +enum status
    }
    class OutboundItem {
        +decimal quantity
    }
    class ItemRequest {
        +string request_number
        +string purpose
        +date requested_date
        +enum status
    }
    class ItemRequestLine {
        +decimal quantity_requested
        +decimal quantity_approved
    }
    class StockMovement {
        +enum type
        +decimal quantity
        +decimal balance_before
        +decimal balance_after
    }

    Inbound "1" *-- "*" InboundItem
    InboundItem "*" --> "1" Item
    Outbound "1" *-- "*" OutboundItem
    OutboundItem "*" --> "1" Item
    ItemRequest "1" *-- "*" ItemRequestLine
    ItemRequestLine "*" --> "1" Item
    ItemRequest "1" --> "0..1" Outbound : menghasilkan
    Item "1" --> "*" StockMovement : tercatat di
```

### 6.3 Modul Aset & Peminjaman

```mermaid
classDiagram
    direction LR
    class Asset {
        +string asset_code
        +string name
        +string brand_model
        +string serial_number
        +enum condition
        +enum status
        +string qr_path
        +isAvailable() bool
    }
    class AssetLoan {
        +string loan_number
        +date loan_date
        +date expected_return_date
        +date actual_return_date
        +enum status
        +isOverdue() bool
    }
    class AssetTransfer {
        +string transfer_number
        +date transfer_date
        +string reason
    }
    class HandoverDocument {
        +string document_number
        +enum document_type
        +date date
    }

    Asset "1" --> "*" AssetLoan : dipinjam
    Asset "1" --> "*" AssetTransfer : dimutasi
    AssetLoan ..> HandoverDocument : cetak BA
    AssetTransfer ..> HandoverDocument : cetak BA
```

### 6.4 Modul Maintenance, Disposal & Audit

```mermaid
classDiagram
    direction LR
    class DamageReport {
        +string report_number
        +date report_date
        +enum urgency
        +enum status
    }
    class MaintenanceTicket {
        +string ticket_number
        +string diagnosis
        +string action_taken
        +decimal total_cost
        +enum status
    }
    class MaintenancePart {
        +decimal quantity
        +decimal subtotal
    }
    class DisposalProposal {
        +string proposal_number
        +enum disposal_method
        +decimal estimated_residual_value
        +enum status
    }
    class StockOpname {
        +string opname_number
        +string period_name
        +date start_date
        +enum status
    }
    class StockOpnameLine {
        +decimal system_stock
        +decimal physical_stock
        +decimal difference
    }
    class Approval {
        +string approvable_type
        +enum action
        +string notes
    }
    class AuditLog {
        +string action
        +json old_values
        +json new_values
    }

    DamageReport "1" --> "0..1" MaintenanceTicket : memicu
    MaintenanceTicket "1" *-- "*" MaintenancePart
    StockOpname "1" *-- "*" StockOpnameLine
    StockOpname "1" --> "*" Approval : disetujui lewat
    DisposalProposal "1" --> "*" Approval : disetujui lewat
```
