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
        Schema::create('contents', function (Blueprint $table) {
            $table->uuid('c_id')->primary();
            $table->enum('page', ['Home', 'About', 'Contact', 'Sage', 'Research', 'Terms']);
            $table->string('section')->nullable();
            $table->longText('value')->nullable();
            $table->integer('order')->default(1);
            $table->timestamps();
        });
        Schema::create('contents_attachments', function (Blueprint $table) {
            $table->uuid('ca_id')->primary();
            $table->foreignUuid('c_id')->constrained('contents', 'c_id')->cascadeOnDelete();
            $table->string('attachment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents_attachments');
        Schema::dropIfExists('contents');
    }
};
