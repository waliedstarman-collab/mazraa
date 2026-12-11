<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('budgets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('season_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // موازنة موسم 2025-2026
            $table->enum('type', ['capital', 'season']); // تأسيس / موسم
            $table->decimal('total_planned', 15, 2)->default(0);
            $table->decimal('total_actual', 15, 2)->default(0); // يُحدَّث تلقائيًا أو يدويًا
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['season_id', 'type']); // موازنة واحدة لكل نوع في كل موسم
        });
    }
    public function down(): void { Schema::dropIfExists('budgets'); }
};