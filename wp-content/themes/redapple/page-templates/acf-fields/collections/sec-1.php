<?php

/**
 * ACF fields — Collections / Section 1 (Top banner)
 *
 * Shown on the "Collections Sec 1" block (acf/collections-sec-1). Auto-loaded
 * on acf/init by redapple_autoload_acf_fields() in functions.php.
 *
 * Mirrors the static markup in /scyavuru/collections.html →
 * <section class="page-banner">.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_collections_sec_1',
    'title'    => 'Collections — Section 1 (Top Banner)',
    'fields'   => array(

        array(
            'key'           => 'field_collections_sec_1_image',
            'label'         => 'Background Image',
            'name'          => 'banner_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
            'instructions'  => 'Full-bleed banner photo, chosen from the Media Library. The banner renders on a plain dark background until one is set.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_collections_sec_1_crumb',
            'label'         => 'Breadcrumb Label',
            'name'          => 'crumb_label',
            'type'          => 'text',
            'default_value' => 'Collections',
            'instructions'  => 'Last breadcrumb item. Leave empty to use the page title.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_collections_sec_1_title',
            'label'         => 'Title',
            'name'          => 'banner_title',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => 'Discover Our Collections',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_collections_sec_1_subtitle',
            'label'         => 'Subtitle',
            'name'          => 'banner_subtitle',
            'type'          => 'textarea',
            'rows'          => 3,
            'new_lines'     => '',
            'default_value' => 'Explore the complete Scyavuru universe through four unique collections, each designed to satisfy different lifestyles, culinary applications and market needs while preserving the authentic flavors of Sicily.',
            'wrapper'       => array('width' => '50'),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/collections-sec-1',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
