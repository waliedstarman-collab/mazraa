<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('worker_advances', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('worker_id')->constrained()->cascadeOnDelete();
            $table->date('advance_date');
            $table->decimal('amount', 15, 2);
            $table->string('reason')->nullable();
            $table->string('deduction_month', 7)->nullable(); // مثال: 2026-01
            $table->boolean('is_deducted')->default(false);
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->index(['worker_id', 'advance_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('worker_advances'); }
};