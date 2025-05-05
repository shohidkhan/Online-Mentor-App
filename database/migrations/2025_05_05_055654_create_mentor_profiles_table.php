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
            $table->string('hourly_fee')->nullable();
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->unsignedBigInteger('curriculum_id')->nullable();
            $table->foreign('curriculum_id')->references('id')->on('curriculums')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('class_management_id')->nullable();
            $table->foreign('class_management_id')->references('id')->on('class_managements')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('parent_communication_id')->nullable();
            $table->foreign('parent_communication_id')->references('id')->on('parent_communications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('work_life_balance_id')->nullable();
            $table->foreign('work_life_balance_id')->references('id')->on('work_life_balances')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('managing_stress_id')->nullable();
            $table->foreign('managing_stress_id')->references('id')->on('managing_stresses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('conflict_with_colleagues_id')->nullable();
            $table->foreign('conflict_with_colleagues_id')->references('id')->on('conflict_with_colleagues')->cascadeOnUpdate()->cascadeOnDelete();
            $table->text('other')->nullable();
            $table->string('experties')->nullable();
            $table->string('area_mentorship')->nullable();
            $table->string('years_of_experience')->nullable();
            $table->string('language')->nullable();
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
