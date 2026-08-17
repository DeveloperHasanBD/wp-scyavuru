<?php

/**
 * Block: Certifications — Section 4 (Quality Process)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/certifications/sec-4.php.
 *
 * Holds the three sub-blocks the design groups under one separator: the process
 * step row, the technical-documents list with its photograph, and the
 * international-markets map. Each renders only when its own fields are filled
 * in, so the block degrades a section at a time instead of breaking.
 *
 * Every icon, photograph, map and document is a Media Library item.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

/**
 * Resolve an ACF image value (array, ID or URL) to a URL + alt pair.
 *
 * @param mixed  $image    Field value.
 * @param string $fallback Alt text to use when the attachment has none.
 * @return array { url, alt }
 */
$scy_image = function ($image, $fallback = '') {
    $url = '';
    $alt = $fallback;

    if (is_array($image)) {
        $url = isset($image['url']) ? $image['url'] : '';
        if (! $alt && ! empty($image['alt'])) {
            $alt = $image['alt'];
        }
    } elseif (is_numeric($image)) {
        $url = (string) wp_get_attachment_image_url((int) $image, 'large');
        if (! $alt) {
            $alt = (string) get_post_meta((int) $image, '_wp_attachment_image_alt', true);
        }
    } elseif (is_string($image)) {
        $url = $image;
    }

    return array('url' => $url, 'alt' => $alt);
};

$separator_label = get_field('separator_label');
$steps           = get_field('steps');
$docs_title      = get_field('docs_title');
$docs_intro      = get_field('docs_intro');
$documents       = get_field('documents');
$download_icon   = get_field('download_icon');
$media_image     = get_field('media_image');
$markets_title   = get_field('markets_title');
$markets_text    = get_field('markets_text');
$markets_map     = get_field('markets_map');

$steps     = is_array($steps) ? $steps : array();
$documents = is_array($documents) ? $documents : array();

$icon   = $scy_image($download_icon);
$media  = $scy_image($media_image, $docs_title);
$map    = $scy_image($markets_map, $markets_title);

$has_docs    = ($docs_title || $docs_intro || ! empty($documents) || $media['url']);
$has_markets = ($markets_title || $markets_text || $map['url']);

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'quality-process';

if (empty($steps) && ! $has_docs && ! $has_markets) {
    if (! empty($is_preview) || current_user_can('edit_posts')) {
        echo '<p class="cform-notice">' . esc_html__('Nothing to show yet — fill in this block\'s Process Steps, Technical Documents or International Markets tab.', 'redapple') . '</p>';
    }
    return;
}
?>
<section class="quality" id="<?php echo esc_attr($section_id); ?>">

    <?php if ($separator_label) : ?>
        <div class="section-sep"><span><?php echo esc_html($separator_label); ?></span></div>
    <?php endif; ?>

    <div class="container-1440">

        <?php if (! empty($steps)) : ?>
            <div class="qp-steps">
                <span class="qp-line" aria-hidden="true"></span>

                <?php
                foreach ($steps as $step) :
                    $label   = isset($step['label']) ? $step['label'] : '';
                    $step_ic = $scy_image(isset($step['icon']) ? $step['icon'] : '', '');

                    if (! $label && ! $step_ic['url']) {
                        continue;
                    }
                    ?>
                    <div class="qp-step">
                        <?php if ($step_ic['url']) : ?>
                            <span class="qp-ico"><img src="<?php echo esc_url($step_ic['url']); ?>" alt="" /></span>
                        <?php endif; ?>
                        <?php if ($label) : ?>
                            <span class="qp-label"><?php echo nl2br(esc_html($label)); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($has_docs) : ?>
            <div class="techdocs-row">
                <div class="techdocs">
                    <?php if ($docs_title) : ?>
                        <h3 class="td-title"><?php echo esc_html($docs_title); ?></h3>
                    <?php endif; ?>

                    <?php if ($docs_intro) : ?>
                        <p class="td-intro"><?php echo esc_html($docs_intro); ?></p>
                    <?php endif; ?>

                    <?php if (! empty($documents)) : ?>
                        <ul class="td-list">
                            <?php
                            foreach ($documents as $document) :
                                $name = isset($document['name']) ? $document['name'] : '';
                                $type = isset($document['type']) ? $document['type'] : '';
                                $file = isset($document['file']) ? $document['file'] : '';

                                $file_url = '';

                                if (is_array($file)) {
                                    $file_url = isset($file['url']) ? $file['url'] : '';
                                    if (! $type && ! empty($file['subtype'])) {
                                        $type = $file['subtype'];
                                    }
                                } elseif (is_numeric($file)) {
                                    $file_url = (string) wp_get_attachment_url((int) $file);
                                } elseif (is_string($file)) {
                                    $file_url = $file;
                                }

                                // Fall back to the extension so the column is never blank.
                                if (! $type && $file_url) {
                                    $type = pathinfo(wp_parse_url($file_url, PHP_URL_PATH), PATHINFO_EXTENSION);
                                }

                                if (! $name) {
                                    continue;
                                }
                                ?>
                                <li class="td-item">
                                    <span class="td-name"><?php echo esc_html($name); ?></span>
                                    <?php if ($type) : ?>
                                        <span class="td-type"><?php echo esc_html(strtoupper($type)); ?></span>
                                    <?php endif; ?>
                                    <?php if ($file_url && $icon['url']) : ?>
                                        <a class="td-dl" href="<?php echo esc_url($file_url); ?>" download
                                            aria-label="<?php echo esc_attr(sprintf(/* translators: %s: document name. */ __('Download %s', 'redapple'), $name)); ?>">
                                            <img src="<?php echo esc_url($icon['url']); ?>" alt="" />
                                        </a>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <?php if ($media['url']) : ?>
                    <div class="techdocs-media">
                        <img src="<?php echo esc_url($media['url']); ?>" alt="<?php echo esc_attr($media['alt']); ?>" loading="lazy" />
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($has_markets) : ?>
            <div class="cim-row">
                <?php if ($map['url']) : ?>
                    <div class="cim-map">
                        <img src="<?php echo esc_url($map['url']); ?>" alt="<?php echo esc_attr($map['alt']); ?>" loading="lazy" />
                    </div>
                <?php endif; ?>

                <div class="cim-copy">
                    <?php if ($markets_title) : ?>
                        <h3 class="cim-title"><?php echo nl2br(esc_html($markets_title)); ?></h3>
                    <?php endif; ?>

                    <span class="cim-rule" aria-hidden="true"></span>

                    <?php if ($markets_text) : ?>
                        <p class="cim-text"><?php echo esc_html($markets_text); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
