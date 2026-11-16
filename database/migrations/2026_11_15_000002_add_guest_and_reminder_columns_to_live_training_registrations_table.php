<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('live_training_registrations', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('name')->nullable()->after('user_id');
            $table->string('email')->nullable()->after('name');
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('company')->nullable()->after('phone');
            $table->timestamp('reminder_24h_sent_at')->nullable();
            $table->timestamp('reminder_1h_sent_at')->nullable();
        });

        // Backfill contact details for existing account-based registrations so
        // reminders can use the registration's own email going forward.
        DB::statement('
            UPDATE live_training_registrations r
            JOIN users u ON u.id = r.user_id
            SET r.name = u.name, r.email = u.email, r.phone = u.phone, r.company = u.company
        ');
    }

    public function down(): void
    {
        Schema::table('live_training_registrations', function (Blueprint $table) {
            $table->dropColumn(['name', 'email', 'phone', 'company', 'reminder_24h_sent_at', 'reminder_1h_sent_at']);
        });
    }
};
