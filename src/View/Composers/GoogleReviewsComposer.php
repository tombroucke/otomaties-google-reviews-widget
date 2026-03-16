<?php

namespace Otomaties\GoogleReviewsWidget\View\Composers;

use Illuminate\View\View;
use Otomaties\GoogleReviewsWidget\Services\GoogleReviewsService;

class GoogleReviewsComposer
{
    protected GoogleReviewsService $service;

    public function __construct(GoogleReviewsService $service)
    {
        $this->service = $service;
    }

    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $reviews = $this->service->getReviews();
        $displayConfig = config('otomaties-google-reviews-widget.display');

        $stars = null;
        if ($reviews) {
            $stars = $this->service->getStarRating($reviews['average_rating']);
        }

        $view->with([
            'reviews' => $reviews,
            'displayConfig' => $displayConfig,
            'stars' => $stars,
            'profileUrl' => config('otomaties-google-reviews-widget.profile_url'),
        ]);
    }
}
