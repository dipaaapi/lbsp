<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangay_chairmans', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('term_years'); // e.g. "2018 - 2023"
            $table->text('achievements')->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('is_incumbent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangay_chairmans');
    }
};
