<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use App\Services\AssetService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetLoanTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected Asset $asset;
    protected AssetService $assetService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assetService = app(AssetService::class);

        $dept = Department::create(['name' => 'Operasional', 'code' => 'OPS']);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_test2@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'department_id' => $dept->id,
            'is_active' => true,
        ]);

        $this->staff = User::create([
            'name' => 'Staff Test',
            'email' => 'staff_test2@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
            'department_id' => $dept->id,
            'is_active' => true,
        ]);

        $cat = Category::create(['name' => 'Laptop', 'code' => 'PC-T', 'type' => 'asset']);
        $loc = Location::create(['name' => 'Gudang Test', 'code' => 'GUD-T']);

        $this->asset = $this->assetService->registerAsset([
            'name' => 'ThinkPad Test',
            'category_id' => $cat->id,
            'location_id' => $loc->id,
            'department_id' => $dept->id,
            'purchase_price' => 15000000,
        ], null, $this->admin);
    }

    public function test_only_available_asset_can_be_borrowed(): void
    {
        $loan = $this->assetService->requestLoan($this->asset, [
            'purpose' => 'Uji Coba Lapangan',
            'loan_date' => now()->toDateString(),
            'expected_return_date' => now()->addDays(3)->toDateString(),
        ], $this->staff);

        $this->assertEquals('Diajukan', $loan->status);

        // Handover loan
        $baHandover = $this->assetService->handoverLoan($loan, $this->admin);

        $this->asset->refresh();
        $this->assertEquals('Dipinjam', $this->asset->status);
        $this->assertNotNull($baHandover);
        $this->assertEquals('loan', $baHandover->document_type);

        // Attempt to borrow the same asset again while status is 'Dipinjam'
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("sedang tidak tersedia untuk dipinjam");

        $this->assetService->requestLoan($this->asset, [
            'purpose' => 'Pinjam saat masih dipinjam',
            'loan_date' => now()->toDateString(),
            'expected_return_date' => now()->addDays(1)->toDateString(),
        ], $this->staff);
    }

    public function test_return_loan_restores_asset_to_available_and_creates_ba(): void
    {
        $loan = $this->assetService->requestLoan($this->asset, [
            'purpose' => 'Uji Coba Pengembalian',
            'loan_date' => now()->toDateString(),
            'expected_return_date' => now()->addDays(1)->toDateString(),
        ], $this->staff);

        $this->assetService->handoverLoan($loan, $this->admin);

        // Process Return
        $baReturn = $this->assetService->returnLoan($loan, $this->admin, 'Baik', 'Kembali dalam kondisi normal');

        $this->asset->refresh();
        $loan->refresh();

        $this->assertEquals('Tersedia', $this->asset->status);
        $this->assertEquals('Dikembalikan', $loan->status);
        $this->assertEquals('return', $baReturn->document_type);
    }
}
