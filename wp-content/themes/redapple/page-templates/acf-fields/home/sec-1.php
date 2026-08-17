<?php

/**
 * ACF fields — Home / Section 1 (Hero background slider)
 *
 * Shown on the "Home Sec 1" block (acf/home-sec-1). Auto-loaded on acf/init
 * by redapple_autoload_acf_fields() in functions.php.
 *
 * Each slide has its own title, subtitle, background image and optional video.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_home_sec_1',
    'title'    => 'Home — Section 1 (Hero Slider)',
    'fields'   => array(

        array(
            'key'          => 'field_home_sec_1_slides',
            'label'        => 'Slides',
            'name'         => 'hero_slides',
            'type'         => 'repeater',
            'instructions' => 'Each slide has its own title, subtitle, background image and optional background video.',
            'min'          => 1,
            'layout'       => 'row',
            'button_label' => 'Add Slide',
            'sub_fields'   => array(

                array(
                    'key'           => 'field_home_sec_1_slide_title',
                    'label'         => 'Title',
                    'name'          => 'slide_title',
                    'type'          => 'text',
                    'default_value' => 'The Essence of Sicily',
                    'wrapper'       => array('width' => '50'),
                ),

                array(
                    'key'           => 'field_home_sec_1_slide_subtitle',
                    'label'         => 'Subtitle',
                    'name'          => 'slide_subtitle',
                    'type'          => 'textarea',
                    'rows'          => 3,
                    'new_lines'     => '',
                    'default_value' => 'Gourmet nut spreads crafted from carefully selected ingredients and slow-processed to preserve their authentic flavor, texture and character.',
                    'wrapper'       => array('width' => '50'),
                ),

                array(
                    'key'           => 'field_home_sec_1_slide_image',
                    'label'         => 'Background Image',
                    'name'          => 'slide_image',
                    'type'          => 'image',
                    'return_format' => 'url',
                    'preview_size'  => 'medium',
                    'library'       => 'all',
                    'mime_types'    => 'jpg,jpeg,png,webp',
                    'instructions'  => 'Shown immediately as the slide background (also used as the video poster).',
                    'wrapper'       => array('width' => '50'),
                ),

                array(
                    'key'           => 'field_home_sec_1_slide_video',
                    'label'         => 'Background Video (optional)',
                    'name'          => 'slide_video',
                    'type'          => 'file',
                    'return_format' => 'url',
                    'library'       => 'all',
                    'mime_types'    => 'mp4,webm',
                    'instructions'  => 'Optional .mp4/.webm that fades in and plays once buffered.',
                    'wrapper'       => array('width' => '50'),
                ),
            ),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/home-sec-1',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
