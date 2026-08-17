<?php

/**
 * The template for displaying a single post
 *
 * Ported from /scyavuru/single-blog.html: banner, article column, categories +
 * latest sidebar, and the related-articles slider.
 *
 * The markup lives in scy_blog_render_single() (inc/blog.php). Content comes
 * from the "Article" field group on the post — banner photo, lead, rich text
 * body and step gallery — with the Featured Image standing in for the banner
 * when no separate one is set. Every image is a Media Library attachment.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

get_header();

if (function_exists('scy_blog_render_single')) {
    scy_blog_render_single();
}

get_footer();
