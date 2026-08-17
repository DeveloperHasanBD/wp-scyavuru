<?php

remove_action('woocommerce_before_shop_loop', 'woocommerce_output_all_notices', 10);
remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);


remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
// remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
// remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);


/**
 * ------------------------------------------------------------------
 * Cart page: render the classic cart instead of the Cart block.
 * ------------------------------------------------------------------
 * The Cart page currently holds WooCommerce's `woocommerce/cart`
 * block, which renders from React and ignores theme template
 * overrides. Swapping it for the [woocommerce_cart] shortcode at
 * render time makes WooCommerce load woocommerce/cart/cart.php and
 * cart-empty.php from this theme — the Scyavuru design — without
 * touching the page's stored content.
 *
 * Priority 5 puts this ahead of do_blocks() (9) and do_shortcode()
 * (11), so the block markup never renders and the shortcode still
 * gets expanded normally.
 *
 * Remove this filter to go back to the block cart.
 *
 * @param string $content Post content.
 * @return string
 */
function scy_cart_use_classic_template($content)
{
    if (! function_exists('is_cart') || ! is_cart()) {
        return $content;
    }

    if (! in_the_loop() || ! is_main_query()) {
        return $content;
    }

    // Page already uses the classic shortcode — leave it alone.
    if (has_shortcode($content, 'woocommerce_cart')) {
        return $content;
    }

    return '[woocommerce_cart]';
}
add_filter('the_content', 'scy_cart_use_classic_template', 5);


/**
 * ------------------------------------------------------------------
 * Cart page: AJAX quantity / remove endpoint.
 * ------------------------------------------------------------------
 * Lets the +/- stepper in woocommerce/cart/cart.php change a line
 * without reloading the page. Returns every figure the cart page
 * shows, already formatted by WooCommerce, so the client only has to
 * drop the strings into place.
 *
 * @return array
 */
function scy_cart_fragments()
{
    $cart  = WC()->cart;
    $items = array();
    $save  = 0.0;

    foreach ($cart->get_cart() as $key => $item) {
        $product = isset($item['data']) ? $item['data'] : null;

        if (! $product) {
            continue;
        }

        $items[$key] = array(
            'qty'        => (int) $item['quantity'],
            'line_total' => $cart->get_product_subtotal($product, $item['quantity']),
        );

        if ($product->is_on_sale()) {
            $regular = $product->get_regular_price();

            if (is_numeric($regular)) {
                $was  = (float) wc_get_price_to_display($product, array('price' => $regular));
                $now  = (float) wc_get_price_to_display($product);
                $save += max(0, $was - $now) * (int) $item['quantity'];
            }
        }
    }

    $save += (float) $cart->get_discount_total();

    $shipping = esc_html__('Free', 'redapple');

    if ($cart->needs_shipping() && $cart->show_shipping()) {
        $shipping = $cart->get_cart_shipping_total();
    }

    $count = (int) $cart->get_cart_contents_count();

    return array(
        'items'      => $items,
        'count'      => $count,
        'count_text' => sprintf(
            /* translators: %s: number of items in the cart */
            esc_html(_n('%s item in your cart.', '%s items in your cart.', $count, 'redapple')),
            esc_html(number_format_i18n($count))
        ),
        'subtotal'   => $cart->get_cart_subtotal(),
        'save'       => ($save > 0) ? '&minus;' . wc_price($save) : '',
        'shipping'   => $shipping,
        'total'      => $cart->get_total(),
        'is_empty'   => $cart->is_empty(),
    );
}

/**
 * admin-ajax handler behind the cart page's quantity stepper.
 * A quantity of 0 removes the line.
 */
function scy_ajax_cart_update()
{
    check_ajax_referer('scy-cart', 'nonce');

    if (! function_exists('WC') || ! WC()->cart) {
        wp_send_json_error(array('message' => 'Cart unavailable.'), 400);
    }

    $key = isset($_POST['key']) ? sanitize_text_field(wp_unslash($_POST['key'])) : '';
    $qty = isset($_POST['qty']) ? (int) $_POST['qty'] : -1;

    $cart = WC()->cart;

    if ('' === $key || $qty < 0 || ! $cart->get_cart_item($key)) {
        wp_send_json_error(array('message' => 'Invalid cart item.'), 400);
    }

    if (0 === $qty) {
        $cart->remove_cart_item($key);
    } else {
        // set_quantity() enforces stock and "sold individually" rules.
        $cart->set_quantity($key, $qty, true);
    }

    $cart->calculate_totals();

    wp_send_json_success(scy_cart_fragments());
}
add_action('wp_ajax_scy_cart_update', 'scy_ajax_cart_update');
add_action('wp_ajax_nopriv_scy_cart_update', 'scy_ajax_cart_update');


