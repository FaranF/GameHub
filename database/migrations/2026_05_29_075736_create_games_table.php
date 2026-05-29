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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publisher_id')->constrained()->cascadeOnDelete();
            $table->string('title', 100);
            $table->string('slug')->unique();
            $table->date('release_date');
            $table->text('description')->nullable();
            $table->string('cover_image_url', 512)->nullable();
            $table->string('steam_page_url')->nullable();
            // JSON arrays
            $table->json('images')->nullable();
            $table->json('trailer_urls')->nullable();
            // Cached vote counters
            $table->integer('upvotes_count')->default(0);
            $table->integer('downvotes_count')->default(0);
            $table->integer('score')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
