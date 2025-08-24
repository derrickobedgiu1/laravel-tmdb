<?php

namespace Astrotomic\Tmdb\Models;

use Astrotomic\Tmdb\Eloquent\Builders\TvSeriesBuilder;
use Astrotomic\Tmdb\Eloquent\Relations\MorphManyCredits;
use Astrotomic\Tmdb\Enums\CreditType;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Models\Concerns\HasTranslations;
use Astrotomic\Tmdb\Requests\TvSeries\Details;
use Astrotomic\Tmdb\Requests\TvSeries\Popular;
use Astrotomic\Tmdb\Requests\TvSeries\Recommendations;
use Astrotomic\Tmdb\Requests\TvSeries\Similars;
use Astrotomic\Tmdb\Requests\TvSeries\TopRated;
use Astrotomic\Tmdb\Requests\TvSeries\Trending;
use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\LazyCollection;

/**
 * @property int $id
 * @property bool $adult
 * @property bool $in_production
 * @property string|null $backdrop_path
 * @property string|null $poster_path
 * @property string|null $homepage
 * @property string|null $original_language
 * @property string|null $original_name
 * @property float|null $popularity
 * @property \Carbon\Carbon|null $first_air_date
 * @property \Carbon\Carbon|null $last_air_date
 * @property int $number_of_episodes
 * @property int $number_of_seasons
 * @property float|null $vote_average
 * @property int $vote_count
 * @property int[]|null $episode_run_time
 * @property string[]|null $languages
 * @property string[]|null $origin_country
 * @property string[]|null $production_countries
 * @property string[]|null $spoken_languages
 * @property string|null $status
 * @property string|null $type
 * @property string|null $name
 * @property string|null $tagline
 * @property string|null $overview
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read array $translations
 * @property-read \Illuminate\Database\Eloquent\Collection|\Astrotomic\Tmdb\Models\TvGenre[] $genres
 * @property-read \Illuminate\Database\Eloquent\Collection|\Astrotomic\Tmdb\Models\Credit[] $credits
 * @property-read \Illuminate\Database\Eloquent\Collection|\Astrotomic\Tmdb\Models\Credit[] $cast
 * @property-read \Illuminate\Database\Eloquent\Collection|\Astrotomic\Tmdb\Models\Credit[] $crew
 *
 * @method \Astrotomic\Tmdb\Eloquent\Builders\TvSeriesBuilder newModelQuery()
 * @method \Astrotomic\Tmdb\Eloquent\Builders\TvSeriesBuilder newQuery()
 * @method static \Astrotomic\Tmdb\Eloquent\Builders\TvSeriesBuilder query()
 *
 * @mixin \Astrotomic\Tmdb\Eloquent\Builders\TvSeriesBuilder
 */
class TvSeries extends Model
{
    use HasTranslations;

    protected $table = 'tv_series';

    protected $fillable = [
        'id',
        'adult',
        'backdrop_path',
        'in_production',
        'original_language',
        'original_name',
        'overview',
        'popularity',
        'poster_path',
        'first_air_date',
        'last_air_date',
        'number_of_episodes',
        'number_of_seasons',
        'vote_average',
        'vote_count',
        'episode_run_time',
        'languages',
        'origin_country',
        'production_countries',
        'spoken_languages',
        'tagline',
        'name',
        'status',
        'type',
        'homepage',
    ];

    protected $casts = [
        'id' => 'int',
        'adult' => 'bool',
        'in_production' => 'bool',
        'popularity' => 'float',
        'first_air_date' => 'date',
        'last_air_date' => 'date',
        'number_of_episodes' => 'int',
        'number_of_seasons' => 'int',
        'vote_average' => 'float',
        'vote_count' => 'int',
        'episode_run_time' => 'array',
        'languages' => 'array',
        'origin_country' => 'array',
        'production_countries' => 'array',
        'spoken_languages' => 'array',
    ];

    public array $translatable = [
        'name',
        'tagline',
        'overview',
        'homepage',
        'poster_path',
    ];

    public static function popular(?int $limit = null): LazyCollection
    {
        return Popular::request()->paginate($limit);
    }

    public static function topRated(?int $limit = null): LazyCollection
    {
        return TopRated::request()->paginate($limit);
    }

    public static function trending(?int $limit = null): LazyCollection
    {
        return Trending::request()->paginate($limit);
    }

