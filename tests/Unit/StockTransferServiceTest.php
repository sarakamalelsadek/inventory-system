<?php

namespace Tests\Unit;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\Warehouse;
use App\Services\StockTransferService;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StockTransferServiceTest extends TestCase
{
    public function test_cannot_transfer_more_than_available_stock()
    {
        $this->expectException(ValidationException::class);

        $fromWarehouse = Warehouse::factory()->create();
        $toWarehouse   = Warehouse::factory()->create();
        $item          = InventoryItem::factory()->create();

        Stock::create([
            'warehouse_id' => $fromWarehouse->id,
            'inventory_item_id' => $item->id,
            'quantity' => 5,
        ]);

        $service = app(StockTransferService::class);

        $service->transferStock([
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id'   => $toWarehouse->id,
            'inventory_item_id' => $item->id,
            'quantity'          => 10,
        ], 1);
    }

}
