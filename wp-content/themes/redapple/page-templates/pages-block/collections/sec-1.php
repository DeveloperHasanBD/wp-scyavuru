<?php

/**
 * Block: Collections — Section 1 (Top banner)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/collections/sec-1.php.
 *
 * The banner photo is a real Media Library attachment chosen in the editor —
 * the template never falls back to a hard-coded theme image. Breadcrumb runs
 * Home › Products › {label}, matching /scyavuru/collections.html.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$banner_image    = get_field('banner_image');
$crumb_label     = get_field('crumb_label');
$banner_title    = get_field('banner_title');
$banner_subtitle = get_field('banner_subtitle');

// Copy falls back to the design's wording; the image never does.
if (! $crumb_label) {
    $crumb_label = get_the_title();
}
if (! $banner_title) {
    $banner_title = 'Discover Our Collections';
}

$shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/');

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'top';

$banner_style = $banner_image
    ? ' style="background-image: url(\'' . esc_url($banner_image) . '\');"'
    : '';
?>
<section class="page-banner page-banner-collection" id="<?php echo esc_attr($section_id); ?>"<?php echo $banner_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_url().
                                                                                                ?>>
    <span class="page-banner-shade" aria-hidden="true"></span>

    <div class="container-1440 page-banner-inner">
        <?php if (! $banner_image && (! empty($is_preview) || current_user_can('edit_posts'))) : ?>
            <p class="page-banner-hint"><?php esc_html_e('No banner image selected — pick one in this block\'s "Background Image" field.', 'redapple'); ?></p>
        <?php endif; ?>

        <nav class="page-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'redapple'); ?></a>
            <span class="page-crumbs-sep" aria-hidden="true">&rsaquo;</span>
            <a href="<?php echo esc_url($shop_url); ?>"><?php esc_html_e('Products', 'redapple'); ?></a>
            <span class="page-crumbs-sep" aria-hidden="true">&rsaquo;</span>
            <span aria-current="page"><?php echo esc_html($crumb_label); ?></span>
        </nav>

        <h1 class="page-banner-title"><?php echo esc_html($banner_title); ?></h1>

        <?php if ($banner_subtitle) : ?>
            <p class="page-banner-sub"><?php echo esc_html($banner_subtitle); ?></p>
        <?php endif; ?>
    </div>
</section>
