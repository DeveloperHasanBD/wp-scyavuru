<?php

/**
 * Blog listing — data, rendering, AJAX filtering and first-run media import
 *
 * Everything the /blog/ screen needs, ported from /scyavuru/blog.html:
 *
 *   - The banner (photo, breadcrumb, title, subtitle) comes from
 *     Theme Settings → Blog Page (see page-templates/acf-fields/blog/settings.php).
 *   - The sidebar accordion is built from the real WordPress category tree:
 *     top-level categories are the boxes, their children are the links.
 *   - The card grid is a WP_Query over published posts, paged server-side.
 *   - Card images are post featured images, i.e. Media Library attachments.
 *     Nothing on the page points at a file inside the theme.
 *
 * Clicking a category re-renders the grid over AJAX (with the same spinner the
 * static page had), but every control is also a real link with a real URL, so
 * the page filters and pages correctly with JavaScript switched off and each
 * filtered view is linkable and crawlable.
 *
 * scy_blog_import_demo_content() runs once and pulls the design's photographs
 * into the Media Library, creates the category tree and publishes the starter
 * articles, so a fresh install shows the designed page instead of an empty grid.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

/**
 * Query var carrying the selected category slug.
 */
defined('SCY_BLOG_CAT_VAR') || define('SCY_BLOG_CAT_VAR', 'blog_cat');

/**
 * Query var carrying the page number (a static page cannot use `paged`).
 */
defined('SCY_BLOG_PAGE_VAR') || define('SCY_BLOG_PAGE_VAR', 'blog_page');

/* ==========================================================================
   1. Settings
   ========================================================================== */

if (! function_exists('scy_blog_opt')) {
    /**
     * Read a Blog Page setting from Theme Settings.
     *
     * @param string $name    Field name.
     * @param mixed  $default Returned when ACF is missing or the field is empty.
     * @return mixed
     */
    function scy_blog_opt($name, $default = '')
    {
        if (! function_exists('get_field')) {
            return $default;
        }

        $value = get_field($name, 'option');

        if (null === $value || '' === $value || array() === $value) {
            return $default;
        }

        return $value;
    }
}

if (! function_exists('scy_blog_per_page')) {
    /**
     * Cards per page.
     *
     * @return int
     */
    function scy_blog_per_page()
    {
        $per_page = (int) scy_blog_opt('blog_posts_per_page', 9);

        return ($per_page > 0) ? $per_page : 9;
    }
}

if (! function_exists('scy_blog_excluded_terms')) {
    /**
     * Category IDs kept out of the sidebar.
     *
     * @return int[]
     */
    function scy_blog_excluded_terms()
    {
        $excluded = scy_blog_opt('blog_exclude_categories', array());

        if (! is_array($excluded)) {
            $excluded = array($excluded);
        }

        return array_values(array_filter(array_map('absint', $excluded)));
    }
}

/* ==========================================================================
   2. Category tree
   ========================================================================== */

if (! function_exists('scy_blog_category_tree')) {
    /**
     * Top-level categories with their children, ready for the sidebar.
     *
     * Empty categories are kept: a parent whose own posts live in its children
     * still has to open, and an editor adding a fresh category expects to see
     * it immediately.
     *
     * @return array List of array{ term: WP_Term, children: WP_Term[] }.
     */
    function scy_blog_category_tree()
    {
        $terms = get_terms(array(
            'taxonomy'   => 'category',
            'hide_empty' => false,
            'orderby'    => 'term_id',
            'order'      => 'ASC',
        ));

        if (is_wp_error($terms) || empty($terms)) {
            return array();
        }

        $excluded = scy_blog_excluded_terms();
        $tree     = array();
        $index    = array();

        foreach ($terms as $term) {
            if (in_array((int) $term->term_id, $excluded, true)) {
                continue;
            }

            if (0 === (int) $term->parent) {
                $index[(int) $term->term_id] = count($tree);
                $tree[]                      = array(
                    'term'     => $term,
                    'children' => array(),
                );
            }
        }

        foreach ($terms as $term) {
            $parent = (int) $term->parent;

            if (! $parent || in_array((int) $term->term_id, $excluded, true)) {
                continue;
            }

            if (isset($index[$parent])) {
                $tree[$index[$parent]]['children'][] = $term;
            }
        }

        return $tree;
    }
}

if (! function_exists('scy_blog_default_term')) {
    /**
     * The category the page opens on, or null for "everything".
     *
     * @return WP_Term|null
     */
    function scy_blog_default_term()
    {
        $term_id = (int) scy_blog_opt('blog_default_category', 0);

        if (! $term_id) {
            return null;
        }

        $term = get_term($term_id, 'category');

        return ($term instanceof WP_Term) ? $term : null;
    }
}

if (! function_exists('scy_blog_requested_term')) {
    /**
     * The category asked for in the URL, falling back to the default.
     *
     * `?blog_cat=all` explicitly clears the filter, which is what the
     * "All Stories" link uses.
     *
     * @return WP_Term|null
     */
    function scy_blog_requested_term()
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only listing filter.
        $slug = isset($_GET[SCY_BLOG_CAT_VAR]) ? sanitize_title(wp_unslash($_GET[SCY_BLOG_CAT_VAR])) : '';

        if ('all' === $slug) {
            return null;
        }

        if ('' === $slug) {
            return scy_blog_default_term();
        }

        $term = get_term_by('slug', $slug, 'category');

        return ($term instanceof WP_Term) ? $term : null;
    }
}

if (! function_exists('scy_blog_url')) {
    /**
     * URL for a given filter / page combination.
     *
     * @param WP_Term|null $term Selected category, or null for all.
     * @param int          $page Page number.
     * @return string
     */
    function scy_blog_url($term = null, $page = 1)
    {
        $base = get_permalink(scy_blog_page_id());

        if (! $base) {
            $base = home_url('/blog/');
        }

        $args = array();

        // "all" is written out so it survives a default category being set.
        $args[SCY_BLOG_CAT_VAR] = ($term instanceof WP_Term) ? $term->slug : 'all';

        if ($page > 1) {
            $args[SCY_BLOG_PAGE_VAR] = (int) $page;
        }

        return add_query_arg($args, $base);
    }
}

if (! function_exists('scy_blog_page_id')) {
    /**
     * ID of the page this listing lives on.
     *
     * The listing runs in two setups and has to resolve its own page in both:
     * as the page assigned under Settings → Reading → Posts page, or as an
     * ordinary page with the "blog" slug / the Blog Listing template. Off the
     * page entirely — during an AJAX request — it falls back to the stored
     * posts page and then to the slug.
     *
     * @return int
     */
    function scy_blog_page_id()
    {
        if (is_home() && ! is_front_page()) {
            $posts_page = (int) get_option('page_for_posts');

            if ($posts_page) {
                return $posts_page;
            }
        }

        if (is_page()) {
            return (int) get_queried_object_id();
        }

        $posts_page = (int) get_option('page_for_posts');

        if ($posts_page) {
            return $posts_page;
        }

        $page = get_page_by_path('blog', OBJECT, 'page');

        return ($page instanceof WP_Post) ? (int) $page->ID : 0;
    }
}

