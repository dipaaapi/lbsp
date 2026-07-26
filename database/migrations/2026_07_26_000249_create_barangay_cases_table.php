<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangay_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique();
            $table->foreignId('complainant_id')->constrained('users')->onDelete('cascade');
            $table->string('respondent_name');
            $table->string('incident_location');
            $table->text('complaint_details');
            $table->enum('status', ['filed', 'summon_issued', 'mediated', 'referred_to_court', 'dismissed'])->default('filed');
            $table->dateTime('hearing_schedule')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangay_cases');
    }
};
