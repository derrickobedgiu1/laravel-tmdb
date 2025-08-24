<?php

namespace Tests\Feature\Models;

use Astrotomic\Tmdb\Models\TvSeries;
use Tests\TestCase;

class TvSeriesTest extends TestCase
{
    public function test_can_create_tv_series(): void
    {
        $tvSeries = TvSeries::create([
            'id' => 603,
            'name' => "Veronica's Closet",
            'original_name' => "Veronica's Closet",
            'overview' => 'Test overview',
            'first_air_date' => '1997-09-25',
            'last_air_date' => '2000-12-07',
            'number_of_episodes' => 66,
            'number_of_seasons' => 3,
            'vote_average' => 5.2,
            'vote_count' => 10,
            'popularity' => 4.7213,
            'status' => 'Ended',
            'type' => 'Scripted',
        ]);

        $this->assertInstanceOf(TvSeries::class, $tvSeries);
        $this->assertEquals(603, $tvSeries->id);
        $this->assertEquals("Veronica's Closet", $tvSeries->name);
        $this->assertEquals(66, $tvSeries->number_of_episodes);
        $this->assertEquals(3, $tvSeries->number_of_seasons);
    }

    public function test_can_fill_from_tmdb_data(): void
    {
        $data = [
            'id' => 603,
            'name' => "Veronica's Closet",
            'original_name' => "Veronica's Closet",
            'overview' => 'Veronica "Ronnie" Chase is the "Queen of Romance."',
            'first_air_date' => '1997-09-25',
            'last_air_date' => '2000-12-07',
            'number_of_episodes' => 66,
            'number_of_seasons' => 3,
            'vote_average' => 5.2,
            'vote_count' => 10,
            'popularity' => 4.7213,
            'status' => 'Ended',
            'type' => 'Scripted',
            'adult' => false,
            'in_production' => false,
            'backdrop_path' => '/khveUylm0fqlLGuUHLg74tKozdy.jpg',
            'poster_path' => '/pORo0C7IFMiefK2dpgrSWpPSUha.jpg',
            'original_language' => 'en',
            'episode_run_time' => [24],
            'languages' => ['en'],
            'origin_country' => ['US'],
            'production_countries' => [
                ['iso_3166_1' => 'US', 'name' => 'United States of America'],
            ],
            'spoken_languages' => [
                ['english_name' => 'English', 'iso_639_1' => 'en', 'name' => 'English'],
            ],
            'tagline' => '',
            'homepage' => '',
        ];

        $tvSeries = new TvSeries;
        $tvSeries->fillFromTmdb($data, 'en');

        $this->assertEquals(603, $tvSeries->id);
        $this->assertEquals("Veronica's Closet", $tvSeries->name);
        $this->assertEquals([24], $tvSeries->episode_run_time);
        $this->assertEquals(['en'], $tvSeries->languages);
        $this->assertEquals(['US'], $tvSeries->origin_country);
        $this->assertFalse($tvSeries->adult);
        $this->assertFalse($tvSeries->in_production);
    }

    public function test_runtime_calculation(): void
    {
        $tvSeries = new TvSeries([
            'episode_run_time' => [24, 22, 26],
        ]);

        $runtime = $tvSeries->runtime();

        $this->assertNotNull($runtime);
        $this->assertEquals(24, $runtime->totalMinutes); // Average of 24, 22, 26
    }

    public function test_runtime_returns_null_for_empty_runtime(): void
    {
        $tvSeries = new TvSeries([
            'episode_run_time' => [],
        ]);

        $this->assertNull($tvSeries->runtime());
    }

    public function test_has_poster_helper(): void
    {
        $tvSeries = new TvSeries([
            'poster_path' => '/test-poster.jpg',
        ]);

        $poster = $tvSeries->poster();
        $this->assertInstanceOf(\Astrotomic\Tmdb\Images\Poster::class, $poster);
    }

    public function test_has_backdrop_helper(): void
    {
        $tvSeries = new TvSeries([
            'backdrop_path' => '/test-backdrop.jpg',
        ]);

        $backdrop = $tvSeries->backdrop();
        $this->assertInstanceOf(\Astrotomic\Tmdb\Images\Backdrop::class, $backdrop);
    }
}
