<?php

/**
 * ACF fields — Contact (dark banner variant)
 *
 * Shown on the "Contact Dark" block (acf/contact-dark). Auto-loaded on acf/init
 * by redapple_autoload_acf_fields() in functions.php.
 *
 * Mirrors the static markup in /scyavuru/collections.html →
 * <section class="contact">: the full-bleed dark band with the intro on the
 * left and the form on the right. The same section appears on the home page,
 * which is why this lives under contact/ rather than being tied to one page.
 *
 * The form itself is a Contact Form 7 form — the same one the light contact
 * section uses — restyled for the dark background by CSS, so there is only one
 * set of fields to maintain.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_contact_dark',
    'title'    => 'Contact — Dark Banner',
    'fields'   => array(

        array(
            'key'           => 'field_contact_dark_bg',
            'label'         => 'Background Image',
            'name'          => 'bg_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
            'instructions'  => 'Photo behind the dark band. The section renders on a plain dark background until one is chosen.',
        ),

        array(
            'key'           => 'field_contact_dark_label',
            'label'         => 'Eyebrow Label',
            'name'          => 'label',
            'type'          => 'text',
            'default_value' => 'Contact Us',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_dark_title',
            'label'         => 'Heading',
            'name'          => 'title',
            'type'          => 'text',
            'default_value' => "We're Here to Help",
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_dark_text',
            'label'         => 'Intro Paragraph',
            'name'          => 'text',
            'type'          => 'textarea',
            'rows'          => 4,
            'new_lines'     => '',
            'default_value' => 'Have a question, a custom project, or would you like to learn more about our products? Complete the form below and a member of our team will get back to you as soon as possible.',
        ),

        array(
            'key'           => 'field_contact_dark_cf7',
            'label'         => 'Contact Form',
            'name'          => 'cf7_form_id',
            'type'          => 'select',
            'instructions'  => 'Pick the Contact Form 7 form to show. Fields, labels, subject options and the notification email are all edited in Contact → Contact Forms. Leave empty to use the theme default.',
            'choices'       => array(),
            'allow_null'    => 1,
            'ui'            => 1,
            'return_format' => 'value',
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/contact-dark',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));

if (! function_exists('scy_contact_dark_load_cf7_choices')) {
    /**
     * Fill the "Contact Form" dropdown with the site's Contact Form 7 forms.
     *
     * @param array $field The ACF field.
     * @return array
     */
    function scy_contact_dark_load_cf7_choices($field)
    {
        $field['choices'] = function_exists('scy_cf7_get_forms') ? scy_cf7_get_forms() : array();

        if (empty($field['choices'])) {
            $field['instructions'] = 'No Contact Form 7 forms found. Create one under Contact → Contact Forms first.';
        }

        return $field;
    }
}

add_filter('acf/load_field/key=field_contact_dark_cf7', 'scy_contact_dark_load_cf7_choices');
