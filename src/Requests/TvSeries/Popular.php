<?php

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Facades\Tmdb;
use Astrotomic\Tmdb\Models\TvSeries;
use Astrotomic\Tmdb\Requests\Request;
use Illuminate\Http\Client\Response;

class Popular extends Request
{
    public static function request(): static
    {
        return new static;
    }

    public function send(): Response
    {
        return $this->request->get('/tv/popular', array_filter([
            'language' => $this->language ?? Tmdb::language(),
        ]))->throw();
    }

    protected function hydrateModel(array $data): TvSeries
    {
        return TvSeries::query()->updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }
}