/* ==========================================================================
   3. Query
   ========================================================================== */

if (! function_exists('scy_blog_query')) {
    /**
     * Published articles for a filter / page combination.
     *
     * `cat` (rather than `category__in`) is deliberate: it includes the
     * children of the selected category, so clicking "Recipes" shows every
     * recipe, and clicking "Pistachio Recipes" narrows to that sub-category.
     *
     * @param WP_Term|null $term Selected category, or null for all.
     * @param int          $page Page number.
     * @return WP_Query
     */
    function scy_blog_query($term = null, $page = 1)
    {
        $args = array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => scy_blog_per_page(),
            'paged'               => max(1, (int) $page),
            'ignore_sticky_posts' => true,
        );

        if ($term instanceof WP_Term) {
            $args['cat'] = (int) $term->term_id;
        } else {
            // No filter chosen: keep the hidden categories out of the grid too,
            // so a category missing from the sidebar cannot appear in it.
            $hidden = scy_blog_excluded_terms();

            if (! empty($hidden)) {
                $args['category__not_in'] = $hidden;
            }
        }

        return new WP_Query($args);
    }
}

if (! function_exists('scy_blog_card_category')) {
    /**
     * Label printed on a card — the post's top-level category.
     *
     * The design shows the broad area ("Recipes"), not the sub-category, so a
     * child category is walked up to its root.
     *
     * @param int $post_id Post ID.
     * @return string
     */
    function scy_blog_card_category($post_id)
    {
        $terms = get_the_terms($post_id, 'category');

        if (empty($terms) || is_wp_error($terms)) {
            return '';
        }

        $excluded = scy_blog_excluded_terms();

        foreach ($terms as $term) {
            if (in_array((int) $term->term_id, $excluded, true)) {
                continue;
            }

            // Walk up to the top-level ancestor.
            $guard = 0;
            while ((int) $term->parent && $guard < 10) {
                $parent = get_term((int) $term->parent, 'category');

                if (! $parent instanceof WP_Term) {
                    break;
                }

                $term = $parent;
                $guard++;
            }

            return $term->name;
        }

        return '';
    }
}

/* ==========================================================================
   4. Rendering
   ========================================================================== */

if (! function_exists('scy_blog_card')) {
    /**
     * One article card.
     *
     * Shared by the listing grid and the "Other Articles" slider on a single
     * article, so both stay identical to the design.
     *
     * @param int    $post_id    Post ID.
     * @param string $more_label Hover button label.
     * @return string
     */
    function scy_blog_card($post_id, $more_label = '')
    {
        $post_id = (int) $post_id;

        if (! $more_label) {
            $more_label = scy_blog_opt('blog_read_more_label', __('Read more', 'redapple'));
        }

        $image    = get_the_post_thumbnail_url($post_id, 'large');
        $category = scy_blog_card_category($post_id);
        $title    = get_the_title($post_id);

        ob_start();
        ?>
        <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="blog-card">
            <?php if ($image) : ?>
                <img src="<?php echo esc_url($image); ?>"
                    alt="<?php echo esc_attr($title); ?>"
                    class="blog-card-img" loading="lazy" />
            <?php endif; ?>
            <span class="blog-card-shade" aria-hidden="true"></span>
            <div class="blog-card-body">
                <?php if ($category) : ?>
                    <p class="blog-card-cat"><?php echo esc_html($category); ?></p>
                <?php endif; ?>
                <span class="blog-card-rule" aria-hidden="true"></span>
                <h3 class="blog-card-title"><?php echo esc_html($title); ?></h3>
            </div>
            <span class="blog-card-more"><?php echo esc_html($more_label); ?></span>
        </a>
        <?php

        return trim(ob_get_clean());
    }
}

if (! function_exists('scy_blog_render_cards')) {
    /**
     * The card grid for one page of results.
     *
     * @param WP_Query $query Result set.
     * @return string Markup for #blogCards.
     */
    function scy_blog_render_cards($query)
    {
        if (! $query instanceof WP_Query || ! $query->have_posts()) {
            return '<p class="blog-empty">'
                . esc_html(scy_blog_opt('blog_empty_text', __('No stories in this category yet.', 'redapple')))
                . '</p>';
        }

        $more_label = scy_blog_opt('blog_read_more_label', __('Read more', 'redapple'));
        $cards      = array();

        foreach ($query->posts as $scy_post) {
            $cards[] = scy_blog_card($scy_post->ID, $more_label);
        }

        return implode("\n", $cards);
    }
}

if (! function_exists('scy_blog_render_pager')) {
    /**
     * Prev / "n of m" / Next.
     *
     * The buttons are anchors so the pager works without JavaScript; the arrow
     * at either end becomes a plain disabled span.
     *
     * @param WP_Query     $query Result set.
     * @param WP_Term|null $term  Selected category.
     * @param int          $page  Current page.
     * @return string Inner markup for #blogPager.
     */
    function scy_blog_render_pager($query, $term = null, $page = 1)
    {
        $total = ($query instanceof WP_Query) ? max(1, (int) $query->max_num_pages) : 1;
        $page  = min(max(1, (int) $page), $total);

        $prev_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M15 4l-8 8 8 8"/></svg>';
        $next_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4l8 8-8 8"/></svg>';

        $html = '';

        if ($page > 1) {
            $html .= '<a class="blog-pager-btn" data-page="' . esc_attr($page - 1) . '"'
                . ' href="' . esc_url(scy_blog_url($term, $page - 1)) . '"'
                . ' aria-label="' . esc_attr__('Previous page', 'redapple') . '">' . $prev_svg . '</a>';
        } else {
            $html .= '<span class="blog-pager-btn is-disabled" aria-hidden="true">' . $prev_svg . '</span>';
        }

        $html .= '<span class="blog-pager-count">'
            . esc_html($page . ' / ' . $total)
            . '</span>';

        if ($page < $total) {
            $html .= '<a class="blog-pager-btn" data-page="' . esc_attr($page + 1) . '"'
                . ' href="' . esc_url(scy_blog_url($term, $page + 1)) . '"'
                . ' aria-label="' . esc_attr__('Next page', 'redapple') . '">' . $next_svg . '</a>';
        } else {
            $html .= '<span class="blog-pager-btn is-disabled" aria-hidden="true">' . $next_svg . '</span>';
        }

        return $html;
    }
}

