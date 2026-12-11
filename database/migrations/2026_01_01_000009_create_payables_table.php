<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payables', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('season_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('expense_id')->nullable()->constrained()->nullOnDelete();
            $table->string('creditor_name'); // اسم الدائن كنص حر
            $table->string('description');
            $table->decimal('total_amount', 15, 2);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('remaining_amount', 15, 2); // = total - paid
            $table->date('due_date')->nullable();
            $table->enum('status', ['unpaid', 'partial', 'paid'])->default('unpaid');
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'due_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('payables'); }
};