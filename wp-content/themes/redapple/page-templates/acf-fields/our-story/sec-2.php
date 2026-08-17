<?php

/**
 * ACF fields — Our Story / Section 2 (Our Production)
 *
 * Shown on the "Our Story Sec 2" block (acf/our-story-sec-2). Mirrors
 * <section class="production"> in /scyavuru/our-story.html, which holds two
 * sub-blocks under one separator:
 *
 *   1. The facilities slider — one slide per production site.
 *   2. Global presence — copy, three statistics, the world map and its legend.
 *
 * Every photograph, icon and map is a Media Library attachment; a sub-block
 * with nothing filled in simply does not render.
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
    'key'    => 'group_story_sec_2',
    'title'  => 'Our Story — Section 2 (Our Production)',
    'fields' => array(

        /* ---------------------------------------------------- Facilities */

        array(
            'key'       => 'field_story_sec_2_tab_facilities',
            'label'     => 'Facilities',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_story_sec_2_sep',
            'label'         => 'Section Separator',
            'name'          => 'separator_label',
            'type'          => 'text',
            'default_value' => 'Our Production',
            'instructions'  => 'The label sitting on the ruled line above the section. Leave empty to hide the line.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_2_heading',
            'label'         => 'Heading',
            'name'          => 'heading',
            'type'          => 'text',
            'default_value' => 'Two Facilities, One Commitment to Quality.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'       => 'field_story_sec_2_lead',
            'label'     => 'Intro Paragraph',
            'name'      => 'lead',
            'type'      => 'textarea',
            'rows'      => 3,
            'new_lines' => '',
        ),

        array(
            'key'          => 'field_story_facilities',
            'label'        => 'Facilities',
            'name'         => 'facilities',
            'type'         => 'repeater',
            'layout'       => 'block',
            'button_label' => 'Add Facility',
            'instructions' => 'One slide per production site. The arrows appear once there is more than one.',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_story_facility_image',
                    'label'         => 'Photograph',
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'medium',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '30'),
                ),
                array(
                    'key'     => 'field_story_facility_title',
                    'label'   => 'Title',
                    'name'    => 'title',
                    'type'    => 'text',
                    'wrapper' => array('width' => '70'),
                ),
                array(
                    'key'          => 'field_story_facility_text',
                    'label'        => 'Copy',
                    'name'         => 'text',
                    'type'         => 'textarea',
                    'rows'         => 6,
                    'new_lines'    => '',
                    'instructions' => 'Blank lines start a new paragraph.',
                ),
            ),
        ),

        /* ----------------------------------------------- Global presence */

        array(
            'key'       => 'field_story_sec_2_tab_global',
            'label'     => 'Global Presence',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_story_gp_title',
            'label'         => 'Heading',
            'name'          => 'gp_title',
            'type'          => 'text',
            'default_value' => 'Sicilian Excellence, Shared with the World',
            'instructions'  => 'Leave empty to hide this whole sub-section.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_gp_map',
            'label'         => 'Map',
            'name'          => 'gp_map',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'       => 'field_story_gp_text',
            'label'     => 'Copy',
            'name'      => 'gp_text',
            'type'      => 'textarea',
            'rows'      => 3,
            'new_lines' => '',
        ),

        array(
            'key'          => 'field_story_gp_stats',
            'label'        => 'Statistics',
            'name'         => 'gp_stats',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Statistic',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_story_gp_stat_icon',
                    'label'         => 'Icon',
                    'name'          => 'icon',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '20'),
                ),
                array(
                    'key'     => 'field_story_gp_stat_number',
                    'label'   => 'Figure',
                    'name'    => 'number',
                    'type'    => 'text',
                    'wrapper' => array('width' => '30'),
                ),
                array(
                    'key'     => 'field_story_gp_stat_label',
                    'label'   => 'Label',
                    'name'    => 'label',
                    'type'    => 'text',
                    'wrapper' => array('width' => '50'),
                ),
            ),
        ),

        array(
            'key'          => 'field_story_gp_legend',
            'label'        => 'Map Legend',
            'name'         => 'gp_legend',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Legend Item',
            'instructions' => 'The coloured dots printed under the map.',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_story_gp_legend_color',
                    'label'         => 'Colour',
                    'name'          => 'color',
                    'type'          => 'color_picker',
                    'default_value' => '#6d5c3c',
                    'wrapper'       => array('width' => '30'),
                ),
                array(
                    'key'     => 'field_story_gp_legend_label',
                    'label'   => 'Label',
                    'name'    => 'label',
                    'type'    => 'text',
                    'wrapper' => array('width' => '70'),
                ),
            ),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/our-story-sec-2',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
