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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('n_id')->primary();
            $table->text('message');
            $table->enum('category', ['Complaint', 'Page Content', 'Account', 'Activity', 'Announcement', 'Folder'])->default('Folder');
            $table->string('route')->nullable();
            $table->string('route_id')->nullable();
            $table->json('roles')->nullable();
            $table->json('user_ids')->nullable();
            $table->foreignUuid('sender_id')->nullable()->constrained('users', 'user_id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
