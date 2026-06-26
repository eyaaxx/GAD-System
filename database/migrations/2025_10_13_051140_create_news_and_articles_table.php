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
        Schema::create('news_and_articles', function (Blueprint $table) {
            $table->uuid('na_id')->primary();
            $table->string('title');
            $table->enum('category', ['News', 'Articles']);
            $table->text('description');
            $table->longText('full_content');
            $table->string('cover_image')->default('news-articles/default.jpg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_and_articles');
    }
};
