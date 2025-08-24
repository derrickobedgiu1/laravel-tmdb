<?php

namespace Tests\Feature\Requests;

use Astrotomic\Tmdb\Requests\TvSeries\Details;
use Tests\TestCase;

class GetTvSeriesDetailsTest extends TestCase
{
    public function test_can_create_tv_series_details_request(): void
    {
        $request = Details::request(603);

        $this->assertInstanceOf(Details::class, $request);
    }

    public function test_can_append_credits_to_request(): void
    {
        $request = Details::request(603)->append(Details::APPEND_CREDITS);

        $this->assertInstanceOf(Details::class, $request);
    }

    public function test_has_correct_append_constants(): void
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
}
