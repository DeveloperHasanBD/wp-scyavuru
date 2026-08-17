<?php

/**
 * Block: Our Story — Section 5 (Timeline, gallery & cards)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/our-story/sec-5.php.
 *
 * Three sub-blocks under one separator — the milestone timeline, the photo
 * strip and the call-to-action cards — each driven by its own repeater and each
 * rendering only when it holds something. Every image is a Media Library item.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$separator_label = get_field('separator_label');
$heading         = get_field('heading');
$lead            = get_field('lead');
$timeline        = get_field('timeline');
$gallery         = get_field('gallery');
$cards           = get_field('cards');

$timeline = is_array($timeline) ? $timeline : array();
$gallery  = is_array($gallery) ? $gallery : array();
$cards    = is_array($cards) ? $cards : array();

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'story';

if (! $heading && ! $lead && empty($timeline) && empty($gallery) && empty($cards)) {
    if (! empty($is_preview) || current_user_can('edit_posts')) {
        echo '<p class="cform-notice">' . esc_html__('Nothing to show yet — fill in this block\'s Intro, Timeline, Gallery or Cards tab.', 'redapple') . '</p>';
    }
    return;
}
?>
<section class="our-story" id="<?php echo esc_attr($section_id); ?>">

    <?php if ($separator_label) : ?>
        <div class="section-sep"><span><?php echo esc_html($separator_label); ?></span></div>
    <?php endif; ?>

    <div class="container-1440">

        <?php if ($heading || $lead) : ?>
            <div class="story-head">
                <?php if ($heading) : ?>
                    <h2 class="story-heading"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if ($lead) : ?>
                    <p class="story-lead"><?php echo esc_html($lead); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (! empty($timeline)) : ?>
            <div class="timeline5">
                <?php
                foreach ($timeline as $milestone) :
                    $year    = isset($milestone['year']) ? $milestone['year'] : '';
                    $caption = isset($milestone['caption']) ? $milestone['caption'] : '';
                    $icon    = scy_block_image(isset($milestone['icon']) ? $milestone['icon'] : '', '');

                    if (! $year && ! $caption) {
                        continue;
                    }
                    ?>
                    <div class="tl5-item">
                        <span class="tl5-marker">
                            <?php if ($icon['url']) : ?>
                                <img src="<?php echo esc_url($icon['url']); ?>" alt="" class="tl5-ico" />
                            <?php endif; ?>
                        </span>
                        <?php if ($year) : ?>
                            <span class="tl5-year"><?php echo esc_html($year); ?></span>
                        <?php endif; ?>
                        <?php if ($caption) : ?>
                            <span class="tl5-caption"><?php echo esc_html($caption); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (! empty($gallery)) : ?>
            <div class="story-gallery">
                <?php
                foreach ($gallery as $row) :
                    $photo = scy_block_image(
                        isset($row['image']) ? $row['image'] : '',
                        isset($row['caption']) ? $row['caption'] : ''
                    );

                    if (! $photo['url']) {
                        continue;
                    }
                    ?>
                    <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($photo['alt']); ?>" loading="lazy" />
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (! empty($cards)) : ?>
            <div class="story-cards">
                <?php
                foreach ($cards as $card) :
                    $card_title = isset($card['title']) ? $card['title'] : '';
                    $card_text  = isset($card['text']) ? $card['text'] : '';
                    $card_label = isset($card['button_label']) ? $card['button_label'] : '';
                    $card_photo = scy_block_image(isset($card['image']) ? $card['image'] : '', $card_title);
                    $card_btn   = scy_block_link(isset($card['button_link']) ? $card['button_link'] : '', $card_label);

                    if (! $card_title && ! $card_text && ! $card_photo['url']) {
                        continue;
                    }
                    ?>
                    <article class="story-card">
                        <?php if ($card_photo['url']) : ?>
                            <img src="<?php echo esc_url($card_photo['url']); ?>" alt="" class="story-card-img" loading="lazy" />
                        <?php endif; ?>
                        <span class="story-card-shade" aria-hidden="true"></span>
                        <div class="story-card-body">
                            <?php if ($card_title) : ?>
                                <h3 class="story-card-title"><?php echo esc_html($card_title); ?></h3>
                            <?php endif; ?>
                            <?php if ($card_text) : ?>
                                <p class="story-card-text"><?php echo esc_html($card_text); ?></p>
                            <?php endif; ?>
                            <?php if ($card_btn['title'] && $card_btn['url']) : ?>
                                <a href="<?php echo esc_url($card_btn['url']); ?>" class="btn-outline-white"<?php echo $card_btn['target'] ? ' target="' . esc_attr($card_btn['target']) . '" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($card_btn['title']); ?></a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
