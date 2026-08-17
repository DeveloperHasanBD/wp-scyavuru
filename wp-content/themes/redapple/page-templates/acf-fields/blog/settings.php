<?php

/**
 * ACF fields — Blog Page
 *
 * Adds an editable "Blog Page" panel to the Theme Settings options page
 * (Theme Settings → admin.php?page=theme-general-settings), so the whole blog
 * listing screen — banner photo, breadcrumb, headings, labels, how many cards
 * per page and which categories show in the sidebar — is managed from the
 * admin instead of being baked into the template.
 *
 * The banner photo is a real Media Library attachment. The template never
 * falls back to a theme file: with no image selected the banner simply renders
 * on its dark base colour.
 *
 * Read by page-blog.php / page-templates/blog-listing.php through
 * scy_blog_opt() in inc/blog.php.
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
    'key'    => 'group_blog_page',
    'title'  => 'Blog Page',
    'fields' => array(

        /* ---------------------------------------------------------- Banner */

        array(
            'key'       => 'field_blog_banner_tab',
            'label'     => 'Top Banner',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_blog_banner_image',
            'label'         => 'Banner Image',
            'name'          => 'blog_banner_image',
            'type'          => 'image',
            'return_format' => 'url',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
            'instructions'  => 'Full-bleed photo behind the blog page title, chosen from the Media Library. The banner renders on a plain dark background until one is set.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_blog_crumb_label',
            'label'         => 'Breadcrumb Label',
            'name'          => 'blog_crumb_label',
            'type'          => 'text',
            'default_value' => 'Blog',
            'instructions'  => 'Last breadcrumb item. Leave empty to use the page title.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_blog_banner_title',
            'label'         => 'Banner Title',
            'name'          => 'blog_banner_title',
            'type'          => 'textarea',
            'rows'          => 2,
            'new_lines'     => '',
            'default_value' => 'Stories from Our World',
            'instructions'  => 'Main heading in the banner. Leave empty to use the page title.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_blog_banner_subtitle',
            'label'         => 'Banner Subtitle',
            'name'          => 'blog_banner_subtitle',
            'type'          => 'textarea',
            'rows'          => 4,
            'new_lines'     => '',
            'default_value' => 'Discover the people, traditions, innovations and sustainable practices that shape every Scyavuru product. From our orchards in Sicily to our production facilities, explore the stories behind our passion for excellence.',
            'instructions'  => 'Supporting paragraph under the banner title.',
            'wrapper'       => array('width' => '50'),
        ),

        /* --------------------------------------------------------- Listing */

        array(
            'key'       => 'field_blog_listing_tab',
            'label'     => 'Article Listing',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_blog_per_page',
            'label'         => 'Articles Per Page',
            'name'          => 'blog_posts_per_page',
            'type'          => 'number',
            'default_value' => 9,
            'min'           => 1,
            'max'           => 48,
            'instructions'  => 'How many cards the grid shows before paging.',
            'wrapper'       => array('width' => '33'),
        ),

        array(
            'key'           => 'field_blog_read_more',
            'label'         => 'Card Button Label',
            'name'          => 'blog_read_more_label',
            'type'          => 'text',
            'default_value' => 'Read more',
            'instructions'  => 'Shown on card hover.',
            'wrapper'       => array('width' => '33'),
        ),

        array(
            'key'           => 'field_blog_empty_text',
            'label'         => 'Empty State Text',
            'name'          => 'blog_empty_text',
            'type'          => 'text',
            'default_value' => 'No stories in this category yet.',
            'instructions'  => 'Shown when a category holds no published articles.',
            'wrapper'       => array('width' => '34'),
        ),

        /* -------------------------------------------------------- Sidebar */

        array(
            'key'       => 'field_blog_sidebar_tab',
            'label'     => 'Categories Sidebar',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_blog_sidebar_heading',
            'label'         => 'Sidebar Heading',
            'name'          => 'blog_sidebar_heading',
            'type'          => 'text',
            'default_value' => 'CATEGORIES',
            'wrapper'       => array('width' => '100'),
        ),

        array(
            'key'           => 'field_blog_default_category',
            'label'         => 'Category Open by Default',
            'name'          => 'blog_default_category',
            'type'          => 'taxonomy',
            'taxonomy'      => 'category',
            'field_type'    => 'select',
            'add_term'      => 0,
            'save_terms'    => 0,
            'load_terms'    => 0,
            'return_format' => 'id',
            'allow_null'    => 1,
            'multiple'      => 0,
            'instructions'  => 'The category the page opens on. Leave empty to show every article.',
            'wrapper'       => array('width' => '50'),
        ),

        array(
            'key'           => 'field_blog_exclude_categories',
            'label'         => 'Hide These Categories',
            'name'          => 'blog_exclude_categories',
            'type'          => 'taxonomy',
            'taxonomy'      => 'category',
            'field_type'    => 'multi_select',
            'add_term'      => 0,
            'save_terms'    => 0,
            'load_terms'    => 0,
            'return_format' => 'id',
            'allow_null'    => 1,
            'multiple'      => 1,
            'instructions'  => 'Categories kept out of the sidebar (for example "Uncategorized").',
            'wrapper'       => array('width' => '50'),
        ),

        /* -------------------------------------------------- Single article */

        array(
            'key'       => 'field_blog_single_tab',
            'label'     => 'Single Article',
            'name'      => '',
            'type'      => 'tab',
            'placement' => 'top',
        ),

        array(
            'key'           => 'field_blog_latest_heading',
            'label'         => 'Latest Articles — Heading',
            'name'          => 'single_latest_heading',
            'type'          => 'text',
            'default_value' => 'LATEST ARTICLES',
            'instructions'  => 'Sits under the categories in the article sidebar. Leave empty to hide the block.',
            'wrapper'       => array('width' => '25'),
        ),

        array(
            'key'           => 'field_blog_latest_count',
            'label'         => 'Latest Articles — Count',
            'name'          => 'single_latest_count',
            'type'          => 'number',
            'default_value' => 4,
            'min'           => 1,
            'max'           => 12,
            'wrapper'       => array('width' => '25'),
        ),

        array(
            'key'           => 'field_blog_related_heading',
            'label'         => 'Other Articles — Heading',
            'name'          => 'single_related_heading',
            'type'          => 'text',
            'default_value' => 'OTHER ARTICLES',
            'instructions'  => 'Heading above the slider at the foot of an article. Leave empty to hide the slider.',
            'wrapper'       => array('width' => '25'),
        ),

        array(
            'key'           => 'field_blog_related_count',
            'label'         => 'Other Articles — Count',
            'name'          => 'single_related_count',
            'type'          => 'number',
            'default_value' => 6,
            'min'           => 2,
            'max'           => 16,
            'instructions'  => 'Related articles pulled into the slider. The article being read is always left out.',
            'wrapper'       => array('width' => '25'),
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

    'menu_order'      => 5,
    'position'        => 'normal',
    'style'           => 'default',
    'label_placement' => 'top',
    'active'          => true,
));