if (! function_exists('scy_blog_render_sidebar')) {
    /**
     * The categories accordion.
     *
     * @param WP_Term|null $current       Selected category.
     * @param bool         $link_parents  True on the listing, where the category
     *                                    title is itself a filter link. False on
     *                                    a single article, where the title only
     *                                    opens the box (as in the design) and the
     *                                    sub-categories do the linking.
     * @param string       $extra_html    Markup appended inside the aside.
     * @return string
     */
    function scy_blog_render_sidebar($current = null, $link_parents = true, $extra_html = '')
    {
        $tree = scy_blog_category_tree();

        if (empty($tree)) {
            return '';
        }

        $heading = scy_blog_opt('blog_sidebar_heading', __('CATEGORIES', 'redapple'));

        $current_id     = ($current instanceof WP_Term) ? (int) $current->term_id : 0;
        $current_parent = ($current instanceof WP_Term) ? (int) $current->parent : 0;

        ob_start();
        ?>
        <aside class="blog-aside">
            <?php if ($heading) : ?>
                <h4 class="blog-cat-heading"><?php echo esc_html($heading); ?></h4>
            <?php endif; ?>

            <?php
            foreach ($tree as $branch) :
                $term     = $branch['term'];
                $term_id  = (int) $term->term_id;
                $is_open  = ($current_id === $term_id) || ($current_parent === $term_id);
                $classes  = 'blog-acc' . ($is_open ? ' is-active' : '');
                ?>
                <details class="<?php echo esc_attr($classes); ?>"
                    data-cat="<?php echo esc_attr($term->slug); ?>"
                    <?php echo $is_open ? 'open' : ''; ?>>
                    <summary>
                        <?php if ($link_parents) : ?>
                            <a href="<?php echo esc_url(scy_blog_url($term, 1)); ?>"
                                class="blog-acc-link"
                                data-cat="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></a>
                        <?php else : ?>
                            <span class="blog-acc-link"><?php echo esc_html($term->name); ?></span>
                        <?php endif; ?>
                    </summary>

                    <?php if (! empty($branch['children'])) : ?>
                        <ul class="blog-acc-list">
                            <?php foreach ($branch['children'] as $child) : ?>
                                <li>
                                    <a href="<?php echo esc_url(scy_blog_url($child, 1)); ?>"
                                        class="<?php echo ($current_id === (int) $child->term_id) ? 'is-active' : ''; ?>"
                                        data-cat="<?php echo esc_attr($child->slug); ?>"><?php echo esc_html($child->name); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </details>
            <?php endforeach; ?>

            <?php echo $extra_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the caller. ?>
        </aside>
        <?php

        return trim(ob_get_clean());
    }
}

if (! function_exists('scy_blog_render_banner')) {
    /**
     * The top banner, driven entirely by Theme Settings → Blog Page.
     *
     * @return string
     */
    function scy_blog_render_banner()
    {
        $image    = scy_blog_opt('blog_banner_image', '');
        $crumb    = scy_blog_opt('blog_crumb_label', '');
        $title    = scy_blog_opt('blog_banner_title', '');
        $subtitle = scy_blog_opt('blog_banner_subtitle', '');

        if (! $crumb) {
            $crumb = get_the_title(scy_blog_page_id());
        }
        if (! $title) {
            $title = get_the_title(scy_blog_page_id());
        }

        // An ACF image field can be handed back as an array or an ID depending
        // on how the value was written; normalise to a URL.
        if (is_array($image)) {
            $image = isset($image['url']) ? $image['url'] : '';
        } elseif (is_numeric($image)) {
            $image = (string) wp_get_attachment_image_url((int) $image, 'full');
        }

        $style = $image
            ? ' style="background-image: url(\'' . esc_url($image) . '\');"'
            : '';

        ob_start();
        ?>
        <section class="page-banner page-banner-blog" id="top"<?php echo $style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_url().
                                                                ?>>
            <span class="page-banner-shade" aria-hidden="true"></span>

            <div class="container-1440 page-banner-inner">
                <?php if (! $image && current_user_can('edit_posts')) : ?>
                    <p class="page-banner-hint"><?php esc_html_e('No banner image selected — pick one under Theme Settings → Blog Page → Top Banner.', 'redapple'); ?></p>
                <?php endif; ?>

                <nav class="page-crumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'redapple'); ?>">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'redapple'); ?></a>
                    <span class="page-crumbs-sep" aria-hidden="true">&rsaquo;</span>
                    <span aria-current="page"><?php echo esc_html($crumb); ?></span>
                </nav>

                <h1 class="page-banner-title"><?php echo esc_html($title); ?></h1>

                <?php if ($subtitle) : ?>
                    <p class="page-banner-sub"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>
        </section>
        <?php

        return trim(ob_get_clean());
    }
}

if (! function_exists('scy_blog_render_page')) {
    /**
     * The whole blog screen — banner, card grid, pager and sidebar.
     *
     * Called by page-blog.php and by the "Blog Listing" page template.
     */
    function scy_blog_render_page()
    {
        $term = scy_blog_requested_term();

        // ?blog_page=2 is what the pager links use. On the Posts page WordPress
        // also serves /blog/page/2/, so that form is honoured as well.
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only listing pager.
        $page = isset($_GET[SCY_BLOG_PAGE_VAR])
            ? absint($_GET[SCY_BLOG_PAGE_VAR])
            : (int) get_query_var('paged');

        $page  = max(1, $page);
        $query = scy_blog_query($term, $page);

        // Asking for a page past the end lands on the last real page.
        if ($page > 1 && ! $query->have_posts() && $query->max_num_pages > 0) {
            $page  = (int) $query->max_num_pages;
            $query = scy_blog_query($term, $page);
        }

        echo scy_blog_render_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped at build time.
        ?>

        <section class="blog-listing" id="articles"
            data-blog-listing
            data-cat="<?php echo esc_attr($term instanceof WP_Term ? $term->slug : 'all'); ?>"
            data-page="<?php echo esc_attr($page); ?>">
            <div class="container-1440">
                <div class="blog-layout">

                    <div class="blog-main">
                        <div class="blog-cards-wrap">
                            <div class="blog-cards" id="blogCards">
                                <?php echo scy_blog_render_cards($query); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped at build time. ?>
                            </div>
                            <div class="blog-loader" aria-hidden="true"><span class="spinner"></span></div>
                        </div>

                        <nav class="blog-pager" id="blogPager" aria-label="<?php esc_attr_e('Blog pagination', 'redapple'); ?>"
                            <?php echo ((int) $query->max_num_pages > 1) ? '' : 'style="display:none"'; ?>>
                            <?php echo scy_blog_render_pager($query, $term, $page); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped at build time. ?>
                        </nav>
                    </div>

                    <?php echo scy_blog_render_sidebar($term); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped at build time. ?>

                </div>
            </div>
        </section>
        <?php
    }
}

/* ==========================================================================
   5. Single article
   ========================================================================== */

if (! function_exists('scy_blog_disable_post_editor')) {
    /**
     * Turn off WordPress' content editor for posts.
     *
     * An article is authored entirely through the "Article" field group
     * (page-templates/acf-fields/blog/article.php) — lead, rich text body and
     * step gallery — so leaving the built-in editor on the screen would offer a
     * second, unused place to type the same thing.
     *
     * Existing post_content is untouched, and scy_blog_render_single() still
     * prints it when the Article Body field is empty, so nothing written before
     * this change disappears.
     */
    function scy_blog_disable_post_editor()
    {
        remove_post_type_support('post', 'editor');
    }
}
add_action('init', 'scy_blog_disable_post_editor', 20);

