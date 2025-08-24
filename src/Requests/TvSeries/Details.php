<?php

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Facades\Tmdb;
use Astrotomic\Tmdb\Requests\Request;
use Illuminate\Http\Client\Response;

class Details extends Request
{
    public const APPEND_CREDITS = 'credits';

    public const APPEND_SIMILAR = 'similar';

    public const APPEND_RECOMMENDATIONS = 'recommendations';

    public const APPEND_WATCH_PROVIDERS = 'watch/providers';

    public const APPEND_EXTERNAL_IDS = 'external_ids';

    public const APPEND_KEYWORDS = 'keywords';

    public const APPEND_REVIEWS = 'reviews';

    public const APPEND_VIDEOS = 'videos';

    public const APPEND_IMAGES = 'images';

    public function __construct(
        protected int $tvSeriesId
    ) {
        parent::__construct();
    }

    public static function request(int $tvSeriesId): static
    {
        return new static($tvSeriesId);
    }

    public function send(): Response
    {
        return $this->request->get(
            sprintf('/tv/%d', $this->tvSeriesId),
            array_filter([
                'language' => $this->language ?? Tmdb::language(),
                'append_to_response' => implode(',', $this->append),
            ])
        )->throw();
    }
}
