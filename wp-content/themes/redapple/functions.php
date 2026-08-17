<?php
add_filter('acf/format_value/type=text', 'do_shortcode');
include_once("inc/ajax/ajax-data.php");
include_once("inc/acf-theme-options.php");
include_once("inc/db-table.php");
include_once("inc/mail-sending.php");
include_once("inc/contact-form.php");
include_once("inc/collections.php");
include_once("inc/blog.php");
include_once("inc/woo-hook.php");
include_once("inc/admin-menu.php");
include_once("inc/acf-blocks-builder.php");
include_once("inc/acf-data.php");
include_once("inc/block-import.php");
include_once("inc/certifications.php");
include_once("inc/our-story.php");
include_once("inc/user-extra-func.php");




/**
 * redapple functions and definitions
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

// redapple's includes directory.
$understrap_inc_dir = 'inc';

// Array of files to include.
$understrap_includes = array(
	'/theme-settings.php',                  // Initialize theme default settings.
	'/setup.php',                           // Theme setup and custom theme supports.
	'/widgets.php',                         // Register widget area.
	'/enqueue.php',                         // Enqueue scripts and styles.
	'/template-tags.php',                   // Custom template tags for this theme.
	'/pagination.php',                      // Custom pagination for this theme.
	'/hooks.php',                           // Custom hooks.
	'/extras.php',                          // Custom functions that act independently of the theme templates.
	'/customizer.php',                      // Customizer additions.
	'/custom-comments.php',                 // Custom Comments file.
	'/class-wp-bootstrap-navwalker.php',    // Load custom WordPress nav walker. Trying to get deeper navigation? Check out: https://github.com/redapple/redapple/issues/567.
	'/editor.php',                          // Load Editor functions.
	'/block-editor.php',                    // Load Block Editor functions.
	'/deprecated.php',                      // Load deprecated functions.
	// '/tgm.php',                      	// Load deprecated functions.
//      '/wp-bakery-shortcode.php',             // Load deprecated functions.
// 	'/gutenberg-blocks.php',            // Load deprecated functions.
//      '/elementor-shortcode.php',             // Load deprecated functions.
	

);

// Load WooCommerce functions if WooCommerce is activated.
if (class_exists('WooCommerce')) {
	$understrap_includes[] = '/woocommerce.php';
}

// Load Jetpack compatibility file if Jetpack is activiated.
if (class_exists('Jetpack')) {
	$understrap_includes[] = '/jetpack.php';
}

// Include files.
foreach ($understrap_includes as $file) {
	require_once get_theme_file_path($understrap_inc_dir . $file);
}

// header class 
function header_class_setup($class)
{
	if (is_front_page()) {
	} else {
		$class = ' ';
	}
	return $class;
}
add_filter('class_change_as_page', 'header_class_setup');


function wp_bakery_dropdown_css()
{
?>
	<style>
		.wpb-input.wpb-select.dropdown.yes {
			max-width: 100%;
		}

		.wpb-textarea_raw_html {
	            color: #000 !important; 
	            font-size: 16px !important; 
	            height: 120px;
	        }
		.accordion-section-title button.accordion-trigger {
		    height: unset !important;
		}
	</style>
<?php
}
add_action('admin_enqueue_scripts', 'wp_bakery_dropdown_css');

// Allow SVG Upload
function allow_svg_upload_for_admins($mimes)
{
    $mimes['svg']  = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_svg_upload_for_admins');

/**
 * ------------------------------------------------------------------
 * Auto-include ACF field group definitions
 * ------------------------------------------------------------------
 * Recursively requires every .php file found inside:
 *
 *   /page-templates/acf-fields/**   → ACF local field group definitions
 *
 * It walks EVERY subfolder (home, servizi, …) at any depth, so a new
 * field file such as /page-templates/acf-fields/servizi/sec-1.php is
 * picked up automatically — you never have to edit functions.php again.
 *
 * NOTE: The block render templates in /page-templates/pages-block/** are
 * deliberately NOT required here. They are registered as ACF blocks and
 * included on demand by inc/acf-blocks-builder.php, so requiring them here
 * would render their markup at the wrong time.
 *
 * Hooked to `acf/init` so acf_add_local_field_group() is available and fires
 * at the correct time.
 */
function redapple_autoload_acf_fields()
{
    $base_dir = get_template_directory() . '/page-templates/acf-fields';

    if (! is_dir($base_dir)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($base_dir, FilesystemIterator::SKIP_DOTS)
    );

    // Collect all .php files first so we can load them in a predictable order.
    $files = array();
    foreach ($iterator as $file_info) {
        if ($file_info->isFile() && 'php' === strtolower($file_info->getExtension())) {
            $files[] = $file_info->getPathname();
        }
    }

    // Deterministic order: e.g. home/ before servizi/, sec-1.php before sec-2.php.
    sort($files, SORT_STRING);

    foreach ($files as $file) {
        require_once $file;
    }
}
add_action('acf/init', 'redapple_autoload_acf_fields');
