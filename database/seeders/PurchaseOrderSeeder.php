<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PurchaseOrderSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // User IDs:     1=admin,   2=staff
        // Product IDs:  1=CPU-001(12500), 2=GPU-001(22000), 3=RAM-001(4500), 4=STR-001(5800)

        $pos = [
            [
                'po_number'        => 'PO-2025-001',
                'created_by'       => 2,
                'approved_by'      => null,
                'status'           => 'draft',
                'total_amount'     => 107500.00,
                'notes'            => null,
                'rejection_reason' => null,
                'submitted_at'     => null,
                'approved_at'      => null,
                'received_at'      => null,
                'created_at'       => $now->copy()->subDays(30),
                'updated_at'       => $now->copy()->subDays(30),
                'items' => [
                    ['product_id' => 1, 'quantity' => 5,  'unit_price' => 12500.00],
                    ['product_id' => 3, 'quantity' => 10, 'unit_price' => 4500.00],
                ],
            ],
            [
                'po_number'        => 'PO-2025-002',
                'created_by'       => 2,
                'approved_by'      => null,
                'status'           => 'submitted',
                'total_amount'     => 95000.00,
                'notes'            => 'Urgent restock needed.',
                'rejection_reason' => null,
                'submitted_at'     => $now->copy()->subDays(24),
                'approved_at'      => null,
                'received_at'      => null,
                'created_at'       => $now->copy()->subDays(25),
                'updated_at'       => $now->copy()->subDays(24),
                'items' => [
                    ['product_id' => 2, 'quantity' => 3, 'unit_price' => 22000.00],
                    ['product_id' => 4, 'quantity' => 5, 'unit_price' => 5800.00],
                ],
            ],
            [
                'po_number'        => 'PO-2025-003',
                'created_by'       => 2,
                'approved_by'      => 1,
                'status'           => 'approved',
                'total_amount'     => 82500.00,
                'notes'            => null,
                'rejection_reason' => null,
                'submitted_at'     => $now->copy()->subDays(19),
                'approved_at'      => $now->copy()->subDays(18),
                'received_at'      => null,
                'created_at'       => $now->copy()->subDays(20),
                'updated_at'       => $now->copy()->subDays(18),
                'items' => [
                    ['product_id' => 3, 'quantity' => 10, 'unit_price' => 4500.00],
                    ['product_id' => 1, 'quantity' => 3,  'unit_price' => 12500.00],
                ],
            ],
            [
                'po_number'        => 'PO-2025-004',
                'created_by'       => 2,
                'approved_by'      => null,
                'status'           => 'rejected',
                'total_amount'     => 44000.00,
                'notes'            => null,
                'rejection_reason' => 'Budget not approved for this cycle.',
                'submitted_at'     => $now->copy()->subDays(14),
                'approved_at'      => null,
                'received_at'      => null,
                'created_at'       => $now->copy()->subDays(15),
                'updated_at'       => $now->copy()->subDays(13),
                'items' => [
                    ['product_id' => 2, 'quantity' => 2, 'unit_price' => 22000.00],
                ],
            ],
            [
                'po_number'        => 'PO-2025-005',
                'created_by'       => 2,
                'approved_by'      => 1,
                'status'           => 'received',
                'total_amount'     => 130000.00,
                'notes'            => 'Priority order for RAM and CPU restock.',
                'rejection_reason' => null,
                'submitted_at'     => $now->copy()->subDays(9),
                'approved_at'      => $now->copy()->subDays(8),
                'received_at'      => $now->copy()->subDays(5),
                'created_at'       => $now->copy()->subDays(10),
                'updated_at'       => $now->copy()->subDays(5),
                'items' => [
                    ['product_id' => 3, 'quantity' => 15, 'unit_price' => 4500.00],
                    ['product_id' => 1, 'quantity' => 5,  'unit_price' => 12500.00],
                ],
            ],
            [
                'po_number'        => 'PO-2025-006',
                'created_by'       => 1,
                'approved_by'      => null,
                'status'           => 'submitted',
                'total_amount'     => 146000.00,
                'notes'            => 'Quarterly GPU and storage restock.',
                'rejection_reason' => null,
                'submitted_at'     => $now->copy()->subDays(4),
                'approved_at'      => null,
                'received_at'      => null,
                'created_at'       => $now->copy()->subDays(5),
                'updated_at'       => $now->copy()->subDays(4),
                'items' => [
                    ['product_id' => 4, 'quantity' => 10, 'unit_price' => 5800.00],
                    ['product_id' => 2, 'quantity' => 4,  'unit_price' => 22000.00],
                ],
            ],
            [
                'po_number'        => 'PO-2025-007',
                'created_by'       => 1,
                'approved_by'      => 1,
                'status'           => 'approved',
                'total_amount'     => 171400.00,
                'notes'            => null,
                'rejection_reason' => null,
                'submitted_at'     => $now->copy()->subDays(2),
                'approved_at'      => $now->copy()->subDays(1),
                'received_at'      => null,
                'created_at'       => $now->copy()->subDays(3),
                'updated_at'       => $now->copy()->subDays(1),
                'items' => [
                    ['product_id' => 1, 'quantity' => 8,  'unit_price' => 12500.00],
                    ['product_id' => 3, 'quantity' => 12, 'unit_price' => 4500.00],
                    ['product_id' => 4, 'quantity' => 3,  'unit_price' => 5800.00],
                ],
            ],
        ];

        foreach ($pos as $po) {
            $po['supplier_id'] = Supplier::inRandomOrder()->first()->id;
            $items = $po['items'];
            unset($po['items']);

            $poId = DB::table('purchase_orders')->insertGetId($po);

            foreach ($items as $item) {
                DB::table('purchase_order_items')->insert([
                    'purchase_order_id' => $poId,
                    'product_id'        => $item['product_id'],
                    'quantity'          => $item['quantity'],
                    'unit_price'        => $item['unit_price'],
                    'created_at'        => $po['created_at'],
                    'updated_at'        => $po['updated_at'],
                ]);
            }
        }
    }
}
