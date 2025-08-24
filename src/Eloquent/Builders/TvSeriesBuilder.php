<?php

namespace Astrotomic\Tmdb\Eloquent\Builders;

use Astrotomic\Tmdb\Requests\TvSeries\Details;

/**
 * @method \Astrotomic\Tmdb\Models\TvSeries newModelInstance(array $attributes = [])
 * @method \Astrotomic\Tmdb\Models\TvSeries|\Illuminate\Database\Eloquent\Collection|null find(int|int[]|\Illuminate\Contracts\Support\Arrayable $id, array $columns = ['*'])
 * @method \Illuminate\Database\Eloquent\Collection findMany(int[]|\Illuminate\Contracts\Support\Arrayable $ids, array $columns = ['*'])
 * @method \Astrotomic\Tmdb\Models\TvSeries|\Illuminate\Database\Eloquent\Collection findOrFail(int|int[]|\Illuminate\Contracts\Support\Arrayable $id, array $columns = ['*'])
 */
class TvSeriesBuilder extends Builder
{
    /** @var \Astrotomic\Tmdb\Models\TvSeries */
    protected $model;

    public function getEagerLoads(): array
    {
        $loads = [];

        if (in_array('credits', $this->eagerLoad)) {
            $loads[] = Details::APPEND_CREDITS;
        }

        if (in_array('cast', $this->eagerLoad)) {
            $loads[] = Details::APPEND_CREDITS;
        }

        if (in_array('crew', $this->eagerLoad)) {
            $loads[] = Details::APPEND_CREDITS;
        }

        return array_unique($loads);
    }
}
