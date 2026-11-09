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
    Schema::create('favorites', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->integer('tmdb_movie_id');
        $table->string('title');
        $table->string('poster_path')->nullable();
        $table->decimal('rating', 3, 1)->default(0.0); // e.g., 4.5
        $table->text('review')->nullable(); // Optional Letterboxd-style review
        $table->timestamps();

        $table->unique(['user_id', 'tmdb_movie_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
