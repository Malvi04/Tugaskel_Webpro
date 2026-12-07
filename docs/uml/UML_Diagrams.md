# Dokumentasi UML — Sistem Inventaris & Manajemen Aset

Semua diagram di bawah ini saya buat langsung dari kode proyek: `routes/web.php`, controller, `app/Services`, model, dan migration.

**Aktor (dari enum `users.role`):** Admin (Admin Gudang), Staff, Technician (Teknisi), dan Owner (Pemilik/Pimpinan).

---

## 1. Use Case Diagram

```mermaid
flowchart LR
    Staff(["👤 Staff"])
    Tech(["👤 Teknisi"])
    Admin(["👤 Admin Gudang"])
    Owner(["👤 Owner"])

    subgraph SYS["Sistem Inventaris & Manajemen Aset"]
        direction TB
        UC0(("Scan QR Aset"))
        UC1(("Login / Logout"))
        UC2(("Kelola Profil & Password"))
        UC3(("Lihat Dashboard & Notifikasi"))

        subgraph M["Master Data"]
            UC4(("Kelola User, Departemen,<br/>Kategori, Satuan, Lokasi, Supplier"))
        end

        subgraph S["Modul Stok"]
            UC5(("Kelola Katalog Barang"))
            UC6(("Lihat Kartu Stok"))
            UC7(("Catat Barang Masuk (Inbound)"))
            UC8(("Catat Barang Keluar (Outbound)"))
            UC9(("Ajukan Permintaan Barang"))
            UC10(("Verifikasi Permintaan Barang"))
        end

        subgraph A["Modul Aset"]
            UC11(("Registrasi Aset + Generate QR"))
            UC12(("Ajukan Peminjaman Aset"))
            UC13(("Setujui / Tolak Peminjaman"))
            UC14(("Serah Terima & Pengembalian"))
            UC15(("Mutasi Aset"))
            UC16(("Cetak Berita Acara (PDF)"))
        end

        subgraph MT["Maintenance & Disposal"]
            UC17(("Laporkan Kerusakan"))
            UC18(("Kelola Tiket Perbaikan"))
            UC19(("Ajukan Penghapusan Aset"))
        end

        subgraph AU["Audit & Approval"]
            UC20(("Stock Opname"))
            UC21(("Approve Stock Opname"))
            UC22(("Approve Penghapusan Aset"))
            UC23(("Lihat Audit Log"))
        end

        UC24(("Laporan & Ekspor PDF/Excel"))
    end

    Staff --- UC0 & UC1 & UC2 & UC3 & UC6 & UC9 & UC12 & UC17
    Tech  --- UC0 & UC1 & UC3 & UC9 & UC12 & UC17 & UC18 & UC19
    Admin --- UC4 & UC5 & UC7 & UC8 & UC10 & UC11 & UC13 & UC14 & UC15 & UC16 & UC18 & UC19 & UC20 & UC23 & UC24
    Owner --- UC4 & UC21 & UC22 & UC23 & UC24

    UC10 -. "«include»" .-> UC8
    UC18 -. "«extend» (pakai suku cadang)" .-> UC8
    UC17 -. "«include» (tiket otomatis)" .-> UC18
    UC14 -. "«include»" .-> UC16
    UC15 -. "«include»" .-> UC16
    UC20 -. "«include»" .-> UC21
```

> [!NOTE]
> Semua aktor yang sudah login (Staff, Teknisi, Admin Gudang, Owner) dapat mengakses UC0–UC3 serta melihat kartu stok (UC6), mengajukan peminjaman (UC12), dan melaporkan kerusakan (UC17). Supaya diagram tidak terlalu padat, garis umum hanya digambar dari Staff dan Teknisi. Pembagian hak akses mengikuti middleware `role:` di `routes/web.php`.

---

## 2. Activity Diagram

### 2.1 Login

```mermaid
flowchart TD
    S((●)) --> A[Buka halaman /login]
    A --> B[Isi email & password]
    B --> C{Validasi kredensial<br/>Auth::attempt}
    C -- Gagal --> E[Tampilkan pesan error] --> B
    C -- Berhasil --> D{is_active?}
    D -- Tidak --> F[Logout paksa +<br/>pesan akun nonaktif] --> B
    D -- Ya --> G[Regenerate session +<br/>AuditService::log] --> H[Redirect ke Dashboard] --> X((◉))
```

