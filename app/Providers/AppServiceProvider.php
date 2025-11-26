<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Repositories
use App\Repositories\ContactRepository;
use App\Repositories\ContactEmailRepository;
use App\Repositories\ContactPhoneRepository;
use App\Repositories\ContactCustomFieldRepository;
use App\Repositories\ContactFileRepository;
use App\Repositories\MergeHistoryRepository;
use App\Repositories\CustomFieldDefinitionRepository;

// Services
use App\Services\MergeService;
use App\Services\ContactService;
use App\Services\CustomFieldDefinitionService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        /*
        |--------------------------------------------------------------------------
        | Repository Bindings
        |--------------------------------------------------------------------------
        */

        $this->app->bind(ContactRepository::class, fn () => new ContactRepository());
        $this->app->bind(ContactEmailRepository::class, fn () => new ContactEmailRepository());
        $this->app->bind(ContactPhoneRepository::class, fn () => new ContactPhoneRepository());
        $this->app->bind(ContactCustomFieldRepository::class, fn () => new ContactCustomFieldRepository());
        $this->app->bind(ContactFileRepository::class, fn () => new ContactFileRepository());
        $this->app->bind(MergeHistoryRepository::class, fn () => new MergeHistoryRepository());
        $this->app->bind(CustomFieldDefinitionRepository::class, fn () => new CustomFieldDefinitionRepository());

        /*
        |--------------------------------------------------------------------------
        | Services
        |--------------------------------------------------------------------------
        */

        // Contact Service
        $this->app->singleton(ContactService::class, function ($app) {
            return new ContactService(
                $app->make(ContactRepository::class),
                $app->make(ContactEmailRepository::class),
                $app->make(ContactPhoneRepository::class),
                $app->make(ContactCustomFieldRepository::class),
                $app->make(ContactFileRepository::class)
            );
        });

        // Merge Service
        $this->app->singleton(MergeService::class, function ($app) {
            return new MergeService(
                $app->make(ContactRepository::class),
                $app->make(ContactEmailRepository::class),
                $app->make(ContactPhoneRepository::class),
                $app->make(ContactCustomFieldRepository::class),
                $app->make(ContactFileRepository::class),
                $app->make(MergeHistoryRepository::class),
            );
        });

        // Custom Field Definition Service (optional but recommended)
        $this->app->singleton(CustomFieldDefinitionService::class, function ($app) {
            return new CustomFieldDefinitionService(
                $app->make(CustomFieldDefinitionRepository::class)
            );
        });
    }

    public function boot()
    {
        //
    }
}
