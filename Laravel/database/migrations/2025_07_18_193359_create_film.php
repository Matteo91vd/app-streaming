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
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type');
            $table->json('genre');
            $table->integer('year');
            $table->string('director');
            $table->text('description');
            $table->string('poster_image');
            $table->string('backdrop_image');
            $table->decimal('rating', 2, 1);
            $table->string('duration');
            $table->decimal('price', 3, 2);
            $table->boolean('is_premium')->default(true);
            $table->boolean('is_free')->default(false);
            $table->string('trailer_url');
            $table->json('categories');
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
