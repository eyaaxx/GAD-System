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
        Schema::create('sage_activities', function (Blueprint $table) {
            $table->uuid('sa_id')->primary();
            $table->string('title');
            $table->text('description');
            $table->longText('full_content');
            $table->string('cover_image')->default('sage-activity/default.jpg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sage_activities');
    }
};
