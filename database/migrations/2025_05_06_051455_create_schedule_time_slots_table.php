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
        Schema::create('schedule_time_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mentorship_schedule_id');
            $table->foreign('mentorship_schedule_id')->references('id')->on('mentorship_schedules')->cascadeOnUpdate()->cascadeOnDelete();
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_time_slots');
    }
};
