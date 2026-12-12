<?php

namespace App\Providers;

use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Every later action on an admin screen is checked again, not only the first page load.
        Livewire::addPersistentMiddleware([AdminOnly::class]);

        // Uploads: images only, size-capped and rate-limited, whatever an individual screen asks for.
        config([
            'livewire.temporary_file_upload.rules' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:12288'],
            'livewire.temporary_file_upload.middleware' => 'throttle:30,1',
        ]);

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
            config([
                'session.secure' => true,       // cookies over HTTPS only
                'session.encrypt' => true,
                'app.debug' => false,           // never show error details to visitors, even if .env says otherwise
            ]);
        }
    }
}
