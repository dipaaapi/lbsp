<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_services', function (Blueprint $table) {
            $table->id();
            $table->string('service_name'); // e.g. "Barangay Health Center", "Emergency Response Team"
            $table->enum('category', ['emergency', 'health', 'police', 'fire', 'utility', 'local_service']);
            $table->string('contact_person')->nullable();
            $table->string('contact_number');
            $table->string('operating_hours')->default('24/7');
            $table->text('address_location')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_services');
    }
};
