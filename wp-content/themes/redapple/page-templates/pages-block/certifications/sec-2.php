<?php

/**
 * Block: Certifications — Section 2 (Our Commitment to Quality)
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/certifications/sec-2.php.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$separator_label = get_field('separator_label');
$commitment_text = get_field('commitment_text');

// Blank lines split the field into paragraphs.
$paragraphs = array();
if ($commitment_text) {
    $paragraphs = array_values(array_filter(
        array_map('trim', preg_split('/\R\s*\R/', (string) $commitment_text)),
        'strlen'
    ));
}

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'commitment';

if (! $separator_label && empty($paragraphs)) {
    if (! empty($is_preview) || current_user_can('edit_posts')) {
        echo '<p class="cform-notice">' . esc_html__('Nothing to show yet — add the separator label and the commitment copy to this block.', 'redapple') . '</p>';
    }
    return;
}
?>
<section class="commitment" id="<?php echo esc_attr($section_id); ?>">

    <?php if ($separator_label) : ?>
        <div class="section-sep"><span><?php echo esc_html($separator_label); ?></span></div>
    <?php endif; ?>

    <?php if (! empty($paragraphs)) : ?>
        <div class="container-1440">
            <?php foreach ($paragraphs as $paragraph) : ?>
                <p class="commit-text"><?php echo esc_html($paragraph); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
