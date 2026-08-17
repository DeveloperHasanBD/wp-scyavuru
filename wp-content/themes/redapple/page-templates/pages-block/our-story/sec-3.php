<?php

/**
 * Block: Our Story — Section 3 (Sustainability)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/our-story/sec-3.php.
 *
 * The banner photo comes from the Media Library and is printed inline, so the
 * stylesheet's default photo is cleared for this block — it never falls back to
 * a theme image.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$separator_label = get_field('separator_label');
$watermark       = get_field('watermark');
$title           = get_field('title');
$text            = get_field('text');
$features        = get_field('features');
$bg              = scy_block_image(get_field('bg_image'), '');

$features = is_array($features) ? $features : array();

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'sustainability';

$has_banner = ($title || $text || $watermark || $bg['url']);

if (! $has_banner && empty($features)) {
    if (! empty($is_preview) || current_user_can('edit_posts')) {
        echo '<p class="cform-notice">' . esc_html__('Nothing to show yet — add the banner copy or a feature to this block.', 'redapple') . '</p>';
    }
    return;
}

$bg_style = $bg['url']
    ? ' style="background-image: url(\'' . esc_url($bg['url']) . '\');"'
    : '';
?>
<section class="eco eco-block" id="<?php echo esc_attr($section_id); ?>">

    <?php if ($separator_label) : ?>
        <div class="section-sep"><span><?php echo esc_html($separator_label); ?></span></div>
    <?php endif; ?>

    <?php if ($has_banner) : ?>
        <div class="eco-banner">
            <div class="eco-bg" aria-hidden="true"<?php echo $bg_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_url().
                                                    ?>></div>
            <div class="container-1440 eco-banner-inner">
                <?php if ($watermark) : ?>
                    <span class="eco-watermark" aria-hidden="true"><?php echo esc_html($watermark); ?></span>
                <?php endif; ?>

                <div class="eco-copy">
                    <?php if ($title) : ?>
                        <h2 class="eco-title"><?php echo nl2br(esc_html($title)); ?></h2>
                    <?php endif; ?>
                    <?php if ($text) : ?>
                        <p class="eco-text"><?php echo esc_html($text); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (! empty($features)) : ?>
        <div class="eco-features-holder">
            <div class="eco-features">
                <?php
                foreach ($features as $feature) :
                    $f_title = isset($feature['title']) ? $feature['title'] : '';
                    $f_desc  = isset($feature['description']) ? $feature['description'] : '';
                    $f_icon  = scy_block_image(isset($feature['icon']) ? $feature['icon'] : '', '');

                    if (! $f_title && ! $f_desc) {
                        continue;
                    }
                    ?>
                    <div class="eco-feature">
                        <?php if ($f_icon['url']) : ?>
                            <img src="<?php echo esc_url($f_icon['url']); ?>" alt="" class="eco-ico" />
                        <?php endif; ?>
                        <?php if ($f_title) : ?>
                            <h3 class="eco-ftitle"><?php echo esc_html($f_title); ?></h3>
                        <?php endif; ?>
                        <?php if ($f_desc) : ?>
                            <h6 class="eco-fdesc"><?php echo esc_html($f_desc); ?></h6>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
