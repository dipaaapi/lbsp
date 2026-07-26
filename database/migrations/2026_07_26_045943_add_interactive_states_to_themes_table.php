<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->string('btn_hover_color')->nullable()->after('accent_color');
            $table->string('input_focus_color')->nullable()->after('btn_hover_color');
        });
    }

    public function down(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->dropColumn(['btn_hover_color', 'input_focus_color']);
        });
    }
};
