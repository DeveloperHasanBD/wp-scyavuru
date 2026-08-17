<?php
/**
 * Product archive / Shop page for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Renders the design from scyavuru/shop.html against real WordPress
 * data: the sidebar accordions come from the custom product
 * taxonomies (collection, type, use, texture, features registered in
 * inc/acf-data.php) and their terms; the grid comes from the actual
 * `product` posts. Each card carries its terms as data-* attributes so
 * the client-side faceted filter (bottom of this file) works exactly
 * like the static template.
 *
 * Overrides WooCommerce's default archive-product.php.
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

get_header('shop');

// Base URL for the static shop assets bundled with the theme.
$scy_assets = get_template_directory_uri() . '/scyavuru/assets';

// Editable hero + intro copy (Theme Settings → Shop Page), with the
// original static text as a fallback so the page always renders.
$scy_hero_title = function_exists('get_field') ? get_field('shop_hero_title', 'option') : '';
if (! $scy_hero_title) {
    $scy_hero_title = "The Taste of Sicily,\nYours to Enjoy.";
}
$scy_hero_sub = function_exists('get_field') ? get_field('shop_hero_subtitle', 'option') : '';
if (! $scy_hero_sub) {
    $scy_hero_sub = 'Discover our premium pistachio specialties made with passion, rooted in Sicily.';
}
$scy_shop_intro = function_exists('get_field') ? get_field('shop_intro', 'option') : '';
if (! $scy_shop_intro) {
    $scy_shop_intro = 'From gourmet spreads to pure nut pastes and professional specialties, every Scyavuru product is crafted with carefully selected ingredients and generations of Sicilian expertise. Explore our collection and find the perfect flavor for every occasion.';
}

// "Technical Data Sheet" popup copy (Theme Settings → Data Sheet Popup).
$scy_tds_heading = function_exists('get_field') ? get_field('tds_modal_heading', 'option') : '';
if (! $scy_tds_heading) {
    $scy_tds_heading = 'Download Technical Data Sheet';
}
$scy_tds_desc = function_exists('get_field') ? get_field('tds_modal_description', 'option') : '';
if (! $scy_tds_desc) {
    $scy_tds_desc = 'Fill in your details to receive the product technical data sheet and access complete specifications, nutritional values, certifications and packaging information.';
}

// Breadcrumb label = the WooCommerce Shop page title (falls back to "Shop").
$scy_shop_title = 'Shop';
if (function_exists('wc_get_page_id')) {
    $scy_shop_pid = wc_get_page_id('shop');
    if ($scy_shop_pid > 0 && get_the_title($scy_shop_pid)) {
        $scy_shop_title = get_the_title($scy_shop_pid);
    }
}

// Contact Form 7 form used inside the "Technical Data Sheet" modal.
// Looked up by title so the numeric/hash id never has to be hard-coded.
$scy_cf7_id = 0;
if (function_exists('wpcf7_get_contact_form_by_title')) {
    $scy_cf7 = wpcf7_get_contact_form_by_title('Technical Data Sheet Request');
    if ($scy_cf7) {
        $scy_cf7_id = $scy_cf7->id();
    }
}

/*
 * Build the list of taxonomies to show in the sidebar.
 * Only taxonomies that exist and have at least one term are rendered.
 * Keys/order follow scy_shop_taxonomies() from inc/acf-data.php.
 */
$tax_defs      = function_exists('scy_shop_taxonomies') ? scy_shop_taxonomies() : array();
$active_taxes  = array(); // slug => array( 'label' => ..., 'terms' => WP_Term[] )

foreach ($tax_defs as $slug => $def) {
    if (! taxonomy_exists($slug)) {
        continue;
    }
    $terms = get_terms(array(
        'taxonomy'   => $slug,
        'hide_empty' => false,
    ));
    if (is_wp_error($terms) || empty($terms)) {
        continue;
    }
    $active_taxes[$slug] = array(
        'label' => isset($def['label']) ? $def['label'] : $slug,
        'terms' => $terms,
    );
}

