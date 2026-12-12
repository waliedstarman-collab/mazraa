<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

return new class extends Migration {
    public function up(): void
    {
        // A previous deployment may have created this table before Laravel
        // recorded this migration in the migrations table. Never drop or
        // overwrite existing inventory data during deployment.
        if (Schema::hasTable('inventory_movements')) {
            $requiredColumns = [
                'id',
                'inventory_item_id',
                'season_id',
                'sector_id',
                'expense_id',
                'direction',
                'movement_date',
                'quantity',
                'unit_price',
                'total_price',
                'reason',
                'notes',
                'client_id',
                'created_at',
                'updated_at',
            ];

            $existingColumns = Schema::getColumnListing('inventory_movements');
            $missingColumns = array_diff($requiredColumns, $existingColumns);

            if ($missingColumns !== []) {
                throw new RuntimeException(
                    'The existing inventory_movements table is missing required columns: '
                    . implode(', ', $missingColumns)
                    . '. The migration was stopped to protect existing data.'
                );
            }

            return;
        }

        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('season_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('expense_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('direction', ['in', 'out']);
            $table->date('movement_date');
            $table->decimal('quantity', 15, 3);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2)->default(0);
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->ulid('client_id')->nullable()->unique();
            $table->timestamps();
            $table->index(['inventory_item_id', 'direction', 'movement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