if (! function_exists('scy_blog_article_banner')) {
    /**
     * Banner image URL for an article.
     *
     * The per-article field wins; otherwise the Featured Image stands in, so a
     * post never needs two photographs uploaded to look right.
     *
     * @param int $post_id Post ID.
     * @return string
     */
    function scy_blog_article_banner($post_id)
    {
        $image = function_exists('get_field') ? get_field('article_banner_image', $post_id) : '';

        if (is_array($image)) {
            $image = isset($image['url']) ? $image['url'] : '';
        } elseif (is_numeric($image)) {
            $image = (string) wp_get_attachment_image_url((int) $image, 'full');
        }

        if (! $image) {
            $image = get_the_post_thumbnail_url($post_id, 'full');
        }

        return $image ? $image : '';
    }
}

if (! function_exists('scy_blog_latest_posts')) {
    /**
     * The most recent articles, for the sidebar list.
     *
     * @param int $count   How many to return.
     * @param int $exclude Post ID to leave out (the one being read).
     * @return WP_Post[]
     */
    function scy_blog_latest_posts($count, $exclude = 0)
    {
        $count = max(1, (int) $count);

        $args = array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $count,
            'post__not_in'        => array_filter(array((int) $exclude)),
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        );

        $hidden = scy_blog_excluded_terms();

        if (! empty($hidden)) {
            $args['category__not_in'] = $hidden;
        }

        $query = new WP_Query($args);

        return $query->posts;
    }
}

if (! function_exists('scy_blog_related_posts')) {
    /**
     * Articles for the "Other Articles" slider.
     *
     * Posts sharing a category with the one being read come first; if that is
     * not enough to fill the slider, the newest remaining articles top it up.
     * The current article is excluded from both passes, so it never appears in
     * its own slider.
     *
     * @param int $post_id Article being read.
     * @param int $count   How many cards the slider wants.
     * @return WP_Post[]
     */
    function scy_blog_related_posts($post_id, $count)
    {
        $post_id = (int) $post_id;
        $count   = max(1, (int) $count);

        $categories = array_values(array_diff(
            (array) wp_get_post_categories($post_id),
            scy_blog_excluded_terms()
        ));

        $related = array();

        if (! empty($categories)) {
            $query = new WP_Query(array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => $count,
                'post__not_in'        => array($post_id),
                'category__in'        => $categories,
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true,
            ));

            $related = $query->posts;
        }

        if (count($related) < $count) {
            $exclude = array_merge(array($post_id), wp_list_pluck($related, 'ID'));

            $filler_args = array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => $count - count($related),
                'post__not_in'        => $exclude,
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true,
            );

            $hidden = scy_blog_excluded_terms();

            if (! empty($hidden)) {
                $filler_args['category__not_in'] = $hidden;
            }

            $filler = new WP_Query($filler_args);

            $related = array_merge($related, $filler->posts);
        }

        return $related;
    }
}

