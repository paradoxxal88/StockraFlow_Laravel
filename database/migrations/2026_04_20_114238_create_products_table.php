<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('sku', 50)->unique();
        $table->string('name', 255);
        $table->text('description')->nullable();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->string('brand', 100)->nullable();
        $table->string('model_number', 100)->nullable();
        $table->string('unit', 30)->default('piece');
        $table->decimal('unit_price', 10, 2)->default(0.00);
        $table->unsignedInteger('stock')->default(0);
        $table->unsignedInteger('min_stock')->default(5);
        $table->unsignedInteger('reorder_qty')->nullable();
        $table->enum('status', ['active', 'low_stock', 'out_of_stock'])->default('active');
        $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('products');
}
};
