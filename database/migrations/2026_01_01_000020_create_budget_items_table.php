<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('budget_items', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('budget_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('expense_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name'); // اسم البند
            $table->decimal('planned_amount', 15, 2);
            $table->decimal('actual_amount', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['budget_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('budget_items'); }
};