if (! function_exists('scy_blog_render_single')) {
    /**
     * The whole single-article screen, ported from /scyavuru/single-blog.html:
     * banner, article column, categories + latest sidebar, related slider.
     */
    function scy_blog_render_single()
    {
        while (have_posts()) :
            the_post();

            $post_id = get_the_ID();

            $has_acf = function_exists('get_field');

            $banner       = scy_blog_article_banner($post_id);
            $lead         = $has_acf ? get_field('article_lead', $post_id) : '';
            $intro        = $has_acf ? get_field('article_intro', $post_id) : '';
            $ing_title    = $has_acf ? get_field('article_ingredients_title', $post_id) : '';
            $ingredients  = $has_acf ? get_field('article_ingredients', $post_id) : array();
            $steps_title  = $has_acf ? get_field('article_steps_title', $post_id) : '';
            $steps        = $has_acf ? get_field('article_steps', $post_id) : array();
            $gallery      = $has_acf ? get_field('article_gallery', $post_id) : array();

            if (! $lead) {
                $lead = get_the_excerpt();
            }

            // Nothing in the field yet — fall back to whatever the built-in
            // editor holds, so posts written before the switch still render.
            if (! $intro) {
                $intro = apply_filters('the_content', get_post_field('post_content', $post_id));
            }

            $ingredients = is_array($ingredients) ? $ingredients : array();
            $steps       = is_array($steps) ? $steps : array();
            $gallery     = is_array($gallery) ? $gallery : array();

            $has_content = ($intro || $ingredients || $steps || $gallery);

            $banner_style = $banner
                ? ' style="background-image: url(\'' . esc_url($banner) . '\');"'
                : '';

            // The article's own category opens in the sidebar. A sub-category
            // is preferred over its parent, matching the design.
            $current_term = null;
            foreach ((array) get_the_category($post_id) as $scy_term) {
                if (in_array((int) $scy_term->term_id, scy_blog_excluded_terms(), true)) {
                    continue;
                }
                if (! $current_term || (int) $scy_term->parent) {
                    $current_term = $scy_term;
                }
            }

            $blog_url = scy_blog_url(null, 1);
            ?>

            <section class="page-banner page-banner-article" id="top"<?php echo $banner_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_url().
                                                                        ?>>
                <span class="page-banner-shade" aria-hidden="true"></span>

                <div class="container-1440 page-banner-inner">
                    <nav class="page-crumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'redapple'); ?>">
                        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'redapple'); ?></a>
                        <span class="page-crumbs-sep" aria-hidden="true">&rsaquo;</span>
                        <a href="<?php echo esc_url($blog_url); ?>"><?php echo esc_html(get_the_title(scy_blog_page_id())); ?></a>
                    </nav>

                    <h1 class="page-banner-title"><?php the_title(); ?></h1>
                </div>
            </section>

            <section class="blog-listing article-listing" id="article">
                <div class="container-1440">
                    <div class="blog-layout">

                        <article class="blog-main">
                            <?php if ($lead) : ?>
                                <p class="article-lead"><?php echo esc_html($lead); ?></p>
                            <?php endif; ?>

                            <?php if ($intro) : ?>
                                <div class="article-body">
                                    <?php echo wp_kses_post($intro); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($ing_title && ! empty($ingredients)) : ?>
                                <h2 class="article-h"><?php echo esc_html($ing_title); ?></h2>
                                <ul class="article-ing">
                                    <?php
                                    foreach ($ingredients as $scy_row) :
                                        $scy_text = isset($scy_row['ingredient']) ? $scy_row['ingredient'] : '';

                                        if ('' === trim((string) $scy_text)) {
                                            continue;
                                        }
                                        ?>
                                        <li><?php echo esc_html($scy_text); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <?php if ($steps_title && ! empty($steps)) : ?>
                                <h2 class="article-h"><?php echo esc_html($steps_title); ?></h2>
                                <ol class="article-steps">
                                    <?php
                                    $scy_step_no = 0;

                                    foreach ($steps as $scy_row) :
                                        $scy_step_title = isset($scy_row['step_title']) ? $scy_row['step_title'] : '';
                                        $scy_step_text  = isset($scy_row['step_text']) ? $scy_row['step_text'] : '';

                                        if ('' === trim((string) $scy_step_title) && '' === trim((string) $scy_step_text)) {
                                            continue;
                                        }

                                        $scy_step_no++;
                                        ?>
                                        <li class="article-step">
                                            <?php if ($scy_step_title) : ?>
                                                <strong><?php echo esc_html($scy_step_no . '. ' . $scy_step_title); ?></strong>
                                            <?php endif; ?>
                                            <?php echo nl2br(esc_html($scy_step_text)); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endif; ?>

                            <?php if (! empty($gallery)) : ?>
                                <div class="recipe-steps">
                                    <?php
                                    foreach ($gallery as $scy_row) :
                                        $scy_image = isset($scy_row['image']) ? $scy_row['image'] : '';
                                        $scy_alt   = isset($scy_row['caption']) ? $scy_row['caption'] : '';
                                        $scy_url   = '';

                                        if (is_array($scy_image)) {
                                            $scy_url = isset($scy_image['url']) ? $scy_image['url'] : '';
                                            if (! $scy_alt && ! empty($scy_image['alt'])) {
                                                $scy_alt = $scy_image['alt'];
                                            }
                                        } elseif (is_numeric($scy_image)) {
                                            $scy_url = (string) wp_get_attachment_image_url((int) $scy_image, 'large');
                                            if (! $scy_alt) {
                                                $scy_alt = (string) get_post_meta((int) $scy_image, '_wp_attachment_image_alt', true);
                                            }
                                        } elseif (is_string($scy_image)) {
                                            $scy_url = $scy_image;
                                        }

                                        if (! $scy_url) {
                                            continue;
                                        }
                                        ?>
                                        <figure class="recipe-step">
                                            <img src="<?php echo esc_url($scy_url); ?>" alt="<?php echo esc_attr($scy_alt); ?>" loading="lazy" />
                                        </figure>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if (! $has_content && current_user_can('edit_post', $post_id)) : ?>
                                <p class="article-hint"><?php esc_html_e('This article has no content yet — fill in the Article panel when editing this post.', 'redapple'); ?></p>
                            <?php endif; ?>
                        </article>

                        <?php
                        /* Latest articles block, appended inside the shared sidebar. */
                        $latest_heading = scy_blog_opt('single_latest_heading', __('LATEST ARTICLES', 'redapple'));
                        $latest_extra   = '';

                        if ($latest_heading) {
                            $latest = scy_blog_latest_posts(
                                scy_blog_opt('single_latest_count', 4),
                                $post_id
                            );

                            if (! empty($latest)) {
                                $latest_extra = '<div class="aside-block">'
                                    . '<h4 class="aside-heading">' . esc_html($latest_heading) . '</h4>'
                                    . '<ul class="latest-list">';

                                foreach ($latest as $scy_latest) {
                                    $latest_extra .= '<li><a href="' . esc_url(get_permalink($scy_latest->ID)) . '">'
                                        . esc_html(get_the_title($scy_latest->ID))
                                        . '</a></li>';
                                }

                                $latest_extra .= '</ul></div>';
                            }
                        }

                        echo scy_blog_render_sidebar($current_term, false, $latest_extra); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped at build time.
                        ?>

                    </div>
                </div>
            </section>

            <?php
            $related_heading = scy_blog_opt('single_related_heading', __('OTHER ARTICLES', 'redapple'));
            $related         = $related_heading
                ? scy_blog_related_posts($post_id, scy_blog_opt('single_related_count', 6))
                : array();

            if (! empty($related)) :
                ?>
                <section class="other-articles" id="other-articles">
                    <div class="container-1440">

                        <div class="oa-head">
                            <h2 class="oa-title"><?php echo esc_html($related_heading); ?></h2>
                            <span class="oa-rule" aria-hidden="true"></span>
                            <div class="blog-nav oa-nav">
                                <button class="blog-arrow blog-prev" type="button" aria-label="<?php esc_attr_e('Previous articles', 'redapple'); ?>">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 5l-7 7 7 7"/></svg>
                                </button>
                                <button class="blog-arrow blog-next" type="button" aria-label="<?php esc_attr_e('Next articles', 'redapple'); ?>">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="blog-layout oa-layout">
                            <div class="blog-main">
                                <div class="blog-carousel">
                                    <div class="blog-track" id="blogTrack">
                                        <?php
                                        foreach ($related as $scy_related) {
                                            echo scy_blog_card($scy_related->ID); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped at build time.
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-aside oa-spacer" aria-hidden="true"></div>
                        </div>
                    </div>
                </section>
            <?php
            endif;

        endwhile;
    }
}

/* ==========================================================================
   6. Assets
   ========================================================================== */

if (! function_exists('scy_is_blog_page')) {
    /**
     * Whether the current request renders the blog listing.
     *
     * @return bool
     */
    function scy_is_blog_page()
    {
        // The page assigned under Settings → Reading → Posts page.
        if (is_home() && ! is_front_page()) {
            return true;
        }

        if (! is_page()) {
            return false;
        }

        if (is_page_template('page-templates/blog-listing.php')) {
            return true;
        }

        $queried = get_queried_object();

        return ($queried instanceof WP_Post && 'blog' === $queried->post_name);
    }
}

if (! function_exists('scy_blog_prefer_index_template')) {
    /**
     * Serve the posts index from index.php.
     *
     * The listing is rendered by index.php, but WordPress prefers home.php
     * whenever that file exists. An earlier build of this feature shipped a
     * home.php; dropping it from the hierarchy makes index.php authoritative
     * immediately, and the filter is a no-op once that leftover file has been
     * removed from the theme folder.
     *
     * @param array $templates Candidate templates, most specific first.
     * @return array
     */
    function scy_blog_prefer_index_template($templates)
    {
        return array_values(array_diff((array) $templates, array('home.php')));
    }
}
add_filter('home_template_hierarchy', 'scy_blog_prefer_index_template');

if (! function_exists('scy_blog_enqueue')) {
    /**
     * Load the filtering script on the blog page only.
     */
    function scy_blog_enqueue()
    {
        if (! scy_is_blog_page()) {
            return;
        }

        $rel = '/assets/js/blog.js';
        $abs = get_template_directory() . $rel;

        if (! file_exists($abs)) {
            return;
        }

        wp_enqueue_script(
            'scy-blog',
            get_template_directory_uri() . $rel,
            array(),
            filemtime($abs),
            true
        );

        wp_localize_script(
            'scy-blog',
            'scyBlog',
            array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('scy-blog'),
                'catVar'  => SCY_BLOG_CAT_VAR,
                'pageVar' => SCY_BLOG_PAGE_VAR,
            )
        );
    }
}
add_action('wp_enqueue_scripts', 'scy_blog_enqueue', 20);

