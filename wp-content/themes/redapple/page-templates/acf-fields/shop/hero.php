<?php

/**
 * ACF fields — Shop Page (hero + intro)
 *
 * Adds an editable "Shop Page" section to the Theme Settings options page
 * (Theme Settings → admin.php?page=theme-general-settings). The shop archive
 * template (woocommerce/archive-product.php) reads these with
 * get_field( '...', 'option' ), falling back to the same defaults if empty.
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
    'key'    => 'group_shop_page',
    'title'  => 'Shop Page',
    'fields' => array(

        array(
            'key'       => 'field_shop_page_tab',
            'label'     => 'Shop Page',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_shop_hero_title',
            'label'         => 'Hero Title',
            'name'          => 'shop_hero_title',
            'type'          => 'textarea',
            'instructions'  => 'Main heading in the shop hero. Line breaks are preserved.',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => "The Taste of Sicily,\nYours to Enjoy.",
        ),

        array(
            'key'           => 'field_shop_hero_subtitle',
            'label'         => 'Hero Subtitle',
            'name'          => 'shop_hero_subtitle',
            'type'          => 'textarea',
            'instructions'  => 'Supporting line under the hero title.',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => 'Discover our premium pistachio specialties made with passion, rooted in Sicily.',
        ),

        array(
            'key'           => 'field_shop_intro',
            'label'         => 'Intro Paragraph',
            'name'          => 'shop_intro',
            'type'          => 'textarea',
            'instructions'  => 'Introductory paragraph shown above the product grid.',
            'rows'          => 4,
            'new_lines'     => '',
            'default_value' => 'From gourmet spreads to pure nut pastes and professional specialties, every Scyavuru product is crafted with carefully selected ingredients and generations of Sicilian expertise. Explore our collection and find the perfect flavor for every occasion.',
        ),

        array(
            'key'       => 'field_tds_modal_tab',
            'label'     => 'Data Sheet Popup',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_tds_modal_heading',
            'label'         => 'Data Sheet Popup — Heading',
            'name'          => 'tds_modal_heading',
            'type'          => 'text',
            'instructions'  => 'Heading shown on the left side of the "Technical Data Sheet" popup.',
            'default_value' => 'Download Technical Data Sheet',
        ),

        array(
            'key'           => 'field_tds_modal_description',
            'label'         => 'Data Sheet Popup — Description',
            'name'          => 'tds_modal_description',
            'type'          => 'textarea',
            'instructions'  => 'Descriptive text under the popup heading. Line breaks are preserved.',
            'rows'          => 4,
            'new_lines'     => '',
            'default_value' => 'Fill in your details to receive the product technical data sheet and access complete specifications, nutritional values, certifications and packaging information.',
        ),

        array(
            'key'       => 'field_single_tab',
            'label'     => 'Product Page',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'          => 'field_single_features',
            'label'        => 'Trust Features',
            'name'         => 'single_features',
            'type'         => 'repeater',
            'instructions' => 'Icon + text list shown under "Add to Cart" on every product page. Leave empty to use the built-in defaults.',
            'layout'       => 'table',
            'button_label' => 'Add Feature',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_feat_icon',
                    'label'         => 'Icon',
                    'name'          => 'feat_icon',
                    'type'          => 'image',
                    'return_format' => 'url',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '30'),
                ),
                array(
                    'key'     => 'field_feat_text',
                    'label'   => 'Text',
                    'name'    => 'feat_text',
                    'type'    => 'text',
                    'wrapper' => array('width' => '70'),
                ),
            ),
        ),

        array(
            'key'           => 'field_single_payment_image',
            'label'         => 'Payment Methods Image',
            'name'          => 'single_payment_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'instructions'  => 'Shown under the trust features on every product page. Leave empty for the default graphic.',
            'library'       => 'all',
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'options_page',
                'operator' => '==',
                'value'    => 'theme-general-settings',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
