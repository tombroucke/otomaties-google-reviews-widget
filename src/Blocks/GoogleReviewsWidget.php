<?php

namespace Otomaties\GoogleReviewsWidget\Blocks;

use Log1x\AcfComposer\AcfComposer;
use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class GoogleReviewsWidget extends Block
{
    /**
     * The block category.
     *
     * @var string
     */
    public $category = 'widgets';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'star-filled';

    /**
     * The block keywords.
     *
     * @var array
     */
    public $keywords = ['google', 'reviews', 'rating'];

    /**
     * The block view.
     *
     * @var string
     */
    public $view = 'GoogleReviewsWidget::blocks.google-reviews-widget';

    /**
     * The default block mode.
     *
     * @var string
     */
    public $mode = 'preview';

    /**
     * The default block text alignment.
     *
     * @var string
     */
    public $align_text = 'left';

    /**
     * The supported block features.
     *
     * @var array
     */
    public $supports = [
        'align' => false,
        'align_text' => true,
        'align_content' => false,
        'anchor' => true,
        'mode' => true,
        'multiple' => true,
    ];

    /**
     * Set title, description & slug, allow for translation
     */
    public function __construct(AcfComposer $composer)
    {
        $this->name = __('Google Reviews Widget', 'otomaties-google-reviews-widget');
        $this->slug = 'google-reviews-widget';
        $this->description = __('Display the Google reviews widget.', 'otomaties-google-reviews-widget');
        parent::__construct($composer);
    }

    /**
     * Data to be passed to the block before rendering.
     *
     * @return array
     */
    public function with()
    {
        $alignment = $this->block->style['typography']['textAlign'] ?? $this->align_text;

        return [
            'alignment' => $alignment,
            'justifyContent' => match ($alignment) {
                'center' => 'center',
                'right' => 'flex-end',
                default => 'flex-start',
            },
        ];
    }

    /**
     * The block field group.
     *
     * @return array
     */
    public function fields()
    {
        // The block has no fields, but ACF Composer only registers blocks with a field group
        return Builder::make('google_reviews_widget')->build();
    }
}
