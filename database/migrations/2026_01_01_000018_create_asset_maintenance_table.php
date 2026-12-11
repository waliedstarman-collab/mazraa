<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('asset_maintenance', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('expense_id')->nullable()->constrained()->nullOnDelete();
            $table->date('maintenance_date');
            $table->string('description');
            $table->decimal('cost', 15, 2)->default(0);
            $table->string('technician')->nullable();
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->index(['asset_id', 'maintenance_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('asset_maintenance'); }
};