<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('season_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('expense_id')->nullable()->constrained()->nullOnDelete(); // إذا كان الوارد مرتبطًا بمصروف شراء
            $table->enum('direction', ['in', 'out']); // وارد / منصرف
            $table->date('movement_date');
            $table->decimal('quantity', 15, 3);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2)->default(0); // محسوبة = quantity * unit_price
            $table->string('reason')->nullable(); // سبب الصرف: زراعة، صيانة، إلخ
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->index(['inventory_item_id', 'direction', 'movement_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('inventory_movements'); }
};