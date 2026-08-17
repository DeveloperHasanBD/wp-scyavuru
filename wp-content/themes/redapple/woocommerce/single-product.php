<?php
/**
 * Single product page for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Renders the design from scyavuru/shop-single.html against real
 * WooCommerce product data: gallery (featured + gallery images),
 * title, description, price, a functional add-to-cart form, the
 * Product Details / Certifications / Nutritional Benefits / Why
 * sections (ACF, with data-driven fallbacks) and related products.
 *
 * Overrides WooCommerce's default single-product.php.
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

get_header('shop');

$ss_assets = get_template_directory_uri() . '/scyavuru/assets';

while (have_posts()) :
    the_post();

    global $product;
    if (! $product || ! is_a($product, 'WC_Product')) {
        $product = wc_get_product(get_the_ID());
    }
    if (! $product) {
        continue;
    }

    $product_id = $product->get_id();

    /* ---------- Gallery images ---------- */
    $image_ids = array();
    if (has_post_thumbnail($product_id)) {
        $image_ids[] = get_post_thumbnail_id($product_id);
    }
    foreach ($product->get_gallery_image_ids() as $gid) {
        $image_ids[] = $gid;
    }
    $image_ids = array_values(array_unique(array_filter($image_ids)));

    $gallery = array();
    foreach ($image_ids as $iid) {
        $full  = wp_get_attachment_image_url($iid, 'large');
        $thumb = wp_get_attachment_image_url($iid, 'woocommerce_thumbnail');
        if ($full) {
            $gallery[] = array('full' => $full, 'thumb' => $thumb ? $thumb : $full);
        }
    }
    if (empty($gallery) && function_exists('wc_placeholder_img_src')) {
        $ph = wc_placeholder_img_src('large');
        $gallery[] = array('full' => $ph, 'thumb' => $ph);
    }

    /* ---------- Price ---------- */
    $on_sale     = $product->is_on_sale();
    $reg_price   = $product->get_regular_price();
    $now_price   = $product->get_price();
    $price_badge = '';
    if ($on_sale && $reg_price && $now_price && (float) $reg_price > 0) {
        $pct = round(((float) $reg_price - (float) $now_price) / (float) $reg_price * 100);
        if ($pct > 0) {
            $price_badge = $pct . '% OFF';
        }
    }

    // Start the quantity stepper at THIS product's own cart quantity. Each
    // product is independent, so several different products can be added.
    $start_qty = 1;
    if (function_exists('scy_product_cart_qty')) {
        $in_cart = scy_product_cart_qty($product_id);
        if ($in_cart > 0) {
            $start_qty = min(99, $in_cart);
        }
    }

    /* ---------- Short description ---------- */
    $short_desc = $product->get_short_description();
    if (! $short_desc) {
        $coll_terms = get_the_terms($product_id, 'collection');
        $coll_name  = (! is_wp_error($coll_terms) && ! empty($coll_terms)) ? $coll_terms[0]->name : 'Sicilian ingredients';
        $short_desc = sprintf(
            'Crafted from carefully selected %s, our %s delivers authentic Sicilian flavour, naturally smooth texture and premium quality in every jar.',
            esc_html($coll_name),
            esc_html(get_the_title())
        );
        $short_desc = '<p>' . $short_desc . '</p>';
    }

    /* ---------- Product Details (specs) ---------- */
    $specs = array();
    if (function_exists('get_field')) {
        $rows = get_field('product_specs');
        if (! empty($rows)) {
            foreach ($rows as $r) {
                if (! empty($r['spec_label']) || ! empty($r['spec_value'])) {
                    $specs[] = array($r['spec_label'], $r['spec_value']);
                }
            }
        }
    }
    if (empty($specs)) {
        // Data-driven fallback.
        $texture_terms = get_the_terms($product_id, 'texture');
        $texture       = (! is_wp_error($texture_terms) && ! empty($texture_terms)) ? implode(', ', wp_list_pluck($texture_terms, 'name')) : '';
        $coll_terms    = get_the_terms($product_id, 'collection');
        $main_ing      = (! is_wp_error($coll_terms) && ! empty($coll_terms)) ? $coll_terms[0]->name : '';
        $weight        = $product->get_weight();
        $weight_unit   = get_option('woocommerce_weight_unit');
        $candidate     = array(
            array('Product Name', get_the_title()),
            array('Main Ingredient', $main_ing),
            array('Texture', $texture),
            array('Origin', 'Sicily, Italy'),
            array('Net Weight', $weight ? $weight . ' ' . $weight_unit : ''),
            array('Storage', 'Cool & Dry Place'),
        );
        foreach ($candidate as $c) {
            if ($c[1] !== '' && $c[1] !== null) {
                $specs[] = $c;
            }
        }
    }

    /* ---------- Certifications ---------- */
    $certs = array();
    if (function_exists('get_field')) {
        $craw = get_field('certifications');
        if ($craw) {
            $certs = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $craw)));
        }
    }
    if (empty($certs)) {
        $feat_terms = get_the_terms($product_id, 'features');
        $certs      = array('Made in Sicily');
        if (! is_wp_error($feat_terms) && ! empty($feat_terms)) {
            $certs = array_merge($certs, wp_list_pluck($feat_terms, 'name'));
        }
    }

    /* ---------- Nutritional Benefits (hidden if empty) ---------- */
    $nutri = array();
    if (function_exists('get_field')) {
        $nraw = get_field('nutritional_benefits');
        if ($nraw) {
            $nutri = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $nraw)));
        }
    }

    /* ---------- Why You'll Love It ---------- */
    $why = function_exists('get_field') ? get_field('why_love_it') : '';
    if (! $why) {
        $why = $product->get_description(); // long description (post content)
        if ($why) {
            $why = apply_filters('the_content', $why);
        }
    }

    /* ---------- Trust features (global) ---------- */
    $features = array();
    if (function_exists('get_field')) {
        $frows = get_field('single_features', 'option');
        if (! empty($frows)) {
            foreach ($frows as $fr) {
                if (! empty($fr['feat_text'])) {
                    $features[] = array(
                        'icon' => ! empty($fr['feat_icon']) ? $fr['feat_icon'] : '',
                        'text' => $fr['feat_text'],
                    );
                }
            }
        }
    }
    if (empty($features)) {
        $features = array(
            array('icon' => $ss_assets . '/images/shop-single/icons/1.svg', 'text' => '100% produced in Sicily'),
            array('icon' => $ss_assets . '/images/shop-single/icons/2.svg', 'text' => 'Fast International shipping'),
            array('icon' => $ss_assets . '/images/shop-single/icons/3.svg', 'text' => 'Real human support'),
            array('icon' => $ss_assets . '/images/shop-single/icons/4.svg', 'text' => 'Secure Payments'),
        );
    }

    /*
     * Payment methods graphic — Theme Settings → Shop Page → Product Page.
     * No static fallback: the bundled SVG rendered as a tall blank band
     * whenever no image was set, leaving a gap under "Add to Cart".
     */
    $payment_img = function_exists('get_field') ? get_field('single_payment_image', 'option') : '';

    /* ---------- Related products (same collection) ---------- */
    $related_ids = array();
    $coll_terms  = get_the_terms($product_id, 'collection');
    if (! is_wp_error($coll_terms) && ! empty($coll_terms)) {
        $rq = new WP_Query(array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 4,
            'post__not_in'   => array($product_id),
            'orderby'        => 'rand',
            'no_found_rows'  => true,
            'tax_query'      => array(array(
                'taxonomy' => 'collection',
                'field'    => 'term_id',
                'terms'    => wp_list_pluck($coll_terms, 'term_id'),
            )),
        ));
        $related_ids = $rq->posts ? wp_list_pluck($rq->posts, 'ID') : array();
        wp_reset_postdata();
    }
    if (count($related_ids) < 4) {
        $fill = new WP_Query(array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 4 - count($related_ids),
            'post__not_in'   => array_merge(array($product_id), $related_ids),
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ));
        if ($fill->posts) {
            $related_ids = array_merge($related_ids, wp_list_pluck($fill->posts, 'ID'));
        }
        wp_reset_postdata();
    }

    $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
    ?>

