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
        Schema::create('complaints', function (Blueprint $table) {
            $table->uuid('c_id')->primary();
            $table->foreignUuid('user_id')->constrained('users', 'user_id')->onDelete('cascade');
            $table->text('reason');
            $table->json('regarding');
            $table->string('person_reported');
            $table->enum('status', ['Pending', 'Resolved', 'On-Process'])->default('Pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('complaint_proofs', function (Blueprint $table) {
            $table->uuid('cp_id')->primary();
            $table->foreignUuid('c_id')->constrained('complaints', 'c_id')->cascadeOnDelete();
            $table->enum('type', ['image', 'video']);
            $table->string('file_path');
            $table->bigInteger('file_size')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint_proofs');
        Schema::dropIfExists('complaints');
    }
};
