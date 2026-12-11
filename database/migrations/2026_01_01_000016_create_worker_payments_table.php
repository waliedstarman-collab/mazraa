<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('worker_payments', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('worker_id')->constrained()->cascadeOnDelete();
            $table->string('payment_month', 7); // مثال: 2026-01
            $table->decimal('base_salary', 15, 2);
            $table->decimal('advances_deducted', 15, 2)->default(0);
            $table->decimal('other_deductions', 15, 2)->default(0);
            $table->decimal('bonuses', 15, 2)->default(0);
            $table->decimal('net_paid', 15, 2); // base - advances - other + bonuses
            $table->date('payment_date');
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->unique(['worker_id', 'payment_month']); // لا تكرر دفعة نفس الشهر لنفس العامل
        });
    }
    public function down(): void { Schema::dropIfExists('worker_payments'); }
};