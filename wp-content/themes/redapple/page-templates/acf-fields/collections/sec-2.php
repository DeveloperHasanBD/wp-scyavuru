<?php

/**
 * ACF fields — Collections / Section 2 (Intro + collections list)
 *
 * Shown on the "Collections Sec 2" block (acf/collections-sec-2). Auto-loaded
 * on acf/init by redapple_autoload_acf_fields() in functions.php.
 *
 * Mirrors the static markup in /scyavuru/collections.html →
 * <section class="coll-intro-section"> and <section class="coll-section">.
 *
 * Only the intro copy is edited here. The alternating image / copy rows are
 * built from the collection terms themselves (Products → By Collection), so
 * adding a collection or reordering one updates this page and every
 * /collection/<slug>/ archive at the same time.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_collections_sec_2',
    'title'    => 'Collections — Section 2 (Intro + List)',
    'fields'   => array(

        array(
            'key'           => 'field_collections_sec_2_eyebrow',
            'label'         => 'Eyebrow Label',
            'name'          => 'intro_eyebrow',
            'type'          => 'text',
            'default_value' => 'Our Collections',
            'instructions'  => 'Centred label with a rule either side.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_collections_sec_2_title',
            'label'         => 'Intro Title',
            'name'          => 'intro_title',
            'type'          => 'text',
            'default_value' => 'Four Collections. One Philosophy.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_collections_sec_2_text',
            'label'         => 'Intro Paragraph',
            'name'          => 'intro_text',
            'type'          => 'textarea',
            'rows'          => 4,
            'new_lines'     => '',
            'default_value' => "Whether you're looking for gourmet indulgence, professional performance or natural purity, each Scyavuru collection reflects our commitment to premium ingredients, authentic Sicilian craftsmanship and exceptional quality.",
        ),

        array(
            'key'           => 'field_collections_sec_2_show_list',
            'label'         => 'Show the collections list',
            'name'          => 'show_list',
            'type'          => 'true_false',
            'ui'            => 1,
            'default_value' => 1,
            'instructions'  => 'The alternating image / copy rows. Each row — its image, number, title, text and button — is edited on the collection itself under Products → By Collection.',
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/collections-sec-2',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
