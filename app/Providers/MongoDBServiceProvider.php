<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class MongoDBServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Set default string length for MongoDB
        Schema::defaultStringLength(191);
    }

    public function boot()
    {
        // Add MongoDB connection type
        $this->app->resolving('db', function ($db) {
            $db->extend('mongodb', function ($config) {
                return new \Jenssegers\Mongodb\Connection($config);
            });
        });
    }
}