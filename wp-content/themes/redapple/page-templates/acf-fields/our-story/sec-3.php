<?php

/**
 * ACF fields — Our Story / Section 3 (Sustainability)
 *
 * Shown on the "Our Story Sec 3" block (acf/our-story-sec-3). Mirrors
 * <section class="eco"> in /scyavuru/our-story.html: a full-bleed banner with
 * a large watermark word behind the copy, and a row of feature cards under it.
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
    'key'    => 'group_story_sec_3',
    'title'  => 'Our Story — Section 3 (Sustainability)',
    'fields' => array(

        array(
            'key'           => 'field_story_sec_3_sep',
            'label'         => 'Section Separator',
            'name'          => 'separator_label',
            'type'          => 'text',
            'default_value' => 'Sustainability',
            'instructions'  => 'The label sitting on the ruled line above the banner. Leave empty to hide the line.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_3_bg',
            'label'         => 'Banner Background',
            'name'          => 'bg_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'instructions'  => 'Photo behind the banner copy. The banner is plain dark until one is set.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_3_watermark',
            'label'         => 'Watermark Word',
            'name'          => 'watermark',
            'type'          => 'text',
            'default_value' => 'zero.',
            'instructions'  => 'The oversized word behind the copy. Leave empty to hide it.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_3_title',
            'label'         => 'Banner Heading',
            'name'          => 'title',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => "Powered by Nature.\nDriven by Sustainability",
            'instructions'  => 'Line breaks are kept.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'       => 'field_story_sec_3_text',
            'label'     => 'Banner Copy',
            'name'      => 'text',
            'type'      => 'textarea',
            'rows'      => 5,
            'new_lines' => '',
        ),

        array(
            'key'          => 'field_story_eco_features',
            'label'        => 'Features',
            'name'         => 'features',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Feature',
            'instructions' => 'The cards below the banner, left to right.',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_story_eco_icon',
                    'label'         => 'Icon',
                    'name'          => 'icon',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '20'),
                ),
                array(
                    'key'     => 'field_story_eco_title',
                    'label'   => 'Title',
                    'name'    => 'title',
                    'type'    => 'text',
                    'wrapper' => array('width' => '30'),
                ),
                array(
                    'key'       => 'field_story_eco_desc',
                    'label'     => 'Description',
                    'name'      => 'description',
                    'type'      => 'textarea',
                    'rows'      => 3,
                    'new_lines' => '',
                    'wrapper'   => array('width' => '50'),
                ),
            ),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/our-story-sec-3',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