/* ==========================================================================
   7. AJAX
   ========================================================================== */

if (! function_exists('scy_blog_ajax_filter')) {
    /**
     * Return one page of cards for a category, as JSON.
     */
    function scy_blog_ajax_filter()
    {
        check_ajax_referer('scy-blog', 'nonce');

        $slug = isset($_POST['cat']) ? sanitize_title(wp_unslash($_POST['cat'])) : 'all';
        $page = isset($_POST['page']) ? absint($_POST['page']) : 1;
        $page = max(1, $page);

        $term = null;
        if ('all' !== $slug && '' !== $slug) {
            $found = get_term_by('slug', $slug, 'category');
            if ($found instanceof WP_Term) {
                $term = $found;
            }
        }

        $query = scy_blog_query($term, $page);

        if ($page > 1 && ! $query->have_posts() && $query->max_num_pages > 0) {
            $page  = (int) $query->max_num_pages;
            $query = scy_blog_query($term, $page);
        }

        $total = max(1, (int) $query->max_num_pages);

        wp_send_json_success(array(
            'cards'      => scy_blog_render_cards($query),
            'pager'      => scy_blog_render_pager($query, $term, $page),
            'page'       => $page,
            'totalPages' => $total,
            'found'      => (int) $query->found_posts,
            'url'        => scy_blog_url($term, $page),
        ));
    }
}
add_action('wp_ajax_scy_blog_filter', 'scy_blog_ajax_filter');
add_action('wp_ajax_nopriv_scy_blog_filter', 'scy_blog_ajax_filter');

/* ==========================================================================
   8. First-run import — photos into the Media Library, then the articles
   ========================================================================== */

