<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('revenues', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('season_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['crop_sale', 'other'])->default('crop_sale');
            $table->date('revenue_date');
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('MRU');
            $table->string('customer_name')->nullable();
            $table->enum('payment_method', ['cash', 'bank', 'credit'])->default('cash');
            $table->string('invoice_number')->nullable();
            $table->boolean('is_received')->default(true);
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['season_id', 'revenue_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('revenues'); }
};