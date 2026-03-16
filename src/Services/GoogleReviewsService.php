<?php

namespace Otomaties\GoogleReviewsWidget\Services;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GoogleReviewsService
{
    protected string $placeId;

    protected string $apiKey;

    public function __construct()
    {
        $this->placeId = config('otomaties-google-reviews-widget.place_id');
        $this->apiKey = config('otomaties-google-reviews-widget.api_key');
    }

    /**
     * Fetch reviews from Google Places API and store in cache.
     *
     * @throws Exception
     */
    public function fetchReviews(): ?array
    {
        if (! $this->placeId) {
            throw new Exception('Google Place ID is not configured.');
        }

        if (! $this->apiKey) {
            throw new Exception('Google API Key is not configured.');
        }

        try {
            // Fetch place details from Google Places API
            $response = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $this->placeId,
                'fields' => 'rating,user_ratings_total',
                'key' => $this->apiKey,
            ]);

            if (! $response->successful()) {
                throw new Exception("API request failed: {$response->status()}");
            }

            $data = $response->json();

            if ($data['status'] !== 'OK') {
                throw new Exception("API error: {$data['status']} - " . ($data['error_message'] ?? 'Unknown error'));
            }

            $result = $data['result'];

            $reviewData = [
                'average_rating' => $result['rating'] ?? 0,
                'total_reviews' => $result['user_ratings_total'] ?? 0,
                'fetched_at' => now()->toDateTimeString(),
            ];

            // Store in cache
            $cacheKey = "google_reviews_{$this->placeId}";
            $cacheDuration = config('otomaties-google-reviews-widget.cache_duration', 86400);
            Cache::put($cacheKey, $reviewData, $cacheDuration);

            return $reviewData;
        } catch (Exception $e) {
            throw new Exception("Failed to fetch Google reviews: {$e->getMessage()}");
        }
    }

    /**
     * Get cached review data.
     */
    public function getReviews(): ?array
    {
        $cacheKey = "google_reviews_{$this->placeId}";

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        return $this->fetchReviews();
    }

    /**
     * Get star rating as HTML.
     */
    public function getStarRating(float $rating): array
    {
        $fullStars = floor($rating);
        $hasHalfStar = ($rating - $fullStars) >= 0.5;
        $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);

        return [
            'full' => (int) $fullStars,
            'half' => $hasHalfStar ? 1 : 0,
            'empty' => (int) $emptyStars,
        ];
    }
}