if (! function_exists('scy_blog_import_image')) {
    /**
     * Copy a photograph shipped with the theme into the Media Library.
     *
     * The attachment records where it came from, so a file used by several
     * articles is imported once and then reused — exactly what an editor would
     * do by hand.
     *
     * @param string $relative_path Path under the theme folder.
     * @param string $title         Attachment title.
     * @return int Attachment ID, or 0 on failure.
     */
    function scy_blog_import_image($relative_path, $title = '')
    {
        $relative_path = ltrim($relative_path, '/');

        $existing = get_posts(array(
            'post_type'      => 'attachment',
            'post_status'    => 'inherit',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_key'       => '_scy_theme_source',   // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
            'meta_value'     => $relative_path,        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
        ));

        if (! empty($existing)) {
            return (int) $existing[0];
        }

        $source = get_template_directory() . '/' . $relative_path;

        if (! file_exists($source)) {
            return 0;
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $temp = wp_tempnam(basename($source));

        if (! $temp || ! copy($source, $temp)) {
            if ($temp) {
                wp_delete_file($temp);
            }
            return 0;
        }

        $file = array(
            'name'     => basename($source),
            'tmp_name' => $temp,
        );

        $attachment_id = media_handle_sideload($file, 0, $title ? $title : null);

        if (is_wp_error($attachment_id)) {
            wp_delete_file($temp);
            return 0;
        }

        update_post_meta($attachment_id, '_scy_theme_source', $relative_path);

        return (int) $attachment_id;
    }
}

if (! function_exists('scy_blog_demo_categories')) {
    /**
     * The category tree from the design.
     *
     * @return array parent name => child names.
     */
    function scy_blog_demo_categories()
    {
        return array(
            'Recipes'          => array(
                'Pistachio Recipes',
                'Almond Recipes',
                'Peanut Recipes',
                'Orange Recipes',
                'Hazelnut Recipes',
                'Cocoa Recipes',
            ),
            'Sustainability'   => array(
                'Solar Energy',
                'Zero-Impact Production',
                'Nature & Biodiversity',
            ),
            'Behind the Brand' => array(
                'Our Story',
                'The Family',
                'Our Territory',
            ),
            'Product Insights' => array(
                'New Launches',
                'Ingredient Spotlights',
                'Pairing Guides',
            ),
            'Industry News'    => array(
                'Market Trends',
                'Events & Fairs',
                'Awards',
            ),
        );
    }
}

if (! function_exists('scy_blog_demo_posts')) {
    /**
     * The starter articles from the design, in display order.
     *
     * @return array List of array{ title, cat, sub, img }.
     */
    function scy_blog_demo_posts()
    {
        return array(
            array('Five Elegant Ways to Enjoy Scyavuru Gourmet Creams', 'Recipes', 'Peanut Recipes', '1.jpg'),
            array('The Ultimate Pistachio Croissant', 'Recipes', 'Pistachio Recipes', '2.jpg'),
            array('Pistachio & Ricotta Cannoli', 'Recipes', 'Pistachio Recipes', '3.jpg'),
            array('Sicilian Pistachio Pesto Pasta', 'Recipes', 'Pistachio Recipes', '5.jpg'),
            array('Soft Sicilian Almond Cookies', 'Recipes', 'Almond Recipes', '4.jpg'),
            array('Almond Granita with Warm Brioche', 'Recipes', 'Almond Recipes', '6.jpg'),
            array('Peanut Butter Energy Bites', 'Recipes', 'Peanut Recipes', '7.jpg'),
            array('Candied Orange & Dark Chocolate Tart', 'Recipes', 'Orange Recipes', '8.jpg'),
            array('Orange Blossom Ricotta Cake', 'Recipes', 'Orange Recipes', '9.jpg'),
            array('Hazelnut Gianduja Crostata', 'Recipes', 'Hazelnut Recipes', '1.jpg'),
            array('Warm Hazelnut Chocolate Spread Toasts', 'Recipes', 'Hazelnut Recipes', '2.jpg'),
            array('Rich Sicilian Cocoa Mousse', 'Recipes', 'Cocoa Recipes', '3.jpg'),
            array('Cocoa & Almond Biscotti', 'Recipes', 'Cocoa Recipes', '4.jpg'),

            array('How Solar Power Runs Our Orchards', 'Sustainability', 'Solar Energy', '5.jpg'),
            array('A Year Powered by the Sicilian Sun', 'Sustainability', 'Solar Energy', '8.jpg'),
            array('Inside Our Zero-Impact Facility', 'Sustainability', 'Zero-Impact Production', '6.jpg'),
            array('Protecting Sicily\'s Native Biodiversity', 'Sustainability', 'Nature & Biodiversity', '7.jpg'),

            array('Three Generations of Sicilian Craft', 'Behind the Brand', 'Our Story', '9.jpg'),
            array('Meet the Tortorici Tornambè Family', 'Behind the Brand', 'The Family', '1.jpg'),
            array('The Land That Shapes Our Flavors', 'Behind the Brand', 'Our Territory', '2.jpg'),

            array('Introducing Our Spring Collection', 'Product Insights', 'New Launches', '3.jpg'),
            array('Spotlight: Bronte Pistachio DOP', 'Product Insights', 'Ingredient Spotlights', '4.jpg'),
            array('Pairing Creams with Sicilian Wines', 'Product Insights', 'Pairing Guides', '5.jpg'),

            array('Gourmet Spreads Go Global', 'Industry News', 'Market Trends', '6.jpg'),
            array('Scyavuru at Cibus 2026', 'Industry News', 'Events & Fairs', '7.jpg'),
            array('Great Taste Award 2026 Winner', 'Industry News', 'Awards', '8.jpg'),
        );
    }
}

if (! function_exists('scy_blog_import_demo_content')) {
    /**
     * One-time setup so a fresh install shows the designed page.
     *
     * Runs in three idempotent steps:
     *
     *   1. Categories — created if missing, never duplicated.
     *   2. Banner photo — imported into the Media Library and written to
     *      Theme Settings, but only while that field is still empty.
     *   3. Starter articles — created only on a site that has no editorial
     *      content yet, so a live blog is never touched.
     *
     * The whole thing is gated by an option, so it costs one option read per
     * admin request once it has run. Delete `scy_blog_import` to run it again.
     */
    function scy_blog_import_demo_content()
    {
        // Bump when the import gains a step, so it runs once more. Every step
        // is idempotent, so re-running never duplicates anything.
        $version = '6';

        if ($version === get_option('scy_blog_import')) {
            return;
        }

        if (! function_exists('acf_add_local_field_group')) {
            return; // ACF still loading — try again on the next admin request.
        }

        /* ---------------------------------------------------- 1. Categories */

        $term_ids = array();

        foreach (scy_blog_demo_categories() as $parent_name => $children) {
            $parent_id = scy_blog_ensure_category($parent_name, 0);

            if (! $parent_id) {
                continue;
            }

            $term_ids[$parent_name] = $parent_id;

            foreach ($children as $child_name) {
                $child_id = scy_blog_ensure_category($child_name, $parent_id);

                if ($child_id) {
                    $term_ids[$child_name] = $child_id;
                }
            }
        }

        /* ---------------------------------------- 2. Banner photo + defaults */

        if (function_exists('get_field') && function_exists('update_field')) {

            if (! get_field('blog_banner_image', 'option')) {
                $banner_id = scy_blog_import_image(
                    'assets/images/blog/sec-1/1.jpg',
                    __('Blog banner', 'redapple')
                );

                if ($banner_id) {
                    update_field('blog_banner_image', $banner_id, 'option');
                }
            }

            if (! get_field('blog_default_category', 'option') && ! empty($term_ids['Recipes'])) {
                update_field('blog_default_category', $term_ids['Recipes'], 'option');
            }

            /*
             * A field's `default_value` is only what the admin form starts
             * with; until someone presses Update there is no row to read, so
             * the front end would fall back to the page title. Writing the
             * design's copy once gives the page its wording *and* leaves every
             * word editable in Theme Settings.
             */
            $defaults = array(
                'blog_crumb_label'     => 'Blog',
                'blog_banner_title'    => 'Stories from Our World',
                'blog_banner_subtitle' => 'Discover the people, traditions, innovations and sustainable practices that shape every Scyavuru product. From our orchards in Sicily to our production facilities, explore the stories behind our passion for excellence.',
                'blog_posts_per_page'  => 9,
                'blog_read_more_label' => 'Read more',
                'blog_empty_text'      => 'No stories in this category yet.',
                'blog_sidebar_heading' => 'CATEGORIES',
            );

            foreach ($defaults as $field => $value) {
                $stored = get_field($field, 'option');

                if (null === $stored || '' === $stored) {
                    update_field($field, $value, 'option');
                }
            }

            /*
             * "Uncategorized" is WordPress plumbing, not an editorial section,
             * so it starts out hidden from the sidebar. Removing it from the
             * field in Theme Settings brings it back.
             */
            $hidden = get_field('blog_exclude_categories', 'option');

            if (empty($hidden)) {
                $uncategorized = (int) get_option('default_category');

                if ($uncategorized) {
                    update_field('blog_exclude_categories', array($uncategorized), 'option');
                }
            }

            /*
             * The sidebar briefly carried an "All Stories" entry that the
             * design does not have. The fields are gone; clear the rows they
             * left behind so nothing stale sits in the options table.
             */
            if (function_exists('delete_field')) {
                delete_field('blog_show_all', 'option');
                delete_field('blog_all_label', 'option');
            }
        }

        /* ----------------------------------------------- 3. Starter articles */

        $counts    = wp_count_posts('post');
        $published = isset($counts->publish) ? (int) $counts->publish : 0;

        // "Hello world!" and nothing else counts as an empty blog; anything
        // more means the site has real editorial content, which is left alone.
        $offset = 0;

        if ($published <= 1) {
            foreach (scy_blog_demo_posts() as $entry) {
                list($title, $parent_name, $child_name, $image) = $entry;

                $slug = sanitize_title($title);

                if (get_page_by_path($slug, OBJECT, 'post')) {
                    $offset++;
                    continue;
                }

                $categories = array();
                if (! empty($term_ids[$parent_name])) {
                    $categories[] = (int) $term_ids[$parent_name];
                }
                if (! empty($term_ids[$child_name])) {
                    $categories[] = (int) $term_ids[$child_name];
                }

                // Newest first, one day apart, so the grid keeps the design's order.
                $published_at = gmdate('Y-m-d H:i:s', time() - ($offset * DAY_IN_SECONDS));

                $post_id = wp_insert_post(array(
                    'post_title'    => $title,
                    'post_name'     => $slug,
                    'post_type'     => 'post',
                    'post_status'   => 'publish',
                    'post_date_gmt' => $published_at,
                    'post_date'     => get_date_from_gmt($published_at),
                    'post_excerpt'  => sprintf(
                        /* translators: %s: sub-category name. */
                        __('A story from our %s collection.', 'redapple'),
                        $child_name
                    ),
                    'post_content'  => '',
                    'post_category' => $categories,
                ));

                if (! is_wp_error($post_id) && $post_id) {
                    $attachment_id = scy_blog_import_image('assets/images/blog/sec-2/' . $image, $title);

                    if ($attachment_id) {
                        set_post_thumbnail($post_id, $attachment_id);
                    }
                }

                $offset++;
            }
        }

        /* ------------------------------------------ 4. Article content */

        scy_blog_import_article_content();

        update_option('scy_blog_import', $version, false);
    }
}

if (! function_exists('scy_blog_article_demo_data')) {
    /**
     * The article content from /scyavuru/single-blog.html.
     *
     * The static design ships one worked article. It is applied to every
     * starter post so no single-article page opens empty and the layout can be
     * checked on any of them — each one is ordinary post meta afterwards, so
     * rewriting a post in the admin replaces it for good.
     *
     * @return array { lead, intro, ingredients_title, ingredients, steps_title, steps }
     */
    function scy_blog_article_demo_data()
    {
        return array(
            'lead'  => 'A simple recipe that celebrates the pure flavor of Sicilian pistachios.',

            'intro' => '<p>There are few pleasures as satisfying as a warm, buttery croissant filled with rich, velvety pistachio cream. Made with Scyavuru 100% Pure Pistachio Cream, this recipe highlights the authentic taste of carefully selected Sicilian pistachios, allowing their natural aroma and delicate sweetness to shine. Perfect for breakfast, brunch or an elegant afternoon treat, this recipe requires only a handful of ingredients while delivering exceptional results.</p>',

            'ingredients_title' => 'Ingredients',

            'ingredients' => array(
                '4 butter croissants',
                '200 g Scyavuru 100% Pure Pistachio Cream',
                '30 g chopped pistachios',
                'Powdered sugar',
                'Fresh raspberries (optional)',
                'Fresh mint leaves for garnish',
            ),

            'steps_title' => 'Preparation',

            'steps' => array(
                array(
                    'Warm the croissants',
                    'Place the croissants in a preheated oven at 170°C (340°F) for about 5 minutes until lightly crisp on the outside.',
                ),
                array(
                    'Fill generously',
                    'Slice each croissant in half and spread a generous layer of Scyavuru 100% Pure Pistachio Cream inside.',
                ),
                array(
                    'Add texture',
                    'Sprinkle chopped pistachios over the cream for an extra crunchy bite.',
                ),
                array(
                    'Finish beautifully',
                    'Dust lightly with powdered sugar and garnish with fresh raspberries and mint leaves. Serve immediately while still warm.',
                ),
            ),
        );
    }
}

if (! function_exists('scy_blog_article_gallery_rows')) {
    /**
     * The four step photographs, imported once and reused by every article.
     *
     * A photograph shipped with the theme becomes a single Media Library
     * attachment (scy_blog_import_image() records where it came from), so the
     * library holds one copy of each rather than one per post — exactly what an
     * editor reusing an image by hand would produce.
     *
     * @return array Repeater rows for `article_gallery`.
     */
    function scy_blog_article_gallery_rows()
    {
        static $rows = null;

        if (null !== $rows) {
            return $rows;
        }

        $steps = array(
            '1.png' => __('Step 1 — warm the croissants', 'redapple'),
            '2.png' => __('Step 2 — fill generously', 'redapple'),
            '3.png' => __('Step 3 — add texture', 'redapple'),
            '4.png' => __('Step 4 — finish beautifully', 'redapple'),
        );

        $rows = array();

        foreach ($steps as $file => $alt) {
            $attachment_id = scy_blog_import_image('assets/images/single-blog/' . $file, $alt);

            if (! $attachment_id) {
                continue;
            }

            if (! get_post_meta($attachment_id, '_wp_attachment_image_alt', true)) {
                update_post_meta($attachment_id, '_wp_attachment_image_alt', $alt);
            }

            $rows[] = array(
                'image'   => $attachment_id,
                'caption' => $alt,
            );
        }

        return $rows;
    }
}

if (! function_exists('scy_blog_import_article_content')) {
    /**
     * Give every published article a banner, a gallery and body content.
     *
     * Idempotent field by field: anything already filled in is left exactly as
     * it is, so re-running never overwrites edited copy. Only posts that were
     * created by the starter import are touched, which is every post on a fresh
     * install and none on a site that already had its own articles.
     */
    function scy_blog_import_article_content()
    {
        if (! function_exists('get_field') || ! function_exists('update_field')) {
            return;
        }

        $data      = scy_blog_article_demo_data();
        $gallery   = scy_blog_article_gallery_rows();
        $banner_id = scy_blog_import_image(
            'assets/images/single-blog/1.jpg',
            __('Article banner', 'redapple')
        );

        // Repeater rows, built once and shared by every post.
        $ingredient_rows = array();
        foreach ($data['ingredients'] as $ingredient) {
            $ingredient_rows[] = array('ingredient' => $ingredient);
        }

        $step_rows = array();
        foreach ($data['steps'] as $step) {
            $step_rows[] = array(
                'step_title' => $step[0],
                'step_text'  => $step[1],
            );
        }

        foreach (scy_blog_demo_posts() as $entry) {
            $post = get_page_by_path(sanitize_title($entry[0]), OBJECT, 'post');

            if (! $post instanceof WP_Post) {
                continue;
            }

            $post_id = (int) $post->ID;

            if ($banner_id && ! get_field('article_banner_image', $post_id)) {
                update_field('article_banner_image', $banner_id, $post_id);
            }

            if (! get_field('article_lead', $post_id)) {
                update_field('article_lead', $data['lead'], $post_id);
            }

            if (! get_field('article_intro', $post_id)) {
                update_field('article_intro', $data['intro'], $post_id);
            }

            if (! get_field('article_ingredients_title', $post_id)) {
                update_field('article_ingredients_title', $data['ingredients_title'], $post_id);
            }

            if (! get_field('article_ingredients', $post_id)) {
                update_field('article_ingredients', $ingredient_rows, $post_id);
            }

            if (! get_field('article_steps_title', $post_id)) {
                update_field('article_steps_title', $data['steps_title'], $post_id);
            }

            if (! get_field('article_steps', $post_id)) {
                update_field('article_steps', $step_rows, $post_id);
            }

            if (! empty($gallery) && ! get_field('article_gallery', $post_id)) {
                update_field('article_gallery', $gallery, $post_id);
            }
        }
    }
}

if (! function_exists('scy_blog_ensure_category')) {
    /**
     * Fetch or create a category under a given parent.
     *
     * @param string $name      Category name.
     * @param int    $parent_id Parent term ID, 0 for top level.
     * @return int Term ID, or 0 on failure.
     */
    function scy_blog_ensure_category($name, $parent_id = 0)
    {
        $parent_id = (int) $parent_id;

        // term_exists() matches on name across the whole taxonomy, so the
        // parent is passed to keep same-named children apart.
        $existing = term_exists($name, 'category', $parent_id);

        if (is_array($existing) && ! empty($existing['term_id'])) {
            return (int) $existing['term_id'];
        }

        // No explicit slug: WordPress derives one and de-duplicates it, so a
        // clash with an unrelated term never aborts the import.
        $created = wp_insert_term($name, 'category', array(
            'parent' => $parent_id,
        ));

        if (is_wp_error($created)) {
            // A slug clash with an unrelated term — fall back to a scoped slug.
            if ('term_exists' === $created->get_error_code()) {
                $data = $created->get_error_data();
                if (is_array($data) && ! empty($data['term_id'])) {
                    return (int) $data['term_id'];
                }
                if (is_numeric($data)) {
                    return (int) $data;
                }
            }

            return 0;
        }

        return isset($created['term_id']) ? (int) $created['term_id'] : 0;
    }
}

add_action('admin_init', 'scy_blog_import_demo_content');
