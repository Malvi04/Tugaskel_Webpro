<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Category;
use App\Models\DamageReport;
use App\Models\Department;
use App\Models\DisposalProposal;
use App\Models\HandoverDocument;
use App\Models\Inbound;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\Location;
use App\Models\MaintenanceTicket;
use App\Models\Outbound;
use App\Models\StockOpname;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Notifications\GeneralAppNotification;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComprehensiveFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected User $technician;
    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('email', 'admin@sitok.com')->firstOrFail();
        $this->staff = User::where('email', 'staff@sitok.com')->firstOrFail();
        $this->technician = User::where('email', 'teknisi@sitok.com')->firstOrFail();
        $this->owner = User::where('email', 'owner@sitok.com')->firstOrFail();
    }

    public function test_auth_login_logout_profile_and_notifications(): void
    {
        // Root redirects to login
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();

        // Invalid login
        $this->post(route('login.post'), [
            'email' => 'admin@sitok.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        // Valid login
        $this->post(route('login.post'), [
            'email' => 'admin@sitok.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->admin);

        // Profile view & update
        $this->get(route('profile.edit'))->assertOk();
        $this->put(route('profile.update'), [
            'name' => 'Budi Santoso Updated',
            'email' => 'admin@sitok.com',
            'phone' => '081299998888',
        ])->assertSessionHas('success');

        // Password update
        $this->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHas('success');

        // Notifications
        $this->admin->notify(new GeneralAppNotification('Test Title', 'Test Message', route('dashboard'), 'info'));
        $notif = $this->admin->notifications()->firstOrFail();
        $this->get(route('notifications.index'))->assertOk();
        $this->post(route('notifications.read', $notif->id))->assertRedirect(route('dashboard'));
        $this->post(route('notifications.read-all'))->assertSessionHas('success');
        $this->post(route('notifications.mark-all-read'))->assertSessionHas('success');

        // Logout
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_dashboard_renders_with_seeded_data_for_all_roles(): void
    {
        foreach ([$this->admin, $this->staff, $this->technician, $this->owner] as $user) {
            $response = $this->actingAs($user)->get(route('dashboard'));
            $response->assertOk();
        }
    }

    public function test_master_data_crud_and_role_protection(): void
    {
        // Staff & technician cannot access master data
        $this->actingAs($this->staff)->get(route('master.users.index'))->assertForbidden();
        $this->actingAs($this->technician)->get(route('master.departments.index'))->assertForbidden();

        // Owner can access master data
        $this->actingAs($this->owner)->get(route('master.users.index'))->assertOk();

        // Admin CRUD: Department
        $this->actingAs($this->admin)->get(route('master.departments.index'))->assertOk();
        $this->actingAs($this->admin)->post(route('master.departments.store'), [
            'name' => 'Riset & Pengembangan',
            'code' => 'RND',
            'description' => 'Dept R&D',
        ])->assertRedirect(route('master.departments.index'));
        $dept = Department::where('code', 'RND')->firstOrFail();
        $this->actingAs($this->admin)->put(route('master.departments.update', $dept), [
            'name' => 'R&D Updated',
            'code' => 'RND',
            'description' => 'Updated',
        ])->assertRedirect(route('master.departments.index'));
        $this->actingAs($this->admin)->delete(route('master.departments.destroy', $dept))
            ->assertRedirect(route('master.departments.index'));

        // Admin CRUD: Category
        $this->actingAs($this->admin)->get(route('master.categories.index'))->assertOk();
        $this->actingAs($this->admin)->post(route('master.categories.store'), [
            'name' => 'Alat Kebersihan',
            'code' => 'CLN',
            'type' => 'item',
            'description' => 'Sapu dll',
        ])->assertRedirect(route('master.categories.index'));
        $cat = Category::where('code', 'CLN')->firstOrFail();
        $this->actingAs($this->admin)->put(route('master.categories.update', $cat), [
            'name' => 'Kebersihan Updated',
            'code' => 'CLN',
            'type' => 'item',
        ])->assertRedirect(route('master.categories.index'));
        $this->actingAs($this->admin)->delete(route('master.categories.destroy', $cat))
            ->assertRedirect(route('master.categories.index'));

        // Admin CRUD: Unit
        $this->actingAs($this->admin)->get(route('master.units.index'))->assertOk();
        $this->actingAs($this->admin)->post(route('master.units.store'), [
            'name' => 'Liter',
            'code' => 'LTR',
        ])->assertRedirect(route('master.units.index'));
        $unit = Unit::where('code', 'LTR')->firstOrFail();
        $this->actingAs($this->admin)->put(route('master.units.update', $unit), [
            'name' => 'Liter Updated',
            'code' => 'LTR',
        ])->assertRedirect(route('master.units.index'));
        $this->actingAs($this->admin)->delete(route('master.units.destroy', $unit))
            ->assertRedirect(route('master.units.index'));

        // Admin CRUD: Location
        $this->actingAs($this->admin)->get(route('master.locations.index'))->assertOk();
        $this->actingAs($this->admin)->post(route('master.locations.store'), [
            'name' => 'Gudang B1',
            'code' => 'GUD-B1',
            'building' => 'Gedung B',
            'room' => 'Lt 1',
        ])->assertRedirect(route('master.locations.index'));
        $loc = Location::where('code', 'GUD-B1')->firstOrFail();
        $this->actingAs($this->admin)->put(route('master.locations.update', $loc), [
            'name' => 'Gudang B1 Updated',
            'code' => 'GUD-B1',
            'building' => 'Gedung B',
            'room' => 'Lt 1',
        ])->assertRedirect(route('master.locations.index'));
        $this->actingAs($this->admin)->delete(route('master.locations.destroy', $loc))
            ->assertRedirect(route('master.locations.index'));

        // Admin CRUD: Supplier
        $this->actingAs($this->admin)->get(route('master.suppliers.index'))->assertOk();
        $this->actingAs($this->admin)->post(route('master.suppliers.store'), [
            'name' => 'PT Uji Supplier',
            'code' => 'SUP-UJI',
            'contact_person' => 'Andi',
            'phone' => '021-123456',
            'email' => 'uji@supplier.com',
            'address' => 'Jakarta',
        ])->assertRedirect(route('master.suppliers.index'));
        $sup = Supplier::where('code', 'SUP-UJI')->firstOrFail();
        $this->actingAs($this->admin)->put(route('master.suppliers.update', $sup), [
            'name' => 'PT Uji Supplier Updated',
            'code' => 'SUP-UJI',
            'contact_person' => 'Andi',
        ])->assertRedirect(route('master.suppliers.index'));
        $this->actingAs($this->admin)->delete(route('master.suppliers.destroy', $sup))
            ->assertRedirect(route('master.suppliers.index'));

        // Admin CRUD: Users
        $this->actingAs($this->admin)->get(route('master.users.create'))->assertOk();
        $this->actingAs($this->admin)->post(route('master.users.store'), [
            'name' => 'User Baru',
            'email' => 'userbaru@sitok.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'staff',
            'department_id' => Department::first()->id,
            'is_active' => true,
        ])->assertRedirect(route('master.users.index'));
        $newUser = User::where('email', 'userbaru@sitok.com')->firstOrFail();
        $this->actingAs($this->admin)->get(route('master.users.edit', $newUser))->assertOk();
        $this->actingAs($this->admin)->put(route('master.users.update', $newUser), [
            'name' => 'User Baru Updated',
            'email' => 'userbaru@sitok.com',
            'role' => 'staff',
            'department_id' => Department::first()->id,
            'is_active' => true,
        ])->assertRedirect(route('master.users.index'));
        $this->actingAs($this->admin)->delete(route('master.users.destroy', $newUser))
            ->assertRedirect(route('master.users.index'));
    }

    public function test_stock_module_items_inbounds_outbounds_card_and_requests(): void
    {
        $cat = Category::where('type', 'item')->firstOrFail();
        $unit = Unit::firstOrFail();
        $loc = Location::firstOrFail();
        $sup = Supplier::firstOrFail();
        $item = Item::firstOrFail();

        // Items CRUD
        $this->actingAs($this->admin)->get(route('stock.items.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('stock.items.create'))->assertOk();
        $this->actingAs($this->admin)->post(route('stock.items.store'), [
            'code' => 'ITM-NEW-01',
            'name' => 'Spidol Whiteboard',
            'category_id' => $cat->id,
            'unit_id' => $unit->id,
            'location_id' => $loc->id,
            'min_stock' => 5,
            'price' => 12000,
        ])->assertRedirect(route('stock.items.index'));
        $newItem = Item::where('code', 'ITM-NEW-01')->firstOrFail();
        $this->actingAs($this->admin)->get(route('stock.items.edit', $newItem))->assertOk();
        $this->actingAs($this->admin)->put(route('stock.items.update', $newItem), [
            'code' => 'ITM-NEW-01',
            'name' => 'Spidol Whiteboard Hitam',
            'category_id' => $cat->id,
            'unit_id' => $unit->id,
            'location_id' => $loc->id,
            'min_stock' => 5,
            'price' => 15000,
        ])->assertRedirect(route('stock.items.index'));
        $this->actingAs($this->admin)->delete(route('stock.items.destroy', $newItem))
            ->assertRedirect(route('stock.items.index'));

        // Inbounds
        $this->actingAs($this->admin)->get(route('stock.inbounds.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('stock.inbounds.create'))->assertOk();
        $inbound = Inbound::firstOrFail();
        $this->actingAs($this->admin)->get(route('stock.inbounds.show', $inbound))->assertOk();
        $this->actingAs($this->admin)->get(route('stock.inbounds.pdf', $inbound))->assertOk();

        $beforeStock = (float) $item->current_stock;
        $this->actingAs($this->admin)->post(route('stock.inbounds.store'), [
            'supplier_id' => $sup->id,
            'date' => now()->toDateString(),
            'notes' => 'Test inbound',
            'items' => [
                ['item_id' => $item->id, 'quantity' => 10, 'unit_price' => 55000],
            ],
        ])->assertSessionHas('success');
        $this->assertEquals($beforeStock + 10, (float) $item->fresh()->current_stock);

        // Outbounds
        $this->actingAs($this->admin)->get(route('stock.outbounds.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('stock.outbounds.create'))->assertOk();
        $this->actingAs($this->admin)->post(route('stock.outbounds.store'), [
            'recipient_id' => $this->staff->id,
            'date' => now()->toDateString(),
            'notes' => 'Test outbound',
            'items' => [
                ['item_id' => $item->id, 'quantity' => 5],
            ],
        ])->assertSessionHas('success');
        $outbound = Outbound::latest()->firstOrFail();
        $this->actingAs($this->admin)->get(route('stock.outbounds.show', $outbound))->assertOk();
        $this->actingAs($this->admin)->get(route('stock.outbounds.pdf', $outbound))->assertOk();

        // Stock Card & PDF
        $this->actingAs($this->admin)->get(route('stock.card'))->assertOk();
        $this->actingAs($this->admin)->get(route('stock.card', ['item_id' => $item->id]))->assertOk();
        $this->actingAs($this->admin)->get(route('stock.card.pdf', ['item_id' => $item->id]))->assertOk();

        // Item Requests (Staff creates, views show, Admin verifies)
        $this->actingAs($this->staff)->get(route('stock.requests.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('stock.requests.create'))->assertOk();
        $this->actingAs($this->staff)->post(route('stock.requests.store'), [
            'department_id' => $this->staff->department_id,
            'requested_date' => now()->toDateString(),
            'purpose' => 'Kebutuhan operasional test',
            'items' => [
                ['item_id' => $item->id, 'quantity_requested' => 2, 'notes' => 'Urgent'],
            ],
        ])->assertSessionHas('success');

        $req = ItemRequest::latest()->firstOrFail();
        $this->actingAs($this->staff)->get(route('stock.requests.show', $req))
            ->assertOk()
            ->assertSee($req->request_number);

        // Admin verification
        $this->actingAs($this->admin)->get(route('stock.requests.verification'))->assertOk();
        $line = $req->lines()->firstOrFail();
        $this->actingAs($this->admin)->post(route('stock.requests.process-verification', $req), [
            'action' => 'approve',
            'lines' => [
                $line->id => ['approved_quantity' => 2],
            ],
        ])->assertRedirect(route('stock.requests.verification'))
          ->assertSessionHas('success');
        $this->assertEquals('completed', $req->fresh()->status);
    }

    public function test_assets_crud_qr_scanner_loans_transfers_and_handovers(): void
    {
        $cat = Category::where('type', 'asset')->firstOrFail();
        $loc = Location::firstOrFail();
        $loc2 = Location::skip(1)->firstOrFail();
        $dept = Department::firstOrFail();

        // Assets index, create, store, show, edit, update
        $this->actingAs($this->admin)->get(route('assets.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('assets.create'))->assertOk();
        $this->actingAs($this->admin)->post(route('assets.store'), [
            'name' => 'Monitor Dell 27 Inch',
            'category_id' => $cat->id,
            'location_id' => $loc->id,
            'department_id' => $dept->id,
            'brand_model' => 'Dell U2723QE',
            'serial_number' => 'SN-DELL-9999',
            'purchase_date' => now()->toDateString(),
            'purchase_price' => 7500000,
            'condition' => 'Baik',
        ])->assertSessionHas('success');

        $asset = Asset::where('serial_number', 'SN-DELL-9999')->firstOrFail();
        $this->actingAs($this->admin)->get(route('assets.show', $asset))->assertOk();
        $this->actingAs($this->admin)->get(route('assets.edit', $asset))->assertOk();
        $this->actingAs($this->admin)->put(route('assets.update', $asset), [
            'name' => 'Monitor Dell 27 Inch 4K',
            'category_id' => $cat->id,
            'location_id' => $loc->id,
            'department_id' => $dept->id,
            'condition' => 'Baik',
            'purchase_price' => 7500000,
        ])->assertRedirect(route('assets.show', $asset->id));

        // QR Print & Public Scan & Scanner Lookup
        $this->actingAs($this->admin)->get(route('assets.qr-print'))->assertOk();
        $this->get(route('assets.scan', $asset->asset_code))->assertOk()->assertSee($asset->name);
        $this->actingAs($this->admin)->get(route('assets.scanner'))->assertOk();
        $this->actingAs($this->admin)->postJson(route('assets.scanner.lookup'), ['code' => $asset->asset_code])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('asset.code', $asset->asset_code);
        $this->actingAs($this->staff)->getJson(route('assets.scanner.lookup', ['code' => 'Laptop']))
            ->assertOk()
            ->assertJsonPath('success', true);
        $this->actingAs($this->admin)->postJson(route('assets.scanner.lookup'), ['code' => 'NON-EXISTENT'])
            ->assertNotFound();

        // Loan flow: Staff requests -> Admin approves -> Handover -> Return
        $this->actingAs($this->staff)->get(route('assets.loans.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('assets.loans.create'))->assertOk();
        $this->actingAs($this->staff)->post(route('assets.loans.store'), [
            'asset_id' => $asset->id,
            'purpose' => 'Testing peminjaman',
            'loan_date' => now()->toDateString(),
            'expected_return_date' => now()->addDays(2)->toDateString(),
        ])->assertSessionHas('success');

        $loan = AssetLoan::where('asset_id', $asset->id)->latest()->firstOrFail();
        $this->actingAs($this->staff)->get(route('assets.loans.show', $loan))->assertOk();
        $this->actingAs($this->admin)->post(route('assets.loans.approve', $loan))->assertSessionHas('success');
        $this->actingAs($this->admin)->post(route('assets.loans.handover', $loan))->assertSessionHas('success');
        $this->assertEquals('Dipinjam', $asset->fresh()->status);

        $this->actingAs($this->admin)->post(route('assets.loans.return', $loan), [
            'condition' => 'Baik',
            'notes' => 'Kembali mulus',
        ])->assertSessionHas('success');
        $this->assertEquals('Tersedia', $asset->fresh()->status);

        // Asset Transfer
        $this->actingAs($this->admin)->get(route('assets.transfers.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('assets.transfers.create'))->assertOk();
        $this->actingAs($this->admin)->post(route('assets.transfers.store'), [
            'asset_id' => $asset->id,
            'to_location_id' => $loc2->id,
            'to_department_id' => $dept->id,
            'to_user_id' => $this->staff->id,
            'transfer_date' => now()->toDateString(),
            'reason' => 'Relokasi ruangan',
        ])->assertSessionHas('success');
        $this->assertEquals($loc2->id, $asset->fresh()->location_id);

        // Handovers index, show, PDF
        $handover = HandoverDocument::latest()->firstOrFail();
        $this->actingAs($this->admin)->get(route('assets.handovers.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('assets.handovers.show', $handover))->assertOk();
        $this->actingAs($this->admin)->get(route('assets.handovers.pdf', $handover))->assertOk();

        // Delete asset
        $this->actingAs($this->admin)->delete(route('assets.destroy', $asset))
            ->assertRedirect(route('assets.index'));
    }

    public function test_maintenance_and_disposal_workflow(): void
    {
        $asset = Asset::where('status', 'Tersedia')->firstOrFail();
        $sparepart = Item::where('current_stock', '>', 2)->firstOrFail();

        // Staff reports damage
        $this->actingAs($this->staff)->get(route('maintenance.damage-reports.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('maintenance.damage-reports.create'))->assertOk();
        $this->actingAs($this->staff)->post(route('maintenance.damage-reports.store'), [
            'asset_id' => $asset->id,
            'report_date' => now()->toDateString(),
            'urgency' => 'Sedang',
            'description' => 'Keyboard tidak responsif',
        ])->assertSessionHas('success');

        $report = DamageReport::where('asset_id', $asset->id)->latest()->firstOrFail();
        $this->actingAs($this->staff)->get(route('maintenance.damage-reports.show', $report))
            ->assertOk()
            ->assertSee($report->report_number);

        // Technician handles ticket
        $ticket = MaintenanceTicket::where('damage_report_id', $report->id)->firstOrFail();
        $this->actingAs($this->technician)->get(route('maintenance.tickets.index'))->assertOk();
        $this->actingAs($this->technician)->get(route('maintenance.tickets.show', $ticket))->assertOk();
        $this->actingAs($this->technician)->get(route('maintenance.tickets.edit', $ticket))->assertOk();

        $this->actingAs($this->technician)->put(route('maintenance.tickets.update', $ticket), [
            'technician_id' => $this->technician->id,
            'status' => 'Selesai',
            'diagnosis' => 'Kabel fleksibel longgar & sparepart diganti',
            'action_taken' => 'Perbaikan dan penggantian komponen',
            'total_cost' => 150000,
            'parts' => [
                ['item_id' => $sparepart->id, 'quantity' => 1],
            ],
        ])->assertRedirect(route('maintenance.tickets.show', $ticket->id));

        $this->assertEquals('Tersedia', $asset->fresh()->status);

        // Disposal Proposal
        $this->actingAs($this->admin)->get(route('maintenance.disposals.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('maintenance.disposals.create'))->assertOk();
        $this->actingAs($this->admin)->post(route('maintenance.disposals.store'), [
            'asset_id' => $asset->id,
            'disposal_method' => 'Jual',
            'estimated_residual_value' => 500000,
            'repair_cost_estimate' => 3000000,
            'reason' => 'Sudah melewati umur ekonomis',
            'technician_recommendation' => 'Jual lelang',
        ])->assertSessionHas('success');

        $disposal = DisposalProposal::where('asset_id', $asset->id)->latest()->firstOrFail();
        $this->actingAs($this->admin)->get(route('maintenance.disposals.show', $disposal))->assertOk();
    }

    public function test_audit_stock_opname_approvals_and_logs(): void
    {
        // Stock Opname full workflow
        $this->actingAs($this->admin)->get(route('audit.stock-opnames.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('audit.stock-opnames.create'))->assertOk();
        $this->actingAs($this->admin)->post(route('audit.stock-opnames.store'), [
            'period_name' => 'SO Desember 2026',
            'start_date' => now()->toDateString(),
            'notes' => 'Audit akhir tahun',
        ])->assertSessionHas('success');

        $so = StockOpname::where('period_name', 'SO Desember 2026')->firstOrFail();
        $this->actingAs($this->admin)->get(route('audit.stock-opnames.count', $so))->assertOk();

        $linesPayload = [];
        foreach ($so->lines as $line) {
            $linesPayload[$line->id] = [
                'physical_stock' => max(0, (float) $line->system_stock - 1),
                'notes' => 'Selisih 1',
            ];
        }

        $this->actingAs($this->admin)->post(route('audit.stock-opnames.save-count', $so), [
            'lines' => $linesPayload,
        ])->assertRedirect(route('audit.stock-opnames.show', $so->id));

        $this->actingAs($this->admin)->get(route('audit.stock-opnames.show', $so))
            ->assertOk()
            ->assertSee($so->opname_number);
        $this->actingAs($this->admin)->get(route('audit.stock-opnames.pdf', $so))->assertOk();

        $this->actingAs($this->admin)->post(route('audit.stock-opnames.submit-approval', $so))
            ->assertSessionHas('success');

        // Owner Approvals
        $this->actingAs($this->owner)->get(route('audit.approvals.index'))->assertOk();
        $this->actingAs($this->owner)->post(route('audit.approvals.stock-opname', $so), [
            'action' => 'approve',
            'notes' => 'OK disetujui',
        ])->assertSessionHas('success');
        $this->assertEquals('Disetujui', $so->fresh()->status);

        // Audit logs
        $this->actingAs($this->admin)->get(route('audit.logs.index'))->assertOk();
        $this->actingAs($this->owner)->get(route('audit.logs.index'))->assertOk();
        $this->actingAs($this->staff)->get(route('audit.logs.index'))->assertForbidden();
    }

    public function test_reports_index_and_all_pdf_and_excel_exports(): void
    {
        $this->actingAs($this->staff)->get(route('reports.index'))->assertForbidden();

        $this->actingAs($this->admin)->get(route('reports.index'))->assertOk();
        $this->actingAs($this->owner)->get(route('reports.index'))->assertOk();

        // All PDF exports
        $this->actingAs($this->admin)->get(route('reports.stock.pdf'))->assertOk();
        $this->actingAs($this->admin)->get(route('reports.movements.pdf'))->assertOk();
        $this->actingAs($this->admin)->get(route('reports.assets.pdf'))->assertOk();
        $this->actingAs($this->admin)->get(route('reports.maintenance.pdf'))->assertOk();
        $this->actingAs($this->admin)->get(route('reports.loans.pdf'))->assertOk();

        // All Excel exports
        $this->actingAs($this->admin)->get(route('reports.stock.excel'))->assertOk();
        $this->actingAs($this->admin)->get(route('reports.movements.excel'))->assertOk();
        $this->actingAs($this->admin)->get(route('reports.assets.excel'))->assertOk();
        $this->actingAs($this->admin)->get(route('reports.maintenance.excel'))->assertOk();
    }
}
