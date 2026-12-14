<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        config(['filesystems.disks.uploads.root' => uploads_disk_root()]);
        ensure_upload_directories();

        if (!$this->app->runningInConsole()) {
            $rootUrl = request()->root();
            if (is_string($rootUrl) && $rootUrl !== '') {
                URL::forceRootUrl($rootUrl);
            }
        }
    }
}
