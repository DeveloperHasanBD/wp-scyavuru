<?php

/**
 * The main template file
 *
 * The most generic template in the theme and one of the two required files
 * (the other being style.css). WordPress falls back to it whenever nothing
 * more specific matches the query.
 *
 * This site points Settings → Reading → Posts page at the "Blog" page, so
 * /blog/ is the posts index and lands here. When that is the request, the
 * designed blog screen is rendered by scy_blog_render_page() (inc/blog.php) —
 * the same markup page-blog.php and the "Blog Listing" page template use.
 * Anything else falls through to the plain loop below.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

get_header();

if (function_exists('scy_is_blog_page') && scy_is_blog_page() && function_exists('scy_blog_render_page')) {

    scy_blog_render_page();

} else {
    ?>
    <div class="h_urbn_main_blog_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-8 col-xl-8">
                    <?php
                    if (have_posts()) {
                        // Start the Loop.
                        while (have_posts()) {
                            the_post();

                            /*
                             * Include the Post-Format-specific template for the content.
                             * If you want to override this in a child theme, then include a file
                             * called content-___.php (where ___ is the Post Format name) and that will be used instead.
                             */
                            get_template_part('loop-templates/content', get_post_format());
                        }
                    } else {
                        get_template_part('loop-templates/content', 'none');
                    }
                    ?>
                    <?php understrap_pagination(); ?>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-4 col-xl-4"></div>
            </div>
        </div>
    </div>
    <?php
}

get_footer();
