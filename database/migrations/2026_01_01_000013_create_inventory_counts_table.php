<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('inventory_counts', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->date('count_date');
            $table->decimal('system_quantity', 15, 3); // الكمية في النظام
            $table->decimal('actual_quantity', 15, 3); // الكمية الفعلية بالجرد
            $table->decimal('difference', 15, 3); // الفرق
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->index(['inventory_item_id', 'count_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('inventory_counts'); }
};