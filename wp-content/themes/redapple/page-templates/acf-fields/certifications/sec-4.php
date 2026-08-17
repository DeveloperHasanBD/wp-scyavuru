<?php

/**
 * ACF fields — Certifications / Section 4 (Quality Process)
 *
 * Shown on the "Certifications Sec 4" block (acf/certifications-sec-4).
 * Mirrors <section class="quality"> in /scyavuru/certificazioni.html, which
 * holds three sub-blocks under one separator:
 *
 *   1. The process step row (icon + label, joined by a rule).
 *   2. Technical documents — copy, a download list and the lab photograph.
 *   3. Certified for International Markets — the world map and its copy.
 *
 * Every icon, photograph and map is a Media Library attachment, and every
 * document is a real file chosen in the editor. Any sub-block whose fields are
 * left empty simply does not render.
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
    'key'    => 'group_cert_sec_4',
    'title'  => 'Certifications — Section 4 (Quality Process)',
    'fields' => array(

        /* ------------------------------------------------- Process steps */

        array(
            'key'       => 'field_cert_sec_4_tab_steps',
            'label'     => 'Process Steps',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_cert_sec_4_sep',
            'label'         => 'Section Separator',
            'name'          => 'separator_label',
            'type'          => 'text',
            'default_value' => 'Our Quality Process',
            'instructions'  => 'The label sitting on the ruled line above the steps. Leave empty to hide the line.',
        ),

        array(
            'key'          => 'field_cert_sec_4_steps',
            'label'        => 'Steps',
            'name'         => 'steps',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Step',
            'instructions' => 'One row per step, left to right. The connecting line is drawn automatically.',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_cert_step_icon',
                    'label'         => 'Icon',
                    'name'          => 'icon',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '30'),
                ),
                array(
                    'key'          => 'field_cert_step_label',
                    'label'        => 'Label',
                    'name'         => 'label',
                    'type'         => 'textarea',
                    'rows'         => 2,
                    'new_lines'    => '',
                    'instructions' => 'Line breaks are kept, so "Ingredient / Selection" can sit on two lines.',
                    'wrapper'      => array('width' => '70'),
                ),
            ),
        ),

        /* -------------------------------------------- Technical documents */

        array(
            'key'       => 'field_cert_sec_4_tab_docs',
            'label'     => 'Technical Documents',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_cert_docs_title',
            'label'         => 'Heading',
            'name'          => 'docs_title',
            'type'          => 'text',
            'default_value' => 'Technical documents',
            'instructions'  => 'Leave empty to hide this whole sub-section.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_cert_docs_icon',
            'label'         => 'Download Icon',
            'name'          => 'download_icon',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
            'library'       => 'all',
            'instructions'  => 'Small icon at the end of every document row.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'       => 'field_cert_docs_intro',
            'label'     => 'Intro Paragraph',
            'name'      => 'docs_intro',
            'type'      => 'textarea',
            'rows'      => 4,
            'new_lines' => '',
        ),

        array(
            'key'          => 'field_cert_documents',
            'label'        => 'Documents',
            'name'         => 'documents',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Document',
            'instructions' => 'One row per downloadable file. The file type is read from the file itself unless you set it.',
            'sub_fields'   => array(
                array(
                    'key'     => 'field_cert_doc_name',
                    'label'   => 'Name',
                    'name'    => 'name',
                    'type'    => 'text',
                    'wrapper' => array('width' => '45'),
                ),
                array(
                    'key'           => 'field_cert_doc_file',
                    'label'         => 'File',
                    'name'          => 'file',
                    'type'          => 'file',
                    'return_format' => 'array',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '35'),
                ),
                array(
                    'key'          => 'field_cert_doc_type',
                    'label'        => 'Type',
                    'name'         => 'type',
                    'type'         => 'text',
                    'instructions' => 'Optional — defaults to the file\'s extension.',
                    'wrapper'      => array('width' => '20'),
                ),
            ),
        ),

        array(
            'key'           => 'field_cert_docs_media',
            'label'         => 'Photograph',
            'name'          => 'media_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'instructions'  => 'Square photo beside the document list.',
        ),

        /* ---------------------------------------------------- Markets */

        array(
            'key'       => 'field_cert_sec_4_tab_markets',
            'label'     => 'International Markets',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_cert_markets_title',
            'label'         => 'Heading',
            'name'          => 'markets_title',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => "Certified for\nInternational Markets",
            'instructions'  => 'Line breaks are kept. Leave empty to hide this whole sub-section.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_cert_markets_map',
            'label'         => 'Map',
            'name'          => 'markets_map',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'instructions'  => 'World map graphic from the Media Library.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'       => 'field_cert_markets_text',
            'label'     => 'Copy',
            'name'      => 'markets_text',
            'type'      => 'textarea',
            'rows'      => 3,
            'new_lines' => '',
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/certifications-sec-4',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
