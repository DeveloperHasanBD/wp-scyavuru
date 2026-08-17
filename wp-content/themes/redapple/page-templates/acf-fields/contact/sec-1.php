<?php

/**
 * ACF fields — Contact / Section 1 (Top banner)
 *
 * Shown on the "Contact Sec 1" block (acf/contact-sec-1). Auto-loaded on
 * acf/init by redapple_autoload_acf_fields() in functions.php.
 *
 * Mirrors the static markup in /scyavuru/contact.html → <section class="page-banner">.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_contact_sec_1',
    'title'    => 'Contact — Section 1 (Top Banner)',
    'fields'   => array(

        array(
            'key'           => 'field_contact_sec_1_image',
            'label'         => 'Background Image',
            'name'          => 'banner_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
            'instructions'  => 'Full-bleed banner photo, chosen from the Media Library. Required — the banner renders on a plain dark background until one is set.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_sec_1_crumb',
            'label'         => 'Breadcrumb Label',
            'name'          => 'crumb_label',
            'type'          => 'text',
            'default_value' => 'Contact',
            'instructions'  => 'Last breadcrumb item. Leave empty to use the page title.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_sec_1_title',
            'label'         => 'Title',
            'name'          => 'banner_title',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => "Let's create something extraordinary together",
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_sec_1_subtitle',
            'label'         => 'Subtitle',
            'name'          => 'banner_subtitle',
            'type'          => 'textarea',
            'rows'          => 3,
            'new_lines'     => '',
            'default_value' => "Whether you're looking for premium gourmet products, private label solutions or distribution opportunities, our team is ready to help.",
            'wrapper'       => array('width' => '50'),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/contact-sec-1',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
