<?php
/**
 * Scyavuru shop taxonomies, terms & sample products.
 * ------------------------------------------------------------------
 * Turns the faceted filter sidebar in scyavuru/shop.html into real
 * WordPress data:
 *
 *   1. Registers the 5 custom product taxonomies (the accordion titles).
 *   2. Seeds every term listed under each accordion.
 *   3. Creates the 8 sample products and links each to its terms.
 *
 * The taxonomy keys match the shop.html `data-tax` attributes
 * (collection, type, use, texture, features) so the static template and
 * WordPress stay in sync and the filter can be wired to real data later.
 *
 * Term + product seeding runs ONCE, guarded by the option
 * `scy_shop_seed_version`. Bump SCY_SHOP_SEED_VERSION to re-seed
 * (already-created terms/products are skipped, so it is safe to re-run).
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

if (! defined('SCY_SHOP_SEED_VERSION')) {
    define('SCY_SHOP_SEED_VERSION', '1');
}

// Bump to re-apply the Technical Data Sheet default across all products.
// v2: value was an attachment ID on an ACF File field.
// v3: the sheet is now WooCommerce's own downloadable file — the ACF
//     "Product Documents" box is gone and every product is marked
//     downloadable with this single PDF attached.
if (! defined('SCY_DATA_SHEET_VERSION')) {
    define('SCY_DATA_SHEET_VERSION', '3');
}

// Meta key / ACF field name / field key for the Technical Data Sheet file.
if (! defined('SCY_DATA_SHEET_META_KEY')) {
    define('SCY_DATA_SHEET_META_KEY', 'technical_data_sheet');
}
if (! defined('SCY_DATA_SHEET_FIELD_KEY')) {
    define('SCY_DATA_SHEET_FIELD_KEY', 'field_scy_technical_data_sheet');
}

// Path of the default PDF, relative to the uploads directory.
if (! defined('SCY_DATA_SHEET_RELPATH')) {
    define('SCY_DATA_SHEET_RELPATH', '2026/08/sample.pdf');
}

/*
 * The "Product Documents" ACF box used to live here. The Technical Data
 * Sheet is now WooCommerce's own downloadable file (Product data →
 * General → Downloadable files), so the duplicate meta box was removed.
 * scy_set_product_data_sheet() below writes that download instead.
 */

/**
 * URL of the default Technical Data Sheet PDF, built from the uploads path
 * so it stays correct if the domain changes.
 *
 * @return string
 */
function scy_data_sheet_url() {
    $uploads = wp_upload_dir();
    return trailingslashit($uploads['baseurl']) . SCY_DATA_SHEET_RELPATH;
}

/**
 * Get (or create) the Media Library attachment for the default data-sheet
 * PDF and return its ID. Returns 0 if the file cannot be found.
 *
 * @return int
 */
function scy_data_sheet_attachment_id() {
    // Already in the Media Library?
    $found = get_posts(array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'fields'         => 'ids',
        'posts_per_page' => 1,
        'no_found_rows'  => true,
        'meta_key'       => '_wp_attached_file',
        'meta_value'     => SCY_DATA_SHEET_RELPATH,
    ));
    if (! empty($found)) {
        return (int) $found[0];
    }

    // Register the existing physical file as an attachment (no file copy).
    $uploads = wp_upload_dir();
    $file    = trailingslashit($uploads['basedir']) . SCY_DATA_SHEET_RELPATH;
    if (! file_exists($file)) {
        return 0;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';

    $filetype  = wp_check_filetype($file, null);
    $attach_id = wp_insert_attachment(array(
        'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'application/pdf',
        'post_title'     => 'Technical Data Sheet',
        'post_content'   => '',
        'post_status'    => 'inherit',
        'guid'           => scy_data_sheet_url(),
    ), $file);

    if (is_wp_error($attach_id) || ! $attach_id) {
        return 0;
    }

    $meta = wp_generate_attachment_metadata($attach_id, $file);
    wp_update_attachment_metadata($attach_id, $meta);

    return (int) $attach_id;
}

/**
 * Attach the Technical Data Sheet to a product as its single downloadable
 * file, and flag the product downloadable.
 *
 * Replaces the old ACF File field: the sheet now lives in WooCommerce's
 * own "Downloadable files" table, so there is one place to manage it.
 * Any existing downloads are replaced — the admin UI is limited to one
 * row (see scy_single_downloadable_file_ui() in inc/woo-hook.php).
 *
 * @param int $post_id       Product ID.
 * @param int $attachment_id Data-sheet attachment ID.
 */
function scy_set_product_data_sheet($post_id, $attachment_id) {
    if (! $attachment_id || ! function_exists('wc_get_product')) {
        return;
    }

    $url = wp_get_attachment_url($attachment_id);

    if (! $url) {
        return;
    }

    $product = wc_get_product($post_id);

    if (! $product) {
        return;
    }

    $download = new WC_Product_Download();
    $download->set_id(md5($url));
    $download->set_name(__('Technical Data Sheet', 'redapple'));
    $download->set_file($url);

    $product->set_downloadable(true);
    $product->set_downloads(array($download->get_id() => $download));
    $product->set_download_limit(-1);  // Unlimited re-downloads.
    $product->set_download_expiry(-1); // Never expires.
    $product->save();

    // Clean up the meta the retired ACF field left behind.
    delete_post_meta($post_id, SCY_DATA_SHEET_META_KEY);
    delete_post_meta($post_id, '_' . SCY_DATA_SHEET_META_KEY);
}

/**
 * Taxonomy definitions, keyed by taxonomy slug.
 * `label` is the accordion title; `terms` are the list items inside it.
 *
 * @return array
 */
function scy_shop_taxonomies() {
    return array(
        'collection' => array(
            'label'    => 'By Collection',
            'singular' => 'Collection',
            'terms'    => array('Pistachio', 'Almond', 'Peanut', 'Orange', 'Hazelnut', 'Cocoa', 'Mixed Flavors', 'Professional', 'Performance'),
        ),
        'type' => array(
            'label'    => 'By Product Type',
            'singular' => 'Product Type',
            'terms'    => array('Spreadable Creams', 'Pure Pastes', 'Pestos', 'Topping Sauces', 'Shelled Nuts', 'Crunchy Creams'),
        ),
        'use' => array(
            'label'    => 'By Intended Use',
            'singular' => 'Intended Use',
            'terms'    => array('Breakfast', 'Baking & Pastry', 'Snacking', 'Professional Use'),
        ),
        'texture' => array(
            'label'    => 'By Texture',
            'singular' => 'Texture',
            'terms'    => array('Smooth', 'Creamy', 'Crunchy'),
        ),
        'features' => array(
            'label'    => 'By Features',
            'singular' => 'Feature',
            'terms'    => array('No Palm Oil', 'No Added Sugar', 'Vegan', 'Gluten Free'),
        ),
    );
}

/**
 * The 8 sample products from shop.html, with their term assignments.
 * `key` is a stable, unique slug used to prevent duplicate seeding.
 *
 * @return array
 */