### 2.2 Permintaan Barang → Verifikasi → Barang Keluar

```mermaid
flowchart TD
    subgraph PEMOHON["Staff / Teknisi"]
        S((●)) --> A1[Buka form permintaan]
        A1 --> A2[Pilih barang & jumlah,<br/>isi tujuan]
        A2 --> A3[Kirim permintaan]
        R1[Terima notifikasi DITOLAK] --> X1((◉))
        R2[Terima notifikasi SELESAI] --> X2((◉))
    end
    subgraph SISTEM["Sistem"]
        B1[Generate nomor REQ<br/>status = pending]
        B2[Buat Outbound<br/>StockService::recordOutbound]
        B3{Stok cukup?}
        B4[Kurangi current_stock<br/>+ catat StockMovement 'out']
        B5{Stok < min_stock?}
        B6[Kirim LowStockAlert ke Admin]
        B7[status = completed]
        B8[Rollback transaksi]
    end
    subgraph ADMIN["Admin Gudang"]
        C1[Buka halaman verifikasi]
        C2{Setujui?}
        C3[Isi alasan penolakan<br/>status = rejected]
        C4[Tentukan qty disetujui]
        C5[Lihat pesan error]
    end
    A3 --> B1 --> C1 --> C2
    C2 -- Tolak --> C3 --> R1
    C2 -- Setujui --> C4 --> B2 --> B3
    B3 -- Tidak --> B8 --> C5
    B3 -- Ya --> B4 --> B5
    B5 -- Ya --> B6 --> B7
    B5 -- Tidak --> B7
    B7 --> R2
```

### 2.3 Peminjaman Aset (Pengajuan → Serah Terima → Pengembalian)

```mermaid
flowchart TD
    subgraph PEMINJAM["Peminjam (Staff/Teknisi)"]
        S((●)) --> P1[Pilih aset berstatus Tersedia]
        P1 --> P2[Isi tanggal pinjam, rencana kembali, tujuan]
        P2 --> P3[Ajukan peminjaman]
        P4[Terima notifikasi ditolak] --> X1((◉))
        P5[Ambil aset di gudang]
        P6[Kembalikan aset]
    end
    subgraph SISTEM["Sistem"]
        Q0{Aset Tersedia?}
        Q1[Buat AssetLoan LND<br/>status = Diajukan]
        Q2[Asset.status = Dipinjam<br/>Loan.status = Dipinjam]
        Q3[Buat Berita Acara 'loan']
        Q4[Asset.status = Tersedia, update kondisi<br/>Loan.status = Dikembalikan]
        Q5[Buat Berita Acara 'return']
        QE[Tampilkan error]
    end
    subgraph ADMIN["Admin Gudang"]
        A1{Setujui?}
        A2[Loan.status = Ditolak + catatan]
        A3[Loan.status = Disetujui]
        A4[Proses serah terima]
        A5[Verifikasi kondisi aset]
    end
    P3 --> Q0
    Q0 -- Tidak --> QE --> P1
    Q0 -- Ya --> Q1 --> A1
    A1 -- Tolak --> A2 --> P4
    A1 -- Setujui --> A3 --> P5 --> A4 --> Q2 --> Q3 --> P6 --> A5 --> Q4 --> Q5 --> X2((◉))
```

### 2.4 Laporan Kerusakan → Perbaikan → Penghapusan

