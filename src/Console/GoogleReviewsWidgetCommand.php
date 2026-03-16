<?php

namespace Otomaties\GoogleReviewsWidget\Console;

use Exception;
use Otomaties\GoogleReviewsWidget\Facades\GoogleReviewsWidget;
use Roots\Acorn\Console\Commands\Command;

class GoogleReviewsWidgetCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'google-reviews:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch Google reviews data from Google Places API';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Fetching Google reviews...');

        try {
            $service = new \Otomaties\GoogleReviewsWidget\Services\GoogleReviewsService;
            $data = $service->fetchReviews();

            if ($data) {
                $this->info('Successfully fetched reviews:');
                $this->line("  Average Rating: {$data['average_rating']}/5");
                $this->line("  Total Reviews: {$data['total_reviews']}");

                return Command::SUCCESS;
            } else {
                $this->error('No data returned from Google API.');

                return Command::FAILURE;
            }
        } catch (Exception $e) {
            $this->error("Failed to fetch reviews: {$e->getMessage()}");

            return Command::FAILURE;
        }
    }
}
