<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable();
            $table->string('address')->nullable();
            $table->string('emergency_contact_name', 120)->nullable();
            $table->string('emergency_contact_phone', 25)->nullable();
        });

        Schema::table('bookings', function (Blueprint $table) {
            // Filled when a manager declines a pending request
            $table->string('decline_reason', 500)->nullable();
            $table->timestamp('declined_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'emergency_contact_name', 'emergency_contact_phone']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['decline_reason', 'declined_at']);
        });
    }
};