function scy_shop_products() {
    return array(
        array(
            'key'   => 'scy-orange-cream-spread',
            'title' => 'Orange Cream',
            'price' => '9.90',
            'image' => '1.png',
            'terms' => array(
                'collection' => array('Orange'),
                'type'       => array('Spreadable Creams'),
                'use'        => array('Breakfast', 'Snacking'),
                'texture'    => array('Smooth', 'Creamy'),
                'features'   => array('No Palm Oil', 'Gluten Free'),
            ),
        ),
        array(
            'key'   => 'scy-pistachio-cream-100',
            'title' => 'Pistacchio Cream 100%',
            'price' => '24.90',
            'image' => '2.png',
            'terms' => array(
                'collection' => array('Pistachio', 'Professional'),
                'type'       => array('Pure Pastes'),
                'use'        => array('Baking & Pastry', 'Professional Use'),
                'texture'    => array('Smooth'),
                'features'   => array('No Palm Oil', 'No Added Sugar', 'Vegan', 'Gluten Free'),
            ),
        ),
        array(
            'key'   => 'scy-pistachio-cream-45',
            'title' => 'Pistacchio Cream 45%',
            'price' => '14.90',
            'image' => '3.png',
            'terms' => array(
                'collection' => array('Pistachio'),
                'type'       => array('Spreadable Creams'),
                'use'        => array('Breakfast', 'Snacking'),
                'texture'    => array('Creamy'),
                'features'   => array('No Palm Oil', 'Gluten Free'),
            ),
        ),
        array(
            'key'   => 'scy-orange-cream-topping',
            'title' => 'Orange Cream',
            'price' => '10.90',
            'image' => '4.png',
            'terms' => array(
                'collection' => array('Orange', 'Mixed Flavors'),
                'type'       => array('Topping Sauces'),
                'use'        => array('Baking & Pastry'),
                'texture'    => array('Creamy'),
                'features'   => array('No Added Sugar', 'Vegan'),
            ),
        ),
        array(
            'key'   => 'scy-pistachio-cream-45-crunchy',
            'title' => 'Pistacchio Cream 45%',
            'price' => '15.90',
            'image' => '5.png',
            'terms' => array(
                'collection' => array('Pistachio', 'Performance'),
                'type'       => array('Crunchy Creams'),
                'use'        => array('Snacking'),
                'texture'    => array('Crunchy'),
                'features'   => array('Vegan', 'Gluten Free'),
            ),
        ),
        array(
            'key'   => 'scy-pistachio-cream-100-pro',
            'title' => 'Pistacchio Cream 100%',
            'price' => '26.90',
            'image' => '6.png',
            'terms' => array(
                'collection' => array('Pistachio', 'Professional'),
                'type'       => array('Pure Pastes', 'Shelled Nuts'),
                'use'        => array('Professional Use'),
                'texture'    => array('Smooth'),
                'features'   => array('No Palm Oil', 'Vegan'),
            ),
        ),
        array(
            'key'   => 'scy-pistachio-spread-100',
            'title' => 'Pistacchio Spread 100%',
            'price' => '22.90',
            'image' => '2.png',
            'terms' => array(
                'collection' => array('Pistachio'),
                'type'       => array('Spreadable Creams'),
                'use'        => array('Breakfast', 'Snacking'),
                'texture'    => array('Creamy'),
                'features'   => array('No Palm Oil', 'Gluten Free'),
            ),
        ),
        array(
            'key'   => 'scy-pistachio-paste-45',
            'title' => 'Pistacchio Paste 45%',
            'price' => '16.90',
            'image' => '3.png',
            'terms' => array(
                'collection' => array('Pistachio', 'Professional'),
                'type'       => array('Pure Pastes'),
                'use'        => array('Baking & Pastry', 'Professional Use'),
                'texture'    => array('Smooth'),
                'features'   => array('No Palm Oil', 'Vegan', 'Gluten Free'),
            ),
        ),
    );
}

/**
 * 1) Register the taxonomies against the `product` post type.
 *    They appear under the Products admin menu, each with its own
 *    edit-tags.php page (?taxonomy=collection&post_type=product, etc.).
 */
function scy_register_shop_taxonomies() {
    $object_type = post_type_exists('product') ? 'product' : 'post';

    foreach (scy_shop_taxonomies() as $slug => $tax) {
        if (taxonomy_exists($slug)) {
            continue;
        }

        $labels = array(
            'name'                       => $tax['label'],
            'singular_name'              => $tax['singular'],
            'menu_name'                  => $tax['label'],
            'all_items'                  => 'All ' . $tax['singular'],
            'edit_item'                  => 'Edit ' . $tax['singular'],
            'view_item'                  => 'View ' . $tax['singular'],
            'update_item'                => 'Update ' . $tax['singular'],
            'add_new_item'               => 'Add New ' . $tax['singular'],
            'new_item_name'              => 'New ' . $tax['singular'] . ' Name',
            'search_items'               => 'Search ' . $tax['label'],
            'parent_item'                => 'Parent ' . $tax['singular'],
            'parent_item_colon'          => 'Parent ' . $tax['singular'] . ':',
            'not_found'                  => 'No ' . strtolower($tax['singular']) . ' found',
            'separate_items_with_commas' => 'Separate ' . strtolower($tax['label']) . ' with commas',
            'add_or_remove_items'        => 'Add or remove ' . strtolower($tax['label']),
            'choose_from_most_used'      => 'Choose from the most used ' . strtolower($tax['label']),
        );

        register_taxonomy($slug, $object_type, array(
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => false, // keep the Products list table clean
            'show_in_rest'      => true,
            'show_in_nav_menus' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => $slug, 'with_front' => false),
        ));
    }
}
add_action('init', 'scy_register_shop_taxonomies', 11);

/**
 * 2) + 3) Seed terms and sample products. Runs once (guarded by option).
 */
function scy_seed_shop_data() {
    // Skip AJAX / cron so seeding only fires on a real admin page load.
    if ((defined('DOING_AJAX') && DOING_AJAX) || (defined('DOING_CRON') && DOING_CRON)) {
        return;
    }

    if (get_option('scy_shop_seed_version') === SCY_SHOP_SEED_VERSION) {
        return;
    }

    // Ensure the taxonomies exist before inserting terms.
    scy_register_shop_taxonomies();

    // --- Seed terms ---
    foreach (scy_shop_taxonomies() as $slug => $tax) {
        if (! taxonomy_exists($slug)) {
            continue;
        }
        foreach ($tax['terms'] as $term_name) {
            if (! term_exists($term_name, $slug)) {
                wp_insert_term($term_name, $slug);
            }
        }
    }

    // --- Seed products (WooCommerce only) ---
    if (post_type_exists('product')) {
        foreach (scy_shop_products() as $product) {
            scy_seed_one_product($product);
        }
    }

    // Refresh permalinks so the new taxonomy term URLs resolve.
    flush_rewrite_rules(false);

    update_option('scy_shop_seed_version', SCY_SHOP_SEED_VERSION);
}
add_action('admin_init', 'scy_seed_shop_data');

/**
 * Apply the Technical Data Sheet PDF as meta on EVERY product
 * (not just the seeded samples). Runs once per SCY_DATA_SHEET_VERSION.
 */
function scy_apply_data_sheet_meta() {
    if ((defined('DOING_AJAX') && DOING_AJAX) || (defined('DOING_CRON') && DOING_CRON)) {
        return;
    }

    if (get_option('scy_data_sheet_version') === SCY_DATA_SHEET_VERSION) {
        return;
    }

    if (! post_type_exists('product')) {
        return;
    }

    $attachment_id = scy_data_sheet_attachment_id();
    if (! $attachment_id) {
        return; // File not found yet — try again on the next load.
    }

    $product_ids = get_posts(array(
        'post_type'      => 'product',
        'post_status'    => 'any',
        'fields'         => 'ids',
        'posts_per_page' => -1,
        'no_found_rows'  => true,
    ));

    foreach ($product_ids as $product_id) {
        scy_set_product_data_sheet($product_id, $attachment_id);
    }

    update_option('scy_data_sheet_version', SCY_DATA_SHEET_VERSION);
}
add_action('admin_init', 'scy_apply_data_sheet_meta', 20);

/**
 * Create a single sample product and link it to its terms.
 * Idempotent: identified by the `_scy_seed_key` meta value.
 *
 * @param array $product One entry from scy_shop_products().
 */
