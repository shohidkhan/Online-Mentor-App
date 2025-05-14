<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mentor_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('grade_teach_id');
            $table->foreign('grade_teach_id')->references('id')->on('grade_teaches')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('hourly_fee');
           
            $table->string('username');
            $table->string('university_name');
            $table->string('expertise')->nullable();
            $table->string('area_mentorship');
            $table->string('language')->nullable();
           
            $table->unsignedBigInteger('curriculum_id');
            $table->foreign('curriculum_id')->references('id')->on('curriculums')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('class_management_id');
            $table->foreign('class_management_id')->references('id')->on('class_managements')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('parent_communication_id');
            $table->foreign('parent_communication_id')->references('id')->on('parent_communications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('work_life_balance_id');
            $table->foreign('work_life_balance_id')->references('id')->on('work_life_balances')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('managing_stress_id');
            $table->foreign('managing_stress_id')->references('id')->on('managing_stresses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('conflict_with_colleagues_id');
            $table->foreign('conflict_with_colleagues_id')->references('id')->on('conflict_with_colleagues')->cascadeOnUpdate()->cascadeOnDelete();
            $table->text('other')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentor_profiles');
    }
};
