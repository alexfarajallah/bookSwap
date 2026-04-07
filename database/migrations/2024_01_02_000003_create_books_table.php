<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('authors')->cascadeOnDelete();
            $table->string('title');
            $table->string('isbn')->nullable();
            $table->string('language')->default('English');
            $table->date('publication_date')->nullable();
            $table->string('condition'); // New, Like New, Good, Fair
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('city')->nullable();
            $table->boolean('is_available')->default(true);
            $table->string('swap_preference')->nullable(); // e.g., 'Any', 'Fiction Only', etc.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
