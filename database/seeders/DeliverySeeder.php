<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\PurchaseOrderItem;

class DeliverySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Approved/received PO IDs from PurchaseOrderSeeder:
        //   ID 3 = PO-2025-003 (approved), items: RAM-001×10, CPU-001×3
        //   ID 5 = PO-2025-005 (received), items: RAM-001×15, CPU-001×5
        //   ID 7 = PO-2025-007 (approved), items: CPU-001×8, RAM-001×12, STR-001×3
        //
        // User IDs: 1=admin, 2=staff
        // Product IDs: 1=CPU-001, 2=GPU-001, 3=RAM-001, 4=STR-001

        $deliveries = [
            // PO-005 fully received
            [
                'purchase_order_id' => 5,
                'received_by'       => 2,
                'status'            => 'received',
                'notes'             => 'All items received in good condition.',
                'delivered_at'      => $now->copy()->subDays(5),
                'created_at'        => $now->copy()->subDays(5),
                'updated_at'        => $now->copy()->subDays(5),
                'items' => [
                    ['product_id' => 3, 'ordered_qty' => 15, 'received_qty' => 15],
                    ['product_id' => 1, 'ordered_qty' => 5,  'received_qty' => 5],
                ],
            ],
            // PO-003 pending delivery
            [
                'purchase_order_id' => 3,
                'received_by'       => 2,
                'status'            => 'pending',
                'notes'             => null,
                'delivered_at'      => null,
                'created_at'        => $now->copy()->subDays(17),
                'updated_at'        => $now->copy()->subDays(17),
                'items' => [
                    ['product_id' => 3, 'ordered_qty' => 10, 'received_qty' => 0],
                    ['product_id' => 1, 'ordered_qty' => 3,  'received_qty' => 0],
                ],
            ],
            // PO-007 partially received
            [
                'purchase_order_id' => 7,
                'received_by'       => 1,
                'status'            => 'partial',
                'notes'             => 'STR-001 backordered, remaining items received.',
                'delivered_at'      => $now->copy()->subDays(1),
                'created_at'        => $now->copy()->subDays(1),
                'updated_at'        => $now->copy()->subDays(1),
                'items' => [
                    ['product_id' => 1, 'ordered_qty' => 8,  'received_qty' => 4],
                    ['product_id' => 3, 'ordered_qty' => 12, 'received_qty' => 12],
                    ['product_id' => 4, 'ordered_qty' => 3,  'received_qty' => 0],
                ],
            ],
        ];

        foreach ($deliveries as $delivery) {
            $items = $delivery['items'];
            unset($delivery['items']);

            $deliveryId = DB::table('deliveries')->insertGetId($delivery);

            // Look up PO items to get purchase_order_item_id
            $poItems = PurchaseOrderItem::where('purchase_order_id', $delivery['purchase_order_id'])
                ->get()
                ->keyBy('product_id');

            foreach ($items as $item) {
                $poItem = $poItems[$item['product_id']] ?? null;
                DB::table('delivery_items')->insert([
                    'delivery_id'            => $deliveryId,
                    'purchase_order_item_id' => $poItem?->id,
                    'received_qty'           => $item['received_qty'],
                    'created_at'             => $delivery['created_at'],
                    'updated_at'             => $delivery['updated_at'],
                ]);
            }
        }
    }
}
