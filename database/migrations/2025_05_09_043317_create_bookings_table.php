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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('mentor_id');
            $table->foreign('mentor_id')->references('id')->on('mentor_profiles')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('mentor_schedule_id');
            $table->foreign('mentor_schedule_id')->references('id')->on('mentorship_schedules')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('time_slot_id');
            $table->foreign('time_slot_id')->references('id')->on('schedule_time_slots')->cascadeOnUpdate()->cascadeOnDelete();
            $table->decimal('fee');
            $table->string('meet_link')->nullable();
            $table->enum('status',['pending','scheduled','completed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
