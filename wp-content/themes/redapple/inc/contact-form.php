<?php

/**
 * Contact Form 7 integration
 *
 * The contact form is authored in Contact Form 7 (Contact → Contact Forms) and
 * rendered by the "Contact Sec 2" block
 * (page-templates/pages-block/contact/sec-2.php).
 *
 * This file only does the two things the theme needs on top of CF7:
 *
 *   1. Stops CF7 from running wpautop() over form templates that already carry
 *      the design's own markup, which would otherwise inject <p>/<br> tags into
 *      the CSS grid and break the layout. Detection is per-form, so the site's
 *      other CF7 forms keep their default behaviour.
 *   2. Provides helpers for listing forms (used by the block's ACF field) and
 *      for picking a sensible default form when none has been chosen yet.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

/**
 * Marker class that identifies a form template written against the theme design.
 */
if (! defined('SCY_CF7_DESIGN_MARKER')) {
    define('SCY_CF7_DESIGN_MARKER', 'cform-grid');
}

if (! function_exists('scy_cf7_get_forms')) {
    /**
     * Every Contact Form 7 form on the site.
     *
     * @return array id => title
     */
    function scy_cf7_get_forms()
    {
        if (! post_type_exists('wpcf7_contact_form')) {
            return array();
        }

        $forms = get_posts(array(
            'post_type'        => 'wpcf7_contact_form',
            'post_status'      => 'any',
            'posts_per_page'   => -1,
            'orderby'          => 'title',
            'order'            => 'ASC',
            'suppress_filters' => false,
        ));

        $choices = array();
        foreach ($forms as $form) {
            $choices[$form->ID] = $form->post_title;
        }

        return $choices;
    }
}

if (! function_exists('scy_cf7_is_design_form')) {
    /**
     * Does this form's template use the theme's own contact markup?
     *
     * @param int $form_id Contact form post ID.
     * @return bool
     */
    function scy_cf7_is_design_form($form_id)
    {
        if (! class_exists('WPCF7_ContactForm')) {
            return false;
        }

        $form = WPCF7_ContactForm::get_instance($form_id);

        if (! $form) {
            return false;
        }

        return false !== strpos((string) $form->prop('form'), SCY_CF7_DESIGN_MARKER);
    }
}

if (! function_exists('scy_cf7_default_form_id')) {
    /**
     * The form to fall back to when the block has no form selected yet.
     *
     * Prefers a form already written against the theme design, so a fresh
     * block renders the styled contact form instead of a stray CF7 default.
     *
     * @return int Form post ID, or 0 when the site has no forms.
     */
    function scy_cf7_default_form_id()
    {
        $forms = scy_cf7_get_forms();

        if (empty($forms)) {
            return 0;
        }

        foreach ($forms as $form_id => $title) {
            if (scy_cf7_is_design_form($form_id)) {
                return (int) $form_id;
            }
        }

        return (int) key($forms);
    }
}

if (! function_exists('scy_cf7_disable_autop')) {
    /**
     * Skip wpautop() for form templates that ship the theme's own markup.
     *
     * CF7 has no per-form setting for this, so the current form is inspected
     * for the design marker class. Forms built with the CF7 tag generator are
     * untouched and keep their automatic paragraphs.
     *
     * @param bool $or_not Whether CF7 should run wpautop().
     * @return bool
     */
    function scy_cf7_disable_autop($or_not)
    {
        if (! class_exists('WPCF7_ContactForm')) {
            return $or_not;
        }

        $form = WPCF7_ContactForm::get_current();

        if (! $form) {
            return $or_not;
        }

        if (false !== strpos((string) $form->prop('form'), SCY_CF7_DESIGN_MARKER)) {
            return false;
        }

        return $or_not;
    }
}

add_filter('wpcf7_autop_or_not', 'scy_cf7_disable_autop');

if (! function_exists('scy_enqueue_form_scripts')) {
    /**
     * Load the shared form enhancements.
     *
     * Turns the native <select> inside any `.cselect` wrapper into the design's
     * animated dropdown. Needed anywhere a themed CF7 form appears — the
     * contact block and the collection landing pages — so it is enqueued once
     * here instead of being inlined per template.
     */
    function scy_enqueue_form_scripts()
    {
        $rel_path = '/assets/js/scy-forms.js';
        $abs_path = get_template_directory() . $rel_path;

        if (! file_exists($abs_path)) {
            return;
        }

        wp_enqueue_script(
            'scy-forms',
            get_template_directory_uri() . $rel_path,
            array(),
            filemtime($abs_path),
            true
        );
    }
}

add_action('wp_enqueue_scripts', 'scy_enqueue_form_scripts');
