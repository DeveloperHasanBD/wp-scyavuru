<?php

/**
 * Block: Home — Section 2 (Agricultural Company / Collections)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/home/sec-2.php. Falls back to the theme's default
 * copy and images so the section always renders.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$redapple_uri = get_template_directory_uri();

$section_title = get_field('section_title');
$section_lead  = get_field('section_lead');
$collections   = get_field('collections');

// Fallbacks so the section always renders proper content.
if (! $section_title) {
    $section_title = "Scyavuru Agricultural Company\nCrafting Excellence Since 1980";
}
if (! $section_lead) {
    $section_lead = 'For over eighty years, the Tortorici Tornambè family has cultivated the heart of Sicily with one mission: transforming the finest local ingredients into gourmet specialties through authentic craftsmanship that preserves their natural quality and character.';
}
// Treat the repeater as "empty" if it has no rows, or only blank starter rows
// (ACF's min=1 always leaves one empty row on a fresh block).
$has_real_cards = false;
if (! empty($collections) && is_array($collections)) {
    foreach ($collections as $card) {
        if (! empty($card['card_image']) || ! empty($card['card_name'])) {
            $has_real_cards = true;
            break;
        }
    }
}

if (! $has_real_cards) {
    $collections = array(
        array('card_image' => $redapple_uri . '/assets/images/home/sec-2/1.jpg', 'card_name' => 'Gourmet Collection',      'card_link' => ''),
        array('card_image' => $redapple_uri . '/assets/images/home/sec-2/2.jpg', 'card_name' => 'Professional Collection', 'card_link' => ''),
        array('card_image' => $redapple_uri . '/assets/images/home/sec-2/3.jpg', 'card_name' => 'Performance Collection',  'card_link' => ''),
        array('card_image' => $redapple_uri . '/assets/images/home/sec-2/4.jpg', 'card_name' => 'Pure Paste Collection',   'card_link' => ''),
    );
}
?>
<section class="collections" id="company">
    <div class="container-1440">

        <div class="sec-title-rule">
            <h2 class="sec-title"><?php echo nl2br(esc_html($section_title)); ?></h2>
        </div>

        <?php if ($section_lead) : ?>
            <p class="sec-lead"><?php echo esc_html($section_lead); ?></p>
        <?php endif; ?>

        <div class="row collection-row justify-content-center">
            <?php
            foreach ($collections as $card) :
                $card_image = isset($card['card_image']) ? $card['card_image'] : '';
                $card_name  = isset($card['card_name']) ? $card['card_name'] : '';
                $card_link  = isset($card['card_link']) ? $card['card_link'] : '';

                if (! $card_image && ! $card_name) {
                    continue;
                }

                // Link field returns an array (url/title/target); allow a plain string too.
                $link_url    = '#';
                $link_target = '';
                if (is_array($card_link)) {
                    $link_url    = ! empty($card_link['url']) ? $card_link['url'] : '#';
                    $link_target = ! empty($card_link['target']) ? $card_link['target'] : '';
                } elseif (is_string($card_link) && '' !== $card_link) {
                    $link_url = $card_link;
                }
            ?>
                <div class="col-6 col-lg-3">
                    <article class="collection-card">
                        <?php if ($card_image) : ?>
                            <img src="<?php echo esc_url($card_image); ?>" alt="<?php echo esc_attr($card_name); ?>" class="collection-img" loading="lazy" />
                        <?php endif; ?>
                        <span class="collection-overlay" aria-hidden="true"></span>
                        <div class="collection-body">
                            <h3 class="collection-name"><?php echo esc_html($card_name); ?></h3>
                            <a href="<?php echo esc_url($link_url); ?>" class="btn-readmore"<?php echo $link_target ? ' target="' . esc_attr($link_target) . '"' : ''; ?>>Read more</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
