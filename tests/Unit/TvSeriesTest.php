<?php

namespace Tests\Unit;

use Astrotomic\Tmdb\Models\TvSeries;
use Astrotomic\Tmdb\Requests\TvSeries\Details;
use PHPUnit\Framework\TestCase;

class TvSeriesTest extends TestCase
{
    public function test_runtime_calculation_with_multiple_episodes(): void
    {
        $tvSeries = new TvSeries;
        $tvSeries->episode_run_time = [24, 22, 26];

        $runtime = $tvSeries->runtime();

        $this->assertNotNull($runtime);
        $this->assertEquals(24, $runtime->totalMinutes); // Average of 24, 22, 26
    }

    public function test_runtime_calculation_with_single_episode(): void
    {
        $tvSeries = new TvSeries;
        $tvSeries->episode_run_time = [45];

        $runtime = $tvSeries->runtime();

        $this->assertNotNull($runtime);
        $this->assertEquals(45, $runtime->totalMinutes);
    }

    public function test_runtime_returns_null_for_empty_runtime(): void
    {
        $tvSeries = new TvSeries;
        $tvSeries->episode_run_time = [];

        $this->assertNull($tvSeries->runtime());
    }

    public function test_runtime_returns_null_for_null_runtime(): void
    {
        $tvSeries = new TvSeries;
        $tvSeries->episode_run_time = null;

        $this->assertNull($tvSeries->runtime());
    }

    public function test_has_poster_helper(): void
    {
        $tvSeries = new TvSeries;
        $tvSeries->poster_path = '/test-poster.jpg';

        $poster = $tvSeries->poster();
        $this->assertInstanceOf(\Astrotomic\Tmdb\Images\Poster::class, $poster);
    }

    public function test_has_backdrop_helper(): void
    {
        $tvSeries = new TvSeries;
        $tvSeries->backdrop_path = '/test-backdrop.jpg';

        $backdrop = $tvSeries->backdrop();
        $this->assertInstanceOf(\Astrotomic\Tmdb\Images\Backdrop::class, $backdrop);
    }

    public function test_details_request_has_correct_append_constants(): void
    {
        $this->assertEquals('credits', Details::APPEND_CREDITS);
        $this->assertEquals('similar', Details::APPEND_SIMILAR);
        $this->assertEquals('recommendations', Details::APPEND_RECOMMENDATIONS);
        $this->assertEquals('watch/providers', Details::APPEND_WATCH_PROVIDERS);
        $this->assertEquals('external_ids', Details::APPEND_EXTERNAL_IDS);
        $this->assertEquals('keywords', Details::APPEND_KEYWORDS);
        $this->assertEquals('reviews', Details::APPEND_REVIEWS);
        $this->assertEquals('videos', Details::APPEND_VIDEOS);
        $this->assertEquals('images', Details::APPEND_IMAGES);
    }

    public function test_can_create_details_request(): void
    {
        $request = Details::request(603);

        $this->assertInstanceOf(Details::class, $request);
    }

    public function test_fill_from_tmdb_sets_attributes_correctly(): void
    {
        $data = [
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
            'adult' => false,
            'in_production' => false,
            'backdrop_path' => '/test-backdrop.jpg',
            'poster_path' => '/test-poster.jpg',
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
            'tagline' => 'Test tagline',
            'homepage' => 'http://example.com',
        ];

        $tvSeries = new TvSeries;
        $tvSeries->fillFromTmdb($data, 'en');

        $this->assertEquals(603, $tvSeries->id);
        $this->assertEquals("Veronica's Closet", $tvSeries->original_name);
        $this->assertEquals([24], $tvSeries->episode_run_time);
        $this->assertEquals(['en'], $tvSeries->languages);
        $this->assertEquals(['US'], $tvSeries->origin_country);
        $this->assertFalse($tvSeries->adult);
        $this->assertFalse($tvSeries->in_production);
        $this->assertEquals('1997-09-25', $tvSeries->first_air_date);
        $this->assertEquals('2000-12-07', $tvSeries->last_air_date);
        $this->assertEquals(66, $tvSeries->number_of_episodes);
        $this->assertEquals(3, $tvSeries->number_of_seasons);
        $this->assertEquals(5.2, $tvSeries->vote_average);
        $this->assertEquals(10, $tvSeries->vote_count);
        $this->assertEquals(4.7213, $tvSeries->popularity);
        $this->assertEquals('Ended', $tvSeries->status);
        $this->assertEquals('Scripted', $tvSeries->type);
    }
}
