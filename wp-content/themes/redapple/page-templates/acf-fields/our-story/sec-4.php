<?php

/**
 * ACF fields — Our Story / Section 4 (Certifications)
 *
 * Shown on the "Our Story Sec 4" block (acf/our-story-sec-4). Mirrors
 * <section class="certifications cert-history"> in /scyavuru/our-story.html:
 * copy and certification logos on the left, the laboratory photo on the right.
 *
 * Auto-loaded on acf/init by redapple_autoload_acf_fields() in functions.php.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'    => 'group_story_sec_4',
    'title'  => 'Our Story — Section 4 (Certifications)',
    'fields' => array(

        array(
            'key'           => 'field_story_sec_4_sep',
            'label'         => 'Section Separator',
            'name'          => 'separator_label',
            'type'          => 'text',
            'default_value' => 'Certifications',
            'instructions'  => 'The label sitting on the ruled line above the section. Leave empty to hide the line.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_4_image',
            'label'         => 'Photograph',
            'name'          => 'image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'instructions'  => 'Shown beside the copy.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_4_title',
            'label'         => 'Heading',
            'name'          => 'title',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => "Certified quality from\nfarm to table",
            'instructions'  => 'Line breaks are kept.',
        ),

        array(
            'key'       => 'field_story_sec_4_text',
            'label'     => 'Copy',
            'name'      => 'text',
            'type'      => 'textarea',
            'rows'      => 5,
            'new_lines' => '',
        ),

        array(
            'key'          => 'field_story_cert_logos',
            'label'        => 'Certification Logos',
            'name'         => 'logos',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Logo',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_story_cert_logo_image',
                    'label'         => 'Logo',
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '30'),
                ),
                array(
                    'key'          => 'field_story_cert_logo_name',
                    'label'        => 'Name',
                    'name'         => 'name',
                    'type'         => 'text',
                    'instructions' => 'Used as the logo\'s alt text.',
                    'wrapper'      => array('width' => '70'),
                ),
            ),
        ),

        array(
            'key'           => 'field_story_sec_4_btn_label',
            'label'         => 'Button Label',
            'name'          => 'button_label',
            'type'          => 'text',
            'default_value' => 'Read more',
            'instructions'  => 'Leave empty to hide the button.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_4_btn_link',
            'label'         => 'Button Link',
            'name'          => 'button_link',
            'type'          => 'link',
            'return_format' => 'array',
            'wrapper'       => array('width' => '50'),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/our-story-sec-4',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
