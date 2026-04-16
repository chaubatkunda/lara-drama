<?php

namespace App\Http\Controllers;

use App\Interfaces\CoinPackageRepositoryInterface;
use App\Interfaces\SeriesEpisodeInterfaces;
use App\Interfaces\SeriesRepositoryInterface;

class SeriesController extends Controller
{
    public function __construct(
        protected SeriesRepositoryInterface $series,
        protected SeriesEpisodeInterfaces $seriesEpisode,
        protected CoinPackageRepositoryInterface $coinPackage
    ) {
    }

    public function show($slug)
    {
        $series = $this->series->getBySlug($slug);
        $recomendationSeries = $this->series->getAll(['genre_id' => $series->genre_id], 4);
//        $episodes = $this->seriesEpisode->getBySeriesId($series->id);
        return view('pages.series.show', compact('series', 'recomendationSeries'));
    }

    public function play($slug, $episodeId)
    {
        $series = $this->series->getBySlug($slug);
        $episode = $this->seriesEpisode->getById($episodeId);
        $episodes = $this->seriesEpisode->getBySeriesId($series->id);
        $isUnlocked = $this->seriesEpisode->isUnlocked($episodeId);
        $coinPackages = $this->coinPackage->getAll();

        if (!$isUnlocked && $episode->is_locked) {
            $episode->video = null;
        }
        return view('pages.series.play', compact(
            'series',
            'episode',
            'episodes',
            'isUnlocked',
            'coinPackages'
        ));
    }

    public function unLockEpisode($slug, $episodeId)
    {
        $this->seriesEpisode->unlock($episodeId);

        return to_route('series.play', [
            'slug' => $slug,
            'episodeId' => $episodeId
        ]);
    }

}
