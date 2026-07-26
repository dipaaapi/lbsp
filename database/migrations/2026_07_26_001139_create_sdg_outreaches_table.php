<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sdg_outreaches', function (Blueprint $table) {
            $table->id();
            $table->string('sdg_number'); // e.g. "SDG 1", "SDG 3"
            $table->string('sdg_title');  // e.g. "No Poverty", "Good Health and Well-being"
            $table->string('project_name');
            $table->text('description');
            $table->date('event_date')->nullable();
            $table->string('location')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sdg_outreaches');
    }
};