function scy_seed_one_product($product) {
    $existing = get_posts(array(
        'post_type'      => 'product',
        'post_status'    => 'any',
        'meta_key'       => '_scy_seed_key',
        'meta_value'     => $product['key'],
        'fields'         => 'ids',
        'posts_per_page' => 1,
        'no_found_rows'  => true,
    ));
    if (! empty($existing)) {
        return;
    }

    $post_id = wp_insert_post(array(
        'post_title'  => $product['title'],
        'post_name'   => $product['key'],
        'post_status' => 'publish',
        'post_type'   => 'product',
    ));

    if (is_wp_error($post_id) || ! $post_id) {
        return;
    }

    update_post_meta($post_id, '_scy_seed_key', $product['key']);

    // Assign the custom taxonomy terms.
    foreach ($product['terms'] as $tax => $terms) {
        if (taxonomy_exists($tax)) {
            wp_set_object_terms($post_id, $terms, $tax, false);
        }
    }

    // Make it a visible, in-stock simple WooCommerce product.
    if (taxonomy_exists('product_type')) {
        wp_set_object_terms($post_id, 'simple', 'product_type', false);
    }

    if (! empty($product['price'])) {
        update_post_meta($post_id, '_regular_price', $product['price']);
        update_post_meta($post_id, '_price', $product['price']);
    }
    update_post_meta($post_id, '_visibility', 'visible');
    update_post_meta($post_id, '_stock_status', 'instock');
    update_post_meta($post_id, '_manage_stock', 'no');
    update_post_meta($post_id, '_sku', strtoupper(str_replace('-', '', $product['key'])));

    // Technical Data Sheet PDF (ACF File field, shown as the shop link).
    scy_set_product_data_sheet($post_id, scy_data_sheet_attachment_id());

    // Best-effort featured image from the static template assets.
    if (! empty($product['image'])) {
        scy_attach_product_image($post_id, $product['image']);
    }
}

/**
 * Sideload a product image from the theme's shop template assets and
 * set it as the featured image. Silently no-ops if the file is missing.
 *
 * @param int    $post_id  Product ID.
 * @param string $filename File name inside scyavuru/assets/images/shop/.
 */
