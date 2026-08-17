<?php

/**
 * Block: Contact — Section 3 (Visit Us — address + map)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/contact/sec-3.php. Falls back to the theme's
 * default address, map and place card so the section always renders.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$eyebrow = get_field('eyebrow');
$heading = get_field('heading');
$address = get_field('address');

$map_embed_url = get_field('map_embed_url');
$map_link      = get_field('map_link');
$map_cta_label = get_field('map_cta_label');

$show_place_card = get_field('show_place_card');
$place_photo     = get_field('place_photo');
$place_name      = get_field('place_name');
$place_rating    = get_field('place_rating');
$place_reviews   = get_field('place_reviews');
$place_category  = get_field('place_category');

// ---------------------------------------------------------------- Fallbacks.
if (! $eyebrow) {
    $eyebrow = 'Visit Us';
}
if (! $heading) {
    $heading = 'Experience Scyavuru';
}
if (! $address) {
    $address = "Aziende Agricole Scyavuru S.r.l.\nContrada Castellana SNC\n92016 Ribera (AG)\nSicily, Italy";
}
if (! $map_embed_url) {
    $map_embed_url = 'https://www.google.com/maps?q=Scyavuru%2C%20Ribera%2C%20AG%2C%20Italy&output=embed';
}
if (! $map_link) {
    $map_link = 'https://www.google.com/maps/search/?api=1&query=Scyavuru%2C%20Ribera%20AG%20Italy';
}
if (! $map_cta_label) {
    $map_cta_label = 'Open in Google Maps';
}
// The place photo is a real Media Library attachment chosen in the editor —
// no hard-coded theme image is ever substituted. The card simply renders
// without a photo when none is set.
if (! $place_name) {
    $place_name = 'Scyavuru';
}

// true_false returns null on a freshly inserted block — default it to shown.
$show_place_card = (null === $show_place_card || '' === $show_place_card) ? true : (bool) $show_place_card;

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'visit';
?>
<section class="visit-section" id="<?php echo esc_attr($section_id); ?>">
    <div class="container-1440">
        <div class="visit-layout">

            <div class="visit-info">
                <?php if ($eyebrow) : ?>
                    <h3 class="c-eyebrow"><?php echo esc_html($eyebrow); ?></h3>
                <?php endif; ?>
                <h2><?php echo esc_html($heading); ?></h2>
                <address class="visit-address"><?php echo nl2br(esc_html($address)); ?></address>
            </div>

            <div class="visit-map-wrap">
                <div class="visit-map-frame">
                    <iframe
                        class="visit-map"
                        title="<?php echo esc_attr($place_name); ?>"
                        src="<?php echo esc_url($map_embed_url); ?>"
                        loading="lazy"
                        tabindex="-1"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                    <a class="visit-map-overlay"
                        href="<?php echo esc_url($map_link); ?>"
                        target="_blank" rel="noopener noreferrer"
                        aria-label="<?php echo esc_attr($map_cta_label); ?>">

                        <?php if ($show_place_card) : ?>
                            <span class="map-place-card">
                                <?php if ($place_photo) : ?>
                                    <img class="map-place-photo" src="<?php echo esc_url($place_photo); ?>" alt="" />
                                <?php endif; ?>
                                <span class="map-place-info">
                                    <span class="map-place-text">
                                        <span class="map-place-name"><?php echo esc_html($place_name); ?></span>
                                        <?php if ($place_rating || $place_reviews) : ?>
                                            <span class="map-place-rating">
                                                <?php if ($place_rating) : ?>
                                                    <span class="num"><?php echo esc_html($place_rating); ?></span>
                                                    <span class="stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                                <?php endif; ?>
                                                <?php if ($place_reviews) : ?>
                                                    <span class="rev">(<?php echo esc_html($place_reviews); ?>)</span>
                                                <?php endif; ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($place_category) : ?>
                                            <span class="map-place-cat"><?php echo esc_html($place_category); ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="map-place-actions" aria-hidden="true">
                                        <span class="map-place-btn dir">
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.71 11.29l-9-9a.9959.9959 0 00-1.41 0l-9 9a.9959.9959 0 000 1.41l9 9c.39.39 1.02.39 1.41 0l9-9a.9959.9959 0 000-1.41zM14 14.5V12h-4v3H8v-4c0-.55.45-1 1-1h5V7.5l3.5 3.5-3.5 3.5z" /></svg>
                                        </span>
                                        <span class="map-place-btn save">
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17 3H7c-1.1 0-1.99.9-1.99 2L5 21l7-3 7 3V5c0-1.1-.9-2-2-2zm0 15l-5-2.18L7 18V5h10v13z" /></svg>
                                        </span>
                                    </span>
                                </span>
                            </span>
                        <?php endif; ?>

                        <span class="visit-map-cta">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                <path d="M15 3h6v6" />
                                <path d="M10 14 21 3" />
                            </svg>
                            <?php echo esc_html($map_cta_label); ?>
                        </span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
