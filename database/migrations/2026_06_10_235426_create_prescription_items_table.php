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
        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained()->cascadeOnDelete();
            $table->string('medicine_name');
            $table->string('medicine_strength')->nullable();
            $table->string('dosage_amount');
            $table->string('frequency_type');
            $table->unsignedTinyInteger('times_per_day')->default(1);
            $table->json('specific_times');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedSmallInteger('duration_days')->nullable();
            $table->string('meal_instruction')->default('no_instruction');
            $table->string('route')->default('oral');
            $table->text('special_instructions')->nullable();
            $table->text('possible_side_effects_note')->nullable();
            $table->string('status')->default('active')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};
