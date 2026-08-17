<?php

/**
 * The template for the BLOG page
 *
 * WordPress picks this file up automatically for the page whose slug is
 * "blog" (page-{slug}.php sits above page.php in the template hierarchy), so
 * /blog/ renders the listing without anyone having to assign a template.
 *
 * All of the markup lives in scy_blog_render_page() (inc/blog.php) so the
 * "Blog Listing" page template can reuse it on any other page.
 *
 * Content sources:
 *   - Banner        → Theme Settings → Blog Page
 *   - Sidebar       → the WordPress category tree
 *   - Cards         → published posts + their featured images
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

get_header();

if (function_exists('scy_blog_render_page')) {
    scy_blog_render_page();
}

get_footer();
