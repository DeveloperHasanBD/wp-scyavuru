<?php

/**
 * Block: Collections — Section 2 (Intro + collections list)
 *
 * The intro copy comes from the ACF field group in
 * page-templates/acf-fields/collections/sec-2.php.
 *
 * The alternating image / copy rows come from the collection terms themselves
 * (Products → By Collection), rendered by scy_render_collection_blocks() in
 * inc/collections.php — the same helper the /collection/<slug>/ archives use,
 * so the page and the archives can never drift apart.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$intro_eyebrow = get_field('intro_eyebrow');
$intro_title   = get_field('intro_title');
$intro_text    = get_field('intro_text');
$show_list     = get_field('show_list');

// true_false returns null on a freshly inserted block — default it to shown.
$show_list = (null === $show_list || '' === $show_list) ? true : (bool) $show_list;

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'collections';
?>
<?php if ($intro_eyebrow || $intro_title || $intro_text) : ?>
    <section class="coll-intro-section" id="<?php echo esc_attr($section_id); ?>">
        <div class="container-1440 coll-intro">
            <?php if ($intro_eyebrow) : ?>
                <h4 class="coll-eyebrow"><span><?php echo esc_html($intro_eyebrow); ?></span></h4>
            <?php endif; ?>

            <?php if ($intro_title) : ?>
                <h2 class="coll-intro-title"><?php echo esc_html($intro_title); ?></h2>
            <?php endif; ?>

            <?php if ($intro_text) : ?>
                <p class="coll-intro-text"><?php echo esc_html($intro_text); ?></p>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php
if ($show_list && function_exists('scy_render_collection_blocks')) {

    $scy_blocks = scy_get_collection_blocks();

    if (empty($scy_blocks)) {
        if (! empty($is_preview) || current_user_can('edit_posts')) {
            echo '<section class="coll-section"><div class="container-1440"><p class="cform-notice">'
                . esc_html__('No collections to show yet. Add an image or description to a collection under Products → By Collection.', 'redapple')
                . '</p></div></section>';
        }
    } else {
        // 0 = no term is "current" on a normal page.
        scy_render_collection_blocks(0);
    }
}