```mermaid
flowchart TD
    subgraph PELAPOR["Staff / Teknisi / Admin"]
        S((●)) --> L1[Pilih aset & isi urgensi,<br/>deskripsi, foto]
        L1 --> L2[Kirim laporan kerusakan]
    end
    subgraph SISTEM["Sistem"]
        M1[Asset.status = Rusak<br/>kondisi = Rusak Berat jika Tinggi,<br/>selain itu Rusak Ringan]
        M2[Buat DamageReport DMG<br/>+ MaintenanceTicket MTC otomatis]
        M3[Asset.status = Dalam Perbaikan]
        M4[Catat MaintenancePart +<br/>Outbound suku cadang]
        M5[Asset = Tersedia, kondisi Baik<br/>DamageReport = Selesai]
        M6[Asset = Rusak, kondisi Rusak Berat]
        M7[Asset = Dihapuskan]
    end
    subgraph TEKNISI["Teknisi / Admin"]
        T1[Diagnosa]
        T2[Mulai perbaikan]
        T3{Pakai suku cadang?}
        T4{Bisa diperbaiki?}
        T5[Ajukan Proposal Penghapusan]
    end
    subgraph OWNER["Owner"]
        O1{Setujui penghapusan?}
        O2[Proposal Ditolak]
    end
    L2 --> M1 --> M2 --> T1 --> T2 --> M3 --> T3
    T3 -- Ya --> M4 --> T4
    T3 -- Tidak --> T4
    T4 -- Ya --> M5 --> X1((◉))
    T4 -- Tidak --> M6 --> T5 --> O1
    O1 -- Ya --> M7 --> X2((◉))
    O1 -- Tidak --> O2 --> X3((◉))
```

### 2.5 Stock Opname

```mermaid
flowchart TD
    subgraph ADMIN["Admin Gudang"]
        S((●)) --> A1[Buat sesi SO<br/>pilih lokasi / kategori]
        A2[Input stok fisik per barang]
        A3[Ajukan ke Owner]
    end
    subgraph SISTEM["Sistem"]
        B1[Snapshot system_stock<br/>status = Draft]
        B2[Hitung selisih & nilai selisih<br/>status = Selesai Hitung]
        B3[status = Menunggu Approval<br/>notifikasi Owner]
        B4[adjustStock tiap baris yang selisih<br/>StockMovement adjustment_in/out]
        B5[status = Disetujui]
        B6[status = Ditolak]
        B7[Simpan Approval + AuditLog<br/>notifikasi pembuat SO]
    end
    subgraph OWNER["Owner"]
        O1{Setujui?}
    end
    A1 --> B1 --> A2 --> B2 --> A3 --> B3 --> O1
    O1 -- Ya --> B4 --> B5 --> B7
    O1 -- Tidak --> B6 --> B7
    B7 --> X((◉))
```

---

## 3. Sequence Diagram

### 3.1 Login

```mermaid
sequenceDiagram
    actor U as User
    participant V as login.blade
    participant AC as AuthController
    participant Auth as Auth (Guard)
    participant AS as AuditService
    participant DB as Database

    U->>V: Buka /login
    U->>AC: POST /login (email, password)
    AC->>Auth: attempt(credentials, remember)
    Auth->>DB: SELECT user WHERE email
    DB-->>Auth: user
    alt Kredensial salah
        Auth-->>AC: false
        AC-->>U: back() + error
    else Kredensial benar
        Auth-->>AC: true
        alt is_active = false
            AC->>Auth: logout()
            AC-->>U: back() + "Akun nonaktif"
        else aktif
            AC->>AS: log('user_login')
            AS->>DB: INSERT audit_logs
            AC-->>U: redirect /dashboard
        end
    end
```

### 3.2 Verifikasi Permintaan Barang (Approve → Outbound)

```mermaid
sequenceDiagram
    actor Adm as Admin
    participant IRC as ItemRequestController
    participant SS as StockService
    participant DNS as DocumentNumberService
    participant IT as Item
    participant SM as StockMovement
    participant N as Notification
    participant AS as AuditService

    Adm->>IRC: POST /stock/requests/{id}/verify (action=approve, lines)
    activate IRC
    IRC->>IRC: DB::transaction()
    loop tiap ItemRequestLine
        IRC->>IRC: update quantity_approved
    end
    IRC->>SS: recordOutbound(data, items, admin)
    activate SS
    SS->>DNS: generate('OUT')
    DNS-->>SS: OUT-xxxx
    SS->>SS: Outbound::create()
    loop tiap barang
        SS->>IT: lockForUpdate()
        alt stok < qty
            SS-->>IRC: throw Exception (stok tidak cukup)
            IRC-->>Adm: back() + error (rollback)
        else stok cukup
            SS->>IT: current_stock -= qty
            SS->>SM: create(type='out', before, after)
            opt isLowStock()
                SS->>N: send LowStockAlert ke Admin
            end
        end
    end
    SS->>AS: log('outbound_created')
    SS-->>IRC: Outbound
    deactivate SS
    IRC->>IRC: ItemRequest.status = completed
    IRC->>N: notify pemohon (Selesai Diproses)
    IRC->>AS: log('item_request_approved_and_outbound')
    IRC-->>Adm: redirect verification + success
    deactivate IRC
```

