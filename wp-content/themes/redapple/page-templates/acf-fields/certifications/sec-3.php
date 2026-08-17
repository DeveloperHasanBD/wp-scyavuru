<?php

/**
 * ACF fields — Certifications / Section 3 (Our Certifications)
 *
 * Shown on the "Certifications Sec 3" block (acf/certifications-sec-3).
 * Mirrors <section class="certs"> in /scyavuru/certificazioni.html: a grid of
 * certificate cards, each with a logo, a description, a list of details and a
 * download button.
 *
 * The cards are a repeater and the details inside each card are a nested
 * repeater, so a certificate can carry however many rows it needs
 * (Issued / Valid Until / Version in the design) without the template
 * hard-coding any of them.
 *
 * Every logo is a Media Library attachment.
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
    'key'    => 'group_cert_sec_3',
    'title'  => 'Certifications — Section 3 (Certificate Cards)',
    'fields' => array(

        array(
            'key'           => 'field_cert_sec_3_sep',
            'label'         => 'Section Separator',
            'name'          => 'separator_label',
            'type'          => 'text',
            'default_value' => 'Our Certifications',
            'instructions'  => 'The label sitting on the ruled line above the cards. Leave empty to hide the line.',
        ),

        array(
            'key'          => 'field_cert_sec_3_cards',
            'label'        => 'Certificates',
            'name'         => 'cards',
            'type'         => 'repeater',
            'layout'       => 'block',
            'button_label' => 'Add Certificate',
            'instructions' => 'One card per certificate. Three per row on desktop.',
            'sub_fields'   => array(

                array(
                    'key'           => 'field_cert_card_logo',
                    'label'         => 'Logo',
                    'name'          => 'logo',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'instructions'  => 'SVG or PNG from the Media Library.',
                    'wrapper'       => array('width' => '30'),
                ),

                array(
                    'key'          => 'field_cert_card_name',
                    'label'        => 'Certificate Name',
                    'name'         => 'name',
                    'type'         => 'text',
                    'instructions' => 'Used as the logo\'s alt text.',
                    'wrapper'      => array('width' => '70'),
                ),

                array(
                    'key'       => 'field_cert_card_text',
                    'label'     => 'Description',
                    'name'      => 'text',
                    'type'      => 'textarea',
                    'rows'      => 3,
                    'new_lines' => '',
                ),

                array(
                    'key'          => 'field_cert_card_meta',
                    'label'        => 'Details',
                    'name'         => 'meta',
                    'type'         => 'repeater',
                    'layout'       => 'table',
                    'button_label' => 'Add Detail',
                    'instructions' => 'Label / value pairs listed under the description — "Issued", "Valid Until", "Version" in the design.',
                    'sub_fields'   => array(
                        array(
                            'key'     => 'field_cert_meta_label',
                            'label'   => 'Label',
                            'name'    => 'label',
                            'type'    => 'text',
                            'wrapper' => array('width' => '40'),
                        ),
                        array(
                            'key'     => 'field_cert_meta_value',
                            'label'   => 'Value',
                            'name'    => 'value',
                            'type'    => 'text',
                            'wrapper' => array('width' => '60'),
                        ),
                    ),
                ),

                array(
                    'key'           => 'field_cert_card_file',
                    'label'         => 'Certificate File',
                    'name'          => 'file',
                    'type'          => 'file',
                    'return_format' => 'array',
                    'library'       => 'all',
                    'instructions'  => 'The PDF the button downloads. Leave empty to hide the button.',
                    'wrapper'       => array('width' => '50'),
                ),

                array(
                    'key'           => 'field_cert_card_button',
                    'label'         => 'Button Label',
                    'name'          => 'button_label',
                    'type'          => 'text',
                    'default_value' => 'Download Certificate',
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
                'value'    => 'acf/certifications-sec-3',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
