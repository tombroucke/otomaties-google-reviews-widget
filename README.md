# Google Reviews Widget for Acorn/Sage

A Laravel/Acorn package that displays Google My Business reviews as a beautiful widget. The widget shows the Google logo, star ratings (including half stars), average rating, and total number of reviews.

## Features

- Displays Google Business reviews with logo, stars, rating, and count
- Supports full and half star ratings
- Caches review data (default: 24 hours)
- Daily fetch command for automated updates
- Fully configurable via .env and config file
- Responsive design with mobile support

## Installation

Install the package via Composer:

```bash
composer require otomaties/otomaties-google-reviews-widget
```

Publish the configuration file:

```bash
wp acorn vendor:publish --tag="otomaties-google-reviews-widget-config"
```

Publish the CSS assets (optional):

```bash
wp acorn vendor:publish --tag="otomaties-google-reviews-widget-assets"
```

## Configuration

### 1. Get Your Google Place ID

Find your business's Place ID:
1. Go to the [Place ID Finder](https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder)
2. Search for your business
3. Copy the Place ID (looks like: `ChIJN1t_tDeuEmsRUsoyG83frY4`)

### 2. Create a Google API Key

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Go to **APIs & Services** > **Library**
4. Search for and enable **"Places API"**
5. Go to **APIs & Services** > **Credentials**
6. Click **Create Credentials** > **API Key**
7. Copy the API key
8. (Recommended) Click **Restrict Key** and limit it to "Places API" only

### 3. Configuration

**Add your Place ID to the config file:**

Edit `config/otomaties-google-reviews-widget.php` (publish it first if needed):

```php
'place_id' => 'ChIJN1t_tDeuEmsRUsoyG83frY4',
```

**Add your API key to `.env`:**

```env
# Your Google API Server Key (from step 2)
GOOGLE_API_SERVER_KEY=AIzaSyD1234567890abcdefghijklmnopqrstuv

# Optional: Cache duration in seconds (default: 86400 = 24 hours)
GOOGLE_REVIEWS_CACHE_DURATION=86400
```

### 3. Configuration File

The config file (`config/otomaties-google-reviews-widget.php`) allows you to customize display settings:

```php
'display' => [
    'show_logo' => true,   // Show Google logo
    'show_stars' => true,  // Show star ratings
    'show_rating' => true, // Show average rating number
    'show_count' => true,  // Show review count
],
```

## Usage

### Display the Widget

**Using Shortcode:**

```
[google_reviews_widget]
```

**Using the block:**

When [ACF Composer](https://github.com/Log1x/acf-composer) is installed, a **Google Reviews Widget** block is registered automatically. The widget can be aligned left, center or right using the block toolbar's text alignment control.

**Using Blade:**

```blade
@include('GoogleReviewsWidget::widget')
```

Don't forget to include the CSS file in your theme:

```html
<link
  rel="stylesheet"
  href="{{ asset('vendor/otomaties-google-reviews-widget/google-reviews-widget.css') }}"
/>
```

### Fetch Reviews

Manually fetch the latest reviews:

```bash
wp acorn google-reviews:fetch
```

### Schedule Daily Updates

Add to your `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('google-reviews:fetch')->daily();
}
```

Or set up a cron job:

```bash
0 2 * * * cd /path/to/your/site && wp acorn google-reviews:fetch
```

### Programmatic Usage

You can also use the service directly in your code:

```php
use Otomaties\GoogleReviewsWidget\Services\GoogleReviewsService;

$service = new GoogleReviewsService();

// Get cached reviews
$reviews = $service->getReviews();

// Fetch fresh reviews
$reviews = $service->fetchReviews();

// Get star rating breakdown
$stars = $service->getStarRating(4.5);
// Returns: ['full' => 4, 'half' => 1, 'empty' => 0]
```

## Community

Keep track of development and community news.

- Join us on Discord by [sponsoring us on GitHub](https://github.com/sponsors/roots)
- Join us on [Roots Discourse](https://discourse.roots.io/)
- Follow [@rootswp on Twitter](https://twitter.com/rootswp)
- Follow the [Roots Blog](https://roots.io/blog/)
- Subscribe to the [Roots Newsletter](https://roots.io/subscribe/)
