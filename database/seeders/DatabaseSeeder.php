<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Category;
use App\Models\DamageReport;
use App\Models\Department;
use App\Models\DisposalProposal;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use App\Models\Location;
use App\Models\MaintenanceTicket;
use App\Models\StockOpname;
use App\Models\StockOpnameLine;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Services\AssetService;
use App\Services\DocumentNumberService;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $stockService = app(StockService::class);
        $assetService = app(AssetService::class);

        // 1. Departments
        $deptIT = Department::create(['name' => 'IT & Sistem Informasi', 'code' => 'IT', 'description' => 'Divisi Teknologi Informasi dan Jaringan']);
        $deptOps = Department::create(['name' => 'Operasional & Logistik', 'code' => 'OPS', 'description' => 'Divisi Pengelolaan Gudang dan Operasional']);
        $deptFin = Department::create(['name' => 'Keuangan & Akuntansi', 'code' => 'FIN', 'description' => 'Divisi Keuangan dan Anggaran']);
        $deptHR = Department::create(['name' => 'Sumber Daya Manusia', 'code' => 'HRD', 'description' => 'Divisi Personalia dan SDM']);

        // 2. Users (Role: admin, staff, technician, owner)
        $admin = User::create([
            'name' => 'Budi Santoso',
            'email' => 'admin@sitok.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department_id' => $deptOps->id,
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        $staff = User::create([
            'name' => 'Siti Rahma',
            'email' => 'staff@sitok.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'department_id' => $deptOps->id,
            'phone' => '081234567891',
            'is_active' => true,
        ]);

        $technician = User::create([
            'name' => 'Joko Widodo',
            'email' => 'teknisi@sitok.com',
            'password' => Hash::make('password'),
            'role' => 'technician',
            'department_id' => $deptIT->id,
            'phone' => '081234567892',
            'is_active' => true,
        ]);

        $owner = User::create([
            'name' => 'Hendra Gunawan',
            'email' => 'owner@sitok.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'department_id' => null,
            'phone' => '081234567893',
            'is_active' => true,
        ]);

        // 3. Units
        $unitRim = Unit::create(['code' => 'RIM', 'name' => 'Rim']);
        $unitBox = Unit::create(['code' => 'BOX', 'name' => 'Box']);
        $unitPcs = Unit::create(['code' => 'PCS', 'name' => 'Pieces']);
        $unitUnit = Unit::create(['code' => 'UNT', 'name' => 'Unit']);
        $unitMeter = Unit::create(['code' => 'MTR', 'name' => 'Meter']);

        // 4. Categories
        $catATK = Category::create(['name' => 'Alat Tulis Kantor (ATK)', 'code' => 'ATK', 'type' => 'item', 'description' => 'Kertas, pena, map, dll']);
        $catHardware = Category::create(['name' => 'Komponen Komputer & Kabel', 'code' => 'HW', 'type' => 'item', 'description' => 'RAM, SSD, Kabel LAN, Pasta']);
        $catPrinterCons = Category::create(['name' => 'Tinta & Catridge', 'code' => 'INK', 'type' => 'item', 'description' => 'Tinta printer, toner']);

        $catLaptop = Category::create(['name' => 'Komputer & Laptop Kerja', 'code' => 'PC', 'type' => 'asset', 'description' => 'Laptop dan PC desktop']);
        $catServer = Category::create(['name' => 'Server & Jaringan', 'code' => 'SRV', 'type' => 'asset', 'description' => 'Server rak, switch, router']);
        $catElectronics = Category::create(['name' => 'Peralatan Elektronik', 'code' => 'ELC', 'type' => 'asset', 'description' => 'Printer kantor, proyektor']);

        // 5. Locations
        $locGudangA1 = Location::create(['name' => 'Gudang Utama - Rak A1', 'code' => 'GUD-A1', 'building' => 'Gedung A', 'room' => 'Lantai 1 Ruang 101']);
        $locGudangA2 = Location::create(['name' => 'Gudang Utama - Rak A2', 'code' => 'GUD-A2', 'building' => 'Gedung A', 'room' => 'Lantai 1 Ruang 101']);
        $locSparepart = Location::create(['name' => 'Gudang IT Sparepart', 'code' => 'IT-SP1', 'building' => 'Gedung B', 'room' => 'Lantai 2 Ruang IT']);
        $locServerRoom = Location::create(['name' => 'Ruang Server Lantai 2', 'code' => 'SRV-01', 'building' => 'Gedung B', 'room' => 'Lantai 2 Ruang Server']);
        $locOffice = Location::create(['name' => 'Kantor Operasional Lt. 1', 'code' => 'OPS-01', 'building' => 'Gedung A', 'room' => 'Ruang Kerja Bersama']);

        // 6. Suppliers
        $supSinar = Supplier::create([
            'name' => 'PT. Sinar Abadi Perkasa',
            'code' => 'SUP-SAP',
            'contact_person' => 'Agus Priyono',
            'phone' => '021-5551234',
            'email' => 'sales@sinarabadi.co.id',
            'address' => 'Jl. Daan Mogot No. 45, Jakarta Barat',
        ]);

        $supMitra = Supplier::create([
            'name' => 'CV. Mitra Mandiri Komputer',
            'code' => 'SUP-MMK',
            'contact_person' => 'Dewi Anggraini',
            'phone' => '021-7778899',
            'email' => 'order@mitrakomputer.com',
            'address' => 'Mangga Dua Mall Lt. 3 No. 12, Jakarta Pusat',
        ]);

        // 7. Items (BHP)
        $itemHVS = Item::create([
            'code' => 'ITM-0001',
            'name' => 'Kertas HVS PaperOne A4 80gr',
            'category_id' => $catATK->id,
            'unit_id' => $unitRim->id,
            'location_id' => $locGudangA1->id,
            'current_stock' => 0,
            'min_stock' => 10,
            'price' => 55000,
            'description' => 'Kertas print kantor warna putih bersih',
        ]);

        $itemPulpen = Item::create([
            'code' => 'ITM-0002',
            'name' => 'Pulpen Gel Pilot G2 0.5mm Hitam',
            'category_id' => $catATK->id,
            'unit_id' => $unitBox->id,
            'location_id' => $locGudangA1->id,
            'current_stock' => 0,
            'min_stock' => 5,
            'price' => 165000,
            'description' => '1 Box isi 12 pcs pulpen gel hitam',
        ]);

        $itemLAN = Item::create([
            'code' => 'ITM-0003',
            'name' => 'Kabel LAN UTP Cat6 Belden 3M',
            'category_id' => $catHardware->id,
            'unit_id' => $unitPcs->id,
            'location_id' => $locSparepart->id,
            'current_stock' => 0,
            'min_stock' => 10,
            'price' => 35000,
            'description' => 'Kabel patch cord Cat6 pabrikan RJ45',
        ]);

        $itemSSD = Item::create([
            'code' => 'ITM-0004',
            'name' => 'SSD NVMe Kingston NV2 500GB M.2',
            'category_id' => $catHardware->id,
            'unit_id' => $unitUnit->id,
            'location_id' => $locSparepart->id,
            'current_stock' => 0,
            'min_stock' => 3,
            'price' => 560000,
            'description' => 'Sparepart upgrade laptop dan workstation',
        ]);

        $itemRAM = Item::create([
            'code' => 'ITM-0005',
            'name' => 'RAM SODIMM DDR4 8GB 3200MHz',
            'category_id' => $catHardware->id,
            'unit_id' => $unitUnit->id,
            'location_id' => $locSparepart->id,
            'current_stock' => 0,
            'min_stock' => 4,
            'price' => 310000,
            'description' => 'Memori laptop teknisi',
        ]);

        $itemTinta = Item::create([
            'code' => 'ITM-0006',
            'name' => 'Tinta Botol Epson 003 Black Original',
            'category_id' => $catPrinterCons->id,
            'unit_id' => $unitBox->id,
            'location_id' => $locGudangA2->id,
            'current_stock' => 0,
            'min_stock' => 8,
            'price' => 85000,
            'description' => 'Tinta original printer L3110 / L3210',
        ]);

        // 8. Record Initial Inbounds via StockService (Transaction & movements)
        $inbound1 = $stockService->recordInbound([
            'supplier_id' => $supSinar->id,
            'date' => now()->subDays(5)->toDateString(),
            'notes' => 'Pengadaan rutin ATK awal bulan',
        ], [
            ['item_id' => $itemHVS->id, 'quantity' => 50, 'unit_price' => 55000],
            ['item_id' => $itemPulpen->id, 'quantity' => 15, 'unit_price' => 165000],
            ['item_id' => $itemTinta->id, 'quantity' => 20, 'unit_price' => 85000],
        ], $admin);

        $inbound2 = $stockService->recordInbound([
            'supplier_id' => $supMitra->id,
            'date' => now()->subDays(3)->toDateString(),
            'notes' => 'Pengadaan komponen hardware & sparepart IT',
        ], [
            ['item_id' => $itemLAN->id, 'quantity' => 40, 'unit_price' => 35000],
            ['item_id' => $itemSSD->id, 'quantity' => 10, 'unit_price' => 560000],
            ['item_id' => $itemRAM->id, 'quantity' => 8, 'unit_price' => 310000],
        ], $admin);

        // 9. Register Assets via AssetService (SVG QR Codes generated)
        $asset1 = $assetService->registerAsset([
            'name' => 'Lenovo ThinkPad T14 Gen 3 Core i7 16GB',
            'category_id' => $catLaptop->id,
            'location_id' => $locOffice->id,
            'department_id' => $deptOps->id,
            'brand_model' => 'Lenovo ThinkPad T14 Gen 3',
            'serial_number' => 'PF-289AK01',
            'purchase_date' => now()->subMonths(6)->toDateString(),
            'purchase_price' => 18500000,
            'current_value' => 16500000,
            'condition' => 'Baik',
            'specification' => 'Intel Core i7-1260P, RAM 16GB, SSD 512GB, Win 11 Pro',
        ], null, $admin);

        $asset2 = $assetService->registerAsset([
            'name' => 'Apple MacBook Air 13 M2 8GB 256GB Midnight',
            'category_id' => $catLaptop->id,
            'location_id' => $locOffice->id,
            'department_id' => $deptOps->id,
            'brand_model' => 'MacBook Air M2',
            'serial_number' => 'C02G901AKMD',
            'purchase_date' => now()->subMonths(4)->toDateString(),
            'purchase_price' => 17200000,
            'current_value' => 15500000,
            'condition' => 'Baik',
            'specification' => 'Apple M2 8-core CPU, 8-core GPU, 8GB RAM, 256GB SSD',
        ], null, $admin);

        $asset3 = $assetService->registerAsset([
            'name' => 'Server Dell PowerEdge R440 Xeon Silver 16-Core',
            'category_id' => $catServer->id,
            'location_id' => $locServerRoom->id,
            'department_id' => $deptIT->id,
            'brand_model' => 'Dell PowerEdge R440 Rack 1U',
            'serial_number' => 'SRV-DEL-77891',
            'purchase_date' => now()->subYear()->toDateString(),
            'purchase_price' => 45000000,
            'current_value' => 38000000,
            'condition' => 'Baik',
            'specification' => 'Intel Xeon Silver 4210R, 64GB DDR4 ECC, 2x 1.2TB SAS 10K RAID1',
        ], null, $admin);

        $asset4 = $assetService->registerAsset([
            'name' => 'Printer Epson EcoTank L3210 All-in-One',
            'category_id' => $catElectronics->id,
            'location_id' => $locOffice->id,
            'department_id' => $deptOps->id,
            'brand_model' => 'Epson L3210',
            'serial_number' => 'EPS-L3210-9921',
            'purchase_date' => now()->subMonths(8)->toDateString(),
            'purchase_price' => 2750000,
            'current_value' => 2200000,
            'condition' => 'Baik',
            'specification' => 'Print, Scan, Copy Ink Tank System',
        ], null, $admin);

        $asset5 = $assetService->registerAsset([
            'name' => 'Proyektor Epson EB-X500 3600 Lumens',
            'category_id' => $catElectronics->id,
            'location_id' => $locOffice->id,
            'department_id' => $deptOps->id,
            'brand_model' => 'Epson EB-X500',
            'serial_number' => 'PRJ-EPS-00122',
            'purchase_date' => now()->subMonths(18)->toDateString(),
            'purchase_price' => 6800000,
            'current_value' => 3500000,
            'condition' => 'Rusak Berat',
            'specification' => '3LCD Technology, XGA 1024x768, 3600 ANSI Lumens',
        ], null, $admin);

        // Update asset5 status to 'Rusak Berat' for disposal flow demo
        $asset5->update(['status' => 'Rusak Berat']);

        // 10. Sample Loan Flow (MacBook Air loaned to Siti Rahma)
        $loan = $assetService->requestLoan($asset2, [
            'purpose' => 'Presentasi proposal tender luar kota selama 3 hari',
            'loan_date' => now()->subDay()->toDateString(),
            'expected_return_date' => now()->addDays(2)->toDateString(),
        ], $staff);

        // Admin approves and handovers loan
        $loan->update(['status' => 'Disetujui', 'approved_by' => $admin->id, 'approved_at' => now()->subDay()]);
        $assetService->handoverLoan($loan, $admin);

        // 11. Sample Maintenance & Disposal Flow for Proyektor EB-X500
        $damageReport = DamageReport::create([
            'report_number' => DocumentNumberService::generate('LAP-RSK'),
            'asset_id' => $asset5->id,
            'reported_by' => $staff->id,
            'report_date' => now()->subDays(4)->toDateString(),
            'urgency' => 'Tinggi',
            'description' => 'Lampu proyektor meledak dan motherboard mengalami korsleting berasap saat rapat.',
            'status' => 'Diproses',
        ]);

        $ticket = MaintenanceTicket::create([
            'ticket_number' => DocumentNumberService::generate('TKT-SRV'),
            'damage_report_id' => $damageReport->id,
            'asset_id' => $asset5->id,
            'technician_id' => $technician->id,
            'status' => 'Tidak Dapat Diperbaiki',
            'diagnosis' => 'Optical block hangus, motherboard terbakar, lampu projector pecah total.',
            'action_taken' => 'Pengecekan komponen elektrik dan estimasi biaya perbaikan.',
            'total_cost' => 500000, // Biaya diagnosa
            'disposal_recommended' => true,
            'disposal_reason' => 'Total estimasi biaya pergantian modul optik & mesin Rp 5.200.000, melebihi nilai buku aset (Rp 3.500.000).',
        ]);

        $proposal = DisposalProposal::create([
            'proposal_number' => DocumentNumberService::generate('DSP'),
            'asset_id' => $asset5->id,
            'proposed_by' => $technician->id,
            'disposal_method' => 'Jual',
            'estimated_residual_value' => 500000,
            'repair_cost_estimate' => 5200000,
            'asset_value' => 3500000,
            'reason' => 'Biaya perbaikan (Rp 5.200.000) melampaui sisa nilai buku aset (Rp 3.500.000). Sangat tidak ekonomis untuk diperbaiki.',
            'technician_recommendation' => 'Diusulkan penghapusan aset via jual scrap/kanibal kepada pihak ketiga.',
            'status' => 'Diajukan',
        ]);

        // 12. Sample Stock Opname (Discrepancy ready for Owner approval)
        $so = StockOpname::create([
            'opname_number' => DocumentNumberService::generate('SOP'),
            'period_name' => 'Stock Opname Bulanan November 2026',
            'start_date' => now()->subDays(2)->toDateString(),
            'location_id' => null, // Semua lokasi
            'category_id' => null, // Semua kategori
            'status' => 'Menunggu Approval',
            'created_by' => $admin->id,
            'notes' => 'Terdapat selisih 2 rim kertas HVS (rusak terkena rembesan air) dan selisih +1 kabel LAN.',
        ]);

        // Lines with intentional variance
        StockOpnameLine::create([
            'stock_opname_id' => $so->id,
            'item_id' => $itemHVS->id,
            'system_stock' => 50,
            'physical_stock' => 48,
            'difference' => -2,
            'unit_price' => 55000,
            'total_difference_value' => -110000,
            'notes' => '2 rim basah rusak terkena tetesan air AC',
        ]);

        StockOpnameLine::create([
            'stock_opname_id' => $so->id,
            'item_id' => $itemLAN->id,
            'system_stock' => 40,
            'physical_stock' => 41,
            'difference' => 1,
            'unit_price' => 35000,
            'total_difference_value' => 35000,
            'notes' => 'Kelebihan 1 pcs dari retur teknisi',
        ]);

        StockOpnameLine::create([
            'stock_opname_id' => $so->id,
            'item_id' => $itemSSD->id,
            'system_stock' => 10,
            'physical_stock' => 10,
            'difference' => 0,
            'unit_price' => 560000,
            'total_difference_value' => 0,
            'notes' => 'Fisik cocok akurat',
        ]);

        // 13. Sample Staff Request
        $req = ItemRequest::create([
            'request_number' => DocumentNumberService::generate('REQ'),
            'user_id' => $staff->id,
            'department_id' => $deptOps->id,
            'requested_date' => now()->toDateString(),
            'purpose' => 'Kebutuhan administrasi dan pencetakan manifest harian gudang',
            'status' => 'pending',
        ]);

        ItemRequestLine::create([
            'item_request_id' => $req->id,
            'item_id' => $itemHVS->id,
            'quantity_requested' => 3,
            'quantity_approved' => 0,
            'notes' => 'Untuk print laporan mingguan',
        ]);

        ItemRequestLine::create([
            'item_request_id' => $req->id,
            'item_id' => $itemPulpen->id,
            'quantity_requested' => 1,
            'quantity_approved' => 0,
            'notes' => 'Stok meja admin habis',
        ]);
    }
}
