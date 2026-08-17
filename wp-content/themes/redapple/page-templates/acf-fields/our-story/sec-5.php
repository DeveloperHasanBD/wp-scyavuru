<?php

/**
 * ACF fields — Our Story / Section 5 (Our Story)
 *
 * Shown on the "Our Story Sec 5" block (acf/our-story-sec-5). Mirrors
 * <section class="our-story"> in /scyavuru/our-story.html, which holds three
 * sub-blocks under one separator: the milestone timeline, the photo strip and
 * the two call-to-action cards.
 *
 * Each is a repeater, so milestones, photographs and cards can be added or
 * removed without touching the template. Every image is a Media Library item.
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
    'key'    => 'group_story_sec_5',
    'title'  => 'Our Story — Section 5 (Timeline, Gallery & Cards)',
    'fields' => array(

        /* ---------------------------------------------------------- Intro */

        array(
            'key'       => 'field_story_sec_5_tab_intro',
            'label'     => 'Intro',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_story_sec_5_sep',
            'label'         => 'Section Separator',
            'name'          => 'separator_label',
            'type'          => 'text',
            'default_value' => 'Our Story',
            'instructions'  => 'The label sitting on the ruled line above the section. Leave empty to hide the line.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_story_sec_5_heading',
            'label'         => 'Heading',
            'name'          => 'heading',
            'type'          => 'text',
            'default_value' => 'Deep Roots. A Vision for the Future.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'       => 'field_story_sec_5_lead',
            'label'     => 'Intro Paragraph',
            'name'      => 'lead',
            'type'      => 'textarea',
            'rows'      => 3,
            'new_lines' => '',
        ),

        /* ------------------------------------------------------- Timeline */

        array(
            'key'       => 'field_story_sec_5_tab_timeline',
            'label'     => 'Timeline',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'          => 'field_story_timeline',
            'label'        => 'Milestones',
            'name'         => 'timeline',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Milestone',
            'instructions' => 'One row per milestone, left to right.',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_story_tl_icon',
                    'label'         => 'Icon',
                    'name'          => 'icon',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '20'),
                ),
                array(
                    'key'     => 'field_story_tl_year',
                    'label'   => 'Year',
                    'name'    => 'year',
                    'type'    => 'text',
                    'wrapper' => array('width' => '20'),
                ),
                array(
                    'key'     => 'field_story_tl_caption',
                    'label'   => 'Caption',
                    'name'    => 'caption',
                    'type'    => 'text',
                    'wrapper' => array('width' => '60'),
                ),
            ),
        ),

        /* -------------------------------------------------------- Gallery */

        array(
            'key'       => 'field_story_sec_5_tab_gallery',
            'label'     => 'Gallery',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'          => 'field_story_gallery',
            'label'        => 'Photographs',
            'name'         => 'gallery',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Photograph',
            'instructions' => 'The strip of photos under the timeline.',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_story_gallery_image',
                    'label'         => 'Image',
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '30'),
                ),
                array(
                    'key'          => 'field_story_gallery_caption',
                    'label'        => 'Description',
                    'name'         => 'caption',
                    'type'         => 'text',
                    'instructions' => 'Used as the image\'s alt text.',
                    'wrapper'      => array('width' => '70'),
                ),
            ),
        ),

        /* ---------------------------------------------------------- Cards */

        array(
            'key'       => 'field_story_sec_5_tab_cards',
            'label'     => 'Cards',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'          => 'field_story_cards',
            'label'        => 'Cards',
            'name'         => 'cards',
            'type'         => 'repeater',
            'layout'       => 'block',
            'button_label' => 'Add Card',
            'instructions' => 'The large call-to-action cards at the foot of the section.',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_story_card_image',
                    'label'         => 'Background Photo',
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'medium',
                    'library'       => 'all',
                    'wrapper'       => array('width' => '30'),
                ),
                array(
                    'key'     => 'field_story_card_title',
                    'label'   => 'Title',
                    'name'    => 'title',
                    'type'    => 'text',
                    'wrapper' => array('width' => '70'),
                ),
                array(
                    'key'       => 'field_story_card_text',
                    'label'     => 'Copy',
                    'name'      => 'text',
                    'type'      => 'textarea',
                    'rows'      => 4,
                    'new_lines' => '',
                ),
                array(
                    'key'          => 'field_story_card_btn_label',
                    'label'        => 'Button Label',
                    'name'         => 'button_label',
                    'type'         => 'text',
                    'instructions' => 'Leave empty to hide the button.',
                    'wrapper'      => array('width' => '40'),
                ),
                array(
                    'key'           => 'field_story_card_btn_link',
                    'label'         => 'Button Link',
                    'name'          => 'button_link',
                    'type'          => 'link',
                    'return_format' => 'array',
                    'instructions'  => 'A page, or a file from the Media Library.',
                    'wrapper'       => array('width' => '60'),
                ),
            ),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'block',
                'operator' => '==',
                'value'    => 'acf/our-story-sec-5',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
