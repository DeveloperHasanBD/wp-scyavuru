<?php

/**
 * ACF fields — Site Identity (Theme Settings → Theme General Settings)
 *
 * Everything the header and footer display that is not a menu: the two
 * logos, certification badges, contact block and social links. The
 * templates render nothing for an empty field rather than falling back to
 * bundled static artwork, so the front end always reflects real data.
 *
 * Footer link columns are WordPress menus — see the Footer – * locations
 * registered in inc/setup.php and managed at Appearance → Menus.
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
    'key'    => 'group_site_identity',
    'title'  => 'Site Identity',
    'fields' => array(

        /* ---------------- Header ---------------- */
        array(
            'key'   => 'field_si_header_tab',
            'label' => 'Header',
            'name'  => '',
            'type'  => 'tab',
        ),
        array(
            'key'           => 'field_header_logo',
            'label'         => 'Header Logo',
            'name'          => 'header_logo',
            'type'          => 'image',
            'instructions'  => 'Shown in the top navigation bar on every page.',
            'return_format' => 'array',
            'preview_size'  => 'medium',
        ),
        array(
            'key'          => 'field_logo_alt',
            'label'        => 'Logo Alt Text',
            'name'         => 'logo_alt',
            'type'         => 'text',
            'instructions' => 'Describes the logo for screen readers and search engines. Falls back to the site title.',
        ),

        /* ---------------- Footer ---------------- */
        array(
            'key'   => 'field_si_footer_tab',
            'label' => 'Footer',
            'name'  => '',
            'type'  => 'tab',
        ),
        array(
            'key'           => 'field_footer_logo',
            'label'         => 'Footer Logo',
            'name'          => 'footer_logo',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
        ),
        array(
            'key'           => 'field_footer_wordmark',
            'label'         => 'Footer Wordmark',
            'name'          => 'footer_wordmark',
            'type'          => 'image',
            'instructions'  => 'Secondary mark shown under the footer logo.',
            'return_format' => 'array',
            'preview_size'  => 'medium',
        ),
        array(
            'key'          => 'field_footer_nav_title',
            'label'        => 'Column 1 Heading',
            'name'         => 'footer_nav_title',
            'type'         => 'text',
            'instructions' => 'Heading above the "Footer – Navigation" menu.',
            'default_value' => 'Navigation',
            'wrapper'      => array('width' => '25'),
        ),
        array(
            'key'          => 'field_footer_collections_title',
            'label'        => 'Column 2 Heading',
            'name'         => 'footer_collections_title',
            'type'         => 'text',
            'instructions' => 'Heading above the "Footer – Collections" menu.',
            'default_value' => 'Collections',
            'wrapper'      => array('width' => '25'),
        ),
        array(
            'key'          => 'field_footer_shop_title',
            'label'        => 'Column 3 Heading',
            'name'         => 'footer_shop_title',
            'type'         => 'text',
            'instructions' => 'Heading above the "Footer – Shop" menu.',
            'default_value' => 'Shop',
            'wrapper'      => array('width' => '25'),
        ),
        array(
            'key'          => 'field_footer_support_title',
            'label'        => 'Column 4 Heading',
            'name'         => 'footer_support_title',
            'type'         => 'text',
            'instructions' => 'Heading above the "Footer – Support" menu.',
            'default_value' => 'Support',
            'wrapper'      => array('width' => '25'),
        ),
        array(
            'key'           => 'field_footer_certs_label',
            'label'         => 'Certifications Label',
            'name'          => 'footer_certs_label',
            'type'          => 'text',
            'default_value' => 'Quality Certified By',
        ),
        array(
            'key'          => 'field_footer_certs',
            'label'        => 'Certification Logos',
            'name'         => 'footer_certs',
            'type'         => 'repeater',
            'instructions' => 'Badges shown under the Support column. Leave empty to hide the block.',
            'layout'       => 'table',
            'button_label' => 'Add Logo',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_cert_logo',
                    'label'         => 'Logo',
                    'name'          => 'cert_logo',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                ),
            ),
        ),

        /* ---------------- Contact ---------------- */
        array(
            'key'   => 'field_si_contact_tab',
            'label' => 'Contact',
            'name'  => '',
            'type'  => 'tab',
        ),
        array(
            'key'           => 'field_contact_title',
            'label'         => 'Heading',
            'name'          => 'contact_title',
            'type'          => 'text',
            'default_value' => 'Contatti',
        ),
        array(
            'key'          => 'field_contact_address',
            'label'        => 'Address',
            'name'         => 'contact_address',
            'type'         => 'textarea',
            'instructions' => 'One line per row — line breaks are preserved.',
            'rows'         => 4,
            'new_lines'    => '',
        ),
        array(
            'key'     => 'field_contact_phone',
            'label'   => 'Phone',
            'name'    => 'contact_phone',
            'type'    => 'text',
            'wrapper' => array('width' => '50'),
        ),
        array(
            'key'     => 'field_contact_email',
            'label'   => 'Email',
            'name'    => 'contact_email',
            'type'    => 'email',
            'wrapper' => array('width' => '50'),
        ),
        array(
            'key'          => 'field_contact_hours',
            'label'        => 'Opening Hours',
            'name'         => 'contact_hours',
            'type'         => 'textarea',
            'instructions' => 'One line per row — line breaks are preserved.',
            'rows'         => 3,
            'new_lines'    => '',
        ),

        /* ---------------- Social ---------------- */
        array(
            'key'   => 'field_si_social_tab',
            'label' => 'Social',
            'name'  => '',
            'type'  => 'tab',
        ),
        array(
            'key'           => 'field_social_title',
            'label'         => 'Heading',
            'name'          => 'social_title',
            'type'          => 'text',
            'default_value' => 'Follow Us',
        ),
        array(
            'key'          => 'field_social_links',
            'label'        => 'Social Links',
            'name'         => 'social_links',
            'type'         => 'repeater',
            'instructions' => 'Leave empty to hide the block.',
            'layout'       => 'table',
            'button_label' => 'Add Link',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_social_icon',
                    'label'         => 'Icon',
                    'name'          => 'social_icon',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'wrapper'       => array('width' => '20'),
                ),
                array(
                    'key'     => 'field_social_label',
                    'label'   => 'Label',
                    'name'    => 'social_label',
                    'type'    => 'text',
                    'wrapper' => array('width' => '30'),
                ),
                array(
                    'key'     => 'field_social_url',
                    'label'   => 'URL',
                    'name'    => 'social_url',
                    'type'    => 'url',
                    'wrapper' => array('width' => '50'),
                ),
            ),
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
    'description'     => 'Logos, contact details and social links used by the header and footer.',
));
