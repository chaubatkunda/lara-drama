<?php

namespace App\Repositories;

use App\Interfaces\SeriesEpisodeInterfaces;
use App\Models\SeriesEpisode;
use App\Models\UnlockedEpisode;
use App\Models\User;
use Illuminate\Support\Collection;
use LaravelIdea\Helper\App\Models\_IH_SeriesEpisode_C;
use stdClass;

class SeriesEpisodeRepository implements SeriesEpisodeInterfaces
{
    public function getById(int|string $id): _IH_SeriesEpisode_C|SeriesEpisode|array
    {
        return SeriesEpisode::findOrFail($id);
    }

    public function getBySeriesId(int|string $seriesId
    ): \Illuminate\Database\Eloquent\Collection|Collection {
        $userId = auth()->user()->id;
        $unlockedEpisodeIds = SeriesEpisode::query()
            ->join('unlocked_episodes', 'series_episodes.id', '=', 'unlocked_episodes.series_episode_id')
            ->where('series_episodes.series_id', '=', $seriesId)
            ->where('unlocked_episodes.user_id', '=', $userId)
            ->pluck('series_episodes.id');

        $episodes = SeriesEpisode::query()
            ->where('series_id', $seriesId)
            ->select('id', 'episode_number', 'is_locked')
            ->orderBy('episode_number', 'asc')
            ->get();

        return $episodes->map(function ($episode) use ($unlockedEpisodeIds) {
            $isUnlockedForUser = !$episode->is_locked || $unlockedEpisodeIds->contains($episode->id);

            $episodeObject = new stdClass();
            $episodeObject->id = $episode->id;
            $episodeObject->episode_number = $episode->episode_number;
            $episodeObject->is_locked = $episode->is_locked;
            $episodeObject->is_unlocked_for_user = $isUnlockedForUser;

            return $episodeObject;
        });

    }

    public function isUnlocked($episodeId): ?UnlockedEpisode
    {
        return UnlockedEpisode::query()
            ->where('series_episode_id', $episodeId)
            ->where('user_id', auth()->id())
            ->first();
    }

    public function unLock($episodeId): bool
    {
        $user = User::find(auth()->id());
        $episode = SeriesEpisode::query()->find($episodeId);

        if ($user->wallet->coin_balance < $episode->unlock_cost) {
            return false;
        }

        UnlockedEpisode::create([
            'user_id' => $user->id,
            'series_episode_id' => $episodeId,
        ]);

        $user->wallet->coin_balance -= $episode->unlock_cost;
        $user->wallet->save();

        return true;
    }
}
