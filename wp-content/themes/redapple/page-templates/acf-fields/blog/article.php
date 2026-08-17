<?php

/**
 * ACF fields — Article (single post)
 *
 * The editing surface for a blog article. WordPress' own content editor is
 * switched off for posts (see scy_blog_disable_post_editor() in inc/blog.php)
 * and replaced by these fields, so every part of the single-article design in
 * /scyavuru/single-blog.html maps to something an editor can fill in:
 *
 *   Banner Image  → the full-bleed photo behind the article title
 *   Lead          → the large intro line under the banner
 *   Introduction  → the rich text opening paragraphs
 *   Ingredients   → repeater, one row per bullet
 *   Preparation   → repeater, one row per numbered step (title + text)
 *   Gallery       → repeater, one row per photograph in the grid
 *
 * The lists are repeaters rather than free text so the markup the design
 * depends on — <ul class="article-ing">, the numbered <li class="article-step">
 * with its bold title — is produced by the template every time, whoever writes
 * the article.
 *
 * Every image is a Media Library attachment. Nothing falls back to a file
 * inside the theme.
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
    'key'    => 'group_blog_article',
    'title'  => 'Article',
    'fields' => array(

        /* ------------------------------------------------------- Article */

        array(
            'key'       => 'field_article_tab_main',
            'label'     => 'Article',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_article_banner_image',
            'label'         => 'Banner Image',
            'name'          => 'article_banner_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
            'instructions'  => 'Full-bleed photo behind the article title. Leave empty to use the Featured Image.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'          => 'field_article_lead',
            'label'        => 'Lead',
            'name'         => 'article_lead',
            'type'         => 'textarea',
            'rows'         => 4,
            'new_lines'    => '',
            'instructions' => 'The large intro line under the banner. Leave empty to use the post excerpt.',
            'wrapper'      => array('width' => '50'),
        ),

        array(
            'key'          => 'field_article_intro',
            'label'        => 'Introduction',
            'name'         => 'article_intro',
            'type'         => 'wysiwyg',
            'tabs'         => 'all',
            'toolbar'      => 'full',
            'media_upload' => 1,
            'delay'        => 0,
            'instructions' => 'The opening paragraphs, before the ingredients. A full editor — headings, links, bold and images all work.',
        ),

        /* --------------------------------------------------- Ingredients */

        array(
            'key'       => 'field_article_tab_ingredients',
            'label'     => 'Ingredients',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_article_ingredients_title',
            'label'         => 'Section Heading',
            'name'          => 'article_ingredients_title',
            'type'          => 'text',
            'default_value' => 'Ingredients',
            'instructions'  => 'Leave empty to hide the whole section.',
        ),

        array(
            'key'          => 'field_article_ingredients',
            'label'        => 'Ingredients',
            'name'         => 'article_ingredients',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Ingredient',
            'instructions' => 'One row per bullet, in the order they should be listed.',
            'sub_fields'   => array(
                array(
                    'key'   => 'field_article_ingredient',
                    'label' => 'Ingredient',
                    'name'  => 'ingredient',
                    'type'  => 'text',
                ),
            ),
        ),

        /* --------------------------------------------------- Preparation */

        array(
            'key'       => 'field_article_tab_steps',
            'label'     => 'Preparation',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_article_steps_title',
            'label'         => 'Section Heading',
            'name'          => 'article_steps_title',
            'type'          => 'text',
            'default_value' => 'Preparation',
            'instructions'  => 'Leave empty to hide the whole section.',
        ),

        array(
            'key'          => 'field_article_steps',
            'label'        => 'Steps',
            'name'         => 'article_steps',
            'type'         => 'repeater',
            'layout'       => 'row',
            'button_label' => 'Add Step',
            'instructions' => 'One row per step. Steps are numbered automatically, so do not type "1." into the title.',
            'sub_fields'   => array(
                array(
                    'key'     => 'field_article_step_title',
                    'label'   => 'Step Title',
                    'name'    => 'step_title',
                    'type'    => 'text',
                    'wrapper' => array('width' => '35'),
                ),
                array(
                    'key'       => 'field_article_step_text',
                    'label'     => 'Step Text',
                    'name'      => 'step_text',
                    'type'      => 'textarea',
                    'rows'      => 3,
                    'new_lines' => '',
                    'wrapper'   => array('width' => '65'),
                ),
            ),
        ),

        /* ------------------------------------------------------- Gallery */

        array(
            'key'       => 'field_article_tab_gallery',
            'label'     => 'Gallery',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'          => 'field_article_gallery',
            'label'        => 'Gallery',
            'name'         => 'article_gallery',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => 'Add Image',
            'instructions' => 'Photographs shown in a grid under the article, two per row. Leave empty to hide the grid.',
            'sub_fields'   => array(
                array(
                    'key'           => 'field_article_gallery_image',
                    'label'         => 'Image',
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'library'       => 'all',
                    'mime_types'    => 'jpg,jpeg,png,webp',
                    'wrapper'       => array('width' => '30'),
                ),
                array(
                    'key'          => 'field_article_gallery_caption',
                    'label'        => 'Description',
                    'name'         => 'caption',
                    'type'         => 'text',
                    'instructions' => 'Used as the image\'s alt text. Falls back to the alt text set in the Media Library.',
                    'wrapper'      => array('width' => '70'),
                ),
            ),
        ),
    ),

    'location' => array(
        array(
            array(
                'param'    => 'post_type',
                'operator' => '==',
                'value'    => 'post',
            ),
        ),
    ),

    'menu_order'      => 0,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