function scy_attach_product_image($post_id, $filename) {
    if (has_post_thumbnail($post_id)) {
        return;
    }

    $source = get_template_directory() . '/scyavuru/assets/images/shop/' . $filename;
    if (! file_exists($source)) {
        return;
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $upload = wp_upload_bits('scy-' . $post_id . '-' . $filename, null, file_get_contents($source));
    if (! empty($upload['error'])) {
        return;
    }

    $filetype  = wp_check_filetype($upload['file'], null);
    $attach_id = wp_insert_attachment(array(
        'post_mime_type' => $filetype['type'],
        'post_title'     => sanitize_file_name(pathinfo($upload['file'], PATHINFO_FILENAME)),
        'post_content'   => '',
        'post_status'    => 'inherit',
    ), $upload['file'], $post_id);

    if (is_wp_error($attach_id) || ! $attach_id) {
        return;
    }

    $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
    wp_update_attachment_metadata($attach_id, $attach_data);
    set_post_thumbnail($post_id, $attach_id);
}

/* ==================================================================
 * Product Page Content — seed real copy for the sample products.
 * ------------------------------------------------------------------
 * Fills the ACF "Product Page Content" fields (specs, certifications,
 * nutritional benefits, why-you'll-love-it) and the short description
 * for each seeded product. Runs once per SCY_CONTENT_SEED_VERSION and
 * only writes fields that are still EMPTY, so manual edits are never
 * overwritten. Bump the version to re-run for newly emptied fields.
 * ================================================================== */

if (! defined('SCY_CONTENT_SEED_VERSION')) {
    define('SCY_CONTENT_SEED_VERSION', '1');
}

/**
 * Per-product editorial content, keyed by the product seed key.
 *
 * @return array
 */
function scy_product_content() {
    $pistachio_nutri = array('Plant Protein', 'Healthy Unsaturated Fats', 'Dietary Fiber', 'Vitamin E', 'Magnesium', 'Potassium');
    $orange_nutri    = array('Vitamin C', 'Natural Antioxidants', 'Citrus Aroma Oils', 'Source of Natural Energy');

    $pistachio_why = array(
        'Unlike conventional pistachio spreads, our recipe lets the ingredient\'s true character shine — nothing hidden behind fillers or artificial flavours.',
        'Slow, careful processing preserves the natural aroma and nutritional properties, giving a smooth product trusted by chefs and food lovers around the world.',
    );
    $orange_why = array(
        'Made from sun-ripened Sicilian oranges, every jar captures the bright, fragrant citrus character the island is famous for.',
        'Gently prepared to protect the fruit\'s natural aroma, it brings a fresh burst of Sicily to breakfast tables and desserts alike.',
    );

    return array(
        'scy-orange-cream-spread' => array(
            'ingredient' => 'Sicilian Oranges',
            'texture'    => 'Smooth & Creamy',
            'short'      => 'A bright, velvety spread made from sun-ripened Sicilian oranges — smooth, fragrant and perfect on warm bread, pancakes or pastries.',
            'certs'      => array('Made in Sicily', 'No Palm Oil', 'Gluten Free', 'Premium Quality Ingredients'),
            'nutri'      => $orange_nutri,
            'why'        => $orange_why,
        ),
        'scy-pistachio-cream-100' => array(
            'ingredient' => '100% Pistachios',
            'texture'    => 'Smooth',
            'short'      => 'Crafted exclusively from carefully selected pistachios, delivering the authentic flavour, naturally vibrant colour and smooth texture of one of Sicily\'s most treasured ingredients.',
            'certs'      => array('Made in Sicily', 'No Palm Oil', 'No Added Sugar', 'Vegan', 'Gluten Free', 'Premium Quality Ingredients'),
            'nutri'      => $pistachio_nutri,
            'why'        => $pistachio_why,
        ),
        'scy-pistachio-cream-45' => array(
            'ingredient' => '45% Pistachios',
            'texture'    => 'Creamy',
            'short'      => 'A rich, spreadable pistachio cream that balances intense flavour with a silky, easy-to-spread texture — an everyday indulgence.',
            'certs'      => array('Made in Sicily', 'No Palm Oil', 'Gluten Free', 'Premium Quality Ingredients'),
            'nutri'      => $pistachio_nutri,
            'why'        => $pistachio_why,
        ),
        'scy-orange-cream-topping' => array(
            'ingredient' => 'Sicilian Oranges',
            'texture'    => 'Creamy',
            'short'      => 'A luscious orange topping sauce with a creamy finish — ideal for drizzling over desserts, gelato and pastries.',
            'certs'      => array('Made in Sicily', 'No Added Sugar', 'Vegan', 'Premium Quality Ingredients'),
            'nutri'      => $orange_nutri,
            'why'        => $orange_why,
        ),
        'scy-pistachio-cream-45-crunchy' => array(
            'ingredient' => '45% Pistachios',
            'texture'    => 'Crunchy',
            'short'      => 'A crunchy pistachio cream with real texture and bold flavour — made for snacking and creative recipes.',
            'certs'      => array('Made in Sicily', 'Vegan', 'Gluten Free', 'Premium Quality Ingredients'),
            'nutri'      => $pistachio_nutri,
            'why'        => $pistachio_why,
        ),
        'scy-pistachio-cream-100-pro' => array(
            'ingredient' => '100% Pistachios',
            'texture'    => 'Smooth',
            'short'      => 'A pure 100% pistachio paste made for professionals — intense, smooth and endlessly versatile in pastry and gelato.',
            'certs'      => array('Made in Sicily', 'No Palm Oil', 'Vegan', 'Premium Quality Ingredients'),
            'nutri'      => $pistachio_nutri,
            'why'        => $pistachio_why,
        ),
        'scy-pistachio-spread-100' => array(
            'ingredient' => '100% Pistachios',
            'texture'    => 'Creamy',
            'short'      => 'An indulgent 100% pistachio spread with a creamy texture and pure, authentic Sicilian flavour.',
            'certs'      => array('Made in Sicily', 'No Palm Oil', 'Gluten Free', 'Premium Quality Ingredients'),
            'nutri'      => $pistachio_nutri,
            'why'        => $pistachio_why,
        ),
        'scy-pistachio-paste-45' => array(
            'ingredient' => '45% Pistachios',
            'texture'    => 'Smooth',
            'short'      => 'A smooth 45% pistachio paste crafted for baking and pastry — dependable flavour and consistency in every batch.',
            'certs'      => array('Made in Sicily', 'No Palm Oil', 'Vegan', 'Gluten Free', 'Premium Quality Ingredients'),
            'nutri'      => $pistachio_nutri,
            'why'        => $pistachio_why,
        ),
    );
}

/**
 * Build the Product Details spec rows for a product.
 *
 * @param string $title      Product title.
 * @param string $ingredient Main ingredient.
 * @param string $texture    Texture description.
 * @return array Rows keyed by ACF sub-field name.
 */
function scy_build_specs($title, $ingredient, $texture) {
    return array(
        array('spec_label' => 'Product Name',    'spec_value' => $title),
        array('spec_label' => 'Main Ingredient', 'spec_value' => $ingredient),
        array('spec_label' => 'Texture',         'spec_value' => $texture),
        array('spec_label' => 'Origin',          'spec_value' => 'Sicily, Italy'),
        array('spec_label' => 'Net Weight',      'spec_value' => '200 g'),
        array('spec_label' => 'Shelf Life',      'spec_value' => '18 months'),
        array('spec_label' => 'Storage',         'spec_value' => 'Cool & Dry Place'),
    );
}

/**
 * Seed the Product Page Content for every sample product (once).
 * Only empty fields are written, so manual edits are preserved.
 */
function scy_seed_product_content() {
    if ((defined('DOING_AJAX') && DOING_AJAX) || (defined('DOING_CRON') && DOING_CRON)) {
        return;
    }
    if (get_option('scy_content_seed_version') === SCY_CONTENT_SEED_VERSION) {
        return;
    }
    if (! post_type_exists('product') || ! function_exists('update_field')) {
        return;
    }

    foreach (scy_product_content() as $key => $data) {
        $found = get_posts(array(
            'post_type'      => 'product',
            'post_status'    => 'any',
            'fields'         => 'ids',
            'posts_per_page' => 1,
            'no_found_rows'  => true,
            'meta_key'       => '_scy_seed_key',
            'meta_value'     => $key,
        ));
        if (empty($found)) {
            continue;
        }
        $post_id = (int) $found[0];
        $post    = get_post($post_id);

        // Short description (post excerpt) — only if empty.
        if ($post && '' === trim((string) $post->post_excerpt)) {
            wp_update_post(array(
                'ID'           => $post_id,
                'post_excerpt' => $data['short'],
            ));
        }

        // Product Details spec table.
        if (! get_field('product_specs', $post_id)) {
            update_field('product_specs', scy_build_specs($post->post_title, $data['ingredient'], $data['texture']), $post_id);
        }

        // Certifications.
        if (! get_field('certifications', $post_id)) {
            update_field('certifications', implode("\n", $data['certs']), $post_id);
        }

        // Nutritional Benefits.
        if (! get_field('nutritional_benefits', $post_id)) {
            update_field('nutritional_benefits', implode("\n", $data['nutri']), $post_id);
        }

        // Why You'll Love It.
        if (! get_field('why_love_it', $post_id)) {
            $html = '';
            foreach ($data['why'] as $para) {
                $html .= '<p>' . $para . '</p>';
            }
            update_field('why_love_it', $html, $post_id);
        }
    }

    update_option('scy_content_seed_version', SCY_CONTENT_SEED_VERSION);
}
add_action('admin_init', 'scy_seed_product_content', 30);

/**
 * Hide the default WooCommerce "Product description" (long-description)
 * editor on the product edit screen. Product page content is managed
 * through the ACF "Product Page Content" fields instead, so the built-in
 * editor is redundant.
 */
function scy_hide_product_long_description() {
    remove_post_type_support('product', 'editor');
}
add_action('init', 'scy_hide_product_long_description', 99);

/**
 * Refresh the header cart-count badge through WooCommerce AJAX fragments,
 * so it updates instantly whenever a product is added to the cart (used by
 * the AJAX "Add to Cart" on the single product template).
 *
 * @param array $fragments Selector => HTML map.
 * @return array
 */
function scy_cart_count_fragment($fragments) {
    if (! (function_exists('WC') && WC()->cart)) {
        return $fragments;
    }
    $count = WC()->cart->get_cart_contents_count();
    $fragments['span.nav-cart-count'] =
        '<span class="nav-cart-count' . ($count > 0 ? ' is-visible' : '') . '" aria-hidden="true">' . esc_html($count) . '</span>';
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'scy_cart_count_fragment');

/**
 * Return this product's current quantity in the cart.
 *
 * @param int $product_id Product ID.
 * @return int
 */
function scy_product_cart_qty($product_id) {
    $qty = 0;
    if (function_exists('WC') && WC()->cart) {
        foreach (WC()->cart->get_cart() as $item) {
            if ((int) $item['product_id'] === (int) $product_id) {
                $qty += (int) $item['quantity'];
            }
        }
    }
    return $qty;
}

/**
 * AJAX: set the cart quantity for a single product (used by the single
 * product template's "Add to Cart"). Uses SET semantics so the on-page
 * quantity stepper and the header cart badge always stay in sync.
 * Works for both logged-in and guest visitors.
 */
function scy_ajax_update_cart() {
    check_ajax_referer('scy_cart', 'nonce');

    if (! function_exists('WC') || ! WC()->cart) {
        wp_send_json_error(array('message' => 'Cart unavailable'));
    }

    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    $quantity   = isset($_POST['quantity']) ? max(0, (int) $_POST['quantity']) : 1;

    if (! $product_id) {
        wp_send_json_error(array('message' => 'Missing product'));
    }

    // Set THIS product's line to the chosen quantity. Any other products
    // already in the cart are left untouched, so multiple different products
    // can be added and each keeps its own quantity.
    $found_key = '';
    foreach (WC()->cart->get_cart() as $key => $item) {
        if ((int) $item['product_id'] === $product_id && empty($item['variation_id'])) {
            $found_key = $key;
            break;
        }
    }

    if ($found_key) {
        WC()->cart->set_quantity($found_key, $quantity, true);
    } elseif ($quantity > 0) {
        WC()->cart->add_to_cart($product_id, $quantity);
    }

    WC()->cart->calculate_totals();

    wp_send_json_success(array(
        'count'       => WC()->cart->get_cart_contents_count(),
        'product_qty' => scy_product_cart_qty($product_id),
        'fragments'   => apply_filters('woocommerce_add_to_cart_fragments', array()),
    ));
}
add_action('wp_ajax_scy_update_cart', 'scy_ajax_update_cart');
add_action('wp_ajax_nopriv_scy_update_cart', 'scy_ajax_update_cart');

/* ==================================================================
 * WISHLIST — a lightweight, persistent product wishlist.
 * ------------------------------------------------------------------
 * Stored in a cookie for guests and in user meta for logged-in users,
 * so the heart on the product page saves/removes products, remembers
 * the list, and a Wishlist page lists everything saved.
 * ================================================================== */

if (! defined('SCY_WISHLIST_PAGE_VERSION')) {
    define('SCY_WISHLIST_PAGE_VERSION', '1');
}

/**
 * Current visitor's wishlist as an array of product IDs.
 *
 * @return int[]
 */
function scy_get_wishlist() {
    $ids = array();
    if (is_user_logged_in()) {
        $meta = get_user_meta(get_current_user_id(), '_scy_wishlist', true);
        if (is_array($meta)) {
            $ids = $meta;
        }
    } elseif (! empty($_COOKIE['scy_wishlist'])) {
        $ids = array_map('absint', explode(',', sanitize_text_field(wp_unslash($_COOKIE['scy_wishlist']))));
    }
    return array_values(array_unique(array_filter(array_map('absint', $ids))));
}

/**
 * Is a product in the current wishlist?
 *
 * @param int $product_id Product ID.
 * @return bool
 */
function scy_in_wishlist($product_id) {
    return in_array((int) $product_id, scy_get_wishlist(), true);
}

/**
 * URL of the Wishlist page (falls back to /wishlist/).
 *
 * @return string
 */
function scy_wishlist_url() {
    $page = get_page_by_path('wishlist');
    if ($page) {
        return get_permalink($page->ID);
    }
    return home_url('/wishlist/');
}

/**
 * Persist the wishlist to user meta (if logged in) and always to a cookie.
 *
 * @param int[] $ids Product IDs.
 */
function scy_save_wishlist($ids) {
    $ids = array_values(array_unique(array_filter(array_map('absint', $ids))));
    if (is_user_logged_in()) {
        update_user_meta(get_current_user_id(), '_scy_wishlist', $ids);
    }
    $value = implode(',', $ids);
    $path  = defined('COOKIEPATH') && COOKIEPATH ? COOKIEPATH : '/';
    $dom   = defined('COOKIE_DOMAIN') ? COOKIE_DOMAIN : '';
    setcookie('scy_wishlist', $value, time() + YEAR_IN_SECONDS, $path, $dom);
    $_COOKIE['scy_wishlist'] = $value;
}

/**
 * AJAX: toggle a product in the wishlist. Works for guests + logged-in.
 */
function scy_ajax_toggle_wishlist() {
    check_ajax_referer('scy_wishlist', 'nonce');

    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    if (! $product_id) {
        wp_send_json_error(array('message' => 'Missing product'));
    }

    $list = scy_get_wishlist();
    $pos  = array_search($product_id, $list, true);
    if (false !== $pos) {
        unset($list[$pos]);
        $active = false;
    } else {
        $list[] = $product_id;
        $active = true;
    }

    scy_save_wishlist($list);

    wp_send_json_success(array(
        'active' => $active,
        'count'  => count($list),
    ));
}
add_action('wp_ajax_scy_toggle_wishlist', 'scy_ajax_toggle_wishlist');
add_action('wp_ajax_nopriv_scy_toggle_wishlist', 'scy_ajax_toggle_wishlist');

/**
 * [scy_wishlist] — renders the saved products with remove + view controls.
 *
 * @return string
 */
function scy_wishlist_shortcode() {
    $ids      = scy_get_wishlist();
    $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');

    $shop_name = 'Products';
    if (function_exists('wc_get_page_id')) {
        $shop_pid = wc_get_page_id('shop');
        if ($shop_pid > 0 && get_the_title($shop_pid)) {
            $shop_name = get_the_title($shop_pid);
        }
    }

    ob_start();
    ?>
    <!-- ============================================================
         BREADCRUMB
         ============================================================ -->
    <section class="ct-breadcrumb">
        <div class="container-1440">
            <nav class="ct-crumbs" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'redapple'); ?></a>
                <span class="ct-crumbs-sep" aria-hidden="true">&gt;</span>
                <a href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html($shop_name); ?></a>
                <span class="ct-crumbs-sep" aria-hidden="true">&gt;</span>
                <span class="is-current" aria-current="page"><?php esc_html_e('Wishlist', 'redapple'); ?></span>
            </nav>
        </div>
    </section>

    <!-- ============================================================
         WISHLIST
         ============================================================ -->
    <section class="wishlist">
        <div class="container-1440">

            <h1 class="wishlist-title"><?php esc_html_e('Wishlist', 'redapple'); ?></h1>
            <p class="wishlist-sub js-wish-count">
                <?php
                $count = count($ids);
                printf(
                    /* translators: %s: number of saved products */
                    esc_html(_n('%s saved product.', '%s saved products.', $count, 'redapple')),
                    esc_html(number_format_i18n($count))
                );
                ?>
            </p>

            <?php if (empty($ids)) : ?>

                <div class="account-empty" id="scyWishEmpty">
                    <span class="account-empty-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1L12 21l7.7-7.6 1.1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                    </span>
                    <h2><?php esc_html_e('Your wishlist is empty', 'redapple'); ?></h2>
                    <p><?php esc_html_e('Tap the heart on any product to save it here for later.', 'redapple'); ?></p>
                    <a class="btn-place btn-place--inline" href="<?php echo esc_url($shop_url); ?>"><?php esc_html_e('Browse Products', 'redapple'); ?></a>
                </div>

            <?php else : ?>

                <div class="wish-grid" id="scyWishGrid">
                    <?php
                    $q = new WP_Query(array(
                        'post_type'      => 'product',
                        'post_status'    => 'publish',
                        'post__in'       => $ids,
                        'orderby'        => 'post__in',
                        'posts_per_page' => -1,
                        'no_found_rows'  => true,
                    ));

                    while ($q->have_posts()) :
                        $q->the_post();
                        $pid     = get_the_ID();
                        $product = function_exists('wc_get_product') ? wc_get_product($pid) : null;
                        $img     = get_the_post_thumbnail_url($pid, 'woocommerce_single');

                        if (! $img) {
                            $img = get_the_post_thumbnail_url($pid, 'large');
                        }
                        if (! $img && function_exists('wc_placeholder_img_src')) {
                            $img = wc_placeholder_img_src('woocommerce_single');
                        }
                        ?>
                        <article class="wish-card" data-id="<?php echo esc_attr($pid); ?>">
                            <button type="button" class="wish-remove" aria-label="<?php echo esc_attr(sprintf(/* translators: %s: product name */ __('Remove %s from your wishlist', 'redapple'), get_the_title())); ?>">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12" /></svg>
                            </button>

                            <h3 class="wish-name"><?php the_title(); ?></h3>

                            <div class="wish-media">
                                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy" />
                            </div>

                            <?php if ($product) : ?>
                                <div class="wish-price"><?php echo wp_kses_post($product->get_price_html()); ?></div>
                            <?php endif; ?>

                            <a href="<?php the_permalink(); ?>" class="wish-btn"><?php esc_html_e('View Product', 'redapple'); ?></a>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>

                <div class="account-empty is-hidden" id="scyWishEmpty">
                    <span class="account-empty-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1L12 21l7.7-7.6 1.1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                    </span>
                    <h2><?php esc_html_e('Your wishlist is empty', 'redapple'); ?></h2>
                    <p><?php esc_html_e('Tap the heart on any product to save it here for later.', 'redapple'); ?></p>
                    <a class="btn-place btn-place--inline" href="<?php echo esc_url($shop_url); ?>"><?php esc_html_e('Browse Products', 'redapple'); ?></a>
                </div>

            <?php endif; ?>

        </div>
    </section>

    <script>
    (function () {
        "use strict";

        var CFG = {
            url:   <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,
            nonce: <?php echo wp_json_encode(wp_create_nonce('scy_wishlist')); ?>
        };

        var grid = document.getElementById("scyWishGrid");
        if (!grid) { return; }

        grid.addEventListener("click", function (e) {
            var btn = e.target.closest(".wish-remove");
            if (!btn) { return; }

            var card = btn.closest(".wish-card");
            var body = "action=scy_toggle_wishlist"
                + "&nonce=" + encodeURIComponent(CFG.nonce)
                + "&product_id=" + encodeURIComponent(card.getAttribute("data-id"));

            card.classList.add("is-busy");

            fetch(CFG.url, {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: body,
                credentials: "same-origin"
            })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res || !res.success) { card.classList.remove("is-busy"); return; }

                    card.remove();

                    var count = res.data.count;

                    var badge = document.querySelector(".nav-wish-count");
                    if (badge) {
                        badge.textContent = count;
                        badge.classList.toggle("is-visible", count > 0);
                    }

                    var sub = document.querySelector(".js-wish-count");
                    if (sub) {
                        sub.textContent = count === 1
                            ? "1 saved product."
                            : count + " saved products.";
                    }

                    if (!grid.querySelector(".wish-card")) {
                        grid.classList.add("is-hidden");
                        var empty = document.getElementById("scyWishEmpty");
                        if (empty) { empty.classList.remove("is-hidden"); }
                    }
                })
                .catch(function () { card.classList.remove("is-busy"); });
        });
    })();
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('scy_wishlist', 'scy_wishlist_shortcode');

