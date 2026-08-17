<?php

/**
 * The template for the "collection" product taxonomy archive
 *
 * A landing page for a single collection, ported from /scyavuru/landing.html:
 *
 *   1. Hero with the collection name.
 *   2. "Why choose this collection?" card overlapping the hero.
 *   3. Alternating story blocks.
 *   4. Product carousel — the actual WooCommerce products in this collection.
 *   5. Private label CTA banner.
 *   6. Contact section (Contact Form 7).
 *
 * All copy and every image come from term meta defined in
 * page-templates/acf-fields/taxonomy/collection.php. Nothing is hard-coded:
 * an empty field hides its section rather than falling back to a theme file.
 *
 * WooCommerce routes custom product taxonomies to archive-product.php, but its
 * template loader looks for taxonomy-{taxonomy}.php in the theme first, so this
 * file takes over for /collection/<slug>/.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

get_header();

$scy_term = get_queried_object();

if (! $scy_term instanceof WP_Term) {
    get_footer();
    return;
}

$scy_acf = function_exists('get_field');

/**
 * Read a term field, tolerating ACF being unavailable.
 *
 * @param string  $name Field name.
 * @param WP_Term $term Term object.
 * @return mixed
 */
$scy_field = function ($name) use ($scy_acf, $scy_term) {
    return $scy_acf ? get_field($name, $scy_term) : '';
};

/**
 * Split a textarea value into paragraphs on blank lines.
 *
 * @param string $text Raw field value.
 * @return array
 */
$scy_paragraphs = function ($text) {
    if (! $text) {
        return array();
    }
    $parts = preg_split('/\R\s*\R/', (string) $text);
    return array_values(array_filter(array_map('trim', $parts), 'strlen'));
};

/* -------------------------------------------------------------------- Hero */

$scy_hero_image    = $scy_field('hero_image');
$scy_hero_title    = $scy_field('hero_title');
$scy_hero_subtitle = $scy_field('hero_subtitle');

if (! $scy_hero_title) {
    $scy_hero_title = $scy_term->name;
}

$scy_hero_style = $scy_hero_image
    ? ' style="background-image: url(\'' . esc_url($scy_hero_image) . '\');"'
    : '';

/* -------------------------------------------------------------- Why choose */

$scy_why_title    = $scy_field('why_title');
$scy_why_features = $scy_field('why_features');

$scy_has_features = false;
if (! empty($scy_why_features) && is_array($scy_why_features)) {
    foreach ($scy_why_features as $scy_feature) {
        if (! empty($scy_feature['feature_icon']) || ! empty($scy_feature['feature_label'])) {
            $scy_has_features = true;
            break;
        }
    }
}

/* ------------------------------------------------------------------- Story */

$scy_stories = $scy_field('story_blocks');
$scy_stories = (! empty($scy_stories) && is_array($scy_stories)) ? $scy_stories : array();

/* ---------------------------------------------------------------- Products */

$scy_products_eyebrow = $scy_field('products_eyebrow');
$scy_product_btn      = $scy_field('product_button_label');
$scy_products_limit   = (int) $scy_field('products_limit');

if (! $scy_product_btn) {
    $scy_product_btn = __('View Product', 'redapple');
}
if ($scy_products_limit < 1) {
    $scy_products_limit = 12;
}

$scy_products = null;
if ($scy_products_eyebrow) {
    $scy_products = new WP_Query(array(
        'post_type'           => 'product',
        'post_status'         => 'publish',
        'posts_per_page'      => $scy_products_limit,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
        'tax_query'           => array(
            array(
                'taxonomy' => 'collection',
                'field'    => 'term_id',
                'terms'    => $scy_term->term_id,
            ),
        ),
    ));
}

/* --------------------------------------------------------- Private label */

$scy_cta_image    = $scy_field('cta_image');
$scy_cta_title    = $scy_field('cta_title');
$scy_cta_subtitle = $scy_field('cta_subtitle');
$scy_cta_paras    = $scy_paragraphs($scy_field('cta_text'));

$scy_cta_style = $scy_cta_image
    ? ' style="background-image: url(\'' . esc_url($scy_cta_image) . '\');"'
    : '';

