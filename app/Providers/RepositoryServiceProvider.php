<?php

namespace App\Providers;

use App\Repositories\AppliedJobRepository;
use App\Repositories\BlogRepository;
use App\Repositories\ClientJobRepository;
use App\Repositories\Contracts\AppliedJobRepositoryInterface;
use App\Repositories\Contracts\BlogRepositoryInterface;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use App\Repositories\Contracts\IndustryRepositoryInterface;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\PageRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\Contracts\SliderRepositoryInterface;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use App\Repositories\IndustryRepository;
use App\Repositories\MenuRepository;
use App\Repositories\PageRepository;
use App\Repositories\SettingRepository;
use App\Repositories\SliderRepository;
use App\Repositories\SubMenuRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Repository interfaces and the classes that implement them.
     *
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        AppliedJobRepositoryInterface::class => AppliedJobRepository::class,
        BlogRepositoryInterface::class => BlogRepository::class,
        ClientJobRepositoryInterface::class => ClientJobRepository::class,
        IndustryRepositoryInterface::class => IndustryRepository::class,
        MenuRepositoryInterface::class => MenuRepository::class,
        PageRepositoryInterface::class => PageRepository::class,
        SettingRepositoryInterface::class => SettingRepository::class,
        SliderRepositoryInterface::class => SliderRepository::class,
        SubMenuRepositoryInterface::class => SubMenuRepository::class,
    ];
}
