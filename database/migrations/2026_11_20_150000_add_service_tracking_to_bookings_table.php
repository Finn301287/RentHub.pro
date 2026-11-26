<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // new | confirmed | preparing | ready | handed_over | completed
            $table->string('service_stage')->default('new')->after('status');
            $table->json('checklist')->nullable()->after('service_stage');
            $table->text('staff_notes')->nullable()->after('checklist');
            $table->unsignedBigInteger('handled_by')->nullable()->after('staff_notes');

            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('preparing_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('handed_over_at')->nullable();
            $table->timestamp('completed_at')->nullable();
        });

        // Bookings that were already approved before this feature existed
        DB::table('bookings')
            ->where('status', 'approved')
            ->update(['service_stage' => 'confirmed', 'confirmed_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'service_stage', 'checklist', 'staff_notes', 'handled_by',
                'confirmed_at', 'preparing_at', 'ready_at', 'handed_over_at', 'completed_at',
            ]);
        });
    }
};
