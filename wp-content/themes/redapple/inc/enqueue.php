<?php

/**
 * redapple enqueue scripts
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (!function_exists('understrap_scripts')) {
    /**
     * Load theme's JavaScript and CSS sources.
     */
    function understrap_scripts()
    {
        // Get the theme data.
        $theme_version = time();

        wp_enqueue_style('enq-bootstrap', '//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), $theme_version);
        wp_enqueue_style('enq-Montserrat', '//fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;700&display=swap', array(), $theme_version);
        wp_enqueue_style('enq-custom', get_template_directory_uri() . '/assets/css/style.css', array(), $theme_version);
        wp_enqueue_style('enq-theme-style', get_stylesheet_uri());


        wp_enqueue_script('jquery');

        wp_enqueue_script('enq-bootstrap', '//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), $theme_version, true);
        wp_enqueue_script('enq-main', get_template_directory_uri() . '/assets/js/main.js', array(), $theme_version, true);

        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }
} // End of if function_exists( 'understrap_scripts' ).

add_action('wp_enqueue_scripts', 'understrap_scripts');


/**
 * ==================================================================
 * HEADER NAVIGATION
 * ------------------------------------------------------------------
 * 1. scy_nav_default_pages()      – the pages the site needs.
 * 2. scy_primary_menu_object()    – the menu actually assigned to the
 *                                   `primary_menu` location, or false.
 * 3. scy_bootstrap_pages_menu()   – creates those pages (once) and
 *                                   repairs the primary menu whenever
 *                                   the location has no usable menu.
 * 4. Scy_Header_Navwalker         – Bootstrap 5 walker producing the
 *                                   exact .nav-item / .nav-link markup
 *                                   the header design expects.
 * 5. scy_header_menu()            – prints the menu in header.php,
 *                                   falling back to the original hard
 *                                   coded links if no menu is set.
 * ==================================================================
 */

if (! function_exists('scy_nav_default_pages')) {
    /**
     * Pages created on first load, in menu order.
     *
     * @return array slug => title
     */
    function scy_nav_default_pages()
    {
        return array(
            'home'       => 'Home',
            'company'    => 'Company',
            'collection' => 'Collection',
            'products'   => 'Products',
            'our-story'  => 'Our Story',
            'blog'       => 'Blog',
            'contact'    => 'Contact',
        );
    }
}

if (! function_exists('scy_primary_menu_object')) {
    /**
     * The menu currently assigned to the `primary_menu` location.
     *
     * has_nav_menu() only checks that the location holds *an ID* — if the
     * menu behind that ID was deleted, the ID lingers in the theme mod and
     * every header silently drops to the fallback links. This resolves the
     * ID to a real term instead.
     *
     * @return WP_Term|false
     */
    function scy_primary_menu_object()
    {
        $locations = get_nav_menu_locations();

        if (empty($locations['primary_menu'])) {
            return false;
        }

        $menu = wp_get_nav_menu_object($locations['primary_menu']);

        return ($menu && ! is_wp_error($menu)) ? $menu : false;
    }
}

if (! function_exists('scy_bootstrap_pages_menu')) {
    /**
     * Create the default pages and keep the primary menu healthy.
     *
     * Self-healing: it does nothing while the `primary_menu` location
     * resolves to a real menu, and rebuilds when the location is empty or
     * points at a menu that no longer exists (deleting a menu in
     * Appearance → Menus leaves exactly that stale state behind).
     *
     * Page creation happens once only, gated by the `scy_nav_bootstrapped`
     * option, so pages the site owner later removes are not resurrected.
     */
    function scy_bootstrap_pages_menu()
    {
        // A usable menu is assigned — leave the site owner's setup alone.
        if (scy_primary_menu_object()) {
            return;
        }

        // ---------- 1. Pages ----------
        $page_ids   = array();
        $pages_done = ('1' === get_option('scy_nav_bootstrapped'));

        foreach (scy_nav_default_pages() as $slug => $title) {
            $existing = get_page_by_path($slug, OBJECT, 'page');

            if ($existing instanceof WP_Post) {
                $page_ids[$slug] = (int) $existing->ID;
                continue;
            }

            if ($pages_done) {
                continue;
            }

            $new_id = wp_insert_post(
                array(
                    'post_title'   => $title,
                    'post_name'    => $slug,
                    'post_type'    => 'page',
                    'post_status'  => 'publish',
                    'post_content' => '',
                    'menu_order'   => 0,
                )
            );

            if (! is_wp_error($new_id) && $new_id) {
                $page_ids[$slug] = (int) $new_id;
            }
        }

        if (empty($page_ids)) {
            return;
        }

        // If a static front page is already configured, point "Home" at it.
        if ('page' === get_option('show_on_front')) {
            $front_id = (int) get_option('page_on_front');

            if ($front_id) {
                $page_ids['home'] = $front_id;
            }
        }

        // ---------- 2. Menu ----------
        // Reuse "Primary Menu" if it survived; otherwise adopt the site's
        // only menu (so a menu built by hand is not orphaned by a
        // duplicate); otherwise create one.
        $menu_name = 'Primary Menu';
        $menu_obj  = wp_get_nav_menu_object($menu_name);

        if (! $menu_obj) {
            $all_menus = wp_get_nav_menus();

            if (is_array($all_menus) && 1 === count($all_menus)) {
                $menu_obj = reset($all_menus);
            }
        }

        $adopted = (bool) $menu_obj;
        $menu_id = $menu_obj ? (int) $menu_obj->term_id : wp_create_nav_menu($menu_name);

        if (is_wp_error($menu_id) || ! $menu_id) {
            return;
        }

        // An existing menu is the site owner's — only wire it back up to the
        // location. Items are populated for a freshly created menu only, so
        // pages deliberately removed from the header never reappear.
        if ($adopted) {
            $page_ids = array();
        }

        // Object IDs already in the menu, so items are never duplicated.
        $already = array();
        $items   = wp_get_nav_menu_items($menu_id);

        if (is_array($items)) {
            foreach ($items as $item) {
                $already[] = (int) $item->object_id;
            }
        }

        $position = count($already);

        foreach (scy_nav_default_pages() as $slug => $title) {
            if (! isset($page_ids[$slug])) {
                continue;
            }

            $page_id = $page_ids[$slug];

            if (in_array($page_id, $already, true)) {
                continue;
            }

            $position++;

            wp_update_nav_menu_item(
                $menu_id,
                0,
                array(
                    'menu-item-object-id' => $page_id,
                    'menu-item-object'    => 'page',
                    'menu-item-type'      => 'post_type',
                    'menu-item-title'     => $title,
                    'menu-item-status'    => 'publish',
                    'menu-item-position'  => $position,
                )
            );

            $already[] = $page_id;
        }

        // ---------- 3. Assign to the theme location ----------
        // Always overwrite: we only get here when the stored value is
        // missing or points at a menu that no longer exists.
        $locations = get_theme_mod('nav_menu_locations', array());

        if (! is_array($locations)) {
            $locations = array();
        }

        $locations['primary_menu'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);

        update_option('scy_nav_bootstrapped', '1');
    }
}
add_action('init', 'scy_bootstrap_pages_menu', 20);


if (! class_exists('Scy_Header_Navwalker')) {
    /**
     * Minimal Bootstrap 5 nav walker.
     *
     * Outputs exactly the markup the header design uses:
     *   <li class="nav-item"><a class="nav-link" href="…">Label</a></li>
     * plus a Bootstrap 5 dropdown for items that have children.
     */
    class Scy_Header_Navwalker extends Walker_Nav_Menu
    {
        /**
         * Sub-menu opening tag.
         *
         * @param string   $output Passed by reference.
         * @param int      $depth  Depth of menu item.
         * @param stdClass $args   wp_nav_menu() arguments.
         */
        public function start_lvl(&$output, $depth = 0, $args = null)
        {
            $output .= '<ul class="dropdown-menu">';
        }

        /**
         * Sub-menu closing tag.
         *
         * @param string   $output Passed by reference.
         * @param int      $depth  Depth of menu item.
         * @param stdClass $args   wp_nav_menu() arguments.
         */
        public function end_lvl(&$output, $depth = 0, $args = null)
        {
            $output .= '</ul>';
        }

        /**
         * Menu item opening markup.
         *
         * @param string   $output Passed by reference.
         * @param WP_Post  $item   Menu item.
         * @param int      $depth  Depth of menu item.
         * @param stdClass $args   wp_nav_menu() arguments.
         * @param int      $id     Current item ID.
         */
        public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
        {
            $classes      = empty($item->classes) ? array() : (array) $item->classes;
            $has_children = in_array('menu-item-has-children', $classes, true);
            $is_current   = in_array('current-menu-item', $classes, true)
                || in_array('current-menu-ancestor', $classes, true)
                || in_array('current-menu-parent', $classes, true);

            if (0 === $depth) {
                $li_classes   = array('nav-item');
                $link_classes = array('nav-link');

                if ($has_children) {
                    $li_classes[]   = 'dropdown';
                    $link_classes[] = 'dropdown-toggle';
                }

                if ($is_current) {
                    $li_classes[]   = 'active';
                    $link_classes[] = 'active';
                }
            } else {
                $li_classes   = array();
                $link_classes = array('dropdown-item');

                if ($is_current) {
                    $link_classes[] = 'active';
                }
            }

            $li_attr = $li_classes ? ' class="' . esc_attr(implode(' ', $li_classes)) . '"' : '';

            $url    = ! empty($item->url) ? $item->url : '#';
            $target = ! empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
            $rel    = (! empty($item->target) && '_blank' === $item->target) ? ' rel="noopener noreferrer"' : '';
            $title  = ! empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
            $toggle = ($has_children && 0 === $depth) ? ' data-bs-toggle="dropdown" aria-expanded="false"' : '';

            $output .= '<li' . $li_attr . '>';
            $output .= '<a class="' . esc_attr(implode(' ', $link_classes)) . '"'
                . ' href="' . esc_url($url) . '"' . $target . $rel . $title . $toggle . '>'
                . esc_html($item->title)
                . '</a>';
        }

        /**
         * Menu item closing markup.
         *
         * @param string   $output Passed by reference.
         * @param WP_Post  $item   Menu item.
         * @param int      $depth  Depth of menu item.
         * @param stdClass $args   wp_nav_menu() arguments.
         */
        public function end_el(&$output, $item, $depth = 0, $args = null)
        {
            $output .= '</li>';
        }
    }
}

if (! function_exists('scy_woo_menu_active_class')) {
    /**
     * Keep the "Products" (WooCommerce Shop) menu item highlighted on
     * single product pages and product taxonomy archives, where
     * WordPress cannot work the relationship out on its own.
     *
     * @param array   $classes Menu item CSS classes.
     * @param WP_Post $item    Menu item.
     * @return array
     */
    function scy_woo_menu_active_class($classes, $item)
    {
        if (! function_exists('is_woocommerce') || ! is_woocommerce()) {
            return $classes;
        }

        $shop_id = function_exists('wc_get_page_id') ? (int) wc_get_page_id('shop') : 0;

        if ($shop_id > 0
            && 'page' === $item->object
            && (int) $item->object_id === $shop_id
            && ! in_array('current-menu-item', $classes, true)
        ) {
            $classes[] = 'current-menu-item';
        }

        return $classes;
    }
}
add_filter('nav_menu_css_class', 'scy_woo_menu_active_class', 10, 2);


if (! function_exists('scy_header_menu_fallback')) {
    /**
     * Printed when no menu is assigned to the `primary_menu` location,
     * so the header never renders empty.
     */
    function scy_header_menu_fallback()
    {
        $links = array(
            'company'  => 'Company',
            'products' => 'Products',
            'blog'     => 'Blog',
            'contact'  => 'Contact',
        );

        foreach ($links as $slug => $label) {
            $page = get_page_by_path($slug, OBJECT, 'page');
            $url  = ($page instanceof WP_Post) ? get_permalink($page) : home_url('/#' . $slug);

            echo '<li class="nav-item"><a class="nav-link" href="' . esc_url($url) . '">'
                . esc_html($label) . '</a></li>';
        }
    }
}

if (! function_exists('scy_header_menu')) {
    /**
     * Render the header navigation items.
     *
     * Only the <li> elements are printed — the wrapping
     * <ul class="navbar-nav hero-menu"> stays in header.php so the
     * language switch and the shop icons can sit alongside the menu.
     */
    function scy_header_menu()
    {
        $menu = scy_primary_menu_object();

        if (! $menu) {
            scy_header_menu_fallback();
            return;
        }

        wp_nav_menu(
            array(
                'menu'           => $menu,
                'theme_location' => 'primary_menu',
                'container'      => false,
                'menu_class'     => '',
                'menu_id'        => '',
                'items_wrap'     => '%3$s',
                'depth'          => 2,
                'walker'         => new Scy_Header_Navwalker(),
                'fallback_cb'    => 'scy_header_menu_fallback',
            )
        );
    }
}
