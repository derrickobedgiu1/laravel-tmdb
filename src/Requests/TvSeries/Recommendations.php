<?php

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Facades\Tmdb;
use Astrotomic\Tmdb\Models\TvSeries;
use Astrotomic\Tmdb\Requests\Request;
use Illuminate\Http\Client\Response;

class Recommendations extends Request
{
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
            sprintf('/tv/%d/recommendations', $this->tvSeriesId),
            array_filter([
                'language' => $this->language ?? Tmdb::language(),
            ])
        )->throw();
    }

    protected function hydrateModel(array $data): TvSeries
    {
        return TvSeries::query()->updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }
}
