<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Stock;
use App\Models\Warehouse;
use App\Models\InventoryItem;
use App\Services\StockTransferService;
use App\Listeners\SendLowStockNotification;
use Illuminate\Events\CallQueuedListener;

class LowStockEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_low_stock_listener_is_queued_when_threshold_is_reached()
    {
        Queue::fake();

        config(['inventory.low_stock_threshold' => 10]);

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
            'quantity'          => 1,
        ], 1);



        Queue::assertPushed(CallQueuedListener::class, function ($job) {
            return $job->class === SendLowStockNotification::class;
        });
    }
}
