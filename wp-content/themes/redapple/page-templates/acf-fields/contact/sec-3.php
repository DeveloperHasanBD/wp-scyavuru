<?php

/**
 * ACF fields — Contact / Section 3 (Visit Us — address + map)
 *
 * Shown on the "Contact Sec 3" block (acf/contact-sec-3). Auto-loaded on
 * acf/init by redapple_autoload_acf_fields() in functions.php.
 *
 * Mirrors the static markup in /scyavuru/contact.html →
 * <section class="visit-section">, including the small Google-style place
 * card that floats over the map.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_contact_sec_3',
    'title'    => 'Contact — Section 3 (Visit Us / Map)',
    'fields'   => array(

        /* ---------------------------------------------------------- Intro */
        array(
            'key'       => 'field_contact_sec_3_tab_intro',
            'label'     => 'Address',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_contact_sec_3_eyebrow',
            'label'         => 'Eyebrow Label',
            'name'          => 'eyebrow',
            'type'          => 'text',
            'default_value' => 'Visit Us',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_sec_3_heading',
            'label'         => 'Heading',
            'name'          => 'heading',
            'type'          => 'text',
            'default_value' => 'Experience Scyavuru',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_contact_sec_3_address',
            'label'         => 'Address',
            'name'          => 'address',
            'type'          => 'textarea',
            'rows'          => 5,
            'new_lines'     => '',
            'instructions'  => 'Press Enter for each new line — line breaks are preserved.',
            'default_value' => "Aziende Agricole Scyavuru S.r.l.\nContrada Castellana SNC\n92016 Ribera (AG)\nSicily, Italy",
        ),

        /* ------------------------------------------------------------ Map */
        array(
            'key'       => 'field_contact_sec_3_tab_map',
            'label'     => 'Map',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_contact_sec_3_embed',
            'label'         => 'Map Embed URL',
            'name'          => 'map_embed_url',
            'type'          => 'url',
            'instructions'  => 'Google Maps embed src (must end with &output=embed or be a /maps/embed URL).',
            'default_value' => 'https://www.google.com/maps?q=Scyavuru%2C%20Ribera%2C%20AG%2C%20Italy&output=embed',
        ),

        array(
            'key'           => 'field_contact_sec_3_link',
            'label'         => 'Open in Google Maps URL',
            'name'          => 'map_link',
            'type'          => 'url',
            'instructions'  => 'Where the full-cover map link points.',
            'default_value' => 'https://www.google.com/maps/search/?api=1&query=Scyavuru%2C%20Ribera%20AG%20Italy',
            'wrapper'       => array('width' => '60'),
        ),

        array(
            'key'           => 'field_contact_sec_3_cta',
            'label'         => 'Map Button Label',
            'name'          => 'map_cta_label',
            'type'          => 'text',
            'default_value' => 'Open in Google Maps',
            'wrapper'       => array('width' => '40'),
        ),

        /* ----------------------------------------------------- Place card */
        array(
            'key'       => 'field_contact_sec_3_tab_place',
            'label'     => 'Place Card',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_contact_sec_3_show_place',
            'label'         => 'Show Place Card',
            'name'          => 'show_place_card',
            'type'          => 'true_false',
            'ui'            => 1,
            'default_value' => 1,
            'instructions'  => 'The small Google-style info card floating over the map.',
        ),

        array(
            'key'               => 'field_contact_sec_3_place_photo',
            'label'             => 'Place Photo',
            'name'              => 'place_photo',
            'type'              => 'image',
            'return_format'     => 'url',
            'preview_size'      => 'thumbnail',
            'library'           => 'all',
            'mime_types'        => 'jpg,jpeg,png,webp',
            'instructions'      => 'Chosen from the Media Library. The card renders without a photo when empty.',
            'wrapper'           => array('width' => '25'),
            'conditional_logic' => array(
                array(
                    array('field' => 'field_contact_sec_3_show_place', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),

        array(
            'key'               => 'field_contact_sec_3_place_name',
            'label'             => 'Place Name',
            'name'              => 'place_name',
            'type'              => 'text',
            'default_value'     => 'Scyavuru',
            'wrapper'           => array('width' => '25'),
            'conditional_logic' => array(
                array(
                    array('field' => 'field_contact_sec_3_show_place', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),

        array(
            'key'               => 'field_contact_sec_3_place_rating',
            'label'             => 'Rating',
            'name'              => 'place_rating',
            'type'              => 'text',
            'default_value'     => '4,8',
            'wrapper'           => array('width' => '12'),
            'conditional_logic' => array(
                array(
                    array('field' => 'field_contact_sec_3_show_place', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),

        array(
            'key'               => 'field_contact_sec_3_place_reviews',
            'label'             => 'Reviews Count',
            'name'              => 'place_reviews',
            'type'              => 'text',
            'default_value'     => '68',
            'wrapper'           => array('width' => '13'),
            'conditional_logic' => array(
                array(
                    array('field' => 'field_contact_sec_3_show_place', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),

        array(
            'key'               => 'field_contact_sec_3_place_cat',
            'label'             => 'Category',
            'name'              => 'place_category',
            'type'              => 'text',
            'default_value'     => 'Produttore di alimentari',
            'wrapper'           => array('width' => '25'),
            'conditional_logic' => array(
                array(
                    array('field' => 'field_contact_sec_3_show_place', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/contact-sec-3',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
