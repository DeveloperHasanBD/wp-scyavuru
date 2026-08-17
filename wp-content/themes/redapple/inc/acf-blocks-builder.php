<?php

/**
 * ACF blocks builder
 *
 * Auto-registers an ACF block for every render template found under:
 *
 *   /page-templates/pages-block/<area>/<file>.php
 *
 * Examples:
 *   /page-templates/pages-block/home/sec-1.php       → block "home-sec-1"
 *   /page-templates/pages-block/servizi/sec-1.php    → block "servizi-sec-1"
 *
 * It scans EVERY subfolder at any depth, so dropping in a new sec-*.php file
 * registers a new block automatically — no need to edit this file.
 *
 * The subfolder (home, servizi, …) becomes the block's editor category, so
 * blocks group by area in the inserter. The template file is used as the
 * render template and has access to $block, $content, $is_preview and $post_id.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('redapple_get_block_files')) {
    /**
     * Recursively collect every .php render template inside the pages-block tree.
     *
     * @return array List of absolute file paths, ordered deterministically.
     */
    function redapple_get_block_files()
    {
        $block_root = get_template_directory() . '/page-templates/pages-block/';

        if (! is_dir($block_root)) {
            return array();
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($block_root, FilesystemIterator::SKIP_DOTS)
        );

        $files = array();
        foreach ($iterator as $file_info) {
            if ($file_info->isFile() && 'php' === strtolower($file_info->getExtension())) {
                $files[] = $file_info->getPathname();
            }
        }

        // e.g. home/ before servizi/, sec-1.php before sec-2.php.
        sort($files, SORT_STRING);

        return $files;
    }
}

if (! function_exists('redapple_block_meta_from_path')) {
    /**
     * Derive a block's name, title and category slug from its file path.
     *
     * @param string $file Absolute path to a block template.
     * @return array { name, title, area, category }
     */
    function redapple_block_meta_from_path($file)
    {
        // Normalise separators first — on Windows the file iterator returns
        // backslash paths, which broke the old prefix stripping.
        $file = wp_normalize_path($file);

        $file_slug = basename($file, '.php');    // "sec-1"        (php file name)
        $area      = basename(dirname($file));   // "home"/"servizi" (last holder folder)

        // Fallback if a template sits directly in /pages-block/ with no subfolder.
        if ('' === $area || 'pages-block' === $area) {
            $area = 'general';
        }

        return array(
            'name'     => sanitize_title($area . '-' . $file_slug),                   // "home-sec-1"
            'title'    => ucwords(str_replace('-', ' ', $area . ' ' . $file_slug)),   // "Home Sec 1"
            'area'     => $area,
            'category' => 'redapple-' . sanitize_title($area),                        // "redapple-home"
        );
    }
}

/**
 * Register all discovered blocks with ACF.
 */
function theme_modules_init()
{
    if (! function_exists('acf_register_block_type')) {
        return;
    }

    $block_files = redapple_get_block_files();

    if (empty($block_files)) {
        return;
    }

    // Load the shared block icon once (not once per block).
    $svg_icon_path = get_template_directory() . '/assets/images/block-icon.svg';
    $block_icon    = file_exists($svg_icon_path)
        ? file_get_contents($svg_icon_path)
        : '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><circle cx="8" cy="8" r="8" fill="#000"/></svg>';

    foreach ($block_files as $file) {

        $meta = redapple_block_meta_from_path($file);

        acf_register_block_type(array(
            'name'            => $meta['name'],
            'title'           => $meta['title'],
            'category'        => $meta['category'],
            'icon'            => $block_icon,
            // 'edit' = show the ACF fields inline in the block canvas (not the sidebar).
            // NOTE: do NOT set supports.mode => false here — in this ACF version that
            // locks the block to PREVIEW mode and pushes the fields into the sidebar.
            'mode'            => 'edit',
            'align'           => 'wide',
            'supports'        => array(
                'anchor' => true,
                'jsx'    => true,
                'align'  => false,
            ),
            'example'         => array(
                'attributes' => array(
                    'mode' => 'preview',
                ),
            ),
            'render_callback' => function ($block, $content = '', $is_preview = false, $post_id = 0) use ($file) {
                // The template can use $block, $content, $is_preview, $post_id and get_field().
                include $file;
            },
        ));
    }
}
add_action('acf/init', 'theme_modules_init');

/**
 * Keep every ACF block open in EDIT mode in the editor.
 *
 * Registering the blocks with 'mode' => 'edit' only sets the default for a
 * block that has never been saved with a mode of its own. Once "preview" is
 * stored in the block's comment in post_content it wins, and that block keeps
 * reopening in preview mode with its fields hidden.
 *
 * The script filters the `mode` attribute as blocks are parsed out of
 * post_content, so every acf/* block starts in edit mode no matter what is
 * stored — without dispatching anything, so the post is not flagged as having
 * unsaved changes. See assets/js/admin-blocks.js.
 *
 * NOTE: this is deliberately done in JS rather than with
 * supports.mode => false, which in this ACF version locks the block to preview
 * and pushes the fields into the sidebar (see the registration call above).
 */
function redapple_enqueue_block_editor_assets()
{
    $handle   = 'redapple-admin-blocks';
    $rel_path = '/assets/js/admin-blocks.js';
    $abs_path = get_template_directory() . $rel_path;

    if (! file_exists($abs_path)) {
        return;
    }

    wp_enqueue_script(
        $handle,
        get_template_directory_uri() . $rel_path,
        array('wp-hooks', 'wp-blocks'),
        filemtime($abs_path),
        true
    );
}
add_action('enqueue_block_editor_assets', 'redapple_enqueue_block_editor_assets');

/**
 * Register one editor block category per pages-block subfolder, so the
 * auto-registered blocks group by area (Home, Servizi, …) in the inserter.
 *
 * @param array $categories Existing block categories.
 * @return array
 */
function redapple_register_block_categories($categories)
{
    $block_root = get_template_directory() . '/page-templates/pages-block/';

    if (! is_dir($block_root)) {
        return $categories;
    }

    $existing = wp_list_pluck($categories, 'slug');

    foreach (glob($block_root . '*', GLOB_ONLYDIR) as $dir) {
        $area = basename($dir);
        $slug = 'redapple-' . sanitize_title($area);

        if (in_array($slug, $existing, true)) {
            continue;
        }

        $categories[] = array(
            'slug'  => $slug,
            'title' => ucwords(str_replace('-', ' ', $area)) . ' Blocks',
        );
        $existing[] = $slug;
    }

    return $categories;
}
add_filter('block_categories_all', 'redapple_register_block_categories');
