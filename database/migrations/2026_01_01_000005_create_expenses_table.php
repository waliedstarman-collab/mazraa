<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('expenses', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('season_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('expense_category_id')->constrained()->restrictOnDelete();
            $table->enum('type', ['capital', 'season']);
            $table->date('expense_date');
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('MRU');
            $table->string('vendor_name')->nullable();
            $table->enum('payment_method', ['cash', 'bank', 'credit'])->default('cash');
            $table->string('invoice_number')->nullable();
            $table->boolean('is_paid')->default(true);
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['season_id', 'type', 'expense_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('expenses'); }
};