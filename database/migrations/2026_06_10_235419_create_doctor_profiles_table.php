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
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('professional_title')->nullable();
            $table->string('specialty')->index();
            $table->string('prc_license_number')->unique();
            $table->unsignedSmallInteger('years_of_experience')->default(0);
            $table->text('biography')->nullable();
            $table->decimal('consultation_fee', 10, 2)->default(0);
            $table->string('contact_number')->nullable();
            $table->string('profile_photo_path')->nullable();
            $table->string('verification_document_path')->nullable();
            $table->string('verification_status')->default('pending')->index();
            $table->text('verification_remarks')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};
