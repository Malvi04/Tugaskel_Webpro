<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use App\Models\DisposalProposal;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockOpname;
use App\Models\StockOpnameLine;
use App\Models\Unit;
use App\Models\User;
use App\Services\AssetService;
use App\Services\DocumentNumberService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;
    protected User $admin;
    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $dept = Department::create(['name' => 'Operasional', 'code' => 'OPS']);

        $this->owner = User::create([
            'name' => 'Owner Test',
            'email' => 'owner_test@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_test3@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'department_id' => $dept->id,
            'is_active' => true,
        ]);

        $this->staff = User::create([
            'name' => 'Staff Test',
            'email' => 'staff_test3@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
            'department_id' => $dept->id,
            'is_active' => true,
        ]);
    }

    public function test_owner_approval_adjusts_stock_opname_discrepancy(): void
    {
        $cat = Category::create(['name' => 'ATK Test', 'code' => 'ATK-T', 'type' => 'item']);
        $unit = Unit::create(['name' => 'Pcs', 'code' => 'PCS-T']);

        $item = Item::create([
            'code' => 'ITM-SO-01',
            'name' => 'Kertas SO Test',
            'category_id' => $cat->id,
            'unit_id' => $unit->id,
            'current_stock' => 100,
            'min_stock' => 10,
            'price' => 50000,
        ]);

        $so = StockOpname::create([
            'opname_number' => DocumentNumberService::generate('SOP'),
            'period_name' => 'Periode SO Test',
            'start_date' => now()->toDateString(),
            'status' => 'Menunggu Approval',
            'created_by' => $this->admin->id,
        ]);

        StockOpnameLine::create([
            'stock_opname_id' => $so->id,
            'item_id' => $item->id,
            'system_stock' => 100,
            'physical_stock' => 95, // Selisih -5
            'difference' => -5,
            'unit_price' => 50000,
            'total_difference_value' => -250000,
        ]);

        // Non-owner cannot approve
        $response = $this->actingAs($this->staff)->post(route('audit.approvals.stock-opname', $so->id), [
            'action' => 'approve',
            'notes' => 'Mencoba approve sebagai staff',
        ]);
        $response->assertStatus(403);

        // Owner approves
        $response = $this->actingAs($this->owner)->post(route('audit.approvals.stock-opname', $so->id), [
            'action' => 'approve',
            'notes' => 'Disetujui penyesuaian selisih fisik',
        ]);

        $response->assertSessionHas('success');

        $item->refresh();
        $so->refresh();

        $this->assertEquals(95, (float) $item->current_stock);
        $this->assertEquals('Disetujui', $so->status);

        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'type' => 'adjustment_out',
            'quantity' => 5,
            'balance_before' => 100,
            'balance_after' => 95,
        ]);
    }

    public function test_owner_approval_marks_asset_as_disposed(): void
    {
        $assetService = app(AssetService::class);
        $cat = Category::create(['name' => 'Elektronik', 'code' => 'ELC', 'type' => 'asset']);

        $asset = $assetService->registerAsset([
            'name' => 'Proyektor Uji Coba',
            'category_id' => $cat->id,
            'purchase_price' => 5000000,
        ], null, $this->admin);

        $proposal = DisposalProposal::create([
            'proposal_number' => DocumentNumberService::generate('DSP'),
            'asset_id' => $asset->id,
            'proposed_by' => $this->admin->id,
            'disposal_method' => 'Jual',
            'estimated_residual_value' => 300000,
            'repair_cost_estimate' => 4500000,
            'asset_value' => 3000000,
            'reason' => 'Kerusakan berat tidak ekonomis diperbaiki',
            'status' => 'Diajukan',
        ]);

        // Owner approves disposal
        $response = $this->actingAs($this->owner)->post(route('audit.approvals.disposal', $proposal->id), [
            'action' => 'approve',
            'notes' => 'Disetujui untuk dihapuskan',
        ]);

        $response->assertSessionHas('success');

        $asset->refresh();
        $proposal->refresh();

        $this->assertEquals('Dihapuskan', $asset->status);
        $this->assertEquals('Disetujui', $proposal->status);
    }
}
