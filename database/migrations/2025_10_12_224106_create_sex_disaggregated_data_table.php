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
        Schema::create('sex_disaggregated_school_years', function (Blueprint $table) {
            $table->uuid('ssy_id')->primary();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('sex_disaggregated_personnel', function (Blueprint $table) {
            $table->uuid('sdp_id')->primary();
            $table->foreignUuid('ssy_id')->constrained('sex_disaggregated_school_years', 'ssy_id')->cascadeOnDelete();
            $table->enum('semester', ['1st Semester', '2nd Semester']);
            $table->enum('type', ['Teaching', 'Non-Teaching']);
            $table->unsignedInteger('male_count')->default(0);
            $table->unsignedInteger('female_count')->default(0);
            $table->timestamps();
        });
        Schema::create('sex_disaggregated_students', function (Blueprint $table) {
            $table->uuid('sds_id')->primary();
            $table->foreignUuid('ssy_id')->constrained('sex_disaggregated_school_years', 'ssy_id')->cascadeOnDelete();
            $table->enum('semester', ['1st Semester', '2nd Semester']);
            $table->string('program');
            $table->unsignedInteger('first_yr_male')->default(0);
            $table->unsignedInteger('first_yr_female')->default(0);
            $table->unsignedInteger('second_yr_male')->default(0);
            $table->unsignedInteger('second_yr_female')->default(0);
            $table->unsignedInteger('third_yr_male')->default(0);
            $table->unsignedInteger('third_yr_female')->default(0);
            $table->unsignedInteger('fourth_yr_male')->default(0);
            $table->unsignedInteger('fourth_yr_female')->default(0);
            $table->unsignedInteger('grand_total_male')->default(0);
            $table->unsignedInteger('grand_total_female')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sex_disaggregated_students');
        Schema::dropIfExists('sex_disaggregated_personnel');
        Schema::dropIfExists('sex_disaggregated_school_years');
    }
};
