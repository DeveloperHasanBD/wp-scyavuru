<?php

/**
 * Block: Contact — Section 2 (Contact Us — intro + Contact Form 7)
 *
 * The left column comes from the ACF field group in
 * page-templates/acf-fields/contact/sec-2.php; the form itself is a Contact
 * Form 7 form, so fields, validation, messages and the notification email are
 * all managed under Contact → Contact Forms.
 *
 * The CF7 template ships the design's own markup (.cform-grid / .cform-cell /
 * .cselect / .cform-consent), and inc/contact-form.php stops CF7 running
 * wpautop() over it.
 *
 * The subject dropdown is upgraded by assets/js/scy-forms.js — shared with the
 * collection landing pages, which render the same form — so no script is
 * inlined here.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$eyebrow = get_field('eyebrow');
$heading = get_field('heading');
$intro   = get_field('intro');

$cf7_form_id = get_field('cf7_form_id');

// ---------------------------------------------------------------- Fallbacks.
if (! $eyebrow) {
    $eyebrow = 'Contact Us';
}
if (! $heading) {
    $heading = "We're Here to Help";
}
if (! $intro) {
    $intro = 'Have a question, a custom project, or would you like to learn more about our products? Complete the form below and a member of our team will get back to you as soon as possible.';
}
if (! $cf7_form_id && function_exists('scy_cf7_default_form_id')) {
    $cf7_form_id = scy_cf7_default_form_id();
}

$cf7_form_id = absint($cf7_form_id);

// Unique suffix so two contact blocks on one page never collide.
$uid = ! empty($block['id']) ? sanitize_html_class($block['id']) : uniqid('cf');

// Allow the editor's "HTML anchor" setting to override the default id.
$section_id = ! empty($block['anchor']) ? $block['anchor'] : 'contact';
?>
<section class="contact-section" id="<?php echo esc_attr($section_id); ?>">
    <div class="container-1440">
        <div class="contact-layout">

            <!-- Left: intro -->
            <div class="contact-info">
                <?php if ($eyebrow) : ?>
                    <h3 class="c-eyebrow"><?php echo esc_html($eyebrow); ?></h3>
                <?php endif; ?>
                <h2><?php echo esc_html($heading); ?></h2>
                <?php if ($intro) : ?>
                    <p><?php echo esc_html($intro); ?></p>
                <?php endif; ?>
            </div>

            <!-- Right: Contact Form 7 -->
            <div class="contact-form-wrap" id="contactForm-<?php echo esc_attr($uid); ?>">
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