    public function recommendations(?int $limit = null): LazyCollection
    {
        return Recommendations::request($this->id)->paginate($limit);
    }

    public function similars(?int $limit = null): LazyCollection
    {
        return Similars::request($this->id)->paginate($limit);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(TvGenre::class, 'tv_series_tv_genre', 'tv_series_id', 'tv_genre_id');
    }

    public function credits(): MorphManyCredits
    {
        return $this->morphMany(Credit::class, 'creditable')->orderByDisplayPriority();
    }

    public function cast(): MorphManyCredits
    {
        return $this->credits()->where('type', CreditType::CAST);
    }

    public function crew(): MorphManyCredits
    {
        return $this->credits()->where('type', CreditType::CREW);
    }

    public function runtime(): ?CarbonInterval
    {
        if (empty($this->episode_run_time)) {
            return null;
        }

        $averageRuntime = array_sum($this->episode_run_time) / count($this->episode_run_time);

        return CarbonInterval::minutes($averageRuntime);
    }

    public function poster(): Poster
    {
        return new Poster($this->poster_path);
    }

    public function backdrop(): Backdrop
    {
        return new Backdrop($this->backdrop_path);
    }

    public function fillFromTmdb(array $data, ?string $locale = null): static
    {
        $tvSeries = $this->fill([
            'id' => $data['id'],
            'adult' => $data['adult'] ?? false,
            'backdrop_path' => $data['backdrop_path'],
            'in_production' => $data['in_production'] ?? false,
            'original_language' => $data['original_language'],
            'original_name' => $data['original_name'],
            'popularity' => $data['popularity'],
            'first_air_date' => $data['first_air_date'],
            'last_air_date' => $data['last_air_date'],
            'number_of_episodes' => $data['number_of_episodes'] ?? 0,
            'number_of_seasons' => $data['number_of_seasons'] ?? 0,
            'vote_average' => $data['vote_average'],
            'vote_count' => $data['vote_count'] ?? 0,
            'episode_run_time' => $data['episode_run_time'] ?? [],
            'languages' => $data['languages'] ?? [],
            'origin_country' => $data['origin_country'] ?? [],
            'production_countries' => $data['production_countries'] ?? [],
            'spoken_languages' => $data['spoken_languages'] ?? [],
            'status' => $data['status'],
            'type' => $data['type'],
        ]);

        $locale ??= $this->getLocale();

        $this->setTranslation('name', $locale, trim($data['name'] ?? '') ?: null);
        $this->setTranslation('tagline', $locale, trim($data['tagline'] ?? '') ?: null);
        $this->setTranslation('overview', $locale, trim($data['overview'] ?? '') ?: null);
        $this->setTranslation('homepage', $locale, trim($data['homepage'] ?? '') ?: null);
        $this->setTranslation('poster_path', $locale, trim($data['poster_path'] ?? '') ?: null);

        return $tvSeries;
    }

    public function updateFromTmdb(?string $locale = null, array $with = []): bool
    {
        $request = Details::request($this->id)->language($locale);

        if (in_array('credits', $with)) {
            $request->append(Details::APPEND_CREDITS);
        }

        $data = rescue(fn () => $request->send()->json());

        if ($data === null) {
            return false;
        }

        $this->fillFromTmdb($data, $locale)->save();

        if (in_array('credits', $with) && isset($data['credits'])) {
            $this->syncCreditsFromTmdb($data['credits']);
        }

        $this->genres()->sync(
            collect($data['genres'] ?: [])
                ->map(static function (array $data) use ($locale): TvGenre {
                    $genre = TvGenre::query()->findOrNew($data['id']);
                    $genre->fillFromTmdb($data, $locale)->save();

                    return $genre;
                })
                ->pluck('id')
        );

        return true;
    }

    public function syncCreditsFromTmdb(array $credits): void
    {
        $this->credits()->delete();

        foreach (array_merge($credits['cast'] ?? [], $credits['crew'] ?? []) as $credit) {
            Credit::query()->updateOrCreate(
                ['id' => $credit['id']],
                array_merge($credit, [
                    'creditable_type' => $this->getMorphClass(),
                    'creditable_id' => $this->id,
                    'type' => isset($credit['character']) ? CreditType::CAST : CreditType::CREW,
                ])
            );
        }
    }

    public function newEloquentBuilder($query): TvSeriesBuilder
    {
        return new TvSeriesBuilder($query);
    }
}