/**
 * Create the "Wishlist" page (containing the shortcode) once.
 */
function scy_ensure_wishlist_page() {
    if ((defined('DOING_AJAX') && DOING_AJAX) || (defined('DOING_CRON') && DOING_CRON)) {
        return;
    }
    if (get_option('scy_wishlist_page_version') === SCY_WISHLIST_PAGE_VERSION) {
        return;
    }
    if (! get_page_by_path('wishlist')) {
        wp_insert_post(array(
            'post_title'   => 'Wishlist',
            'post_name'    => 'wishlist',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '[scy_wishlist]',
        ));
    }
    update_option('scy_wishlist_page_version', SCY_WISHLIST_PAGE_VERSION);
}
add_action('admin_init', 'scy_ensure_wishlist_page', 40);


/**
 * ==================================================================
 * SITE IDENTITY SEED
 * ------------------------------------------------------------------
 * The header and footer now read their logos, contact block and social
 * links from Theme Settings → Site Identity, and their link columns
 * from the Footer – * menu locations. This seeds those with the real
 * brand assets and details that used to be hard-coded in the templates,
 * so nothing disappears on upgrade and the owner can edit it all.
 *
 * Runs once per SCY_IDENTITY_VERSION; bump to re-apply.
 * ==================================================================
 */

