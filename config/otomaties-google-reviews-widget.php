<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google My Business Configuration
    |--------------------------------------------------------------------------
    |
    | Configure your Google My Business account details to fetch reviews.
    | The credentials should be stored in your .env file for security.
    |
    */

    // Google Place ID (from Google Places)
    // Find it at: https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder
    'place_id' => '',

    // Google Business Profile URL (optional)
    // Link to your Google Business Profile (e.g., 'https://g.page/your-business' or 'https://maps.app.goo.gl/...')
    // If set, the widget will be clickable and link to your profile
    'profile_url' => null,

    // Google Places API Server Key
    'api_key' => env('GOOGLE_API_SERVER_KEY'),

    // Cache duration in seconds (default: 24 hours)
    'cache_duration' => 86400, // 24 hours

    // Display settings
    'display' => [
        'show_logo' => true,
        'show_stars' => true,
        'show_rating' => true,
        'show_count' => true,
    ],
];
