<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('folders', function (Blueprint $table) {
            $table->uuid('folder_id')->primary();
            $table->string('name');
            $table->text('description');
            $table->enum('category', ['Program and Reports', 'SAGE Organization', 'Resources and Data', 'Downloadables']);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('files', function (Blueprint $table) {
            $table->uuid('file_id')->primary();
            $table->foreignUuid('folder_id')->constrained('folders', 'folder_id')->cascadeOnUpdate();
            $table->string('filename');
            $table->string('file_path');
            $table->string('file_type')->nullable();
            $table->integer('file_size')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('folders');
        Schema::dropIfExists('files');
    }
};
