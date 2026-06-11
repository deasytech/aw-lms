<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('home_heroes', function (Blueprint $table) {
      $table->id();
      $table->string('subtitle')->nullable();
      $table->string('title')->nullable();
      $table->string('highlight_one')->nullable();
      $table->string('highlight_two')->nullable();
      $table->text('description')->nullable();
      $table->string('background_image')->nullable();
      $table->boolean('is_active')->default(true);
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('home_heroes');
  }
};
