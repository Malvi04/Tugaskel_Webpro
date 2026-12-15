<?php

use App\Http\Controllers\Asset\AssetController;
use App\Http\Controllers\Asset\AssetLoanController;
use App\Http\Controllers\Asset\AssetScannerController;
use App\Http\Controllers\Asset\AssetTransferController;
use App\Http\Controllers\Asset\HandoverController;
use App\Http\Controllers\Audit\ApprovalController;
use App\Http\Controllers\Audit\AuditLogController;
use App\Http\Controllers\Audit\StockOpnameController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Maintenance\DamageReportController;
use App\Http\Controllers\Maintenance\DisposalController;
use App\Http\Controllers\Maintenance\MaintenanceTicketController;
use App\Http\Controllers\Master\CategoryController;
use App\Http\Controllers\Master\DepartmentController;
use App\Http\Controllers\Master\LocationController;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\Master\UnitController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Report\ReportController;
use App\Http\Controllers\Stock\InboundController;
use App\Http\Controllers\Stock\ItemController;
use App\Http\Controllers\Stock\ItemRequestController;
use App\Http\Controllers\Stock\OutboundController;
use App\Http\Controllers\Stock\StockCardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public QR Code Scan Landing Page
Route::get('/scan/{code}', [AssetController::class, 'scanPage'])->name('assets.scan');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Password Settings
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // In-App Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

    /*
    |--------------------------------------------------------------------------
    | Master Data (Admin & Owner)
    |--------------------------------------------------------------------------
    */
    Route::prefix('master')->name('master.')->middleware('role:admin,owner')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('departments', DepartmentController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('units', UnitController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('locations', LocationController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('suppliers', SupplierController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | Modul Stok (Barang Habis Pakai)
    |--------------------------------------------------------------------------
    */
    Route::prefix('stock')->name('stock.')->group(function () {
        // Items Catalog
        Route::resource('items', ItemController::class)->except(['show']);

        // Stock Card
        Route::get('card', [StockCardController::class, 'index'])->name('card');
        Route::get('card/pdf', [StockCardController::class, 'printPdf'])->name('card.pdf');

        // Inbounds (Admin only)
        Route::middleware('role:admin')->group(function () {
            Route::get('inbounds/{inbound}/pdf', [InboundController::class, 'printPdf'])->name('inbounds.pdf');
            Route::resource('inbounds', InboundController::class)->only(['index', 'create', 'store', 'show']);

            // Outbounds (Admin only)
            Route::get('outbounds/{outbound}/pdf', [OutboundController::class, 'printPdf'])->name('outbounds.pdf');
            Route::resource('outbounds', OutboundController::class)->only(['index', 'create', 'store', 'show']);

            // Verification of Item Requests
            Route::get('requests/verification', [ItemRequestController::class, 'verification'])->name('requests.verification');
            Route::post('requests/{itemRequest}/verify', [ItemRequestController::class, 'processVerification'])->name('requests.process-verification');
        });

        // Item Requests (Staff, Technician, Admin)
        Route::resource('requests', ItemRequestController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['requests' => 'itemRequest']);
    });

    /*
    |--------------------------------------------------------------------------
    | Modul Aset (Asset Lifecycle)
    |--------------------------------------------------------------------------
    */
    Route::prefix('assets')->name('assets.')->group(function () {
        // QR Code Scanner UI & Ajax Lookup
        Route::get('scanner', [AssetScannerController::class, 'index'])->name('scanner');
        Route::match(['get', 'post'], 'scanner/lookup', [AssetScannerController::class, 'lookup'])->name('scanner.lookup');

        // QR Print (Admin & Owner)
        Route::get('qr-print', [AssetController::class, 'qrPrint'])->name('qr-print');

        // Loans (All authenticated users can request, Admin manages)
        Route::post('loans/{loan}/approve', [AssetLoanController::class, 'approve'])->name('loans.approve')->middleware('role:admin');
        Route::post('loans/{loan}/reject', [AssetLoanController::class, 'reject'])->name('loans.reject')->middleware('role:admin');
        Route::post('loans/{loan}/handover', [AssetLoanController::class, 'handover'])->name('loans.handover')->middleware('role:admin');
        Route::post('loans/{loan}/return', [AssetLoanController::class, 'returnProcess'])->name('loans.return')->middleware('role:admin');
        Route::resource('loans', AssetLoanController::class)->only(['index', 'create', 'store', 'show']);

        // Transfers / Mutations (Admin only)
        Route::resource('transfers', AssetTransferController::class)->only(['index', 'create', 'store'])->middleware('role:admin');

        // Handover Documents / Berita Acara
        Route::get('handovers/{handover}/pdf', [HandoverController::class, 'printPdf'])->name('handovers.pdf');
        Route::resource('handovers', HandoverController::class)->only(['index', 'show']);

        // Asset Resource
        Route::resource('/', AssetController::class)->parameters(['' => 'asset']);
    });

    /*
    |--------------------------------------------------------------------------
    | Modul Maintenance & Disposal
    |--------------------------------------------------------------------------
    */
    Route::prefix('maintenance')->name('maintenance.')->group(function () {
        // Damage Reports (Staff, Technician, Admin)
        Route::resource('damage-reports', DamageReportController::class)->only(['index', 'create', 'store', 'show']);

        // Maintenance Tickets (Technicians & Admin)
        Route::middleware('role:technician,admin')->group(function () {
            Route::resource('tickets', MaintenanceTicketController::class)->only(['index', 'show', 'edit', 'update']);
        });

        // Disposal Proposals (Technicians & Admin propose, Owner approves)
        Route::resource('disposals', DisposalController::class)->only(['index', 'create', 'store', 'show']);
    });

    /*
    |--------------------------------------------------------------------------
    | Modul Audit & Approval
    |--------------------------------------------------------------------------
    */
    Route::prefix('audit')->name('audit.')->group(function () {
        // Stock Opnames (Admin only)
        Route::middleware('role:admin')->group(function () {
            Route::get('stock-opnames/{stockOpname}/count', [StockOpnameController::class, 'countForm'])->name('stock-opnames.count');
            Route::post('stock-opnames/{stockOpname}/count', [StockOpnameController::class, 'saveCount'])->name('stock-opnames.save-count');
            Route::post('stock-opnames/{stockOpname}/submit-approval', [StockOpnameController::class, 'submitApproval'])->name('stock-opnames.submit-approval');
            Route::get('stock-opnames/{stockOpname}/pdf', [StockOpnameController::class, 'printPdf'])->name('stock-opnames.pdf');
            Route::resource('stock-opnames', StockOpnameController::class)->only(['index', 'create', 'store', 'show']);
        });

        // Owner Approvals (Owner only)
        Route::prefix('approvals')->name('approvals.')->middleware('role:owner')->group(function () {
            Route::get('/', [ApprovalController::class, 'index'])->name('index');
            Route::post('stock-opname/{stockOpname}', [ApprovalController::class, 'approveStockOpname'])->name('stock-opname');
            Route::post('disposal/{disposalProposal}', [ApprovalController::class, 'approveDisposal'])->name('disposal');
        });

        // Audit Logs (Admin & Owner)
        Route::get('logs', [AuditLogController::class, 'index'])->name('logs.index')->middleware('role:admin,owner');
    });

    /*
    |--------------------------------------------------------------------------
    | Modul Laporan & Ekspor Data (Admin & Owner)
    |--------------------------------------------------------------------------
    */
    Route::prefix('reports')->name('reports.')->middleware('role:admin,owner')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');

        // Stock Reports
        Route::get('stock/pdf', [ReportController::class, 'exportStockPdf'])->name('stock.pdf');
        Route::get('stock/excel', [ReportController::class, 'exportStockExcel'])->name('stock.excel');

        // Movement Reports
        Route::get('movements/pdf', [ReportController::class, 'exportMovementsPdf'])->name('movements.pdf');
        Route::get('movements/excel', [ReportController::class, 'exportMovementsExcel'])->name('movements.excel');

        // Asset Reports
        Route::get('assets/pdf', [ReportController::class, 'exportAssetsPdf'])->name('assets.pdf');
        Route::get('assets/excel', [ReportController::class, 'exportAssetsExcel'])->name('assets.excel');

        // Maintenance Reports
        Route::get('maintenance/pdf', [ReportController::class, 'exportMaintenancePdf'])->name('maintenance.pdf');
        Route::get('maintenance/excel', [ReportController::class, 'exportMaintenanceExcel'])->name('maintenance.excel');

        // Loan Reports
        Route::get('loans/pdf', [ReportController::class, 'exportLoansPdf'])->name('loans.pdf');
    });
});
