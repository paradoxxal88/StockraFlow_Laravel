<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->index('status', 'idx_po_status');
            $table->index('created_by', 'idx_po_created_by');
        });

        Schema::table('deliveries', function (Blueprint $table) {
            $table->index('received_by', 'idx_deliveries_received_by');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropIndex('idx_po_status');
            $table->dropIndex('idx_po_created_by');
        });

        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropIndex('idx_deliveries_received_by');
        });
    }
};
