<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Add the column as plain nullable (no FK yet) so backfill works
        Schema::table('delivery_items', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_order_item_id')
                  ->nullable()
                  ->after('delivery_id');
        });

        // Step 2: Back-fill purchase_order_item_id from existing data
        DB::statement("
            UPDATE delivery_items di
            JOIN deliveries d ON d.id = di.delivery_id
            JOIN purchase_order_items poi
                ON poi.purchase_order_id = d.purchase_order_id
                AND poi.product_id = di.product_id
            SET di.purchase_order_item_id = poi.id
        ");

        // Step 3: Add FK with CASCADE (required for NOT NULL — SET NULL would block it)
        DB::statement("
            ALTER TABLE delivery_items
            ADD CONSTRAINT delivery_items_poi_fk
            FOREIGN KEY (purchase_order_item_id)
            REFERENCES purchase_order_items(id)
            ON DELETE CASCADE
        ");

        // Step 4: Now that every row has a value and FK is CASCADE, make it NOT NULL
        DB::statement("
            ALTER TABLE delivery_items
            MODIFY COLUMN purchase_order_item_id BIGINT UNSIGNED NOT NULL
        ");

        // Step 5: Drop the denormalized ordered_qty column
        Schema::table('delivery_items', function (Blueprint $table) {
            $table->dropColumn('ordered_qty');
        });
    }

    public function down(): void
    {
        // Drop the FK first
        DB::statement("ALTER TABLE delivery_items DROP FOREIGN KEY delivery_items_poi_fk");

        // Restore ordered_qty
        Schema::table('delivery_items', function (Blueprint $table) {
            $table->unsignedInteger('ordered_qty')->default(0)->after('delivery_id');
        });

        // Restore values from PO items
        DB::statement("
            UPDATE delivery_items di
            JOIN purchase_order_items poi ON poi.id = di.purchase_order_item_id
            SET di.ordered_qty = poi.quantity
        ");

        // Remove the FK column
        Schema::table('delivery_items', function (Blueprint $table) {
            $table->dropColumn('purchase_order_item_id');
        });
    }
};
