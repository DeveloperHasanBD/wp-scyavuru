<?php

/**
 * ACF fields — Certifications / Section 2 (Our Commitment to Quality)
 *
 * Shown on the "Certifications Sec 2" block (acf/certifications-sec-2).
 * Mirrors <section class="commitment"> in /scyavuru/certificazioni.html:
 * a centred section separator followed by one paragraph of copy.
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
    'key'    => 'group_cert_sec_2',
    'title'  => 'Certifications — Section 2 (Commitment)',
    'fields' => array(

        array(
            'key'           => 'field_cert_sec_2_sep',
            'label'         => 'Section Separator',
            'name'          => 'separator_label',
            'type'          => 'text',
            'default_value' => 'Our Commitment to Quality',
            'instructions'  => 'The label sitting on the ruled line above the copy. Leave empty to hide the line.',
        ),

        array(
            'key'           => 'field_cert_sec_2_text',
            'label'         => 'Copy',
            'name'          => 'commitment_text',
            'type'          => 'textarea',
            'rows'          => 7,
            'new_lines'     => '',
            'instructions'  => 'Centred introduction. Blank lines start a new paragraph.',
            'default_value' => 'Every Scyavuru product is crafted under strict quality and food safety standards, ensuring consistency, traceability and excellence from raw ingredients to the finished product. Quality is at the heart of everything we do. From carefully selected raw materials to advanced production technologies, every step of our process is monitored to guarantee products that meet the highest international standards.',
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/certifications-sec-2',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
