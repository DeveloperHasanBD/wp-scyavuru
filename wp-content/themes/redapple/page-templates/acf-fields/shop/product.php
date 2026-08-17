<?php

/**
 * ACF fields — Product Page content (per product)
 *
 * Adds editable content to each WooCommerce product for the custom single
 * product template (woocommerce/single-product.php): the Product Details
 * spec table, Certifications, Nutritional Benefits and "Why You'll Love It".
 *
 * Every field is optional — the template falls back to the product's own
 * data (taxonomy terms, weight, description) when a field is left empty, so
 * products look complete out of the box and can be refined per product.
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
    'key'    => 'group_product_page_content',
    'title'  => 'Product Page Content',
    'fields' => array(

        array(
            'key'          => 'field_product_specs',
            'label'        => 'Product Details',
            'name'         => 'product_specs',
            'type'         => 'repeater',
            'instructions' => 'Rows for the "Product Details" table. Leave empty to auto-fill from the product data.',
            'layout'       => 'table',
            'button_label' => 'Add Row',
            'sub_fields'   => array(
                array(
                    'key'     => 'field_spec_label',
                    'label'   => 'Label',
                    'name'    => 'spec_label',
                    'type'    => 'text',
                    'wrapper' => array('width' => '40'),
                ),
                array(
                    'key'     => 'field_spec_value',
                    'label'   => 'Value',
                    'name'    => 'spec_value',
                    'type'    => 'text',
                    'wrapper' => array('width' => '60'),
                ),
            ),
        ),

        array(
            'key'          => 'field_certifications',
            'label'        => 'Certifications',
            'name'         => 'certifications',
            'type'         => 'textarea',
            'instructions' => 'One per line. Leave empty to use the product\'s Features terms.',
            'rows'         => 5,
            'new_lines'    => '',
        ),

        array(
            'key'          => 'field_nutritional_benefits',
            'label'        => 'Nutritional Benefits',
            'name'         => 'nutritional_benefits',
            'type'         => 'textarea',
            'instructions' => 'One per line. Leave empty to hide this section.',
            'rows'         => 6,
            'new_lines'    => '',
        ),

        array(
            'key'          => 'field_why_love_it',
            'label'        => 'Why You\'ll Love It',
            'name'         => 'why_love_it',
            'type'         => 'wysiwyg',
            'instructions' => 'Leave empty to use the product Description.',
            'tabs'         => 'all',
            'media_upload' => 0,
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'post_type',
                'operator' => '==',
                'value'    => 'product',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
