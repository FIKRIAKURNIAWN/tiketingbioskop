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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('genre');
            $table->unsignedSmallInteger('duration');
            $table->string('age_rating', 20)->default('SU');
            $table->text('synopsis');
            $table->string('poster')->nullable();
            $table->string('trailer_url')->nullable();
            $table->text('cast')->nullable();
            $table->string('director')->nullable();
            $table->enum('status', ['now_showing', 'upcoming'])->default('upcoming');
            $table->date('release_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
