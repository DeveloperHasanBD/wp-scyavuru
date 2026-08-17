<?php

/**
 * ACF fields — Our Story / Section 1 (Top banner)
 *
 * Shown on the "Our Story Sec 1" block (acf/our-story-sec-1). Mirrors the
 * static markup in /scyavuru/our-story.html → <section class="page-banner">.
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
    'key'    => 'group_story_sec_1',
    'title'  => 'Our Story — Section 1 (Top Banner)',
    'fields' => array(

        array(
            'key'           => 'field_story_sec_1_image',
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
            'key'           => 'field_story_sec_1_crumb',
            'label'         => 'Breadcrumb Label',
            'name'          => 'crumb_label',
            'type'          => 'text',
            'default_value' => 'Company',
            'instructions'  => 'Last breadcrumb item. Leave empty to use the page title.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_1_title',
            'label'         => 'Title',
            'name'          => 'banner_title',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => 'Three Generations of Sicilian Excellence',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_1_subtitle',
            'label'         => 'Subtitle',
            'name'          => 'banner_subtitle',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => 'A story shaped by family, heritage, and passion—continuously evolving since 1980.',
            'wrapper'       => array('width' => '50'),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/our-story-sec-1',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
