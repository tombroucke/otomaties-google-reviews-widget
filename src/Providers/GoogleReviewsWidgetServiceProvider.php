<?php

namespace Otomaties\GoogleReviewsWidget\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Otomaties\GoogleReviewsWidget\Console\GoogleReviewsWidgetCommand;
use Otomaties\GoogleReviewsWidget\GoogleReviewsWidget;
use Otomaties\GoogleReviewsWidget\View\Composers\GoogleReviewsComposer;

class GoogleReviewsWidgetServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('GoogleReviewsWidget', function () {
            return new GoogleReviewsWidget($this->app);
        });

        $this->mergeConfigFrom(
            __DIR__ . '/../../config/otomaties-google-reviews-widget.php',
            'otomaties-google-reviews-widget'
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../../config/otomaties-google-reviews-widget.php' => $this->app->configPath('otomaties-google-reviews-widget.php'),
        ], 'otomaties-google-reviews-widget-config');

        // Load views
        $this->loadViewsFrom(
            __DIR__ . '/../../resources/views',
            'GoogleReviewsWidget',
        );

        // Register view composers
        View::composer('GoogleReviewsWidget::widget', GoogleReviewsComposer::class);

        // Register ACF blocks
        if ($this->app->bound('AcfComposer')) {
            $this->app->make('AcfComposer')->registerPlugin(dirname(__DIR__), __NAMESPACE__);
        }

        // Register commands
        $this->commands([
            GoogleReviewsWidgetCommand::class,
        ]);

        // Register shortcode
        add_shortcode('google_reviews_widget', function () {
            $placeId = config('otomaties-google-reviews-widget.place_id');
            $apiKey = config('otomaties-google-reviews-widget.api_key');

            if (empty($placeId)) {
                if (current_user_can('edit_posts')) {
                    return '<div class="alert alert-danger" role="alert">
                    <strong>Google Reviews Widget:</strong> Please set place_id in config/otomaties-google-reviews-widget.php
                    </div>';
                }

                return '';
            }

            if (empty($apiKey)) {
                if (current_user_can('edit_posts')) {
                    return '<div class="alert alert-danger" role="alert">
                    <strong>Google Reviews Widget:</strong> Please set GOOGLE_API_SERVER_KEY in your .env file.
                    </div>';
                }

                return '';
            }

            return view('GoogleReviewsWidget::widget')->render();
        });
    }
}
