@if ($reviews)
  @if ($profileUrl)
    <a href="{{ $profileUrl }}" target="_blank" rel="noopener noreferrer" class="google-reviews-widget__link">
  @endif
  <div class="google-reviews-widget">
    @if ($displayConfig['show_logo'])
      <div class="google-reviews-widget__logo">
        <svg
          width="24"
          height="24"
          viewBox="0 0 24 24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill="#4285F4"
            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
          />
          <path
            fill="#34A853"
            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
          />
          <path
            fill="#FBBC05"
            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
          />
          <path
            fill="#EA4335"
            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
          />
        </svg>
      </div>
    @endif

    @if ($displayConfig['show_stars'])
      <div class="google-reviews-widget__stars">
        @for ($i = 0; $i < $stars['full']; $i++)
          <span class="star star--full">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="#FBBC04"/>
            </svg>
          </span>
        @endfor

        @if ($stars['half'])
          <span class="star star--half">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <linearGradient id="half-star-gradient">
                  <stop offset="50%" stop-color="#FBBC04"/>
                  <stop offset="50%" stop-color="#E0E0E0"/>
                </linearGradient>
              </defs>
              <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="url(#half-star-gradient)"/>
            </svg>
          </span>
        @endif

        @for ($i = 0; $i < $stars['empty']; $i++)
          <span class="star star--empty">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="#E0E0E0"/>
            </svg>
          </span>
        @endfor
      </div>
    @endif

    @if ($displayConfig['show_rating'])
      <div class="google-reviews-widget__rating">
        <span class="rating-value">{{ number_format($reviews['average_rating'], 1) }}</span>
      </div>
    @endif

    @if ($displayConfig['show_count'])
      <div class="google-reviews-widget__count">
        <span class="review-count">({{ number_format($reviews['total_reviews']) }} reviews)</span>
      </div>
    @endif
  </div>
  @if ($profileUrl)
    </a>
  @endif
@else
  <div class="google-reviews-widget google-reviews-widget--no-data">
    <p>No review data available. Please run: <code>wp acorn google-reviews:fetch</code></p>
  </div>
@endif
