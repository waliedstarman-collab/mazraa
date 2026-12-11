<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('work_progress', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('season_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->date('progress_date');
            $table->string('phase'); // تسوية، شبكة ري، زراعة، حصاد...
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('progress_percent')->default(0); // 0-100
            $table->enum('status', ['planned', 'in_progress', 'done', 'paused'])->default('in_progress');
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['season_id', 'phase', 'progress_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('work_progress'); }
};