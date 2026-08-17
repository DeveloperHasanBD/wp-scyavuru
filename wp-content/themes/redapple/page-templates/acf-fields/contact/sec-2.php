<?php

/**
 * ACF fields — Contact / Section 2 (Contact Us — intro + Contact Form 7)
 *
 * Shown on the "Contact Sec 2" block (acf/contact-sec-2). Auto-loaded on
 * acf/init by redapple_autoload_acf_fields() in functions.php.
 *
 * Mirrors the static markup in /scyavuru/contact.html →
 * <section class="contact-section">. The left column (eyebrow, heading, intro)
 * is edited here; the form itself is authored in Contact Form 7 and simply
 * picked from the dropdown below.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_contact_sec_2',
    'title'    => 'Contact — Section 2 (Contact Us / Form)',
    'fields'   => array(

        array(
            'key'           => 'field_contact_sec_2_eyebrow',
            'label'         => 'Eyebrow Label',
            'name'          => 'eyebrow',
            'type'          => 'text',
            'default_value' => 'Contact Us',
            'instructions'  => 'Small uppercase label with the trailing rule.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_sec_2_heading',
            'label'         => 'Heading',
            'name'          => 'heading',
            'type'          => 'text',
            'default_value' => "We're Here to Help",
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_sec_2_intro',
            'label'         => 'Intro Paragraph',
            'name'          => 'intro',
            'type'          => 'textarea',
            'rows'          => 4,
            'new_lines'     => '',
            'default_value' => 'Have a question, a custom project, or would you like to learn more about our products? Complete the form below and a member of our team will get back to you as soon as possible.',
        ),

        array(
            'key'           => 'field_contact_sec_2_cf7',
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
                'value'    => 'acf/contact-sec-2',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));

if (! function_exists('scy_contact_sec_2_load_cf7_choices')) {
    /**
     * Fill the "Contact Form" dropdown with the site's Contact Form 7 forms.
     *
     * Loaded at render time rather than baked into the field group, so newly
     * created forms show up without touching this file.
     *
     * @param array $field The ACF field.
     * @return array
     */
    function scy_contact_sec_2_load_cf7_choices($field)
    {
        $field['choices'] = function_exists('scy_cf7_get_forms') ? scy_cf7_get_forms() : array();

        if (empty($field['choices'])) {
            $field['instructions'] = 'No Contact Form 7 forms found. Create one under Contact → Contact Forms first.';
        }

        return $field;
    }
}

add_filter('acf/load_field/key=field_contact_sec_2_cf7', 'scy_contact_sec_2_load_cf7_choices');
