<?php

/**
 * Block: Contact — Dark Banner
 *
 * The full-bleed dark contact band from /scyavuru/collections.html (also used
 * on the home page): intro copy on the left, form on the right.
 *
 * Content comes from the ACF field group in
 * page-templates/acf-fields/contact/dark.php.
 *
 * The form is the same Contact Form 7 form as the light contact section — the
 * dark styling is applied by CSS scoped to `.contact`, so there is only one set
 * of fields, one notification email and one place to edit them. The subject
 * dropdown is upgraded by assets/js/scy-forms.js.
 *
 * The background photo comes from the Media Library; the block never falls back
 * to a hard-coded theme image.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$bg_image    = get_field('bg_image');
$label       = get_field('label');
$title       = get_field('title');
$text        = get_field('text');
$cf7_form_id = get_field('cf7_form_id');

// Copy falls back to the design's wording; the image never does.
if (! $label) {
    $label = 'Contact Us';
}
if (! $title) {
    $title = "We're Here to Help";
}
if (! $cf7_form_id && function_exists('scy_cf7_default_form_id')) {
    $cf7_form_id = scy_cf7_default_form_id();
}

$cf7_form_id = absint($cf7_form_id);

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'contact';

$bg_style = $bg_image
    ? ' style="background-image: url(\'' . esc_url($bg_image) . '\');"'
    : '';
?>
<section class="contact contact-block" id="<?php echo esc_attr($section_id); ?>">
    <div class="contact-bg" aria-hidden="true"<?php echo $bg_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_url().
                                                ?>></div>

    <div class="container-1440 contact-inner">
        <div class="row gx-5 gy-4">

            <!-- Intro -->
            <div class="col-lg-4 contact-intro">
                <span class="contact-label"><?php echo esc_html($label); ?></span>
                <h2 class="contact-title"><?php echo esc_html($title); ?></h2>
                <?php if ($text) : ?>
                    <p class="contact-text"><?php echo esc_html($text); ?></p>
                <?php endif; ?>
            </div>

            <!-- Form -->
            <div class="col-lg-8 contact-form-col">
                <?php
                if (! shortcode_exists('contact-form-7')) {
                    if (! empty($is_preview) || current_user_can('activate_plugins')) {
                        echo '<p class="cform-notice">' . esc_html__('Contact Form 7 is not active. Activate the plugin to show the contact form here.', 'redapple') . '</p>';
                    }
                } elseif (! $cf7_form_id) {
                    if (! empty($is_preview) || current_user_can('edit_posts')) {
                        echo '<p class="cform-notice">' . esc_html__('No contact form selected yet. Pick one in this block\'s "Contact Form" setting.', 'redapple') . '</p>';
                    }
                } else {
                    echo do_shortcode('[contact-form-7 id="' . $cf7_form_id . '"]');
                }
                ?>
            </div>

        </div>
    </div>
</section>
