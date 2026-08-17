<?php

/**
 * Block: Certifications — Section 3 (Certificate cards)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/certifications/sec-3.php.
 *
 * Each card is a repeater row: a Media Library logo, a description, however
 * many label / value details the certificate needs, and a download button that
 * points at a real file. A card with no logo and no text is skipped rather than
 * rendered empty, and the button disappears when no file is attached — nothing
 * here falls back to a theme asset.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$separator_label = get_field('separator_label');
$cards           = get_field('cards');
$cards           = is_array($cards) ? $cards : array();

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'certifications';

if (empty($cards)) {
    if (! empty($is_preview) || current_user_can('edit_posts')) {
        echo '<p class="cform-notice">' . esc_html__('No certificates yet — add one in this block\'s "Certificates" list.', 'redapple') . '</p>';
    }
    return;
}
?>
<section class="certs" id="<?php echo esc_attr($section_id); ?>">

    <?php if ($separator_label) : ?>
        <div class="section-sep"><span><?php echo esc_html($separator_label); ?></span></div>
    <?php endif; ?>

    <div class="container-1440">
        <div class="certs-grid">
            <?php
            foreach ($cards as $card) :

                $logo   = isset($card['logo']) ? $card['logo'] : '';
                $name   = isset($card['name']) ? $card['name'] : '';
                $text   = isset($card['text']) ? $card['text'] : '';
                $meta   = (isset($card['meta']) && is_array($card['meta'])) ? $card['meta'] : array();
                $file   = isset($card['file']) ? $card['file'] : '';
                $button = isset($card['button_label']) ? $card['button_label'] : '';

                $logo_url = '';
                $logo_alt = $name;

                if (is_array($logo)) {
                    $logo_url = isset($logo['url']) ? $logo['url'] : '';
                    if (! $logo_alt && ! empty($logo['alt'])) {
                        $logo_alt = $logo['alt'];
                    }
                } elseif (is_numeric($logo)) {
                    $logo_url = (string) wp_get_attachment_image_url((int) $logo, 'full');
                } elseif (is_string($logo)) {
                    $logo_url = $logo;
                }

                $file_url = '';
                if (is_array($file)) {
                    $file_url = isset($file['url']) ? $file['url'] : '';
                } elseif (is_numeric($file)) {
                    $file_url = (string) wp_get_attachment_url((int) $file);
                } elseif (is_string($file)) {
                    $file_url = $file;
                }

                if (! $logo_url && ! $text) {
                    continue;
                }
                ?>
                <article class="cert-card">
                    <?php if ($logo_url) : ?>
                        <div class="cert-card-logo">
                            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt); ?>" />
                        </div>
                    <?php endif; ?>

                    <?php if ($text) : ?>
                        <p class="cert-card-text"><?php echo esc_html($text); ?></p>
                    <?php endif; ?>

                    <?php if (! empty($meta)) : ?>
                        <dl class="cert-meta">
                            <?php
                            foreach ($meta as $row) :
                                $label = isset($row['label']) ? $row['label'] : '';
                                $value = isset($row['value']) ? $row['value'] : '';

                                if (! $label && ! $value) {
                                    continue;
                                }
                                ?>
                                <dt><?php echo esc_html($label ? rtrim($label, ':') . ':' : ''); ?></dt>
                                <dd><?php echo esc_html($value); ?></dd>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>

                    <?php if ($file_url && $button) : ?>
                        <a href="<?php echo esc_url($file_url); ?>" class="cert-dl" download><?php echo esc_html($button); ?></a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