/* ----------------------------------------------------------------- Contact */

$scy_contact_eyebrow = $scy_field('contact_eyebrow');
$scy_contact_heading = $scy_field('contact_heading');
$scy_contact_intro   = $scy_field('contact_intro');
$scy_contact_form    = absint($scy_field('contact_cf7_form_id'));

if (! $scy_contact_form && function_exists('scy_cf7_default_form_id')) {
    $scy_contact_form = scy_cf7_default_form_id();
}
?>

<section class="lp-hero" id="top"<?php echo $scy_hero_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_url().
                                    ?>>
    <div class="lp-hero-inner">
        <h1 class="lp-hero-title"><?php echo esc_html($scy_hero_title); ?></h1>
        <?php if ($scy_hero_subtitle) : ?>
            <p class="lp-hero-sub"><?php echo esc_html($scy_hero_subtitle); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php if ($scy_why_title || $scy_has_features) : ?>
    <div class="lp-why-wrap">
        <div class="container-1440">
            <div class="lp-why">
                <?php if ($scy_why_title) : ?>
                    <h2 class="lp-why-title"><?php echo esc_html($scy_why_title); ?></h2>
                <?php endif; ?>

                <?php if ($scy_has_features) : ?>
                    <div class="lp-why-grid">
                        <?php
                        foreach ($scy_why_features as $scy_feature) :
                            $scy_icon  = isset($scy_feature['feature_icon']) ? $scy_feature['feature_icon'] : '';
                            $scy_label = isset($scy_feature['feature_label']) ? $scy_feature['feature_label'] : '';

                            if (! $scy_icon && ! $scy_label) {
                                continue;
                            }
                            ?>
                            <div class="lp-feature">
                                <?php if ($scy_icon) : ?>
                                    <span class="lp-feature-ico"><img src="<?php echo esc_url($scy_icon); ?>" alt="" loading="lazy" /></span>
                                <?php endif; ?>
                                <?php if ($scy_label) : ?>
                                    <p class="lp-feature-label"><?php echo nl2br(esc_html($scy_label)); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (! empty($scy_stories)) : ?>
    <section class="lp-story-section">
        <div class="container-1440">
            <?php
            $scy_story_index = 0;
            foreach ($scy_stories as $scy_story) :
                $scy_story_title = isset($scy_story['story_title']) ? $scy_story['story_title'] : '';
                $scy_story_image = isset($scy_story['story_image']) ? $scy_story['story_image'] : '';
                $scy_story_paras = $scy_paragraphs(isset($scy_story['story_text']) ? $scy_story['story_text'] : '');

                if (! $scy_story_title && ! $scy_story_image && empty($scy_story_paras)) {
                    continue;
                }

                $scy_story_index++;

                $scy_style = (isset($scy_story['story_media_style']) && 'framed' === $scy_story['story_media_style'])
                    ? 'framed'
                    : 'plain';

                // Every other block flips the image to the opposite side.
                $scy_story_class = 'lp-story' . (0 === $scy_story_index % 2 ? ' reverse' : '');
                ?>
                <article class="<?php echo esc_attr($scy_story_class); ?>">
                    <div class="lp-story-copy">
                        <?php if ($scy_story_title) : ?>
                            <h2 class="lp-story-title"><?php echo esc_html($scy_story_title); ?></h2>
                        <?php endif; ?>
                        <?php foreach ($scy_story_paras as $scy_para) : ?>
                            <p><?php echo esc_html($scy_para); ?></p>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($scy_story_image) : ?>
                        <div class="lp-story-media <?php echo esc_attr($scy_style); ?>">
                            <img src="<?php echo esc_url($scy_story_image); ?>"
                                alt="<?php echo esc_attr($scy_story_title ? $scy_story_title : $scy_term->name); ?>" loading="lazy" />
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($scy_products_eyebrow && $scy_products && $scy_products->have_posts()) : ?>
    <section class="lp-products-section">
        <h4 class="lp-eyebrow"><span><?php echo esc_html($scy_products_eyebrow); ?></span></h4>

        <div class="container-1440">
            <div class="lp-carousel">
                <button type="button" class="lp-car-arrow lp-car-prev" aria-label="<?php esc_attr_e('Previous products', 'redapple'); ?>">&lsaquo;</button>

                <div class="lp-car-track">
                    <?php
                    while ($scy_products->have_posts()) :
                        $scy_products->the_post();

                        $scy_img = get_the_post_thumbnail_url(get_the_ID(), 'large');
                        if (! $scy_img && function_exists('wc_placeholder_img_src')) {
                            $scy_img = wc_placeholder_img_src('woocommerce_single');
                        }
                        ?>
                        <article class="lp-prod">
                            <h3 class="lp-prod-name"><?php the_title(); ?></h3>
                            <?php if ($scy_img) : ?>
                                <div class="lp-prod-media">
                                    <img src="<?php echo esc_url($scy_img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy" />
                                </div>
                            <?php endif; ?>
                            <a href="<?php the_permalink(); ?>" class="lp-prod-btn"><?php echo esc_html($scy_product_btn); ?></a>
                        </article>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>

                <button type="button" class="lp-car-arrow lp-car-next" aria-label="<?php esc_attr_e('Next products', 'redapple'); ?>">&rsaquo;</button>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($scy_cta_title || ! empty($scy_cta_paras)) : ?>
    <section class="lp-cta-section">
        <div class="container-1440">
            <div class="lp-cta-banner"<?php echo $scy_cta_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_url().
                                        ?>>
                <div class="lp-cta-inner">
                    <?php if ($scy_cta_title) : ?>
                        <h2 class="lp-cta-title"><?php echo esc_html($scy_cta_title); ?></h2>
                    <?php endif; ?>
                    <?php if ($scy_cta_subtitle) : ?>
                        <p class="lp-cta-sub"><?php echo esc_html($scy_cta_subtitle); ?></p>
                    <?php endif; ?>
                    <?php foreach ($scy_cta_paras as $scy_para) : ?>
                        <p><?php echo esc_html($scy_para); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($scy_contact_eyebrow || $scy_contact_heading) : ?>
    <section class="contact-section" id="contact">
        <div class="container-1440">
            <div class="contact-layout">

                <div class="contact-info">
                    <?php if ($scy_contact_eyebrow) : ?>
                        <h3 class="c-eyebrow"><?php echo esc_html($scy_contact_eyebrow); ?></h3>
                    <?php endif; ?>
                    <?php if ($scy_contact_heading) : ?>
                        <h2><?php echo esc_html($scy_contact_heading); ?></h2>
                    <?php endif; ?>
                    <?php if ($scy_contact_intro) : ?>
                        <p><?php echo esc_html($scy_contact_intro); ?></p>
                    <?php endif; ?>
                </div>

                <div class="contact-form-wrap">
                    <?php
                    if ($scy_contact_form && shortcode_exists('contact-form-7')) {
                        echo do_shortcode('[contact-form-7 id="' . $scy_contact_form . '"]');
                    } elseif (current_user_can('edit_posts')) {
                        echo '<p class="cform-notice">' . esc_html__('No contact form selected yet — pick one on this collection\'s Contact tab.', 'redapple') . '</p>';
                    }
                    ?>
                </div>

            </div>
        </div>
    </section>
<?php endif; ?>

<script>
    /* Product carousel arrows. */
    (function () {
        "use strict";
        document.querySelectorAll(".lp-carousel").forEach(function (car) {
            var track = car.querySelector(".lp-car-track");
            if (!track || track.dataset.scyBound === "1") { return; }
            track.dataset.scyBound = "1";

            function step() {
                var card = track.querySelector(".lp-prod");
                var gap = 28;
                return card ? card.getBoundingClientRect().width + gap : track.clientWidth * 0.8;
            }

            var prev = car.querySelector(".lp-car-prev");
            var next = car.querySelector(".lp-car-next");
            if (prev) { prev.addEventListener("click", function () { track.scrollBy({ left: -step(), behavior: "smooth" }); }); }
            if (next) { next.addEventListener("click", function () { track.scrollBy({ left: step(), behavior: "smooth" }); }); }
        });
    })();
</script>

<?php
get_footer();
