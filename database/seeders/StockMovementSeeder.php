<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Delivery IDs from DeliverySeeder:
        //   1 = PO-005 received (RAM-001×15, CPU-001×5)
        //   3 = PO-007 partial  (CPU-001×4, RAM-001×12)
        //
        // Product IDs: 1=CPU-001, 2=GPU-001, 3=RAM-001, 4=STR-001
        // User IDs:    1=admin,   2=staff

        $movements = [
            // Inbound — tied to delivery 1 (PO-005 received 5 days ago)
            ['product_id' => 3, 'user_id' => 2, 'type' => 'in',  'quantity' => 15, 'reason' => 'delivery',          'delivery_id' => 1, 'created_at' => $now->copy()->subDays(5)],
            ['product_id' => 1, 'user_id' => 2, 'type' => 'in',  'quantity' => 5,  'reason' => 'delivery',          'delivery_id' => 1, 'created_at' => $now->copy()->subDays(5)],

            // Inbound — tied to delivery 3 (PO-007 partial, 1 day ago)
            ['product_id' => 1, 'user_id' => 1, 'type' => 'in',  'quantity' => 4,  'reason' => 'delivery',          'delivery_id' => 3, 'created_at' => $now->copy()->subDays(1)],
            ['product_id' => 3, 'user_id' => 1, 'type' => 'in',  'quantity' => 12, 'reason' => 'delivery',          'delivery_id' => 3, 'created_at' => $now->copy()->subDays(1)],

            // Outbound — customer purchases
            ['product_id' => 1, 'user_id' => 2, 'type' => 'out', 'quantity' => 2,  'reason' => 'customer_purchase', 'delivery_id' => null, 'created_at' => $now->copy()->subDays(4)],
            ['product_id' => 2, 'user_id' => 2, 'type' => 'out', 'quantity' => 1,  'reason' => 'customer_purchase', 'delivery_id' => null, 'created_at' => $now->copy()->subDays(4)],
            ['product_id' => 4, 'user_id' => 1, 'type' => 'out', 'quantity' => 3,  'reason' => 'customer_purchase', 'delivery_id' => null, 'created_at' => $now->copy()->subDays(3)],
            ['product_id' => 1, 'user_id' => 1, 'type' => 'out', 'quantity' => 2,  'reason' => 'customer_purchase', 'delivery_id' => null, 'created_at' => $now->copy()->subDays(3)],
            ['product_id' => 4, 'user_id' => 2, 'type' => 'out', 'quantity' => 2,  'reason' => 'customer_purchase', 'delivery_id' => null, 'created_at' => $now->copy()->subDays(2)],
            ['product_id' => 3, 'user_id' => 2, 'type' => 'out', 'quantity' => 1,  'reason' => 'customer_purchase', 'delivery_id' => null, 'created_at' => $now->copy()->subDays(2)],
            ['product_id' => 2, 'user_id' => 1, 'type' => 'out', 'quantity' => 1,  'reason' => 'customer_purchase', 'delivery_id' => null, 'created_at' => $now->copy()->subDays(1)],

            // Outbound — damaged/lost
            ['product_id' => 1, 'user_id' => 1, 'type' => 'out', 'quantity' => 1,  'reason' => 'damaged_lost',      'delivery_id' => null, 'created_at' => $now->copy()->subDays(4)],
            ['product_id' => 2, 'user_id' => 2, 'type' => 'out', 'quantity' => 1,  'reason' => 'damaged_lost',      'delivery_id' => null, 'created_at' => $now->copy()->subDays(2)],
            ['product_id' => 4, 'user_id' => 1, 'type' => 'out', 'quantity' => 2,  'reason' => 'damaged_lost',      'delivery_id' => null, 'created_at' => $now->copy()->subDays(1)],
        ];

        foreach ($movements as $movement) {
            DB::table('stock_movements')->insert(array_merge($movement, [
                'updated_at' => $movement['created_at'],
            ]));
        }
    }
}
