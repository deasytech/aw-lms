<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Old values are uploaded PDF paths, not valid JSON — clear them before changing the column type.
        DB::table('lessons')->update(['slideshow' => null]);

        Schema::table('lessons', function (Blueprint $table) {
            $table->json('slideshow')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->string('slideshow')->nullable()->change();
        });
    }
};
