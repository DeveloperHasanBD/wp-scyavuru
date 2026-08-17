<?php

/**
 * ACF fields — "collection" product taxonomy (term meta)
 *
 * Shown on every Products → By Collection term edit screen. Auto-loaded on
 * acf/init by redapple_autoload_acf_fields() in functions.php.
 *
 * Holds the whole per-collection landing page, ported from the static design
 * in /scyavuru/landing.html and rendered by taxonomy-collection.php:
 *
 *   Hero          → full-bleed header with the collection name.
 *   Why Choose    → the overlapping white card with four icon features.
 *   Story         → the alternating text / image blocks.
 *   Products      → carousel; the products themselves come from WooCommerce,
 *                   so only the labels are stored here.
 *   Private Label → the dark CTA banner.
 *   Contact       → intro copy + which Contact Form 7 form to show.
 *
 * The final tab, Collections List, is separate: it is this collection's row in
 * the alternating list on the COLLECTIONS page.
 *
 * Every image is a Media Library attachment — the templates never fall back to
 * a hard-coded theme file.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group(array(
    'key'      => 'group_taxonomy_collection',
    'title'    => 'Collection — Landing Page',
    'fields'   => array(

        /* ------------------------------------------------------------ Hero */
        array(
            'key'       => 'field_collection_tab_hero',
            'label'     => 'Hero',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_collection_hero_image',
            'label'         => 'Hero Image',
            'name'          => 'hero_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
            'instructions'  => 'Full-bleed background behind the collection name. The hero renders on a plain dark background until one is chosen.',
        ),

        array(
            'key'          => 'field_collection_hero_title',
            'label'        => 'Hero Title',
            'name'         => 'hero_title',
            'type'         => 'text',
            'instructions' => 'Leave empty to use the collection name.',
            'wrapper'      => array('width' => '50'),
        ),

        array(
            'key'       => 'field_collection_hero_subtitle',
            'label'     => 'Hero Subtitle',
            'name'      => 'hero_subtitle',
            'type'      => 'text',
            'wrapper'   => array('width' => '50'),
        ),

        /* ------------------------------------------------------ Why choose */
        array(
            'key'       => 'field_collection_tab_why',
            'label'     => 'Why Choose',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_collection_why_title',
            'label'         => 'Card Title',
            'name'          => 'why_title',
            'type'          => 'text',
            'default_value' => 'Why choose this collection?',
            'instructions'  => 'Leave empty to hide the whole card.',
        ),

        array(
            'key'          => 'field_collection_why_features',
            'label'        => 'Features',
            'name'         => 'why_features',
            'type'         => 'repeater',
            'instructions' => 'Shown four across on desktop.',
            'layout'       => 'table',
            'button_label' => 'Add Feature',
            'sub_fields'   => array(

                array(
                    'key'           => 'field_collection_feature_icon',
                    'label'         => 'Icon',
                    'name'          => 'feature_icon',
                    'type'          => 'image',
                    'return_format' => 'url',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'mime_types'    => 'svg,png,webp',
                    'wrapper'       => array('width' => '30'),
                ),

                array(
                    'key'          => 'field_collection_feature_label',
                    'label'        => 'Label',
                    'name'         => 'feature_label',
                    'type'         => 'textarea',
                    'rows'         => 2,
                    'new_lines'    => '',
                    'instructions' => 'Press Enter for a line break.',
                    'wrapper'      => array('width' => '70'),
                ),
            ),
        ),

        /* ----------------------------------------------------------- Story */
        array(
            'key'       => 'field_collection_tab_story',
            'label'     => 'Story',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'          => 'field_collection_story_blocks',
            'label'        => 'Story Blocks',
            'name'         => 'story_blocks',
            'type'         => 'repeater',
            'instructions' => 'Text and image side by side. Each block flips the image to the opposite side automatically.',
            'layout'       => 'block',
            'button_label' => 'Add Story Block',
            'sub_fields'   => array(

                array(
                    'key'     => 'field_collection_story_title',
                    'label'   => 'Title',
                    'name'    => 'story_title',
                    'type'    => 'text',
                    'wrapper' => array('width' => '60'),
                ),

                array(
                    'key'           => 'field_collection_story_style',
                    'label'         => 'Image Style',
                    'name'          => 'story_media_style',
                    'type'          => 'select',
                    'choices'       => array(
                        'plain'  => 'Plain (cut-out, no frame)',
                        'framed' => 'Framed (full width, rounded)',
                    ),
                    'default_value' => 'plain',
                    'wrapper'       => array('width' => '40'),
                ),

                array(
                    'key'          => 'field_collection_story_text',
                    'label'        => 'Text',
                    'name'         => 'story_text',
                    'type'         => 'textarea',
                    'rows'         => 8,
                    'new_lines'    => '',
                    'instructions' => 'Leave a blank line between paragraphs.',
                ),

                array(
                    'key'           => 'field_collection_story_image',
                    'label'         => 'Image',
                    'name'          => 'story_image',
                    'type'          => 'image',
                    'return_format' => 'url',
                    'preview_size'  => 'medium',
                    'library'       => 'all',
                    'mime_types'    => 'jpg,jpeg,png,webp',
                ),
            ),
        ),

        /* -------------------------------------------------------- Products */
        array(
            'key'       => 'field_collection_tab_products',
            'label'     => 'Products',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'          => 'field_collection_products_eyebrow',
            'label'        => 'Section Label',
            'name'         => 'products_eyebrow',
            'type'         => 'text',
            'instructions' => 'Centred label with a rule either side, e.g. "Our Gourmet Products". Leave empty to hide the whole carousel.',
            'wrapper'      => array('width' => '50'),
        ),

        array(
            'key'           => 'field_collection_products_button',
            'label'         => 'Product Button Label',
            'name'          => 'product_button_label',
            'type'          => 'text',
            'default_value' => 'View Product',
            'wrapper'       => array('width' => '25'),
        ),

        array(
            'key'           => 'field_collection_products_limit',
            'label'         => 'Maximum Products',
            'name'          => 'products_limit',
            'type'          => 'number',
            'default_value' => 12,
            'min'           => 1,
            'step'          => 1,
            'instructions'  => 'Products are pulled from this collection automatically.',
            'wrapper'       => array('width' => '25'),
        ),

        /* --------------------------------------------------- Private label */
        array(
            'key'       => 'field_collection_tab_cta',
            'label'     => 'Private Label',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_collection_cta_image',
            'label'         => 'Banner Image',
            'name'          => 'cta_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
            'instructions'  => 'Background of the dark CTA banner.',
        ),

        array(
            'key'          => 'field_collection_cta_title',
            'label'        => 'Title',
            'name'         => 'cta_title',
            'type'         => 'text',
            'instructions' => 'Leave empty to hide the whole banner.',
            'wrapper'      => array('width' => '50'),
        ),

        array(
            'key'     => 'field_collection_cta_subtitle',
            'label'   => 'Subtitle',
            'name'    => 'cta_subtitle',
            'type'    => 'text',
            'wrapper' => array('width' => '50'),
        ),

        array(
            'key'          => 'field_collection_cta_text',
            'label'        => 'Text',
            'name'         => 'cta_text',
            'type'         => 'textarea',
            'rows'         => 5,
            'new_lines'    => '',
            'instructions' => 'Leave a blank line between paragraphs.',
        ),

        /* --------------------------------------------------------- Contact */
        array(
            'key'       => 'field_collection_tab_contact',
            'label'     => 'Contact',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'          => 'field_collection_contact_eyebrow',
            'label'        => 'Eyebrow Label',
            'name'         => 'contact_eyebrow',
            'type'         => 'text',
            'instructions' => 'Leave empty to hide the whole contact section.',
            'wrapper'      => array('width' => '50'),
        ),

        array(
            'key'     => 'field_collection_contact_heading',
            'label'   => 'Heading',
            'name'    => 'contact_heading',
            'type'    => 'text',
            'wrapper' => array('width' => '50'),
        ),

        array(
            'key'       => 'field_collection_contact_intro',
            'label'     => 'Intro Paragraph',
            'name'      => 'contact_intro',
            'type'      => 'textarea',
            'rows'      => 4,
            'new_lines' => '',
        ),

        array(
            'key'           => 'field_collection_contact_cf7',
            'label'         => 'Contact Form',
            'name'          => 'contact_cf7_form_id',
            'type'          => 'select',
            'instructions'  => 'Which Contact Form 7 form to show. Fields and the notification email are edited under Contact → Contact Forms.',
            'choices'       => array(),
            'allow_null'    => 1,
            'ui'            => 1,
            'return_format' => 'value',
        ),

        /* ------------------------------------------------- Collections list */
        array(
            'key'       => 'field_collection_tab_block',
            'label'     => 'Collections List',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_collection_show_in_list',
            'label'         => 'Show in the collections list',
            'name'          => 'show_in_list',
            'type'          => 'true_false',
            'ui'            => 1,
            'default_value' => 1,
            'instructions'  => 'Include this collection in the alternating list on the COLLECTIONS page.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'               => 'field_collection_block_order',
            'label'             => 'Order',
            'name'              => 'block_order',
            'type'              => 'number',
            'default_value'     => 0,
            'min'               => 0,
            'step'              => 1,
            'instructions'      => 'Lowest first. Collections sharing a number fall back to alphabetical order.',
            'wrapper'           => array('width' => '50'),
            'conditional_logic' => array(
                array(
                    array('field' => 'field_collection_show_in_list', 'operator' => '==', 'value' => '1'),
                ),
            ),
        ),

        array(
            'key'          => 'field_collection_block_number',
            'label'        => 'Displayed Number',
            'name'         => 'block_number',
            'type'         => 'text',
            'instructions' => 'The large muted number above the title, e.g. "1.". Leave empty to number automatically.',
            'wrapper'      => array('width' => '25'),
        ),

        array(
            'key'           => 'field_collection_block_image',
            'label'         => 'List Image',
            'name'          => 'block_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
            'instructions'  => 'Square image beside the copy.',
            'wrapper'       => array('width' => '25'),
        ),

        array(
            'key'          => 'field_collection_block_title',
            'label'        => 'List Title',
            'name'         => 'block_title',
            'type'         => 'text',
            'instructions' => 'Leave empty to use the collection name.',
            'wrapper'      => array('width' => '50'),
        ),

        array(
            'key'          => 'field_collection_block_text',
            'label'        => 'List Text',
            'name'         => 'block_text',
            'type'         => 'textarea',
            'rows'         => 6,
            'new_lines'    => '',
            'instructions' => 'Leave empty to use the term description.',
        ),

        array(
            'key'          => 'field_collection_block_button_label',
            'label'        => 'Button Label',
            'name'         => 'block_button_label',
            'type'         => 'text',
            'instructions' => 'Leave empty to hide the button.',
            'wrapper'      => array('width' => '50'),
        ),

        array(
            'key'           => 'field_collection_block_button_link',
            'label'         => 'Button Link',
            'name'          => 'block_button_link',
            'type'          => 'link',
            'return_format' => 'array',
            'instructions'  => 'Leave empty to link to this collection\'s own page.',
            'wrapper'       => array('width' => '50'),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'taxonomy',
                'operator' => '==',
                'value'    => 'collection',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));

if (! function_exists('scy_collection_load_cf7_choices')) {
    /**
     * Fill the "Contact Form" dropdown with the site's Contact Form 7 forms.
     *
     * Loaded at render time rather than baked into the field group, so newly
     * created forms show up without touching this file.
     *
     * @param array $field The ACF field.
     * @return array
     */
    function scy_collection_load_cf7_choices($field)
    {
        $field['choices'] = function_exists('scy_cf7_get_forms') ? scy_cf7_get_forms() : array();

        if (empty($field['choices'])) {
            $field['instructions'] = 'No Contact Form 7 forms found. Create one under Contact → Contact Forms first.';
        }

        return $field;
    }
}

add_filter('acf/load_field/key=field_collection_contact_cf7', 'scy_collection_load_cf7_choices');
