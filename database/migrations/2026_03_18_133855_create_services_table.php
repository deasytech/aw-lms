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
    Schema::create('services', function (Blueprint $table) {
      $table->id();
      $table->string('title');
      $table->string('slug')->unique();
      $table->text('description')->nullable();
      $table->longText('content')->nullable();
      $table->json('images')->nullable(); // Changed from single image to multiple images
      $table->string('thumbnail')->nullable();
      $table->boolean('status')->default(true);
      $table->integer('order')->default(0);
      $table->boolean('featured')->default(false);
      $table->string('meta_title')->nullable();
      $table->text('meta_description')->nullable();
      $table->timestamps();
      $table->softDeletes();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('services');
  }
};