// v1: seeded logos, contact block and social links.
// v2: footer link columns rebuilt from the Figma footer.
// v3: Collections / Shop now list the taxonomy terms that actually hold
//     products. The Figma labels (Pistachio, Gift Boxes, …) all resolve
//     to empty archives on this site, so linking them verbatim produced
//     dead ends; the empty terms v2 created are removed again.
if (! defined('SCY_IDENTITY_VERSION')) {
    define('SCY_IDENTITY_VERSION', '3');
}

/**
 * Import a file bundled with the theme into the Media Library, once.
 *
 * @param string $rel_path Path relative to the theme root.
 * @param string $title    Attachment title.
 * @return int Attachment ID, or 0 on failure.
 */
function scy_import_theme_asset($rel_path, $title)
{
    $source = trailingslashit(get_template_directory()) . ltrim($rel_path, '/');

    if (! file_exists($source)) {
        return 0;
    }

    $filename = basename($source);

    // Already imported under this title? Reuse it.
    $existing = get_posts(array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'fields'         => 'ids',
        'posts_per_page' => 1,
        'no_found_rows'  => true,
        'title'          => $title,
    ));

    if (! empty($existing)) {
        return (int) $existing[0];
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $uploads = wp_upload_dir();

    if (! empty($uploads['error'])) {
        return 0;
    }

    $target = trailingslashit($uploads['path']) . wp_unique_filename($uploads['path'], $filename);

    if (! copy($source, $target)) {
        return 0;
    }

    $filetype = wp_check_filetype($target, null);

    $attach_id = wp_insert_attachment(array(
        'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/svg+xml',
        'post_title'     => $title,
        'post_status'    => 'inherit',
        'guid'           => trailingslashit($uploads['url']) . basename($target),
    ), $target);

    if (is_wp_error($attach_id) || ! $attach_id) {
        return 0;
    }

    wp_update_attachment_metadata($attach_id, wp_generate_attachment_metadata($attach_id, $target));
    update_post_meta($attach_id, '_wp_attachment_image_alt', $title);

    return (int) $attach_id;
}

/**
 * Build a footer menu from real destinations and assign it to a location.
 *
 * Skips silently when a destination does not exist, so the seed never
 * invents pages — an empty column simply does not render.
 *
 * @param string $location Registered menu location.
 * @param string $name     Menu name shown in Appearance → Menus.
 * @param array  $items    Each: type (page|term|url), plus id/taxonomy/url/title.
 */
