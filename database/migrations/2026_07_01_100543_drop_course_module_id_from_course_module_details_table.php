<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('course_module_details', function (Blueprint $table) {
            $table->dropForeign(['course_module_id']);
            $table->dropColumn('course_module_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_module_details', function (Blueprint $table) {
            $table->foreignId('course_module_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });
    }
};
