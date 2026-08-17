<?php

/**
 * Block: Our Story — Section 2 (Our Production)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/our-story/sec-2.php.
 *
 * Two sub-blocks under one separator: the facilities slider (driven by
 * initProdSlider() in assets/js/main.js, which binds to #prodTrack) and the
 * global-presence map with its statistics. Either renders only when its own
 * fields are filled in.
 *
 * Every photograph, icon and map comes from the Media Library.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$separator_label = get_field('separator_label');
$heading         = get_field('heading');
$lead            = get_field('lead');
$facilities      = get_field('facilities');

$gp_title  = get_field('gp_title');
$gp_text   = get_field('gp_text');
$gp_stats  = get_field('gp_stats');
$gp_legend = get_field('gp_legend');
$gp_map    = scy_block_image(get_field('gp_map'), $gp_title);

$facilities = is_array($facilities) ? $facilities : array();
$gp_stats   = is_array($gp_stats) ? $gp_stats : array();
$gp_legend  = is_array($gp_legend) ? $gp_legend : array();

$has_global = ($gp_title || $gp_text || ! empty($gp_stats) || $gp_map['url']);

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'production';

if (empty($facilities) && ! $has_global && ! $heading) {
    if (! empty($is_preview) || current_user_can('edit_posts')) {
        echo '<p class="cform-notice">' . esc_html__('Nothing to show yet — fill in this block\'s Facilities or Global Presence tab.', 'redapple') . '</p>';
    }
    return;
}
?>
<section class="production" id="<?php echo esc_attr($section_id); ?>">

    <?php if ($separator_label) : ?>
        <div class="section-sep"><span><?php echo esc_html($separator_label); ?></span></div>
    <?php endif; ?>

    <div class="container-1440">

        <?php if ($heading || $lead) : ?>
            <div class="prod-head">
                <?php if ($heading) : ?>
                    <h2 class="prod-heading"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if ($lead) : ?>
                    <p class="prod-lead"><?php echo esc_html($lead); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (! empty($facilities)) : ?>
            <div class="prod-slider">
                <div class="prod-track" id="prodTrack">
                    <?php
                    foreach ($facilities as $facility) :
                        $title = isset($facility['title']) ? $facility['title'] : '';
                        $photo = scy_block_image(isset($facility['image']) ? $facility['image'] : '', $title);
                        $paras = scy_block_paragraphs(isset($facility['text']) ? $facility['text'] : '');

                        if (! $title && ! $photo['url'] && empty($paras)) {
                            continue;
                        }
                        ?>
                        <article class="prod-slide">
                            <?php if ($photo['url']) : ?>
                                <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($photo['alt']); ?>" class="prod-img" loading="lazy" />
                            <?php endif; ?>
                            <span class="prod-shade" aria-hidden="true"></span>
                            <div class="prod-body">
                                <?php if ($title) : ?>
                                    <h3 class="prod-title"><?php echo esc_html($title); ?></h3>
                                <?php endif; ?>
                                <?php if (! empty($paras)) : ?>
                                    <div class="prod-text">
                                        <?php foreach ($paras as $para) : ?>
                                            <p><?php echo esc_html($para); ?></p>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if (count($facilities) > 1) : ?>
                    <div class="prod-nav">
                        <button class="prod-arrow prod-prev" type="button" aria-label="<?php esc_attr_e('Previous facility', 'redapple'); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M15 4l-8 8 8 8"/></svg>
                        </button>
                        <button class="prod-arrow prod-next" type="button" aria-label="<?php esc_attr_e('Next facility', 'redapple'); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4l8 8-8 8"/></svg>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($has_global) : ?>
            <div class="global-presence">
                <div class="row gp-row align-items-center">

                    <div class="col-lg-6 gp-left">
                        <?php if ($gp_title) : ?>
                            <h2 class="gp-title"><?php echo esc_html($gp_title); ?></h2>
                        <?php endif; ?>

                        <?php if ($gp_text) : ?>
                            <p class="gp-text"><?php echo esc_html($gp_text); ?></p>
                        <?php endif; ?>

                        <?php if (! empty($gp_stats)) : ?>
                            <div class="gp-stats">
                                <?php
                                foreach ($gp_stats as $stat) :
                                    $number = isset($stat['number']) ? $stat['number'] : '';
                                    $label  = isset($stat['label']) ? $stat['label'] : '';
                                    $icon   = scy_block_image(isset($stat['icon']) ? $stat['icon'] : '', '');

                                    if (! $number && ! $label) {
                                        continue;
                                    }
                                    ?>
                                    <div class="gp-stat">
                                        <?php if ($icon['url']) : ?>
                                            <img src="<?php echo esc_url($icon['url']); ?>" alt="" class="gp-stat-ico" />
                                        <?php endif; ?>
                                        <?php if ($number) : ?>
                                            <span class="gp-stat-num"><?php echo esc_html($number); ?></span>
                                        <?php endif; ?>
                                        <?php if ($label) : ?>
                                            <span class="gp-stat-label"><?php echo esc_html($label); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-lg-6 gp-right">
                        <?php if ($gp_map['url']) : ?>
                            <img src="<?php echo esc_url($gp_map['url']); ?>" alt="<?php echo esc_attr($gp_map['alt']); ?>" class="gp-map" loading="lazy" />
                        <?php endif; ?>

                        <?php if (! empty($gp_legend)) : ?>
                            <ul class="gp-legend">
                                <?php
                                foreach ($gp_legend as $item) :
                                    $label = isset($item['label']) ? $item['label'] : '';
                                    $color = isset($item['color']) ? $item['color'] : '';

                                    if (! $label) {
                                        continue;
                                    }
                                    ?>
                                    <li>
                                        <span class="gp-dot"<?php echo $color ? ' style="background:' . esc_attr($color) . ';"' : ''; ?>></span><?php echo esc_html($label); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
