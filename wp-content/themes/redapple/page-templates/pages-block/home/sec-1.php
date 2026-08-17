<?php

/**
 * Block: Home — Section 1 (hero background slider)
 *
 * Each slide carries its own title, subtitle, background image and optional
 * video. The per-slide title/subtitle are output as data-attributes and the
 * single .hero-content overlay is swapped by assets/js/main.js as the slider
 * advances (this keeps the text above the legibility shade).
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/home/sec-1.php. Falls back to the theme's default
 * hero content so the section always renders something.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$redapple_uri = get_template_directory_uri();

$hero_slides = get_field('hero_slides');

// Fallback so the hero always renders, even before any slide is added.
if (empty($hero_slides)) {
    $hero_slides = array(
        array(
            'slide_title'    => 'The Essence of Sicily',
            'slide_subtitle' => 'Gourmet nut spreads crafted from carefully selected ingredients and slow-processed to preserve their authentic flavor, texture and character.',
            'slide_image'    => $redapple_uri . '/assets/images/home/sec-1/banner.jpg',
            'slide_video'    => $redapple_uri . '/assets/images/home/sec-1/banner-video.mp4',
        ),
    );
}

// The overlay initially shows the first slide's text (for first paint / no-JS).
$first_title    = isset($hero_slides[0]['slide_title']) ? $hero_slides[0]['slide_title'] : '';
$first_subtitle = isset($hero_slides[0]['slide_subtitle']) ? $hero_slides[0]['slide_subtitle'] : '';
?>
<section class="hero" id="home">

    <!-- Moving backgrounds -->
    <div class="hero-slider" id="heroSlider">
        <?php
        $slide_index = 0;
        foreach ($hero_slides as $slide) :
            $slide_image    = isset($slide['slide_image']) ? $slide['slide_image'] : '';
            $slide_video    = isset($slide['slide_video']) ? $slide['slide_video'] : '';
            $slide_title    = isset($slide['slide_title']) ? $slide['slide_title'] : '';
            $slide_subtitle = isset($slide['slide_subtitle']) ? $slide['slide_subtitle'] : '';

            // If a slide has no media yet, fall back to the theme banner so the
            // slide (and its text) still has a background.
            if (! $slide_image && ! $slide_video) {
                $slide_image = $redapple_uri . '/assets/images/home/sec-1/banner.jpg';
                $slide_video = $redapple_uri . '/assets/images/home/sec-1/banner-video.mp4';
            }
        ?>
            <div class="hero-slide<?php echo 0 === $slide_index ? ' is-active' : ''; ?>"
                data-image="<?php echo esc_url($slide_image); ?>"
                <?php if ($slide_video) : ?>data-video="<?php echo esc_url($slide_video); ?>"<?php endif; ?>
                data-title="<?php echo esc_attr($slide_title); ?>"
                data-subtitle="<?php echo esc_attr($slide_subtitle); ?>"></div>
        <?php
            $slide_index++;
        endforeach;
        ?>
    </div>

    <!-- Legibility shade (constant across slides) -->
    <div class="hero-shade" aria-hidden="true"></div>

    <!-- Headline overlay (text is swapped per slide by main.js) -->
    <div class="hero-content">
        <h1 class="hero-title"><?php echo esc_html($first_title); ?></h1>
        <p class="hero-subtitle"><?php echo esc_html($first_subtitle); ?></p>
        <span class="hero-divider" aria-hidden="true"></span>
    </div>

    <!-- Slider controls (auto-hidden when only one slide) -->
    <button class="hero-arrow hero-prev" type="button" aria-label="Previous slide">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 5l-7 7 7 7" /></svg>
    </button>
    <button class="hero-arrow hero-next" type="button" aria-label="Next slide">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 5l7 7-7 7" /></svg>
    </button>
    <div class="hero-dots" id="heroDots" role="tablist" aria-label="Slide selector"></div>
</section>
