<?php

namespace App\Interfaces;

interface SeriesEpisodeInterfaces
{
    public function getById(
        int|string $id,
    );

    public function getBySeriesId(int|string $seriesId);

    public function isUnlocked($episodeId);

    public function unLock($episodeId);
}
