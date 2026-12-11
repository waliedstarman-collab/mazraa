<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name');
            $table->string('category'); // بذور، أسمدة، علف، قطع غيار...
            $table->string('unit', 20)->default('كجم'); // كجم، لتر، شيكارة، قطعة
            $table->decimal('min_quantity', 15, 3)->default(0); // الحد الأدنى
            $table->decimal('current_quantity', 15, 3)->default(0);
            $table->decimal('avg_unit_price', 15, 2)->default(0); // متوسط سعر الوحدة
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category', 'name']);
        });
    }
    public function down(): void { Schema::dropIfExists('inventory_items'); }
};