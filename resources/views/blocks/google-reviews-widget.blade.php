<div
  @if ($block->block->anchor ?? null) id="{{ $block->block->anchor }}" @endif
  class="{{ $block->classes }} google-reviews-widget-block google-reviews-widget-block--align-{{ $alignment }}"
  style="display: flex; justify-content: {{ $justifyContent }};"
>
  @include('GoogleReviewsWidget::widget')
</div>
