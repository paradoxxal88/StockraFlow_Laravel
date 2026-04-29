<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', [
                'po_approved',
                'po_rejected',
                'po_submitted',
                'low_stock',
                'delivery_received',
            ]);
            $table->string('title');
            $table->text('message');
            $table->string('reference_type', 50)->nullable()->comment('e.g. purchase_order, product');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('FK to the related record');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            // Indexes for AJAX polling queries
            $table->index('is_read');
            $table->index('type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};