### 3.3 Siklus Peminjaman Aset

```mermaid
sequenceDiagram
    actor P as Peminjam
    actor Adm as Admin
    participant LC as AssetLoanController
    participant AsS as AssetService
    participant A as Asset
    participant L as AssetLoan
    participant HD as HandoverDocument
    participant N as Notification

    P->>LC: POST /assets/loans (asset_id, tanggal, tujuan)
    LC->>AsS: requestLoan(asset, data, user)
    AsS->>A: cek status == Tersedia
    AsS->>L: create(status=Diajukan, LND-xxx)
    LC-->>P: redirect detail peminjaman

    Adm->>LC: POST /assets/loans/{id}/approve
    LC->>L: update(status=Disetujui, approved_by)
    LC->>N: notify peminjam (Disetujui)

    Adm->>LC: POST /assets/loans/{id}/handover
    LC->>AsS: handoverLoan(loan, admin)
    AsS->>A: lockForUpdate, status=Dipinjam
    AsS->>L: status=Dipinjam, handover_by
    AsS->>HD: create(type=loan, BA-xxx)
    LC-->>Adm: redirect Berita Acara

    P->>Adm: Mengembalikan aset fisik
    Adm->>LC: POST /assets/loans/{id}/return (condition, notes)
    LC->>AsS: returnLoan(loan, admin, condition)
    AsS->>A: status=Tersedia, condition
    AsS->>L: status=Dikembalikan, actual_return_date
    AsS->>HD: create(type=return, BA-xxx)
    LC-->>Adm: redirect Berita Acara
```

### 3.4 Laporan Kerusakan & Update Tiket Perbaikan

```mermaid
sequenceDiagram
    actor R as Pelapor
    actor T as Teknisi
    participant DRC as DamageReportController
    participant MTC as MaintenanceTicketController
    participant A as Asset
    participant DR as DamageReport
    participant MT as MaintenanceTicket
    participant SS as StockService

    R->>DRC: POST /maintenance/damage-reports
    DRC->>A: lockForUpdate, status=Rusak, condition
    DRC->>DR: create(DMG-xxx, status=Dilaporkan)
    DRC->>MT: create(MTC-xxx, status=Dilaporkan)
    DRC-->>R: redirect detail laporan

    T->>MTC: PUT /maintenance/tickets/{id} (status, diagnosis, parts)
    MTC->>A: lockForUpdate()
    alt status = Dalam Perbaikan
        MTC->>A: status = Dalam Perbaikan
    else status = Selesai
        MTC->>A: status = Tersedia, condition = Baik
    else Tidak Dapat Diperbaiki
        MTC->>A: status = Rusak, condition = Rusak Berat
    end
    opt ada suku cadang
        MTC->>MTC: MaintenancePart::create()
        MTC->>SS: recordOutbound(maintenance_ticket_id, parts)
    end
    MTC->>MT: update(total_cost, status, dates)
    MTC->>DR: status = Selesai / Diproses
    MTC-->>T: redirect detail tiket
```

### 3.5 Approval Stock Opname oleh Owner

```mermaid
sequenceDiagram
    actor Adm as Admin
    actor O as Owner
    participant SOC as StockOpnameController
    participant AC as ApprovalController
    participant SO as StockOpname
    participant SS as StockService
    participant AP as Approval
    participant N as Notification

    Adm->>SOC: POST /audit/stock-opnames (periode, lokasi, kategori)
    SOC->>SO: create(status=Draft) + lines(system_stock)
    Adm->>SOC: POST /audit/stock-opnames/{id}/count (physical_stock[])
    SOC->>SO: hitung difference, status=Selesai Hitung
    Adm->>SOC: POST /audit/stock-opnames/{id}/submit-approval
    SOC->>SO: status=Menunggu Approval
    SOC->>N: notify semua Owner

    O->>AC: POST /audit/approvals/stock-opname/{id} (action, notes)
    alt approve
        loop baris dengan difference ≠ 0
            AC->>SS: adjustStock(item, physical_stock)
        end
        AC->>SO: status=Disetujui
    else reject
        AC->>SO: status=Ditolak
    end
    AC->>AP: create(approvable=SO, action)
    AC->>N: notify pembuat SO
    AC-->>O: back() + success
```

