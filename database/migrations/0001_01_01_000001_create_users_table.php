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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('user_id')->primary();
            $table->foreignUuid('role_id')->constrained('roles', 'role_id')->cascadeOnUpdate();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('firstname', 255);
            $table->string('lastname', 255);
            $table->string('middlename', 255)->nullable();
            $table->string('contact', 11)->unique();
            $table->enum('gender', ['Male', 'Female']);
            $table->string('course', 255)->nullable();
            $table->string('profile_picture', 255)->default('account/default.jpg');
            $table->enum('status', ['Active', 'Deactivated'])->default('Active');
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('built_in')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('code', 6);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignUuid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