/**
 * ==================================================================
 * CHECKOUT PAGE
 * ==================================================================
 */

/**
 * Render the classic checkout instead of the Checkout block.
 *
 * Same reasoning as the cart above: the stored page content holds
 * WooCommerce's `woocommerce/checkout` block, which renders from React
 * and ignores theme templates. Swapping it for the shortcode at render
 * time lets woocommerce/checkout/*.php in this theme take over, without
 * editing the page.
 *
 * @param string $content Post content.
 * @return string
 */
function scy_checkout_use_classic_template($content)
{
    if (! function_exists('is_checkout') || ! is_checkout()) {
        return $content;
    }

    /*
     * Endpoints are deliberately NOT excluded: WC_Shortcode_Checkout
     * handles order-received and order-pay itself, so routing them
     * through the shortcode is what lets checkout/thankyou.php render.
     * Leaving them on the block hands them to WooCommerce's React
     * "order confirmation" block instead, which ignores templates.
     */
    if (! in_the_loop() || ! is_main_query()) {
        return $content;
    }

    if (has_shortcode($content, 'woocommerce_checkout')) {
        return $content;
    }

    return '[woocommerce_checkout]';
}
add_filter('the_content', 'scy_checkout_use_classic_template', 5);

/*
 * The design puts payment in the left column (step 4) and the order
 * review in the aside, so form-checkout.php calls
 * woocommerce_checkout_payment() itself. Unhook the default so it is
 * not also printed inside the review column.
 */
remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);

/**
 * Shipping methods as the design's option cards.
 *
 * WooCommerce's own wc_cart_totals_shipping_html() emits <tr> markup
 * for the review table, which cannot be dropped into a flex column, so
 * the rates are rendered directly here. The radios keep the
 * `shipping_method[<index>]` name and `shipping_method` class that
 * checkout.js listens to, so choosing one still refreshes the totals.
 */
function scy_checkout_shipping_methods()
{
    if (! function_exists('WC') || ! WC()->cart || ! WC()->cart->needs_shipping()) {
        return;
    }

    $packages = WC()->shipping()->get_packages();
    $chosen   = WC()->session ? WC()->session->get('chosen_shipping_methods') : array();
    $chosen   = is_array($chosen) ? $chosen : array();

    echo '<div class="co-options co-ship-methods">';

    $printed = false;

    foreach ($packages as $i => $package) {
        $rates = isset($package['rates']) ? $package['rates'] : array();

        if (empty($rates)) {
            continue;
        }

        $selected = isset($chosen[$i]) ? $chosen[$i] : current(array_keys($rates));

        foreach ($rates as $rate_id => $rate) {
            $printed  = true;
            $is_active = ($selected === $rate_id);
            $cost      = (float) $rate->get_cost() + (float) array_sum((array) $rate->get_taxes());
            $price     = ($cost > 0) ? wc_price($cost) : esc_html__('Free', 'redapple');
            $input_id  = 'shipping_method_' . $i . '_' . sanitize_title($rate_id);

            printf(
                '<label class="co-option%1$s" for="%2$s">'
                    . '<span class="co-radio" aria-hidden="true"></span>'
                    . '<input type="radio" name="shipping_method[%3$s]" data-index="%3$s" id="%2$s" value="%4$s" class="shipping_method"%5$s />'
                    . '<span class="co-opt-main"><span class="co-opt-name">%6$s</span>%7$s</span>'
                    . '<span class="co-opt-price">%8$s</span>'
                . '</label>',
                $is_active ? ' is-active' : '',
                esc_attr($input_id),
                esc_attr($i),
                esc_attr($rate_id),
                checked($is_active, true, false),
                wp_kses_post($rate->get_label()),
                $rate->get_description() ? '<span class="co-opt-desc">' . esc_html($rate->get_description()) . '</span>' : '',
                wp_kses_post($price)
            );
        }
    }

    if (! $printed) {
        echo '<p class="co-ship-empty">' . esc_html__('Enter your address to see available shipping options.', 'redapple') . '</p>';
    }

    echo '</div>';
}

/**
 * Refresh the shipping cards whenever WooCommerce refreshes the review.
 *
 * update_order_review replaces DOM nodes by selector, so adding
 * `.co-ship-methods` keeps the left column in sync even though it sits
 * outside the review table.
 *
 * @param array $fragments Fragments keyed by CSS selector.
 * @return array
 */
function scy_checkout_shipping_fragment($fragments)
{
    ob_start();
    scy_checkout_shipping_methods();
    $html = ob_get_clean();

    if ($html) {
        $fragments['.co-ship-methods'] = $html;
    }

    return $fragments;
}
add_filter('woocommerce_update_order_review_fragments', 'scy_checkout_shipping_fragment');


