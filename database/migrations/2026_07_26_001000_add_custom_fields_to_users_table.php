<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'staff', 'resident'])->default('resident')->after('email');
            $table->string('purok_zone')->nullable()->after('role');
            $table->string('contact_number')->nullable()->after('purok_zone');
            $table->enum('resident_type', ['owner', 'tenant'])->default('owner')->after('contact_number');
            $table->foreignId('landlord_id')->nullable()->constrained('users')->nullOnDelete()->after('resident_type');
            $table->boolean('is_verified')->default(false)->after('landlord_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['landlord_id']);
            $table->dropColumn(['role', 'purok_zone', 'contact_number', 'resident_type', 'landlord_id', 'is_verified']);
        });
    }
};
