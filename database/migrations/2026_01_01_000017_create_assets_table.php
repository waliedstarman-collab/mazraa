<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('assets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('season_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('category')->nullable(); // تراكتور، موتور ري، سيارة...
            $table->date('purchase_date');
            $table->decimal('purchase_cost', 15, 2);
            $table->string('currency', 3)->default('MRU');
            $table->enum('status', ['active', 'maintenance', 'sold', 'scrapped'])->default('active');
            $table->string('serial_number')->nullable();
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category', 'status']);
        });
    }
    public function down(): void { Schema::dropIfExists('assets'); }
};