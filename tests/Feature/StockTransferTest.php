<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class StockTransferTest extends TestCase
{

    public function test_can_create_successful_stock_transfer()
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $fromWarehouse = Warehouse::factory()->create();
        $toWarehouse   = Warehouse::factory()->create();
        $item          = InventoryItem::factory()->create();

        Stock::create([
            'warehouse_id' => $fromWarehouse->id,
            'inventory_item_id' => $item->id,
            'quantity' => 20,
        ]);

        $response = $this->actingAs($user)
            ->postJson('/api/stock-transfers', [
                'from_warehouse_id' => $fromWarehouse->id,
                'to_warehouse_id'   => $toWarehouse->id,
                'inventory_item_id' => $item->id,
                'quantity'          => 5,
            ]);

        $response->assertStatus(201);

        //ensure transfer record is created
        $this->assertDatabaseHas('stock_transfers', [
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id'   => $toWarehouse->id,
            'quantity'          => 5,
        ]);

        // ensure quantity decreased in source
         $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $fromWarehouse->id,
            'quantity' => 15,
        ]);

        //ensure quantity increased in destination
        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $toWarehouse->id,
            'quantity' => 5,
        ]);
    }
}
