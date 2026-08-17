<?php

/**
 * ACF fields — Home / Section 2 (Agricultural Company / Collections)
 *
 * Shown on the "Home Sec 2" block (acf/home-sec-2). Auto-loaded on acf/init
 * by redapple_autoload_acf_fields() in functions.php.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_home_sec_2',
    'title'    => 'Home — Section 2 (Collections)',
    'fields'   => array(

        array(
            'key'           => 'field_home_sec_2_title',
            'label'         => 'Section Title',
            'name'          => 'section_title',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'instructions'  => 'Press Enter for a line break (shown as two lines in the heading).',
            'default_value' => "Scyavuru Agricultural Company\nCrafting Excellence Since 1980",
        ),

        array(
            'key'           => 'field_home_sec_2_lead',
            'label'         => 'Lead Paragraph',
            'name'          => 'section_lead',
            'type'          => 'textarea',
            'rows'          => 4,
            'new_lines'     => '',
            'default_value' => 'For over eighty years, the Tortorici Tornambè family has cultivated the heart of Sicily with one mission: transforming the finest local ingredients into gourmet specialties through authentic craftsmanship that preserves their natural quality and character.',
        ),

        array(
            'key'          => 'field_home_sec_2_cards',
            'label'        => 'Collection Cards',
            'name'         => 'collections',
            'type'         => 'repeater',
            'instructions' => 'Each card has an image, a name and a "Read more" link.',
            'min'          => 1,
            'layout'       => 'block',
            'button_label' => 'Add Collection',
            'sub_fields'   => array(

                array(
                    'key'           => 'field_home_sec_2_card_image',
                    'label'         => 'Image',
                    'name'          => 'card_image',
                    'type'          => 'image',
                    'return_format' => 'url',
                    'preview_size'  => 'medium',
                    'library'       => 'all',
                    'mime_types'    => 'jpg,jpeg,png,webp',
                    'wrapper'       => array('width' => '40'),
                ),

                array(
                    'key'      => 'field_home_sec_2_card_name',
                    'label'    => 'Name',
                    'name'     => 'card_name',
                    'type'     => 'text',
                    'wrapper'  => array('width' => '30'),
                ),

                array(
                    'key'           => 'field_home_sec_2_card_link',
                    'label'         => 'Link',
                    'name'          => 'card_link',
                    'type'          => 'link',
                    'return_format' => 'array',
                    'wrapper'       => array('width' => '30'),
                ),
            ),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/home-sec-2',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
