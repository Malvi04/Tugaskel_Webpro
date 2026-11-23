<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use App\Services\StockService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Item $item;
    protected StockService $stockService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->stockService = app(StockService::class);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_test@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $cat = Category::create([
            'name' => 'ATK Test',
            'code' => 'ATK-T',
            'type' => 'item',
        ]);

        $unit = Unit::create([
            'name' => 'Pcs',
            'code' => 'PCS-T',
        ]);

        $this->item = Item::create([
            'code' => 'ITM-TEST-001',
            'name' => 'Barang Uji Coba',
            'category_id' => $cat->id,
            'unit_id' => $unit->id,
            'current_stock' => 50,
            'min_stock' => 10,
            'price' => 10000,
        ]);
    }

    public function test_outbound_decreases_stock_and_records_movement(): void
    {
        $outbound = $this->stockService->recordOutbound([
            'notes' => 'Pengeluaran uji coba',
        ], [
            ['item_id' => $this->item->id, 'quantity' => 15],
        ], $this->admin);

        $this->item->refresh();

        $this->assertEquals(35, (float) $this->item->current_stock);

        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $this->item->id,
            'type' => 'out',
            'quantity' => 15,
            'balance_before' => 50,
            'balance_after' => 35,
        ]);
    }

    public function test_outbound_cannot_exceed_available_stock_no_negative_stock(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Stok tidak boleh negatif");

        // Attempt to request 60 when stock is 50
        $this->stockService->recordOutbound([
            'notes' => 'Pengeluaran melebihi stok',
        ], [
            ['item_id' => $this->item->id, 'quantity' => 60],
        ], $this->admin);
    }
}
