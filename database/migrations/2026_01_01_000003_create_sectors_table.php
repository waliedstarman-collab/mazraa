<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sectors', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('season_id')->constrained()->cascadeOnDelete();
            $table->string('crop_name');
            $table->decimal('area_hectares', 10, 4);
            $table->date('planting_date')->nullable();
            $table->date('harvest_date')->nullable();
            $table->enum('status', ['planned', 'growing', 'harvested', 'closed'])->default('planned');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('sectors'); }
};