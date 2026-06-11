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
        Schema::create('medicine_intake_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->string('status')->index();
            $table->date('scheduled_date');
            $table->time('scheduled_time');
            $table->timestamp('actual_action_time');
            $table->text('patient_note')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicine_intake_logs');
    }
};
