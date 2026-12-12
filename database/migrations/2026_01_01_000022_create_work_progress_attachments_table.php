<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // The table may already exist if an earlier deployment created it
        // before Laravel recorded this migration. Preserve existing data.
        if (Schema::hasTable('work_progress_attachments')) {
            $requiredColumns = [
                'id',
                'work_progress_id',
                'file_path',
                'file_name',
                'mime_type',
                'size_bytes',
                'created_at',
                'updated_at',
            ];

            $existingColumns = Schema::getColumnListing('work_progress_attachments');
            $missingColumns = array_diff($requiredColumns, $existingColumns);

            if ($missingColumns !== []) {
                throw new \RuntimeException(
                    'The existing work_progress_attachments table is missing required columns: '
                    . implode(', ', $missingColumns)
                    . '. The migration was stopped to protect existing data.'
                );
            }

            return;
        }

        Schema::create('work_progress_attachments', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('work_progress_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type');
            $table->unsignedBigInteger('size_bytes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_progress_attachments');
    }
};
