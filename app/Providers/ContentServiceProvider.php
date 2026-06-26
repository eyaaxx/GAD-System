<?php

namespace App\Providers;

use App\Models\Content;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ContentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $contactContent = Content::where('page', 'Contact')
                ->orderBy('order')->get();

            $aboutMission = Content::where('page', 'About')
                ->where('section', 'Mission')->first();

            $aboutVision = Content::where('page', 'About')
                ->where('section', 'Vision')->first();

            $terms = Content::where('page', 'Terms')
                ->where('section', 'Terms')->first();

            $view->with([
                'contactContent' => $contactContent,
                'aboutMission' => $aboutMission,
                'aboutVision' => $aboutVision,
                'terms' => $terms,
            ]);
        });
    }
}
