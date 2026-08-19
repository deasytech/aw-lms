<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Change `curriculum` from JSON to LONGTEXT so HTML content
     * can be stored directly (matching how existing courses use it
     * via the Filament RichEditor).
     */
    public function up(): void
    {
        // Drop the check constraint before changing column type.
        // MySQL doesn't support "DROP CONSTRAINT IF EXISTS", so check first.
        $constraintExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'courses')
            ->where('CONSTRAINT_NAME', 'courses_chk_3')
            ->exists();

        if ($constraintExists) {
            DB::statement('ALTER TABLE courses DROP CONSTRAINT courses_chk_3');
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->longText('curriculum')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Convert existing HTML data back to JSON-compatible for rollback
        // First convert to JSON, then add the check constraint back
        Schema::table('courses', function (Blueprint $table) {
            $table->json('curriculum')->nullable()->change();
        });

        DB::statement('ALTER TABLE courses ADD CONSTRAINT courses_chk_3 CHECK (json_valid(`curriculum`))');
    }
};
