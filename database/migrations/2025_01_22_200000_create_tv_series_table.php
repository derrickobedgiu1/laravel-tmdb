<?php

use Astrotomic\Tmdb\Models\TvSeries;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::connection(TvSeries::connection())->create(TvSeries::table(), static function (Blueprint $table): void {
            $table->bigInteger('id')->unsigned()->primary();

            $table->boolean('adult')->default(false);
            $table->boolean('in_production')->default(false);
            $table->string('backdrop_path')->nullable();
            $table->string('original_language', 2)->nullable();
            $table->string('original_name')->nullable();
            $table->decimal('popularity')->unsigned()->nullable();
            $table->date('first_air_date')->nullable();
            $table->date('last_air_date')->nullable();
            $table->integer('number_of_episodes')->default(0);
            $table->integer('number_of_seasons')->default(0);
            $table->decimal('vote_average')->nullable();
            $table->integer('vote_count')->default(0);
            $table->json('episode_run_time')->nullable();
            $table->json('languages')->nullable();
            $table->json('origin_country')->nullable();
            $table->json('production_countries')->nullable();
            $table->json('spoken_languages')->nullable();
            $table->string('status')->nullable();
            $table->string('type')->nullable();

            // Translatable fields stored as JSON
            $table->json('name')->nullable();
            $table->json('tagline')->nullable();
            $table->json('overview')->nullable();
            $table->json('homepage')->nullable();
            $table->json('poster_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection(TvSeries::connection())->dropIfExists(TvSeries::table());
    }
};