---

## 4. Timing Diagram

> [!NOTE]
> Mermaid belum punya jenis diagram timing. Karena itu timing diagram disajikan dalam dua bentuk: **tabel garis waktu** di bawah ini, dan **kode PlantUML** di [timing_diagram.puml](file:///c:/Users/ASUS/Desktop/Project_webprog/docs/uml/timing_diagram.puml). Kode PlantUML bisa di-render di plantuml.com atau lewat ekstensi PlantUML di VS Code.

### 4.1 Skenario Peminjaman Aset (contoh: pinjam 3 hari)

| Waktu | t0 (09:00 H) | t1 (10:00 H) | t2 (13:00 H) | t3 (H+3 15:00) | t4 (H+3 15:10) |
|---|---|---|---|---|---|
| **Peminjam** | Mengajukan | Menunggu | Menerima aset | Mengembalikan | Selesai |
| **Admin** | Idle | Menyetujui | Serah terima | Verifikasi kondisi | Idle |
| **AssetLoan.status** | `Diajukan` | `Disetujui` | `Dipinjam` | `Dipinjam` | `Dikembalikan` |
| **Asset.status** | `Tersedia` | `Tersedia` | `Dipinjam` | `Dipinjam` | `Tersedia` |
| **HandoverDocument** | – | – | BA *loan* dibuat | – | BA *return* dibuat |
| **Notifikasi** | – | "Disetujui" ke peminjam | – | – | – |

Batasan waktu: `expected_return_date` ≥ `loan_date`. Kalau sudah lewat tanggal rencana kembali dan aset belum dikembalikan, `AssetLoan::isOverdue()` bernilai **true**.

### 4.2 Skenario Perbaikan Aset

| Waktu | t0 | t1 | t2 | t3 |
|---|---|---|---|---|
| **DamageReport.status** | `Dilaporkan` | `Diproses` | `Diproses` | `Selesai` |
| **MaintenanceTicket.status** | `Dilaporkan` | `Diagnosa` | `Dalam Perbaikan` | `Selesai` |
| **Asset.status** | `Rusak` | `Rusak` | `Dalam Perbaikan` | `Tersedia` |
| **Item (suku cadang).current_stock** | 10 | 10 | 8 (outbound 2) | 8 |

---

## 5. State Transition Diagram

### 5.1 Status Aset (`assets.status`)

```mermaid
stateDiagram-v2
    [*] --> Tersedia : registerAsset()
    Tersedia --> Dipinjam : handoverLoan()
    Dipinjam --> Tersedia : returnLoan()
    Tersedia --> Rusak : Laporan kerusakan
    Dipinjam --> Rusak : Laporan kerusakan
    Rusak --> DalamPerbaikan : Tiket = Dalam Perbaikan
    DalamPerbaikan --> Tersedia : Tiket = Selesai
    DalamPerbaikan --> RusakBerat : Tidak Dapat Diperbaiki
    Rusak --> RusakBerat : Tidak Dapat Diperbaiki
    RusakBerat --> MenungguDisposal : Ajukan penghapusan
    MenungguDisposal --> Dihapuskan : Owner setuju
    MenungguDisposal --> RusakBerat : Owner tolak
    Dihapuskan --> [*]

    DalamPerbaikan : Dalam Perbaikan
    RusakBerat : Rusak / Rusak Berat
    MenungguDisposal : Menunggu Disposal
```

### 5.2 Status Peminjaman (`asset_loans.status`)

```mermaid
stateDiagram-v2
    [*] --> Diajukan : requestLoan()
    Diajukan --> Disetujui : approve()
    Diajukan --> Ditolak : reject()
    Disetujui --> Dipinjam : handover()
    Dipinjam --> Dikembalikan : returnProcess()
    Ditolak --> [*]
    Dikembalikan --> [*]
    state Dipinjam {
        [*] --> TepatWaktu
        TepatWaktu --> Terlambat : now > expected_return_date
    }
```

### 5.3 Status Permintaan Barang (`item_requests.status`)

```mermaid
stateDiagram-v2
    [*] --> pending : store()
    pending --> rejected : verifikasi (reject)
    pending --> completed : verifikasi (approve) + Outbound
    rejected --> [*]
    completed --> [*]
```

### 5.4 Status Tiket Perbaikan (`maintenance_tickets.status`)

```mermaid
stateDiagram-v2
    [*] --> Dilaporkan : DamageReport dibuat
    Dilaporkan --> Diagnosa
    Diagnosa --> DalamPerbaikan
    DalamPerbaikan --> Selesai
    Diagnosa --> TidakDapatDiperbaiki
    DalamPerbaikan --> TidakDapatDiperbaiki
    Selesai --> [*]
    TidakDapatDiperbaiki --> [*] : (opsional) Proposal Penghapusan
    DalamPerbaikan : Dalam Perbaikan
    TidakDapatDiperbaiki : Tidak Dapat Diperbaiki
```

### 5.5 Status Stock Opname & Proposal Penghapusan

```mermaid
stateDiagram-v2
    state "Stock Opname" as SO {
        [*] --> Draft : store()
        Draft --> SelesaiHitung : saveCount()
        SelesaiHitung --> SelesaiHitung : hitung ulang
        SelesaiHitung --> MenungguApproval : submitApproval()
        MenungguApproval --> Disetujui : Owner approve (adjustStock)
        MenungguApproval --> Ditolak : Owner reject
    }
    state "Disposal Proposal" as DP {
        [*] --> Diajukan_D : store()
        Diajukan_D --> Disetujui_D : Owner approve
        Diajukan_D --> Ditolak_D : Owner reject
    }
```

---

## 6. Class Diagram

```mermaid
classDiagram
    direction LR

    class User {
        +id: bigint
        +name: string
        +email: string
        +password: string
        +role: enum(admin,staff,technician,owner)
        +department_id: FK
        +phone: string
        +is_active: bool
        +isAdmin() bool
        +isStaff() bool
        +isTechnician() bool
        +isOwner() bool
    }
    class Department { +code +name +description }
    class Category { +code +name +type: enum(item,asset) }
    class Unit { +code +name }
    class Location { +code +name +building +room +rack +getFullLocation() }
    class Supplier { +code +name +contact_person +phone +email +address }

    class Item {
        +code +name
        +min_stock: decimal
        +current_stock: decimal
        +price: decimal
        +isLowStock() bool
    }
    class StockMovement {
        +type: enum(in,out,adjustment_in,adjustment_out)
        +quantity +balance_before +balance_after
        +reference_type +reference_id
    }
    class Inbound { +document_number +date +total_amount +notes }
    class InboundItem { +quantity +unit_price +subtotal }
    class Outbound { +document_number +date +status +notes }
    class OutboundItem { +quantity +notes }
    class ItemRequest {
        +request_number +purpose +requested_date
        +status: enum(pending,verified,approved,rejected,completed)
        +verified_at +rejection_reason
    }
    class ItemRequestLine { +quantity_requested +quantity_approved }

    class Asset {
        +asset_code +name +brand_model +serial_number
        +acquisition_date +acquisition_value
        +condition: enum(Baik,Rusak Ringan,Rusak Berat)
        +status: enum
        +photo_path +qr_path
        +isAvailable() bool
        +getCurrentValue()
    }
    class AssetLoan {
        +loan_number +loan_date +expected_return_date
        +actual_return_date +purpose
        +status: enum(Diajukan,Disetujui,Ditolak,Dipinjam,Dikembalikan)
        +isOverdue() bool
    }
    class AssetTransfer { +transfer_number +transfer_date +reason }
    class HandoverDocument { +document_number +document_type: enum(loan,return,transfer) +reference_id +date }

    class DamageReport { +report_number +report_date +urgency +description +status }
    class MaintenanceTicket {
        +ticket_number +diagnosis +action_taken +status
        +start_date +end_date +total_cost
        +disposal_recommended +disposal_reason
    }
    class MaintenancePart { +quantity +unit_price +subtotal }
    class DisposalProposal {
        +proposal_number +disposal_method: enum(Jual,Hibah,Musnahkan)
        +estimated_residual_value +repair_cost_estimate
        +status +approved_at +executed_at
    }

    class StockOpname { +opname_number +period_name +start_date +status +approved_at }
    class StockOpnameLine { +system_stock +physical_stock +difference +total_difference_value +is_adjusted }
    class Approval { +approvable_type +approvable_id +action: enum(approved,rejected) +notes }
    class AuditLog { +action +auditable_type +auditable_id +old_values +new_values +ip_address }

    class StockService {
        +recordInbound(data, items, user) Inbound
        +recordOutbound(data, items, user) Outbound
        +adjustStock(item, physical, soNo, user) StockMovement
        #notifyLowStock(item)
    }
    class AssetService {
        +registerAsset(data, photo, creator) Asset
        +requestLoan(asset, data, borrower) AssetLoan
        +handoverLoan(loan, admin) HandoverDocument
        +returnLoan(loan, admin, condition) HandoverDocument
        +transferAsset(asset, data, admin) HandoverDocument
    }
    class AuditService { +log(action, model, old, new)$ AuditLog }
    class DocumentNumberService { +generate(type)$ string }

    Department "1" --> "*" User
    Category "1" --> "*" Item
    Unit "1" --> "*" Item
    Location "1" --> "*" Item
    Category "1" --> "*" Asset
    Location "1" --> "*" Asset
    Department "1" --> "*" Asset
    User "1" --> "*" Asset : PIC

    Item "1" --> "*" StockMovement
    Supplier "1" --> "*" Inbound
    Inbound "1" *-- "*" InboundItem
    InboundItem "*" --> "1" Item
    Outbound "1" *-- "*" OutboundItem
    OutboundItem "*" --> "1" Item
    User "1" --> "*" ItemRequest : pemohon
    ItemRequest "1" *-- "*" ItemRequestLine
    ItemRequestLine "*" --> "1" Item
    ItemRequest "1" --> "0..1" Outbound

    Asset "1" --> "*" AssetLoan
    User "1" --> "*" AssetLoan : peminjam
    Asset "1" --> "*" AssetTransfer
    AssetLoan ..> HandoverDocument : loan/return
    AssetTransfer ..> HandoverDocument : transfer

    Asset "1" --> "*" DamageReport
    DamageReport "1" --> "0..1" MaintenanceTicket
    Asset "1" --> "*" MaintenanceTicket
    User "1" --> "*" MaintenanceTicket : teknisi
    MaintenanceTicket "1" *-- "*" MaintenancePart
    MaintenancePart "*" --> "1" Item
    MaintenanceTicket "1" --> "0..1" Outbound
    Asset "1" --> "*" DisposalProposal

    StockOpname "1" *-- "*" StockOpnameLine
    StockOpnameLine "*" --> "1" Item
    StockOpname "1" --> "*" Approval : morph
    DisposalProposal "1" --> "*" Approval : morph
    User "1" --> "*" AuditLog

    StockService ..> Item
    StockService ..> StockMovement
    StockService ..> Inbound
    StockService ..> Outbound
    AssetService ..> Asset
    AssetService ..> AssetLoan
    AssetService ..> HandoverDocument
    StockService ..> AuditService
    AssetService ..> AuditService
    StockService ..> DocumentNumberService
    AssetService ..> DocumentNumberService
```

---

## Temuan dari Kode (perlu dicek)

> [!WARNING]
> Waktu menyusun state diagram, saya menemukan beberapa nilai status yang dipakai di kode tetapi **tidak ada di enum migration**. Di MySQL mode strict, ini bisa membuat query gagal:
> - `assets.status = 'Rusak'` dipakai di `DamageReportController::store` dan `MaintenanceTicketController::update`. Enum hanya punya `Rusak Berat`.
> - `assets.status = 'Menunggu Disposal'` dipakai di `DisposalController::store`, padahal tidak ada di enum.
> - Pengecekan `'Rusak'` dan `'Disposed'` di `AssetService::transferAsset`, `DamageReportController`, dan `DisposalController` seharusnya memakai `'Dihapuskan'`.
> - `stock_opnames.approval_notes` di-update oleh `ApprovalController`, tetapi kolom itu tidak ada di migration.
> - Status `verified` dan `approved` di `item_requests` tidak pernah dipakai; alurnya langsung `pending → completed/rejected`.
