<?php

namespace Otomaties\GoogleReviewsWidget;

use Roots\Acorn\Application;

class GoogleReviewsWidget
{
    /**
     * The application instance.
     *
     * @var Application
     */
    protected $app;

    /**
     * Create a new GoogleReviewsWidget instance.
     *
     * @return void
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
    }
}