<style>
    .hero-navbar { background-color: #877a68; }

    .nav-icons { display: flex; align-items: center; gap: 18px; margin-left: 8px; }
    .nav-icons a { display: inline-flex; align-items: center; opacity: .95; transition: opacity .2s ease; }
    .nav-icons a:hover { opacity: .65; }
    .nav-icons img { width: 20px; height: 20px; display: block; }

    .hero-menu .nav-link.active { color: #ffffff; opacity: 1; position: relative; }
    .hero-menu .nav-link.active::after { content: ""; position: absolute; left: 0.95rem; right: 0.95rem; bottom: 3px; height: 2px; background: #ffffff; }

    /* Breadcrumb strip */
    .ps-breadcrumb { background: #fbfcf4; padding: 112px 0 26px 0; text-align: center; }
    .ps-crumbs { margin: 0; color: #6d5c3c; font-size: 14px; letter-spacing: 0.06em; text-transform: uppercase; }
    .ps-crumbs a { color: #6d5c3c; text-decoration: none; transition: opacity .2s ease; }
    .ps-crumbs a:hover { opacity: .7; }
    .ps-crumbs-sep { margin: 0 8px; opacity: .55; }
    .ps-crumbs .is-current { color: #6d5c3c; }

    /* Product */
    .ps-product { padding: 40px 0 20px 0; }
    .ps-product-layout { display: flex; align-items: flex-start; gap: clamp(28px, 3.2vw, 52px); }

    .ps-gallery { flex: 1 1 auto; min-width: 0; width: 100%; max-width: 724px; }
    .ps-stage-row { display: flex; align-items: center; gap: 16px; }
    .ps-stage { position: relative; flex: 1 1 auto; min-width: 0; aspect-ratio: 1 / 1; background: #ffffff; border: 0.3px solid rgba(76, 72, 72, 0.5); border-radius: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center; }
    .ps-stage-img { max-width: 82%; max-height: 84%; width: auto; height: auto; object-fit: contain; transition: opacity .3s ease; }
    .ps-wish { position: absolute; top: 26px; right: 26px; width: 40px; height: 34px; padding: 0; border: none; background: none; cursor: pointer; line-height: 0; transition: transform .2s ease; }
    .ps-wish img { width: 100%; height: 100%; display: block; transition: filter .2s ease; }
    .ps-wish:hover { transform: scale(1.08); }
    .ps-wish.is-active img { filter: brightness(0) saturate(100%) invert(38%) sepia(18%) saturate(900%) hue-rotate(2deg) brightness(92%) contrast(88%); }
    .ps-wish.is-loading { pointer-events: none; }
    .ps-wish.is-loading img { opacity: .15; }
    .ps-wish.is-loading::after {
        content: ""; position: absolute; top: 50%; left: 50%; width: 20px; height: 20px;
        margin: -10px 0 0 -10px; border: 2px solid rgba(109, 92, 60, 0.25); border-top-color: #6d5c3c;
        border-radius: 50%; animation: scy-wish-spin .6s linear infinite;
    }
    @keyframes scy-wish-spin { to { transform: rotate(360deg); } }
    .ps-nav { flex: 0 0 auto; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 0.5px solid #6d5c3c; border-radius: 5px; background: #ffffff; color: #6d5c3c; cursor: pointer; transition: background .2s ease, color .2s ease, border-color .2s ease; }
    .ps-nav:hover { background: #6d5c3c; color: #ffffff; border-color: #6d5c3c; }
    .ps-nav svg { width: 15px; height: 15px; }
    .ps-thumbs { display: flex; gap: 12px; margin-top: 20px; padding: 0 48px; }
    .ps-thumb { width: 92px; height: 92px; padding: 0; border: 0.5px solid #4c4848; border-radius: 10px; background: #ffffff; overflow: hidden; cursor: pointer; transition: border-color .2s ease, box-shadow .2s ease; }
    .ps-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .ps-thumb:hover { border-color: #6d5c3c; }
    .ps-thumb.is-active { border-color: #6d5c3c; box-shadow: 0 0 0 1px #6d5c3c; }

    .ps-info { flex: 0 1 540px; min-width: 0; padding-top: 6px; }
    .ps-title { margin: 0 0 22px 0; color: #6d5c3c; font-weight: 700; font-size: clamp(30px, 2.78vw, 40px); line-height: 1.2; text-transform: uppercase; }
    .ps-desc { margin: 0 0 24px 0; max-width: 517px; color: #6f6f6f; font-weight: 400; font-size: 16px; line-height: 1.55; text-align: justify; }
    .ps-desc p { margin: 0 0 12px 0; }
    .ps-desc p:last-child { margin-bottom: 0; }

    .ps-price { display: flex; align-items: center; flex-wrap: wrap; gap: 10px 12px; margin-bottom: 6px; }
    .ps-price-old { color: #6d5c3c; font-size: 20px; }
    .ps-price-old del { text-decoration: line-through; text-decoration-color: #6d5c3c; }
    .ps-price-now { color: #4c4848; font-weight: 700; font-size: clamp(30px, 2.78vw, 40px); line-height: 1; }
    .ps-price-now .woocommerce-Price-amount { font-size: inherit; }
    .ps-badge { display: inline-flex; align-items: center; height: 20px; padding: 0 10px; background: #aeca93; color: #ffffff; font-size: 13px; letter-spacing: .02em; border-radius: 2px; }
    .ps-tax { margin: 0 0 26px 0; color: #6f6f6f; font-size: 14px; }

    .ps-qty-label { margin: 0 0 10px 0; color: #6f6f6f; font-size: 14px; }
    .ps-cart-form { margin: 0; }
    .ps-qty { display: inline-flex; align-items: center; justify-content: space-between; width: 124px; height: 44px; padding: 0 6px; border: 1px solid rgba(109, 92, 60, 0.5); border-radius: 10px; margin-bottom: 22px; }
    .ps-qty button { width: 34px; height: 100%; border: none; background: none; color: #6d5c3c; font-size: 20px; line-height: 1; cursor: pointer; transition: opacity .2s ease; }
    .ps-qty button:hover { opacity: .6; }
    .ps-qty input { width: 40px; border: none; background: none; color: #6d5c3c; font-family: inherit; font-size: 18px; text-align: center; -moz-appearance: textfield; }
    .ps-qty input::-webkit-outer-spin-button, .ps-qty input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

    .ps-addcart { display: block; width: 100%; max-width: 517px; padding: 14px 20px; border: 0.5px solid #6d5c3c; border-radius: 5px; background: transparent; color: #6d5c3c; font-size: 12px; letter-spacing: 0.12em; text-transform: uppercase; text-align: center; text-decoration: none; cursor: pointer; transition: background .2s ease, color .2s ease; }
    .ps-addcart:hover { background: #6d5c3c; color: #ffffff; }
    .ps-addcart.is-added { background: #6d5c3c; color: #ffffff; border-color: #6d5c3c; }
    .ps-addcart[disabled] { opacity: .7; cursor: default; }
    .ps-outofstock { color: #b23c3c; font-size: 14px; margin: 8px 0 0; }
    .nav-cart-count.bump { animation: scy-cart-bump .35s ease; }
    @keyframes scy-cart-bump { 0% { transform: scale(1); } 45% { transform: scale(1.35); } 100% { transform: scale(1); } }

    .ps-features { list-style: none; margin: 26px 0 26px 0; padding: 0; max-width: 517px; }
    .ps-features li { display: flex; align-items: center; gap: 12px; padding: 7px 0; color: #6f6f6f; font-size: 14px; }
    .ps-features img { width: 22px; height: 22px; object-fit: contain; flex: 0 0 auto; }
    .ps-payment { width: 100%; max-width: 521px; height: auto; display: block; border-radius: 8px; }

    .ps-block-title { display: flex; align-items: center; gap: 20px; margin: 0 0 26px 0; color: #756959; font-weight: 700; font-size: 20px; letter-spacing: 0.1em; text-transform: uppercase; white-space: nowrap; }
    .ps-block-title::after { content: ""; flex: 1 1 auto; height: 1px; background: #d8d2c6; }

    .ps-details { padding: 46px 0 10px 0; }
    .ps-two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 40px 64px; }
    .ps-spec { width: 100%; }
    .ps-spec-row { display: flex; justify-content: space-between; gap: 20px; padding: 10px 0; border-bottom: 1px solid #e2ddd2; color: #6f6f6f; font-size: 16px; }
    .ps-spec-row:last-child { border-bottom: none; }
    .ps-spec-row .ps-spec-val { text-align: right; color: #6f6f6f; }
    .ps-checklist { list-style: none; margin: 0; padding: 0; color: #6f6f6f; font-size: 16px; }
    .ps-checklist li { display: flex; align-items: baseline; gap: 8px; margin-bottom: 8px; line-height: 1.5; }
    .ps-checklist li:last-child { margin-bottom: 0; }
    .ps-checklist .ps-check { color: #6d5c3c; font-weight: 700; }
    .ps-prose { margin: 0; color: #6f6f6f; font-size: 16px; line-height: 1.6; text-align: justify; }
    .ps-prose p { margin: 0 0 16px 0; }
    .ps-prose p:last-child { margin-bottom: 0; }

    .ps-related { padding: 56px 0 90px 0; }
    .ps-related-head { display: flex; align-items: center; gap: 24px; margin-bottom: 36px; }
    .ps-related-head h2 { margin: 0; color: #756959; font-weight: 700; font-size: 20px; letter-spacing: 0.1em; text-transform: uppercase; white-space: nowrap; }
    .ps-related-head .ps-rule { flex: 1 1 auto; height: 1px; background: #d8d2c6; }
    .ps-related-arrows { display: flex; gap: 12px; flex: 0 0 auto; }
    .ps-arrow { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 1px solid #d8d2c6; border-radius: 6px; background: #ffffff; color: #6d5c3c; cursor: pointer; transition: background .2s ease, color .2s ease, border-color .2s ease; }
    .ps-arrow:hover { background: #6d5c3c; color: #ffffff; border-color: #6d5c3c; }
    .ps-arrow svg { width: 14px; height: 14px; }
    .ps-related-track { display: grid; grid-template-columns: repeat(4, 1fr); gap: 28px; }
    .ps-rcard { display: flex; flex-direction: column; align-items: center; text-align: center; background: #ffffff; border: 0.3px solid rgba(76, 72, 72, 0.5); border-radius: 10px; padding: 30px 20px 26px 20px; }
    .ps-rcard-name { margin: 0 0 4px 0; min-height: 48px; color: #6d5c3c; font-weight: 400; font-size: 20px; line-height: 1.15; text-transform: uppercase; }
    .ps-rcard-media { flex: 1 1 auto; display: flex; align-items: flex-end; justify-content: center; width: 100%; padding: 10px 0 22px 0; }
    .ps-rcard-media img { width: auto; height: 168px; max-width: 100%; object-fit: contain; filter: drop-shadow(0 16px 14px rgba(0, 0, 0, 0.14)); }
    .ps-rcard-btn { display: inline-block; padding: 9px 24px; border: 0.5px solid #6d5c3c; border-radius: 5px; color: #6d5c3c; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; text-decoration: none; transition: background .2s ease, color .2s ease; }
    .ps-rcard-btn:hover { background: #6d5c3c; color: #ffffff; }

    @media (max-width: 991.98px) {
        .ps-product-layout { flex-direction: column; align-items: stretch; }
        .ps-gallery { max-width: none; flex-basis: auto; }
        .ps-stage-row { max-width: 600px; margin: 0 auto; }
        .ps-info { flex-basis: auto; }
        .ps-desc, .ps-features, .ps-addcart, .ps-payment { max-width: none; }
        .ps-related-track { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 767.98px) {
        .ps-two-col { grid-template-columns: 1fr; gap: 32px; }
    }
    @media (max-width: 575.98px) {
        .ps-breadcrumb { padding-top: 98px; }
        .ps-crumbs { font-size: 12px; }
        .ps-related-track { grid-template-columns: 1fr; }
        .ps-thumbs { padding: 0 42px; gap: 10px; }
        .ps-thumb { width: 72px; height: 72px; }
        .ps-stage-row { gap: 10px; }
        .ps-nav { width: 30px; height: 30px; }
    }
</style>

<!-- Breadcrumb -->
<section class="ps-breadcrumb">
    <div class="container-1440">
        <nav class="ps-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span class="ps-crumbs-sep" aria-hidden="true">&gt;</span>
            <a href="<?php echo esc_url($shop_url); ?>">Products</a>
            <span class="ps-crumbs-sep" aria-hidden="true">&gt;</span>
            <span class="is-current" aria-current="page"><?php the_title(); ?></span>
        </nav>
    </div>
</section>

<!-- Product -->
<section class="ps-product">
    <div class="container-1440">
        <?php if (function_exists('woocommerce_output_all_notices')) { woocommerce_output_all_notices(); } ?>
        <div class="ps-product-layout">

            <!-- Gallery -->
            <div class="ps-gallery">
                <div class="ps-stage-row">
                    <button type="button" class="ps-nav ps-nav-prev" id="galPrev" aria-label="Previous image">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <div class="ps-stage">
                        <img src="<?php echo esc_url($gallery[0]['full']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="ps-stage-img" id="galMain" />
                        <?php $scy_wished = function_exists('scy_in_wishlist') ? scy_in_wishlist($product_id) : false; ?>
                        <button type="button" class="ps-wish<?php echo $scy_wished ? ' is-active' : ''; ?>" id="wishBtn" data-id="<?php echo esc_attr($product_id); ?>" aria-label="Add to wishlist" aria-pressed="<?php echo $scy_wished ? 'true' : 'false'; ?>">
                            <img src="<?php echo esc_url($ss_assets); ?>/images/shop-single/icons/5.svg" alt="" />
                        </button>
                    </div>
                    <button type="button" class="ps-nav ps-nav-next" id="galNext" aria-label="Next image">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                    </button>
                </div>

                <?php if (count($gallery) > 1) : ?>
                <div class="ps-thumbs" id="galThumbs">
                    <?php foreach ($gallery as $i => $img) : ?>
                        <button type="button" class="ps-thumb<?php echo 0 === $i ? ' is-active' : ''; ?>" data-full="<?php echo esc_url($img['full']); ?>" aria-label="View image <?php echo (int) ($i + 1); ?>">
                            <img src="<?php echo esc_url($img['thumb']); ?>" alt="<?php echo esc_attr(get_the_title()); ?> image <?php echo (int) ($i + 1); ?>" />
                        </button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Info -->
            <div class="ps-info">
                <h1 class="ps-title"><?php the_title(); ?></h1>

                <div class="ps-desc"><?php echo wp_kses_post($short_desc); ?></div>

                <div class="ps-price">
                    <?php if ($on_sale && $reg_price) : ?>
                        <span class="ps-price-old"><del><?php echo wp_kses_post(wc_price($reg_price)); ?></del></span>
                    <?php endif; ?>
                    <span class="ps-price-now"><?php echo ($now_price !== '' ? wp_kses_post(wc_price($now_price)) : wp_kses_post($product->get_price_html())); ?></span>
                    <?php if ($price_badge) : ?>
                        <span class="ps-badge"><?php echo esc_html($price_badge); ?></span>
                    <?php endif; ?>
                </div>
                <?php if (wc_tax_enabled()) : ?>
                    <p class="ps-tax"><?php esc_html_e('Tax included.', 'redapple'); ?></p>
                <?php endif; ?>

                <?php if ($product->is_purchasable() && $product->is_in_stock()) : ?>
                    <form class="cart ps-cart-form" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>" method="post" enctype="multipart/form-data">
                        <p class="ps-qty-label"><?php esc_html_e('Quantity', 'redapple'); ?></p>
                        <div class="ps-qty">
                            <button type="button" id="qtyMinus" aria-label="Decrease quantity">&minus;</button>
                            <input type="number" id="qtyInput" name="quantity" value="<?php echo esc_attr($start_qty); ?>" min="1" max="99" step="1" inputmode="numeric" aria-label="Quantity" />
                            <button type="button" id="qtyPlus" aria-label="Increase quantity">+</button>
                        </div>
                        <button type="submit" name="add-to-cart" value="<?php echo esc_attr($product_id); ?>" class="ps-addcart"><?php esc_html_e('Add to Cart', 'redapple'); ?></button>
                    </form>
                <?php else : ?>
                    <p class="ps-outofstock"><?php esc_html_e('This product is currently unavailable.', 'redapple'); ?></p>
                <?php endif; ?>

                <ul class="ps-features">
                    <?php foreach ($features as $f) : ?>
                        <li>
                            <?php if (! empty($f['icon'])) : ?><img src="<?php echo esc_url($f['icon']); ?>" alt="" /><?php endif; ?>
                            <span><?php echo esc_html($f['text']); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if ($payment_img) : ?>
                    <img src="<?php echo esc_url($payment_img); ?>" alt="Accepted payment methods" class="ps-payment" />
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- Details / Certifications / Nutrition / Why -->
<section class="ps-details">
    <div class="container-1440">
        <div class="ps-two-col">

            <?php if (! empty($specs)) : ?>
            <div>
                <h2 class="ps-block-title"><?php esc_html_e('Product Details', 'redapple'); ?></h2>
                <div class="ps-spec">
                    <?php foreach ($specs as $row) : ?>
                        <div class="ps-spec-row"><span><?php echo esc_html($row[0]); ?></span><span class="ps-spec-val"><?php echo esc_html($row[1]); ?></span></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (! empty($certs)) : ?>
            <div>
                <h2 class="ps-block-title"><?php esc_html_e('Certifications', 'redapple'); ?></h2>
                <ul class="ps-checklist">
                    <?php foreach ($certs as $c) : ?>
                        <li><span class="ps-check">&#10003;</span><span><?php echo esc_html($c); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (! empty($nutri)) : ?>
            <div>
                <h2 class="ps-block-title"><?php esc_html_e('Nutritional Benefits', 'redapple'); ?></h2>
                <ul class="ps-checklist">
                    <?php foreach ($nutri as $n) : ?>
                        <li><span class="ps-check">&#10003;</span><span><?php echo esc_html($n); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if ($why) : ?>
            <div>
                <h2 class="ps-block-title"><?php esc_html_e('Why You\'ll Love It', 'redapple'); ?></h2>
                <div class="ps-prose"><?php echo wp_kses_post($why); ?></div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<!-- Related products -->
<?php if (! empty($related_ids)) : ?>
<section class="ps-related">
    <div class="container-1440">
        <div class="ps-related-head">
            <h2><?php esc_html_e('Related Products', 'redapple'); ?></h2>
            <span class="ps-rule" aria-hidden="true"></span>
            <div class="ps-related-arrows">
                <button type="button" class="ps-arrow" id="relPrev" aria-label="Previous products">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                </button>
                <button type="button" class="ps-arrow" id="relNext" aria-label="Next products">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                </button>
            </div>
        </div>

        <div class="ps-related-track" id="relTrack">
            <?php
            foreach ($related_ids as $rid) :
                $rimg = get_the_post_thumbnail_url($rid, 'woocommerce_thumbnail');
                if (! $rimg) {
                    $rimg = get_the_post_thumbnail_url($rid, 'large');
                }
                if (! $rimg && function_exists('wc_placeholder_img_src')) {
                    $rimg = wc_placeholder_img_src('woocommerce_thumbnail');
                }
                ?>
                <article class="ps-rcard">
                    <h3 class="ps-rcard-name"><?php echo esc_html(get_the_title($rid)); ?></h3>
                    <div class="ps-rcard-media"><img src="<?php echo esc_url($rimg); ?>" alt="<?php echo esc_attr(get_the_title($rid)); ?>" loading="lazy" /></div>
                    <a href="<?php echo esc_url(get_permalink($rid)); ?>" class="ps-rcard-btn"><?php esc_html_e('View Product', 'redapple'); ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
(function () {
    "use strict";

    /* ---------- Live price (updates with quantity) ---------- */
    var SCY_PRICE = {
        unit:     <?php echo (float) ($now_price !== '' ? $now_price : 0); ?>,
        regular:  <?php echo (float) ($reg_price !== '' ? $reg_price : ($now_price !== '' ? $now_price : 0)); ?>,
        onSale:   <?php echo ($on_sale && $reg_price) ? 'true' : 'false'; ?>,
        symbol:   <?php echo wp_json_encode(html_entity_decode(get_woocommerce_currency_symbol())); ?>,
        decimals: <?php echo (int) wc_get_price_decimals(); ?>,
        decSep:   <?php echo wp_json_encode(wc_get_price_decimal_separator()); ?>,
        thouSep:  <?php echo wp_json_encode(wc_get_price_thousand_separator()); ?>,
        format:   <?php echo wp_json_encode(html_entity_decode(get_woocommerce_price_format())); ?>
    };
    function scyFmt(amount) {
        amount = Math.max(0, amount);
        var s = amount.toFixed(SCY_PRICE.decimals);
        var parts = s.split(".");
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, SCY_PRICE.thouSep);
        var num = parts.length > 1 ? parts.join(SCY_PRICE.decSep) : parts[0];
        return SCY_PRICE.format.replace("%1$s", SCY_PRICE.symbol).replace("%2$s", num).replace("%s", SCY_PRICE.symbol + num);
    }
    var priceNowEl = document.querySelector(".ps-price-now");
    var priceOldEl = document.querySelector(".ps-price-old");
    function updatePrice(q) {
        if (priceNowEl) priceNowEl.textContent = scyFmt(SCY_PRICE.unit * q);
        if (priceOldEl && SCY_PRICE.onSale) priceOldEl.innerHTML = "<del>" + scyFmt(SCY_PRICE.regular * q) + "</del>";
    }

    /* Gallery */
    var main = document.getElementById("galMain");
    var thumbs = Array.prototype.slice.call(document.querySelectorAll("#galThumbs .ps-thumb"));
    var full = thumbs.map(function (t) { return t.getAttribute("data-full"); });
    if (!full.length && main) { full = [main.getAttribute("src")]; }
    var current = 0;

    function showImage(i) {
        if (!full.length || !main) return;
        current = ((i % full.length) + full.length) % full.length;
        main.style.opacity = "0";
        window.setTimeout(function () { main.src = full[current]; main.style.opacity = "1"; }, 150);
        thumbs.forEach(function (t, k) { t.classList.toggle("is-active", k === current); });
    }
    thumbs.forEach(function (t, i) { t.addEventListener("click", function () { showImage(i); }); });
    var galPrev = document.getElementById("galPrev");
    var galNext = document.getElementById("galNext");
    if (galPrev) galPrev.addEventListener("click", function () { showImage(current - 1); });
    if (galNext) galNext.addEventListener("click", function () { showImage(current + 1); });

    /* Quantity stepper (updates the WooCommerce quantity input) */
    var qtyInput = document.getElementById("qtyInput");
    var qtyMinus = document.getElementById("qtyMinus");
    var qtyPlus = document.getElementById("qtyPlus");
    function getQty() {
        if (!qtyInput) return 1;
        var v = parseInt(qtyInput.value, 10);
        if (isNaN(v) || v < 1) v = 1;
        if (v > 99) v = 99;
        return v;
    }
    function setQty(q) {
        if (qtyInput) qtyInput.value = q;
        updatePrice(q);
    }
    if (qtyMinus) qtyMinus.addEventListener("click", function () { setQty(Math.max(1, getQty() - 1)); });
    if (qtyPlus) qtyPlus.addEventListener("click", function () { setQty(Math.min(99, getQty() + 1)); });
    if (qtyInput) {
        qtyInput.addEventListener("change", function () { setQty(getQty()); });
        qtyInput.addEventListener("input", function () { updatePrice(getQty()); });
    }
    // Initial paint so the price matches the starting quantity.
    updatePrice(getQty());

    /* ---------- AJAX Add to Cart ----------
       Sets the cart quantity for this product and refreshes the header
       badge live, so the stepper value and the badge always match. */
    var SCY_CART = {
        url:   <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,
        nonce: <?php echo wp_json_encode(wp_create_nonce('scy_cart')); ?>,
        pid:   <?php echo (int) $product_id; ?>
    };
    var cartForm = document.querySelector(".ps-cart-form");
    var addBtn   = cartForm ? cartForm.querySelector(".ps-addcart") : null;
    var addLabel = addBtn ? addBtn.textContent : "";
    var addedTimer = null;

    function applyFragments(fragments) {
        if (!fragments) return;
        Object.keys(fragments).forEach(function (sel) {
            document.querySelectorAll(sel).forEach(function (el) {
                var tmp = document.createElement("div");
                tmp.innerHTML = fragments[sel];
                var repl = tmp.firstElementChild;
                if (repl && el.parentNode) { el.parentNode.replaceChild(repl, el); }
            });
        });
    }
    function bumpBadge() {
        var badge = document.querySelector(".nav-cart-count");
        if (!badge) return;
        badge.classList.remove("bump");
        void badge.offsetWidth;
        badge.classList.add("bump");
    }

    if (cartForm && addBtn && window.fetch) {
        cartForm.addEventListener("submit", function (e) {
            e.preventDefault();
            var body = new URLSearchParams();
            body.append("action", "scy_update_cart");
            body.append("nonce", SCY_CART.nonce);
            body.append("product_id", SCY_CART.pid);
            body.append("quantity", getQty());
            addBtn.disabled = true;
            fetch(SCY_CART.url, {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: body.toString(),
                credentials: "same-origin"
            }).then(function (r) { return r.json(); }).then(function (res) {
                addBtn.disabled = false;
                if (!res || !res.success) { cartForm.submit(); return; }
                var data = res.data || {};
                applyFragments(data.fragments);
                // Keep the quantity box showing THIS product's cart quantity.
                if (typeof data.product_qty !== "undefined" && data.product_qty > 0) {
                    setQty(Math.min(99, parseInt(data.product_qty, 10)));
                }
                bumpBadge();
                addBtn.classList.add("is-added");
                addBtn.textContent = "Added ✓";
                if (addedTimer) clearTimeout(addedTimer);
                addedTimer = setTimeout(function () {
                    addBtn.classList.remove("is-added");
                    addBtn.textContent = addLabel;
                }, 1400);
            }).catch(function () { addBtn.disabled = false; cartForm.submit(); });
        });
    }

    /* Wishlist toggle (persistent, saved to cookie / account) */
    var wishBtn = document.getElementById("wishBtn");
    var WISH_NONCE = <?php echo wp_json_encode(wp_create_nonce('scy_wishlist')); ?>;
    if (wishBtn) {
        var wishBusy = false;
        wishBtn.addEventListener("click", function () {
            if (wishBusy) return;
            wishBusy = true;
            wishBtn.classList.add("is-loading");
            var body = new URLSearchParams();
            body.append("action", "scy_toggle_wishlist");
            body.append("nonce", WISH_NONCE);
            body.append("product_id", SCY_CART.pid);
            fetch(SCY_CART.url, { method: "POST", headers: { "Content-Type": "application/x-www-form-urlencoded" }, body: body.toString(), credentials: "same-origin" })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    wishBusy = false;
                    wishBtn.classList.remove("is-loading");
                    if (res && res.success) {
                        var on = !!res.data.active;
                        wishBtn.classList.toggle("is-active", on);
                        wishBtn.setAttribute("aria-pressed", on ? "true" : "false");
                        var badge = document.querySelector(".nav-wish-count");
                        if (badge) { badge.textContent = res.data.count; badge.classList.toggle("is-visible", res.data.count > 0); }
                    }
                }).catch(function () { wishBusy = false; wishBtn.classList.remove("is-loading"); });
        });
    }

    /* Related carousel scroll */
    var relTrack = document.getElementById("relTrack");
    var relPrev = document.getElementById("relPrev");
    var relNext = document.getElementById("relNext");
    function relStep() {
        var card = relTrack && relTrack.querySelector(".ps-rcard");
        if (!card) return 320;
        var styles = getComputedStyle(relTrack);
        var gap = parseFloat(styles.columnGap || styles.gap) || 28;
        return card.getBoundingClientRect().width + gap;
    }
    if (relNext) relNext.addEventListener("click", function () { if (relTrack) relTrack.scrollBy({ left: relStep(), behavior: "smooth" }); });
    if (relPrev) relPrev.addEventListener("click", function () { if (relTrack) relTrack.scrollBy({ left: -relStep(), behavior: "smooth" }); });
})();
</script>

<?php
endwhile;

get_footer('shop');
