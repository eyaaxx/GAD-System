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
        Schema::create('qrcodes', function (Blueprint $table) {
            $table->uuid('qr_id')->primary();
            $table->string('qr_text');
            $table->string('qr_label')->nullable();
            $table->integer('qr_size')->default(200);
            $table->string('qr_code_image')->nullable();
            $table->string('qr_code_full_image')->nullable();
            $table->string('qr_cover_image')->nullable();
            $table->integer('pos_x')->nullable();
            $table->integer('pos_y')->nullable();
            $table->boolean('built_in')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qrcodes');
    }
};
