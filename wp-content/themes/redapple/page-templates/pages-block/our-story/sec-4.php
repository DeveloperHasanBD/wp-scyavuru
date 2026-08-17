<?php

/**
 * Block: Our Story — Section 4 (Certifications)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/our-story/sec-4.php.
 *
 * Copy and the certification logos sit on the left, the photograph on the
 * right. Both the logos and the photo are Media Library attachments; the button
 * only renders once it has both a label and a destination.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$separator_label = get_field('separator_label');
$title           = get_field('title');
$text            = get_field('text');
$logos           = get_field('logos');
$button_label    = get_field('button_label');
$image           = scy_block_image(get_field('image'), $title);
$button          = scy_block_link(get_field('button_link'), $button_label);

$logos = is_array($logos) ? $logos : array();

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'certifications';

if (! $title && ! $text && empty($logos) && ! $image['url']) {
    if (! empty($is_preview) || current_user_can('edit_posts')) {
        echo '<p class="cform-notice">' . esc_html__('Nothing to show yet — add the heading, copy or logos to this block.', 'redapple') . '</p>';
    }
    return;
}
?>
<section class="certifications cert-history" id="<?php echo esc_attr($section_id); ?>">

    <?php if ($separator_label) : ?>
        <div class="section-sep"><span><?php echo esc_html($separator_label); ?></span></div>
    <?php endif; ?>

    <div class="container-1440">
        <div class="row cert-row align-items-center">

            <div class="col-lg-6 cert-right">
                <?php if ($title) : ?>
                    <h3 class="cert-title"><?php echo nl2br(esc_html($title)); ?></h3>
                <?php endif; ?>

                <?php if ($text) : ?>
                    <p class="cert-text"><?php echo esc_html($text); ?></p>
                <?php endif; ?>

                <?php if (! empty($logos)) : ?>
                    <div class="cert-logos">
                        <?php
                        foreach ($logos as $logo) :
                            $name = isset($logo['name']) ? $logo['name'] : '';
                            $item = scy_block_image(isset($logo['image']) ? $logo['image'] : '', $name);

                            if (! $item['url']) {
                                continue;
                            }
                            ?>
                            <img src="<?php echo esc_url($item['url']); ?>" alt="<?php echo esc_attr($item['alt']); ?>" />
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($button['title'] && $button['url']) : ?>
                    <a href="<?php echo esc_url($button['url']); ?>" class="btn-outline-brand cert-btn"<?php echo $button['target'] ? ' target="' . esc_attr($button['target']) . '" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($button['title']); ?></a>
                <?php endif; ?>
            </div>

            <div class="col-lg-6 cert-left">
                <?php if ($image['url']) : ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="cert-image" loading="lazy" />
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>