$tax_slugs    = array_keys($active_taxes);
$default_open = array();
foreach ($tax_slugs as $i => $slug) {
    $default_open[$slug] = (0 === $i); // only the first accordion open by default
}

/*
 * Landing on a term archive (e.g. /collection/pistachio/) should arrive
 * with that filter already applied — the sidebar link marked active, its
 * accordion open and the grid narrowed. The grid itself is filtered
 * client-side, so the term is handed to the script below as a preselect.
 */
$scy_shop_url_bc = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
$scy_term        = is_tax($tax_slugs) ? get_queried_object() : null;
$scy_term        = ($scy_term instanceof WP_Term) ? $scy_term : null;
$scy_term_tax    = $scy_term ? $scy_term->taxonomy : '';
$scy_term_name   = $scy_term ? $scy_term->name : '';

if ($scy_term) {
    // Open the accordion the term belongs to, instead of the first one.
    foreach ($default_open as $slug => $unused) {
        $default_open[$slug] = ($slug === $scy_term_tax);
    }

    $scy_hero_title = $scy_term->name;

    if ($scy_term->description) {
        $scy_hero_sub = $scy_term->description;
    }
}
?>

<style>
    /* Shop navbar: solid bar over the light hero (Figma). */
    .hero-navbar { background-color: #877a68; }

    /* ---------- Hero ---------- */
    .shop-hero { background: #f6f1e8; padding: 150px 0 44px 0; text-align: center; }
    .shop-crumbs {
        display: flex; align-items: center; justify-content: center; gap: 10px;
        margin-bottom: 16px; font-size: 13px; letter-spacing: 1.5px;
        text-transform: uppercase; color: #6d5c3c;
    }
    .shop-crumbs a { color: #6d5c3c; text-decoration: none; }
    .shop-crumbs a:hover { opacity: .75; }
    .shop-crumbs-sep { opacity: .6; }
    .shop-hero-title {
        margin: 0 auto 16px auto; max-width: 820px; color: #6d5c3c;
        font-weight: 700; font-size: clamp(30px, 3.47vw, 50px); line-height: 1.12;
    }
    .shop-hero-sub { margin: 0 auto; max-width: 520px; color: #7a746c; font-size: 15px; line-height: 1.5; }

    /* ---------- Layout ---------- */
    .shop-listing { padding: 56px 0 90px 0; }
    .shop-layout { display: flex; align-items: flex-start; gap: 48px; }
    .shop-aside { flex: 0 0 254px; width: 254px; }
    .shop-main { flex: 1 1 auto; min-width: 0; }

    /* ---------- Filter sidebar ---------- */
    .filter-heading { margin: 0 0 20px 0; font-weight: 700; font-size: 13px; letter-spacing: 0.14em; color: #4c4848; }
    .filter-acc { margin-bottom: 12px; }
    .filter-acc > summary {
        list-style: none; display: flex; align-items: center; justify-content: space-between;
        height: 32px; padding: 0 14px; border: 1px solid #6d5c3c; border-radius: 5px;
        color: #4c4848; font-size: 14px; text-transform: uppercase; letter-spacing: 0.02em;
        cursor: pointer; user-select: none; box-sizing: border-box;
    }
    .filter-acc > summary::-webkit-details-marker { display: none; }
    .filter-acc > summary::after { content: "+"; font-size: 16px; line-height: 1; color: #4c4848; }
    .filter-acc[open] > summary::after { content: "\2013"; }
    .filter-list { list-style: none; margin: 6px 0 0 0; padding: 0 2px; }
    .filter-list li { border-bottom: 1px solid #e2ddd2; }
    .filter-list a {
        display: flex; align-items: center; padding: 11px 12px; color: #4c4848;
        font-size: 14px; text-decoration: none; transition: color .2s ease;
    }
    .filter-list a::after { content: "\203A"; margin-left: auto; color: #b6ad9e; font-size: 16px; }
    .filter-list a:hover { color: #6d5c3c; }
    .filter-list a:hover::after { color: #6d5c3c; }

    /* ---------- Intro paragraph ---------- */
    .shop-intro { margin: 0 0 34px 0; color: #6f6f6f; font-size: 16px; line-height: 1.6; max-width: 900px; }

    /* ---------- Product grid ---------- */
    .shop-grid { position: relative; display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px 44px; min-height: 240px; }
    .shop-card { transition: opacity .3s ease; }
    .shop-grid.is-loading .shop-card { opacity: .18; }
    .shop-loader {
        position: absolute; inset: 0; display: flex; align-items: flex-start; justify-content: center;
        padding-top: 90px; opacity: 0; visibility: hidden; transition: opacity .25s ease;
        pointer-events: none; z-index: 5;
    }
    .shop-grid.is-loading .shop-loader { opacity: 1; visibility: visible; }
    .shop-loader .spinner {
        width: 42px; height: 42px; border-radius: 50%;
        border: 3px solid rgba(109, 92, 60, 0.18); border-top-color: #6d5c3c;
        animation: shop-spin .7s linear infinite;
    }
    @keyframes shop-spin { to { transform: rotate(360deg); } }
    @media (prefers-reduced-motion: reduce) { .shop-loader .spinner { animation-duration: 1.4s; } }
    .shop-card {
        display: flex; flex-direction: column; align-items: center; text-align: center;
        background: #ffffff; border: 1px solid rgba(76, 72, 72, 0.22); border-radius: 10px;
        padding: 30px 22px 26px 22px;
    }
    .shop-card-name {
        margin: 0 0 6px 0; min-height: 44px; color: #6d5c3c; font-weight: 400;
        font-size: 20px; line-height: 1.15; letter-spacing: 0.01em;
    }
    .shop-card-media { flex: 1 1 auto; display: flex; align-items: center; justify-content: center; width: 100%; padding: 8px 0 20px 0; }
    .shop-card-media img { width: auto; height: 168px; max-width: 100%; object-fit: contain; filter: drop-shadow(0 16px 14px rgba(0, 0, 0, 0.14)); }
    .view-product {
        display: inline-block; padding: 9px 20px; border: 1px solid #6d5c3c; border-radius: 5px;
        color: #6d5c3c; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase;
        text-decoration: none; transition: background .2s ease, color .2s ease;
    }
    .view-product:hover { background: #6d5c3c; color: #ffffff; }
    .data-sheet {
        display: inline-flex; align-items: center; gap: 7px; margin-top: 16px;
        color: #7a746c; font-size: 12px; text-decoration: none; transition: color .2s ease;
        background: none; border: none; cursor: pointer; font-family: inherit;
    }
    .data-sheet .ds-text { text-decoration: underline; text-underline-offset: 3px; }
    .data-sheet .ds-icon { width: 11px; height: 14px; display: block; }
    .data-sheet:hover { color: #6d5c3c; }

    .filter-list a.is-active { color: #6d5c3c; font-weight: 600; }
    .filter-list a.is-active::after { color: #6d5c3c; }
    .filter-clear {
        display: none; margin: -8px 0 14px 0; padding: 0; background: none; border: none;
        color: #6d5c3c; font-size: 12px; text-decoration: underline; text-underline-offset: 2px; cursor: pointer;
    }
    .shop-empty { grid-column: 1 / -1; padding: 30px 0; color: #7a746c; font-size: 15px; }

    .nav-icons { display: flex; align-items: center; gap: 18px; margin-left: 8px; }
    .nav-icons a { display: inline-flex; align-items: center; opacity: .95; transition: opacity .2s ease; }
    .nav-icons a:hover { opacity: .65; }
    .nav-icons img { width: 20px; height: 20px; display: block; }

    /* ---------- Responsive ---------- */
    @media (max-width: 1199.98px) { .shop-grid { gap: 32px; } }
    @media (max-width: 991.98px) {
        .shop-layout { flex-direction: column; }
        .shop-aside { width: 100%; flex-basis: auto; }
        .shop-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 575.98px) { .shop-grid { grid-template-columns: 1fr; } }

    /* ============================================================
       DOWNLOAD TECHNICAL DATA SHEET — modal
       ============================================================ */
    .tds-overlay {
        position: fixed; inset: 0; z-index: 2000; display: none; align-items: center; justify-content: center;
        padding: 24px; background: rgba(0, 0, 0, 0.53); opacity: 0; transition: opacity .25s ease;
    }
    .tds-overlay.is-open { display: flex; opacity: 1; }
    .tds-modal {
        position: relative; width: 656px; max-width: 100%; display: flex; gap: 38px; padding: 40px 44px;
        background: #ffffff; border: 0.5px solid #6d5c3c; border-radius: 10px;
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.28); transform: translateY(10px); transition: transform .25s ease;
    }
    .tds-overlay.is-open .tds-modal { transform: none; }
    .tds-close {
        position: absolute; top: 12px; right: 14px; width: 30px; height: 30px; display: flex;
        align-items: center; justify-content: center; border: none; background: none; color: #6d5c3c;
        font-size: 24px; line-height: 1; cursor: pointer; transition: opacity .2s ease;
    }
    .tds-close:hover { opacity: .6; }
    .tds-left { flex: 0 0 232px; padding-right: 38px; border-right: 0.5px solid #d8d2c6; }
    .tds-ico { width: 26px; height: 30px; margin-bottom: 18px; color: #6d5c3c; }
    .tds-ico svg { width: 100%; height: 100%; display: block; }
    .tds-heading { margin: 0 0 20px 0; color: #6d5c3c; font-weight: 400; font-size: 26px; line-height: 1.12; }
    .tds-desc { margin: 0; color: #8a7d68; font-size: 15px; line-height: 1.5; }
    .tds-right { flex: 1 1 auto; min-width: 0; }
    .tds-field-label { display: block; margin: 0 0 7px 0; color: #6d5c3c; font-size: 15px; }
    .tds-input {
        width: 100%; height: 40px; margin-bottom: 14px; padding: 0 14px; border: 0.7px solid #6d5c3c;
        border-radius: 6px; background: #ffffff; color: #4c4848; font-family: inherit; font-size: 15px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .tds-input:focus { outline: none; border-color: #6d5c3c; box-shadow: 0 0 0 2px rgba(109, 92, 60, 0.14); }
    .tds-consent { display: flex; align-items: flex-start; gap: 8px; margin: 6px 0 16px 0; color: #6d5c3c; font-size: 11px; line-height: 1.4; }
    .tds-consent input { flex: 0 0 auto; width: 12px; height: 12px; margin-top: 2px; accent-color: #6d5c3c; }
    .tds-consent a { color: #6d5c3c; text-decoration: underline; }
    .tds-submit {
        display: block; width: 100%; padding: 10px 20px; border: 0.5px solid #6d5c3c; border-radius: 5px;
        background: transparent; color: #6d5c3c; font-size: 12px; letter-spacing: 0.1em; text-transform: uppercase;
        cursor: pointer; transition: background .2s ease, color .2s ease;
    }
    .tds-submit:hover { background: #6d5c3c; color: #ffffff; }
    @media (max-width: 575.98px) {
        .tds-modal { flex-direction: column; gap: 24px; padding: 34px 24px; }
        .tds-left { flex-basis: auto; padding-right: 0; border-right: none; padding-bottom: 22px; border-bottom: 0.5px solid #d8d2c6; }
        .tds-heading { font-size: 22px; }
    }

    /* Contact Form 7 output inside the modal.
       CF7 auto-formats the markup with <p> and <br>; neutralise both so the
       label sits tight above its input, exactly like the static design. */
    .tds-right .wpcf7 { margin: 0; }
    .tds-right p { margin: 0; }
    .tds-right br { display: none; }
    .tds-right .tds-field-label { display: block; margin: 0 0 7px 0; }
    .tds-right .wpcf7-form-control-wrap { display: block; margin: 0 0 14px 0; }
    .tds-right .tds-input { margin-bottom: 0; }
    .tds-consent {
        display: flex; align-items: flex-start; gap: 8px; margin: 8px 0 16px 0;
        color: #6d5c3c; font-size: 11px; line-height: 1.4;
    }
    .tds-consent .wpcf7-form-control-wrap { display: inline; }
    .tds-consent .wpcf7-acceptance .wpcf7-list-item { margin: 0; display: flex; align-items: flex-start; gap: 8px; }
    .tds-consent .wpcf7-list-item-label { color: #6d5c3c; }
    .tds-consent input[type="checkbox"] { flex: 0 0 auto; width: 12px; height: 12px; margin-top: 2px; accent-color: #6d5c3c; }
    .tds-consent a { color: #6d5c3c; text-decoration: underline; }
    .tds-right .wpcf7-spinner { margin: 10px auto 0; display: block; }
    .tds-right .wpcf7-response-output {
        margin: 14px 0 0 0; padding: 8px 12px; font-size: 12px; line-height: 1.4; border-radius: 5px;
    }
    .tds-right .wpcf7-not-valid-tip { color: #b23c3c; font-size: 11px; margin-top: 2px; }
    .tds-right .wpcf7-form.invalid .wpcf7-response-output,
    .tds-right .wpcf7-form.unaccepted .wpcf7-response-output { border-color: #d8b24c; }
</style>

<!-- ============================================================
     SHOP HERO
     ============================================================ -->
<section class="shop-hero" id="top">
    <div class="container-1440">
        <nav class="shop-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span class="shop-crumbs-sep" aria-hidden="true">›</span>
            <?php if ($scy_term) : ?>
                <a href="<?php echo esc_url($scy_shop_url_bc); ?>"><?php echo esc_html($scy_shop_title); ?></a>
                <span class="shop-crumbs-sep" aria-hidden="true">›</span>
                <span aria-current="page"><?php echo esc_html($scy_term->name); ?></span>
            <?php else : ?>
                <span aria-current="page"><?php echo esc_html($scy_shop_title); ?></span>
            <?php endif; ?>
        </nav>
        <h1 class="shop-hero-title"><?php echo nl2br(esc_html($scy_hero_title)); ?></h1>
        <p class="shop-hero-sub"><?php echo nl2br(esc_html($scy_hero_sub)); ?></p>
    </div>
</section>

<!-- ============================================================
     SHOP LISTING — filters sidebar + product grid
     ============================================================ -->
<section class="shop-listing" id="products">
    <div class="container-1440">
        <div class="shop-layout">

            <!-- Filters -->
            <aside class="shop-aside">
                <h4 class="filter-heading">FILTER BY</h4>
                <button type="button" class="filter-clear" id="filterClear">Clear all filters</button>

                <?php
                $first = true;
                foreach ($active_taxes as $slug => $data) :
                    ?>
                    <details class="filter-acc" data-tax="<?php echo esc_attr($slug); ?>"<?php echo $first ? ' open' : ''; ?>>
                        <summary><?php echo esc_html($data['label']); ?></summary>
                        <ul class="filter-list">
                            <?php foreach ($data['terms'] as $term) : ?>
                                <li>
                                    <?php $scy_is_current = ($scy_term_tax === $slug && $scy_term_name === $term->name); ?>
                                    <a href="<?php echo esc_url(get_term_link($term)); ?>"
                                       class="filter-term<?php echo $scy_is_current ? ' is-active' : ''; ?>"
                                       data-tax="<?php echo esc_attr($slug); ?>"
                                       data-term="<?php echo esc_attr($term->name); ?>"><?php echo esc_html($term->name); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                    <?php
                    $first = false;
                endforeach;
                ?>
            </aside>

            <!-- Products -->
            <div class="shop-main">
                <p class="shop-intro"><?php echo nl2br(esc_html($scy_shop_intro)); ?></p>

                <div class="shop-grid" id="shopGrid">
                    <div class="shop-loader" aria-hidden="true"><span class="spinner"></span></div>

                    <?php
                    /*
                     * Honour ?orderby= so the footer's "New Arrivals"
                     * (date) and "Best Sellers" (popularity) links, and
                     * any WooCommerce sort link, actually re-order the
                     * grid. This template runs its own WP_Query, so the
                     * ordering args have to be applied by hand — WC's
                     * get_catalog_ordering_args() maps the parameter to
                     * the right orderby / meta_key pair.
                     */
                    $scy_args = array(
                        'post_type'      => 'product',
                        'post_status'    => 'publish',
                        'posts_per_page' => -1,
                        'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
                    );

                    $scy_orderby = isset($_GET['orderby']) ? sanitize_text_field(wp_unslash($_GET['orderby'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                    $scy_sortable = array('menu_order', 'popularity', 'rating', 'date', 'price', 'price-desc');

                    if ($scy_orderby && in_array($scy_orderby, $scy_sortable, true)
                        && function_exists('WC') && WC()->query
                    ) {
                        $scy_ordering = WC()->query->get_catalog_ordering_args($scy_orderby);

                        if (! empty($scy_ordering['orderby'])) {
                            $scy_args['orderby'] = $scy_ordering['orderby'];
                        }
                        if (! empty($scy_ordering['order'])) {
                            $scy_args['order'] = $scy_ordering['order'];
                        }
                        if (! empty($scy_ordering['meta_key'])) {
                            // OR NOT EXISTS keeps products that have never
                            // recorded a sale (no total_sales row) in the list
                            // instead of dropping them from the JOIN.
                            $scy_args['meta_query'] = array(
                                'relation' => 'OR',
                                'scy_sort' => array(
                                    'key'     => $scy_ordering['meta_key'],
                                    'compare' => 'EXISTS',
                                    'type'    => 'NUMERIC',
                                ),
                                array(
                                    'key'     => $scy_ordering['meta_key'],
                                    'compare' => 'NOT EXISTS',
                                ),
                            );

                            if (is_array($scy_args['orderby'])) {
                                $scy_args['orderby'] = array('scy_sort' => reset($scy_args['orderby'])) + $scy_args['orderby'];
                                unset($scy_args['orderby']['meta_value_num']);
                            } else {
                                $scy_args['orderby'] = 'scy_sort';
                            }
                        }
                    }

                    $shop_query = new WP_Query($scy_args);

                    if ($shop_query->have_posts()) :
                        while ($shop_query->have_posts()) : $shop_query->the_post();
                            $product_id = get_the_ID();

                            // Build data-* attributes from the product's terms.
                            $data_attrs = '';
                            foreach ($tax_slugs as $slug) {
                                $terms = get_the_terms($product_id, $slug);
                                $names = (! is_wp_error($terms) && ! empty($terms)) ? wp_list_pluck($terms, 'name') : array();
                                $data_attrs .= ' data-' . esc_attr($slug) . '="' . esc_attr(implode('|', $names)) . '"';
                            }

                            // Featured image (falls back to the WooCommerce placeholder).
                            $img_url = get_the_post_thumbnail_url($product_id, 'woocommerce_single');
                            if (! $img_url) {
                                $img_url = get_the_post_thumbnail_url($product_id, 'large');
                            }
                            if (! $img_url && function_exists('wc_placeholder_img_src')) {
                                $img_url = wc_placeholder_img_src('woocommerce_single');
                            }

                            // Technical Data Sheet PDF — the product's WooCommerce
                            // downloadable file (see inc/woo-hook.php).
                            $pdf_url = function_exists('scy_product_data_sheet_url')
                                ? scy_product_data_sheet_url($product_id)
                                : '';
                            ?>
                            <article class="shop-card"<?php echo $data_attrs; ?>>
                                <h3 class="shop-card-name"><?php the_title(); ?></h3>
                                <div class="shop-card-media">
                                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy" />
                                </div>
                                <a href="<?php the_permalink(); ?>" class="view-product">View Product</a>
                                <?php if ($pdf_url) : ?>
                                    <a href="<?php echo esc_url($pdf_url); ?>" class="data-sheet" data-pdf="<?php echo esc_url($pdf_url); ?>">
                                        <img src="<?php echo esc_url($scy_assets); ?>/images/shop/icons/1.svg" alt="" class="ds-icon" />
                                        <span class="ds-text">Technical Data Sheet</span>
                                    </a>
                                <?php endif; ?>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        echo '<p class="shop-empty">No products found.</p>';
                    endif;
                    ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     DOWNLOAD TECHNICAL DATA SHEET — modal
     ============================================================ -->
<div class="tds-overlay" id="tdsOverlay" role="dialog" aria-modal="true" aria-labelledby="tdsHeading" hidden>
    <div class="tds-modal">
        <button type="button" class="tds-close" id="tdsClose" aria-label="Close">&times;</button>

        <div class="tds-left">
            <div class="tds-ico" aria-hidden="true">
                <svg viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 1H3.5A2.5 2.5 0 0 0 1 3.5v23A2.5 2.5 0 0 0 3.5 29h17a2.5 2.5 0 0 0 2.5-2.5V10L14 1Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                    <path d="M14 1v9h9" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                    <path d="M6.5 16.5h11M6.5 20.5h11M6.5 24.5h7" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                </svg>
            </div>
            <h3 class="tds-heading" id="tdsHeading"><?php echo nl2br(esc_html($scy_tds_heading)); ?></h3>
            <p class="tds-desc"><?php echo nl2br(esc_html($scy_tds_desc)); ?></p>
        </div>

        <div class="tds-right">
            <?php
            if ($scy_cf7_id) {
                echo do_shortcode('[contact-form-7 id="' . esc_attr($scy_cf7_id) . '" title="Technical Data Sheet Request"]');
            } else {
                echo '<p class="tds-desc">The request form is unavailable. Please contact us for the data sheet.</p>';
            }
            ?>
        </div>
    </div>
</div>

<!-- ============================================================
     SHOP — faceted taxonomy filter (data-driven)
     ============================================================ -->
<script>
(function () {
    "use strict";
    var TAX = <?php echo wp_json_encode($tax_slugs); ?>;
    var DEFAULT_OPEN = <?php echo wp_json_encode($default_open); ?>;
    if (!TAX.length) return;

    var grid = document.getElementById("shopGrid");
    if (!grid) return;

    var accs = {};
    TAX.forEach(function (t) { accs[t] = document.querySelector('.filter-acc[data-tax="' + t + '"]'); });
    var termLinks = Array.prototype.slice.call(document.querySelectorAll(".filter-term"));
    var cards = Array.prototype.slice.call(grid.querySelectorAll(".shop-card"));
    var clearBtn = document.getElementById("filterClear");

    cards.forEach(function (c) {
        c._tags = {};
        TAX.forEach(function (t) {
            var v = c.getAttribute("data-" + t) || "";
            c._tags[t] = v ? v.split("|").map(function (s) { return s.trim(); }) : [];
        });
    });

    var selected = {};
    TAX.forEach(function (t) { selected[t] = {}; });

    function anySelected() { return TAX.some(function (t) { return Object.keys(selected[t]).length > 0; }); }
    function selectedList(t) { return Object.keys(selected[t]); }

    function matches(card) {
        return TAX.every(function (t) {
            var sel = selectedList(t);
            if (!sel.length) return true;
            return sel.some(function (term) { return card._tags[t].indexOf(term) >= 0; });
        });
    }

    function render(initial) {
        var active = anySelected();
        var visible = active ? cards.filter(matches) : cards.slice();

        cards.forEach(function (c) { c.style.display = visible.indexOf(c) >= 0 ? "" : "none"; });

        var empty = grid.querySelector(".shop-empty");
        if (!visible.length) {
            if (!empty) {
                empty = document.createElement("p");
                empty.className = "shop-empty";
                empty.textContent = "No products match the selected filters.";
                grid.appendChild(empty);
            }
        } else if (empty) {
            empty.remove();
        }

        var avail = {};
        TAX.forEach(function (t) { avail[t] = {}; });
        visible.forEach(function (c) {
            TAX.forEach(function (t) { c._tags[t].forEach(function (term) { avail[t][term] = true; }); });
        });
        TAX.forEach(function (t) { selectedList(t).forEach(function (term) { avail[t][term] = true; }); });

        termLinks.forEach(function (a) {
            var t = a.getAttribute("data-tax");
            var term = a.getAttribute("data-term");
            var li = a.closest("li");
            li.style.display = avail[t][term] ? "" : "none";
            a.classList.toggle("is-active", !!selected[t][term]);
        });

        TAX.forEach(function (t) {
            if (!accs[t]) return;
            var hasTerms = Object.keys(avail[t]).length > 0;
            accs[t].style.display = hasTerms ? "" : "none";
            if (initial) {
                accs[t].open = !!DEFAULT_OPEN[t];
            } else if (active) {
                if (hasTerms) accs[t].open = true;
            } else {
                accs[t].open = !!DEFAULT_OPEN[t];
            }
        });

        if (clearBtn) clearBtn.style.display = active ? "inline" : "none";
    }

    var loadTimer = null;
    function applyFilter() {
        grid.classList.add("is-loading");
        if (loadTimer) clearTimeout(loadTimer);
        loadTimer = setTimeout(function () {
            render();
            grid.classList.remove("is-loading");
        }, 450);
    }

    termLinks.forEach(function (a) {
        a.addEventListener("click", function (e) {
            e.preventDefault();
            var t = a.getAttribute("data-tax");
            var term = a.getAttribute("data-term");
            if (selected[t][term]) delete selected[t][term];
            else selected[t][term] = true;
            applyFilter();
        });
    });

    if (clearBtn) {
        clearBtn.addEventListener("click", function (e) {
            e.preventDefault();
            TAX.forEach(function (t) { selected[t] = {}; });
            applyFilter();
        });
    }

    /* Term archive: start with that term selected so the sidebar and the
       grid agree with the URL the visitor arrived on. */
    var PRESELECT = <?php echo wp_json_encode(array('tax' => $scy_term_tax, 'term' => $scy_term_name)); ?>;

    if (PRESELECT.tax && PRESELECT.term && selected[PRESELECT.tax]) {
        selected[PRESELECT.tax][PRESELECT.term] = true;
        render();          // filtered, with the matching accordion open
    } else {
        render(true);      // landing state: everything shown
    }
})();
</script>

<!-- ============================================================
     Technical Data Sheet modal — open / close behaviour
     ============================================================ -->
<script>
(function () {
    "use strict";
    var overlay = document.getElementById("tdsOverlay");
    if (!overlay) return;
    var closeBtn = document.getElementById("tdsClose");
    var lastFocus = null;
    var activePdf = "";

    function openModal(e) {
        if (e) e.preventDefault();
        activePdf = (e && e.currentTarget) ? (e.currentTarget.getAttribute("data-pdf") || "") : "";
        lastFocus = document.activeElement;
        overlay.hidden = false;
        void overlay.offsetWidth;
        overlay.classList.add("is-open");
        document.body.style.overflow = "hidden";
        var first = document.getElementById("tdsFirst");
        if (first) first.focus();
    }

    function closeModal() {
        overlay.classList.remove("is-open");
        document.body.style.overflow = "";
        window.setTimeout(function () { overlay.hidden = true; }, 250);
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    // Force-download the given same-origin PDF.
    function downloadPdf(url) {
        if (!url) return;
        var a = document.createElement("a");
        a.href = url;
        a.download = "";
        a.target = "_blank";
        a.rel = "noopener";
        document.body.appendChild(a);
        a.click();
        a.remove();
    }

    document.querySelectorAll(".data-sheet").forEach(function (link) {
        link.addEventListener("click", openModal);
    });

    if (closeBtn) closeBtn.addEventListener("click", closeModal);
    overlay.addEventListener("click", function (e) { if (e.target === overlay) closeModal(); });
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && overlay.classList.contains("is-open")) closeModal();
    });

    // Serve the PDF only after Contact Form 7 accepts a VALID submission
    // (all required fields + consent). These events fire only once the
    // form passed validation and the lead was captured/saved to Flamingo —
    // they do NOT fire on validation errors or spam. We accept both
    // "mail sent" and "mail failed" so a server-side mail hiccup never
    // blocks the customer's download; the admin notification is separate.
    function scyOnAccepted(e) {
        if (!overlay.contains(e.target)) return; // only our modal's form
        downloadPdf(activePdf);
        window.setTimeout(closeModal, 800);
    }
    document.addEventListener("wpcf7mailsent", scyOnAccepted);
    document.addEventListener("wpcf7mailfailed", scyOnAccepted);
})();
</script>

<?php
get_footer('shop');
