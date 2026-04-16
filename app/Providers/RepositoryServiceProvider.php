<?php

namespace App\Providers;

use App\Interfaces\AuthRepositoryInterface;
use App\Interfaces\BennerRepositoryInterface;
use App\Interfaces\CoinPackageRepositoryInterface;
use App\Interfaces\SeriesEpisodeInterfaces;
use App\Interfaces\SeriesRepositoryInterface;
use App\Interfaces\TopUpRepositoryInterface;
use App\Repositories\AuthRepository;
use App\Repositories\BennerRepository;
use App\Repositories\CoinPackageRepository;
use App\Repositories\SeriesEpisodeRepository;
use App\Repositories\SeriesRepository;
use App\Repositories\TopUpRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BennerRepositoryInterface::class, BennerRepository::class);
        $this->app->bind(SeriesRepositoryInterface::class, SeriesRepository::class);
        $this->app->bind(SeriesEpisodeInterfaces::class, SeriesEpisodeRepository::class);
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(CoinPackageRepositoryInterface::class, CoinPackageRepository::class);
        $this->app->bind(TopUpRepositoryInterface::class, TopUpRepository::class);
    }

    public function boot(): void
    {
    }
}