function scy_seed_footer_menu($location, $name, $items)
{
    $locations = get_theme_mod('nav_menu_locations', array());
    $locations = is_array($locations) ? $locations : array();

    // Respect an existing assignment.
    if (! empty($locations[$location]) && wp_get_nav_menu_object($locations[$location])) {
        return;
    }

    $menu = wp_get_nav_menu_object($name);
    $menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu($name);

    if (is_wp_error($menu_id) || ! $menu_id) {
        return;
    }

    $existing = wp_get_nav_menu_items($menu_id);
    $position = is_array($existing) ? count($existing) : 0;

    if (0 === $position) {
        foreach ($items as $item) {
            $position++;

            if ('page' === $item['type']) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-object-id' => (int) $item['id'],
                    'menu-item-object'    => 'page',
                    'menu-item-type'      => 'post_type',
                    'menu-item-title'     => $item['title'],
                    'menu-item-status'    => 'publish',
                    'menu-item-position'  => $position,
                ));
            } elseif ('term' === $item['type']) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-object-id' => (int) $item['id'],
                    'menu-item-object'    => $item['taxonomy'],
                    'menu-item-type'      => 'taxonomy',
                    'menu-item-title'     => $item['title'],
                    'menu-item-status'    => 'publish',
                    'menu-item-position'  => $position,
                ));
            } else {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-url'      => $item['url'],
                    'menu-item-type'     => 'custom',
                    'menu-item-title'    => $item['title'],
                    'menu-item-status'   => 'publish',
                    'menu-item-position' => $position,
                ));
            }
        }
    }

    $locations[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

/**
 * Seed Site Identity options + the footer menus.
 */
function scy_seed_site_identity()
{
    if ((defined('DOING_AJAX') && DOING_AJAX) || (defined('DOING_CRON') && DOING_CRON)) {
        return;
    }

    if (get_option('scy_identity_version') === SCY_IDENTITY_VERSION) {
        return;
    }

    if (! function_exists('update_field')) {
        return; // ACF not ready yet — try again next load.
    }

    /* ---------- Logos ---------- */
    $header_logo = scy_import_theme_asset('assets/images/home/sec-1/logo.png', 'Scyavuru Logo');
    $foot_logo   = scy_import_theme_asset('assets/images/footer/1.svg', 'Scyavuru Footer Logo');
    $wordmark    = scy_import_theme_asset('assets/images/footer/2.svg', 'Tortorici Tornambe Wordmark');
    $cert_brcs   = scy_import_theme_asset('assets/images/footer/3.svg', 'BRCS Food Safety Certificated');
    $cert_ifs    = scy_import_theme_asset('assets/images/footer/4.svg', 'IFS Food');
    $ig_icon     = scy_import_theme_asset('assets/images/footer/instagram.svg', 'Instagram');
    $li_icon     = scy_import_theme_asset('assets/images/footer/linkedin.svg', 'LinkedIn');

    if ($header_logo) {
        update_field('field_header_logo', $header_logo, 'option');
    }
    if ($foot_logo) {
        update_field('field_footer_logo', $foot_logo, 'option');
    }
    if ($wordmark) {
        update_field('field_footer_wordmark', $wordmark, 'option');
    }

    update_field('field_logo_alt', 'Scyavuru — Storie di Gusti e Sapori di Sicilia', 'option');

    /* ---------- Column headings ---------- */
    update_field('field_footer_nav_title', 'Navigation', 'option');
    update_field('field_footer_collections_title', 'Collections', 'option');
    update_field('field_footer_shop_title', 'Shop', 'option');
    update_field('field_footer_support_title', 'Support', 'option');

    /* ---------- Certifications ---------- */
    $certs = array();

    if ($cert_brcs) {
        $certs[] = array('cert_logo' => $cert_brcs);
    }
    if ($cert_ifs) {
        $certs[] = array('cert_logo' => $cert_ifs);
    }
    if ($certs) {
        update_field('field_footer_certs_label', 'Quality Certified By', 'option');
        update_field('field_footer_certs', $certs, 'option');
    }

    /* ---------- Contact ---------- */
    update_field('field_contact_title', 'Contatti', 'option');
    update_field('field_contact_address', "Aziende Agricole Scyavuru S.r.l.\nContrada Castellana SNC\n92016 Ribera (AG)\nSicily, Italy", 'option');
    update_field('field_contact_phone', '+39 02 1234 5678', 'option');
    update_field('field_contact_email', 'info@scyavuru.it', 'option');
    update_field('field_contact_hours', "Mon – Fri: 9:00 AM – 7:00 PM\nSat: 10:00 AM – 4:00 PM", 'option');

    /* ---------- Social ---------- */
    $social = array();

    if ($ig_icon) {
        $social[] = array('social_icon' => $ig_icon, 'social_label' => 'Instagram', 'social_url' => 'https://www.instagram.com/');
    }
    if ($li_icon) {
        $social[] = array('social_icon' => $li_icon, 'social_label' => 'LinkedIn', 'social_url' => 'https://www.linkedin.com/');
    }
    if ($social) {
        update_field('field_social_title', 'Follow Us', 'option');
        update_field('field_social_links', $social, 'option');
    }

    /* ---------- Footer menus, from destinations that actually exist ---------- */
    $page = function ($slug) {
        $p = get_page_by_path($slug, OBJECT, 'page');
        return ($p instanceof WP_Post) ? array('type' => 'page', 'id' => $p->ID, 'title' => $p->post_title) : null;
    };

    $nav = array_values(array_filter(array(
        $page('home'),
        $page('collection'),
        $page('products'),
        $page('our-story'),
        $page('blog'),
        $page('contact'),
    )));

    if ($nav) {
        scy_seed_footer_menu('footer_nav_menu', 'Footer – Navigation', $nav);
    }

    // Collections column = the real `collection` taxonomy terms.
    if (taxonomy_exists('collection')) {
        $terms = get_terms(array('taxonomy' => 'collection', 'hide_empty' => false, 'number' => 6));
        $items = array();

        if (! is_wp_error($terms)) {
            foreach ($terms as $term) {
                $items[] = array('type' => 'term', 'id' => $term->term_id, 'taxonomy' => 'collection', 'title' => $term->name);
            }
        }

        if ($items) {
            scy_seed_footer_menu('footer_collections_menu', 'Footer – Collections', $items);
        }
    }

    // Shop column = the shop page plus the real `type` taxonomy terms.
    $shop_items = array();
    $shop_id    = function_exists('wc_get_page_id') ? wc_get_page_id('shop') : 0;

    if ($shop_id > 0) {
        $shop_items[] = array('type' => 'page', 'id' => $shop_id, 'title' => __('All Products', 'redapple'));
    }

    if (taxonomy_exists('type')) {
        $terms = get_terms(array('taxonomy' => 'type', 'hide_empty' => false, 'number' => 6));

        if (! is_wp_error($terms)) {
            foreach ($terms as $term) {
                $shop_items[] = array('type' => 'term', 'id' => $term->term_id, 'taxonomy' => 'type', 'title' => $term->name);
            }
        }
    }

    if ($shop_items) {
        scy_seed_footer_menu('footer_shop_menu', 'Footer – Shop', $shop_items);
    }

    /*
     * No Support or Legal menu is seeded: FAQ / Shipping / Payments /
     * Returns / Privacy Policy have no published pages yet, and inventing
     * dead links would be exactly the static filler this replaces. Create
     * the pages, then build those two menus in Appearance → Menus.
     */

    // Footer columns, matching the Figma footer (see below).
    scy_seed_footer_columns();

    update_option('scy_identity_version', SCY_IDENTITY_VERSION);
}
add_action('admin_init', 'scy_seed_site_identity', 30);


/**
 * ==================================================================
 * FOOTER CONTENT (Figma parity)
 * ------------------------------------------------------------------
 * The footer columns in the design list destinations that did not all
 * exist yet. Rather than render dead links, this creates the missing
 * pieces so every item actually goes somewhere:
 *
 *   Collections → `collection` taxonomy terms (real filtered archives)
 *   Shop        → the shop page, WooCommerce sort URLs, `type` terms
 *   Support     → published pages
 *   Legal       → published pages (reusing WordPress' Privacy Policy)
 * ==================================================================
 */

/**
 * Find or create a taxonomy term.
 *
 * @param string $taxonomy Taxonomy slug.
 * @param string $name     Term name.
 * @return int Term ID, or 0.
 */
function scy_ensure_term($taxonomy, $name)
{
    if (! taxonomy_exists($taxonomy)) {
        return 0;
    }

    $term = get_term_by('name', $name, $taxonomy);

    if ($term instanceof WP_Term) {
        return (int) $term->term_id;
    }

    $new = wp_insert_term($name, $taxonomy);

    return is_wp_error($new) ? 0 : (int) $new['term_id'];
}

/**
 * Find or create a published page.
 *
 * Pages are created empty on purpose — the copy is the site owner's to
 * write. What matters here is that the footer link resolves.
 *
 * @param string $slug  Page slug.
 * @param string $title Page title.
 * @return int Page ID, or 0.
 */
function scy_ensure_page($slug, $title)
{
    $page = get_page_by_path($slug, OBJECT, 'page');

    if ($page instanceof WP_Post) {
        return (int) $page->ID;
    }

    $id = wp_insert_post(array(
        'post_title'   => $title,
        'post_name'    => $slug,
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_content' => '',
    ));

    return is_wp_error($id) ? 0 : (int) $id;
}

/**
 * Replace a footer menu's items and (re)assign its location.
 *
 * @param string $location Menu location.
 * @param string $name     Menu name.
 * @param array  $items    Item definitions.
 */
function scy_rebuild_footer_menu($location, $name, $items)
{
    $items = array_values(array_filter($items));

    if (empty($items)) {
        return;
    }

    $menu    = wp_get_nav_menu_object($name);
    $menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu($name);

    if (is_wp_error($menu_id) || ! $menu_id) {
        return;
    }

    // Clear existing items so the column matches the design exactly.
    $existing = wp_get_nav_menu_items($menu_id);

    if (is_array($existing)) {
        foreach ($existing as $item) {
            wp_delete_post($item->ID, true);
        }
    }

    $position = 0;

    foreach ($items as $item) {
        $position++;

        $args = array(
            'menu-item-title'    => $item['title'],
            'menu-item-status'   => 'publish',
            'menu-item-position' => $position,
        );

        if ('page' === $item['type']) {
            $args['menu-item-object-id'] = (int) $item['id'];
            $args['menu-item-object']    = 'page';
            $args['menu-item-type']      = 'post_type';
        } elseif ('term' === $item['type']) {
            $args['menu-item-object-id'] = (int) $item['id'];
            $args['menu-item-object']    = $item['taxonomy'];
            $args['menu-item-type']      = 'taxonomy';
        } else {
            $args['menu-item-url']  = $item['url'];
            $args['menu-item-type'] = 'custom';
        }

        wp_update_nav_menu_item($menu_id, 0, $args);
    }

    $locations = get_theme_mod('nav_menu_locations', array());
    $locations = is_array($locations) ? $locations : array();
    $locations[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

/**
 * Build the four footer columns exactly as drawn in the Figma footer.
 */
function scy_seed_footer_columns()
{
    $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
    $shop_id  = function_exists('wc_get_page_id') ? wc_get_page_id('shop') : 0;

    $page_item = function ($slug, $title) {
        $id = scy_ensure_page($slug, $title);
        return $id ? array('type' => 'page', 'id' => $id, 'title' => $title) : null;
    };

    $term_item = function ($taxonomy, $name) {
        $id = scy_ensure_term($taxonomy, $name);
        return $id ? array('type' => 'term', 'id' => $id, 'taxonomy' => $taxonomy, 'title' => $name) : null;
    };

    /* ---------- Navigation ---------- */
    scy_rebuild_footer_menu('footer_nav_menu', 'Footer – Navigation', array(
        $page_item('home', 'Home'),
        $page_item('collection', 'Collection'),
        $shop_id ? array('type' => 'page', 'id' => $shop_id, 'title' => __('Shop', 'redapple')) : null,
        $page_item('our-story', 'Our Story'),
        $page_item('blog', 'Blog'),
        $page_item('contact', 'Contact'),
    ));

    /* ---------- Collections ----------
     * Only terms that hold products. The design names a different set
     * (Pistachio / Almond / Peanut / Orange / Special Editions) but every
     * one of those is empty here, so linking them would send visitors to
     * "no products found".
     */
    scy_rebuild_footer_menu('footer_collections_menu', 'Footer – Collections', scy_stocked_term_items('collection', 5));

    /* ---------- Shop ----------
     * "New Arrivals" and "Best Sellers" use WooCommerce's own catalogue
     * sorting, so they are live listings rather than static pages.
     */
    $shop_items = array(
        $shop_id ? array('type' => 'page', 'id' => $shop_id, 'title' => __('All Products', 'redapple')) : null,
        array('type' => 'url', 'url' => add_query_arg('orderby', 'date', $shop_url), 'title' => __('New Arrivals', 'redapple')),
        array('type' => 'url', 'url' => add_query_arg('orderby', 'popularity', $shop_url), 'title' => __('Best Sellers', 'redapple')),
    );

    scy_rebuild_footer_menu(
        'footer_shop_menu',
        'Footer – Shop',
        array_merge($shop_items, scy_stocked_term_items('type', 3))
    );

    // Drop the empty terms the previous pass created.
    scy_remove_unused_terms(array(
        'collection' => array('Special Editions'),
        'type'       => array('Gift Boxes', 'Tasting Experience', 'Seasonal Collections'),
    ));

    /* ---------- Support ---------- */
    scy_rebuild_footer_menu('footer_support_menu', 'Footer – Support', array(
        $page_item('faq', 'FAQ'),
        $page_item('shipping', 'Shipping'),
        $page_item('payments', 'Payments'),
        $page_item('returns', 'Returns'),
    ));

    /* ---------- Legal ----------
     * Reuses WordPress' own Privacy Policy page when one is configured.
     */
    $privacy_id = (int) get_option('wp_page_for_privacy_policy');
    $privacy    = ($privacy_id && get_post($privacy_id))
        ? array('type' => 'page', 'id' => $privacy_id, 'title' => get_the_title($privacy_id))
        : $page_item('privacy-policy', 'Privacy Policy');

    scy_rebuild_footer_menu('footer_legal_menu', 'Footer – Legal', array(
        $privacy,
        $page_item('terms-conditions', 'Terms & Conditions'),
        $page_item('cookie-policy', 'Cookie Policy'),
        $page_item('credits', 'Credits'),
    ));
}


/**
 * Menu items for the terms of a taxonomy that actually have products.
 *
 * @param string $taxonomy Taxonomy slug.
 * @param int    $limit    Maximum number of terms.
 * @return array
 */
function scy_stocked_term_items($taxonomy, $limit)
{
    if (! taxonomy_exists($taxonomy)) {
        return array();
    }

    $terms = get_terms(array(
        'taxonomy'   => $taxonomy,
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => $limit,
    ));

    if (is_wp_error($terms) || empty($terms)) {
        return array();
    }

    $items = array();

    foreach ($terms as $term) {
        $items[] = array(
            'type'     => 'term',
            'id'       => $term->term_id,
            'taxonomy' => $taxonomy,
            'title'    => $term->name,
        );
    }

    return $items;
}

/**
 * Delete terms this theme created that ended up with no products.
 *
 * Only ever removes empty terms, so anything the site owner has since
 * assigned products to is left alone.
 *
 * @param array $map taxonomy => array of term names.
 */
function scy_remove_unused_terms($map)
{
    foreach ($map as $taxonomy => $names) {
        if (! taxonomy_exists($taxonomy)) {
            continue;
        }

        foreach ($names as $name) {
            $term = get_term_by('name', $name, $taxonomy);

            if ($term instanceof WP_Term && 0 === (int) $term->count) {
                wp_delete_term($term->term_id, $taxonomy);
            }
        }
    }
}


/**
 * ==================================================================
 * PRODUCT PAGE CONTENT SEED
 * ------------------------------------------------------------------
 * Fills the Theme Settings → Shop Page → Product Page fields with the
 * real content from scyavuru/shop-single.html (the four trust features
 * and the accepted-payments graphic), and gives every product the
 * shared gallery shots so the product slider has more than one image.
 *
 * Runs once per SCY_PRODUCT_CONTENT_VERSION.
 * ==================================================================
 */

if (! defined('SCY_PRODUCT_CONTENT_VERSION')) {
    define('SCY_PRODUCT_CONTENT_VERSION', '1');
}

/**
 * Attachment ID for a file already sitting in wp-content/uploads.
 *
 * Registers it with the Media Library on first use so it can be used as
 * a gallery image, without copying the file.
 *
 * @param string $rel_path Path relative to the uploads dir, e.g. "2026/08/2.png".
 * @param string $title    Attachment title.
 * @return int
 */
function scy_attachment_for_upload($rel_path, $title)
{
    $found = get_posts(array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'fields'         => 'ids',
        'posts_per_page' => 1,
        'no_found_rows'  => true,
        'meta_key'       => '_wp_attached_file',
        'meta_value'     => $rel_path,
    ));

    if (! empty($found)) {
        return (int) $found[0];
    }

    $uploads = wp_upload_dir();
    $file    = trailingslashit($uploads['basedir']) . $rel_path;

    if (! file_exists($file)) {
        return 0;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';

    $filetype = wp_check_filetype($file, null);

    $id = wp_insert_attachment(array(
        'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/png',
        'post_title'     => $title,
        'post_status'    => 'inherit',
        'guid'           => trailingslashit($uploads['baseurl']) . $rel_path,
    ), $file);

    if (is_wp_error($id) || ! $id) {
        return 0;
    }

    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $file));

    return (int) $id;
}

/**
 * Seed the product-page trust features, payment graphic and galleries.
 */
function scy_seed_product_page_content()
{
    if ((defined('DOING_AJAX') && DOING_AJAX) || (defined('DOING_CRON') && DOING_CRON)) {
        return;
    }

    if (get_option('scy_product_content_version') === SCY_PRODUCT_CONTENT_VERSION) {
        return;
    }

    if (! function_exists('update_field')) {
        return;
    }

    /* ---------- Trust features (from shop-single.html) ---------- */
    $features = array(
        array('icons/1.svg', '100% produced in Sicily'),
        array('icons/2.svg', 'Fast International shipping'),
        array('icons/3.svg', 'Real human support'),
        array('icons/4.svg', 'Secure Payments'),
    );

    $rows = array();

    foreach ($features as $feature) {
        $id = scy_import_theme_asset('scyavuru/assets/images/shop-single/' . $feature[0], $feature[1]);

        if ($id) {
            $rows[] = array('feat_icon' => $id, 'feat_text' => $feature[1]);
        }
    }

    if ($rows) {
        update_field('field_single_features', $rows, 'option');
    }

    /* ---------- Accepted payments graphic ---------- */
    $payment_id = scy_import_theme_asset(
        'scyavuru/assets/images/shop-single/payment-method.svg',
        'Accepted payment methods'
    );

    if ($payment_id) {
        update_field('field_single_payment_image', $payment_id, 'option');
    }

    /* ---------- Shared gallery images on every product ---------- */
    $gallery_ids = array_filter(array(
        scy_attachment_for_upload('2026/08/2.png', 'Product gallery 2'),
        scy_attachment_for_upload('2026/08/3.png', 'Product gallery 3'),
    ));

    if ($gallery_ids && post_type_exists('product')) {
        $product_ids = get_posts(array(
            'post_type'      => 'product',
            'post_status'    => 'any',
            'fields'         => 'ids',
            'posts_per_page' => -1,
            'no_found_rows'  => true,
        ));

        foreach ($product_ids as $product_id) {
            $existing = get_post_meta($product_id, '_product_image_gallery', true);
            $existing = $existing ? array_filter(array_map('absint', explode(',', $existing))) : array();

            // Never duplicate, and never displace the featured image.
            $featured = (int) get_post_thumbnail_id($product_id);
            $merged   = array_values(array_unique(array_merge($existing, $gallery_ids)));
            $merged   = array_diff($merged, array($featured));

            update_post_meta($product_id, '_product_image_gallery', implode(',', $merged));
        }
    }

    update_option('scy_product_content_version', SCY_PRODUCT_CONTENT_VERSION);
}
add_action('admin_init', 'scy_seed_product_page_content', 35);