/**
 * ==================================================================
 * MEMBERS-ONLY SHOP
 * ------------------------------------------------------------------
 * Every WooCommerce page (shop, product, product taxonomy, cart,
 * checkout) requires a logged-in user. Guests are bounced to
 * My Account with the page they wanted in ?redirect_to=, and
 * WC_Form_Handler sends them there once they log in or register.
 * ==================================================================
 */

/**
 * Is the current request a WooCommerce page a guest may not see?
 *
 * @return bool
 */
function scy_is_gated_woo_page()
{
    if (! function_exists('is_woocommerce')) {
        return false;
    }

    // Never gate the account page itself — that is where we send people,
    // and its endpoints (lost password, reset) must stay reachable.
    if (is_account_page()) {
        return false;
    }

    return is_woocommerce() || is_cart() || is_checkout();
}

/**
 * Send guests to My Account, remembering where they were headed.
 */
function scy_require_login_for_shop()
{
    if (is_user_logged_in()) {
        return;
    }

    // Leave admin, AJAX, cron, REST and feeds alone.
    if (is_admin() || wp_doing_ajax() || wp_doing_cron() || is_feed()
        || (defined('REST_REQUEST') && REST_REQUEST)
    ) {
        return;
    }

    if (! scy_is_gated_woo_page()) {
        return;
    }

    $account = wc_get_page_permalink('myaccount');

    if (! $account) {
        return;
    }

    $path   = isset($GLOBALS['wp']->request) ? $GLOBALS['wp']->request : '';
    $wanted = home_url(user_trailingslashit($path));

    // Preserve the query string (filters, pagination, ?add-to-cart=...).
    if (! empty($_SERVER['QUERY_STRING'])) {
        $wanted = add_query_arg(
            wp_unslash($_GET), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $wanted
        );
    }

    wp_safe_redirect(add_query_arg('redirect_to', rawurlencode($wanted), $account));
    exit;
}
add_action('template_redirect', 'scy_require_login_for_shop', 5);

/**
 * Honour ?redirect_to= after a successful login.
 *
 * @param string $redirect Default redirect.
 * @return string
 */
function scy_login_redirect($redirect)
{
    if (! empty($_REQUEST['redirect_to'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        return esc_url_raw(wp_unslash($_REQUEST['redirect_to'])); // phpcs:ignore WordPress.Security
    }

    return $redirect;
}
add_filter('woocommerce_login_redirect', 'scy_login_redirect', 10, 1);
add_filter('woocommerce_registration_redirect', 'scy_login_redirect', 10, 1);


/**
 * ==================================================================
 * TECHNICAL DATA SHEET
 * ------------------------------------------------------------------
 * The sheet is WooCommerce's own downloadable file. inc/acf-data.php
 * seeds it onto every product; the helper below reads it back for the
 * shop grid, and the admin UI is capped at a single file so the
 * "Technical Data Sheet" link is never ambiguous.
 * ==================================================================
 */

/**
 * URL of a product's Technical Data Sheet — its first downloadable file.
 *
 * @param int|WC_Product $product Product or product ID.
 * @return string Empty string when the product has no download.
 */
function scy_product_data_sheet_url($product)
{
    if (! function_exists('wc_get_product')) {
        return '';
    }

    if (! $product instanceof WC_Product) {
        $product = wc_get_product($product);
    }

    if (! $product) {
        return '';
    }

    foreach ($product->get_downloads() as $download) {
        $file = $download->get_file();

        if ($file) {
            return $file;
        }
    }

    return '';
}

/**
 * Limit the product edit screen to a single downloadable file.
 *
 * WooCommerce lets you stack any number of rows. One product = one data
 * sheet here, so the "Add File" button is hidden as soon as a row
 * exists and comes back if the row is deleted.
 */
function scy_single_downloadable_file_ui()
{
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;

    if (! $screen || 'product' !== $screen->id) {
        return;
    }
    ?>
    <style>
        /* Softens the jump when the button is toggled. */
        .downloadable_files .insert { transition: opacity .15s ease; }
    </style>
    <script>
    jQuery(function ($) {
        var $wrap = $('.downloadable_files');

        if (! $wrap.length) { return; }

        function sync() {
            // One data sheet per product: no second row.
            var hasRow = $wrap.find('tbody tr').length > 0;
            $wrap.find('.insert').toggle(! hasRow);
        }

        // WooCommerce adds and removes rows without firing an event, so
        // watch the table body directly.
        var target = $wrap.find('tbody').get(0);

        if (target && window.MutationObserver) {
            new MutationObserver(sync).observe(target, { childList: true });
        }

        $wrap.on('click', '.insert, .delete', function () {
            window.setTimeout(sync, 0);
        });

        sync();
    });
    </script>
    <?php
}
add_action('admin_footer', 'scy_single_downloadable_file_ui');
