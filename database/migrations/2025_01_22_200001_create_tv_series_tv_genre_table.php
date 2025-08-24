<?php

use Astrotomic\Tmdb\Models\TvGenre;
use Astrotomic\Tmdb\Models\TvSeries;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::connection(TvSeries::connection())->create('tv_series_tv_genre', static function (Blueprint $table): void {
            $table->foreignId('tv_series_id')->constrained(TvSeries::table());
            $table->foreignId('tv_genre_id')->constrained(TvGenre::table());

            $table->primary(['tv_series_id', 'tv_genre_id']);
        });
    }

    public function down(): void
    {
        Schema::connection(TvSeries::connection())->dropIfExists('tv_series_tv_genre');
    }
};
