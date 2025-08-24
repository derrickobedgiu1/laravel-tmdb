<?php

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Models\TvSeries;
use Astrotomic\Tmdb\Requests\Request;
use Illuminate\Http\Client\Response;

class Trending extends Request
{
    public function __construct(
        protected string $timeWindow = 'day'
    ) {
        parent::__construct();
    }

    public static function request(string $timeWindow = 'day'): static
    {
        return new static($timeWindow);
    }

    public function send(): Response
    {
        return $this->request->get(
            sprintf('/trending/tv/%s', $this->timeWindow)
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
