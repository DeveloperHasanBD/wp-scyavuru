<?php

/**
 * Template Name: Blog Listing
 *
 * The same screen as page-blog.php, offered as an assignable page template so
 * the listing can live on a page with any slug (Stories, News, Journal …).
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
