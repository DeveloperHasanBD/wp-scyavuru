<?php
/**
 * Cart page for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Renders the design from scyavuru/cart.html against the real
 * WooCommerce cart: line items come from WC()->cart, quantities post
 * back through the standard `cart[<key>][qty]` fields and the order
 * summary is built from the live cart totals.
 *
 * Overrides WooCommerce's default cart/cart.php.
 * Styles live in assets/css/style.css under "CART PAGE".
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

$scy_cart      = WC()->cart;
$scy_shop_url  = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
$scy_shop_name = 'Products';

if (function_exists('wc_get_page_id')) {
    $scy_shop_pid = wc_get_page_id('shop');
    if ($scy_shop_pid > 0 && get_the_title($scy_shop_pid)) {
        $scy_shop_name = get_the_title($scy_shop_pid);
    }
}

// "You save" = sale savings on every line + any coupon discount.
$scy_save = 0.0;

foreach ($scy_cart->get_cart() as $scy_ci) {
    $scy_p = isset($scy_ci['data']) ? $scy_ci['data'] : null;

    if (! $scy_p || ! $scy_p->is_on_sale()) {
        continue;
    }

    $scy_regular = $scy_p->get_regular_price();

    if (! is_numeric($scy_regular)) {
        continue;
    }

    $scy_was = (float) wc_get_price_to_display($scy_p, array('price' => $scy_regular));
    $scy_now = (float) wc_get_price_to_display($scy_p);
    $scy_save += max(0, $scy_was - $scy_now) * (int) $scy_ci['quantity'];
}

$scy_save += (float) $scy_cart->get_discount_total();

// Shipping line: real total once shipping is calculable, "Free" otherwise.
$scy_shipping = esc_html__('Free', 'redapple');

if ($scy_cart->needs_shipping() && $scy_cart->show_shipping()) {
    $scy_shipping = $scy_cart->get_cart_shipping_total();
}

$scy_count = (int) $scy_cart->get_cart_contents_count();
?>

<!-- ============================================================
     BREADCRUMB
     ============================================================ -->
<section class="ct-breadcrumb">
    <div class="container-1440">
        <nav class="ct-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'redapple'); ?></a>
            <span class="ct-crumbs-sep" aria-hidden="true">&gt;</span>
            <a href="<?php echo esc_url($scy_shop_url); ?>"><?php echo esc_html($scy_shop_name); ?></a>
            <span class="ct-crumbs-sep" aria-hidden="true">&gt;</span>
            <span class="is-current" aria-current="page"><?php esc_html_e('Cart', 'redapple'); ?></span>
        </nav>
    </div>
</section>

<!-- ============================================================
     CART
     ============================================================ -->
<section class="cart">
    <div class="container-1440">

        <?php do_action('woocommerce_before_cart'); ?>

        <h1 class="cart-title"><?php esc_html_e('Shopping Cart', 'redapple'); ?></h1>
        <p class="cart-sub js-cart-count">
            <?php
            printf(
                /* translators: %s: number of items in the cart */
                esc_html(_n('%s item in your cart.', '%s items in your cart.', $scy_count, 'redapple')),
                esc_html(number_format_i18n($scy_count))
            );
            ?>
        </p>

        <div class="cart-layout">

            <div class="cart-items">
                <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
                    <?php do_action('woocommerce_before_cart_table'); ?>

                    <div class="cart-head" aria-hidden="true">
                        <span><?php esc_html_e('Product', 'redapple'); ?></span>
                        <span><?php esc_html_e('Price', 'redapple'); ?></span>
                        <span><?php esc_html_e('Quantity', 'redapple'); ?></span>
                        <span><?php esc_html_e('Total', 'redapple'); ?></span>
                        <span></span>
                    </div>

                    <div class="cart-rows">
                        <?php
                        foreach ($scy_cart->get_cart() as $cart_item_key => $cart_item) {
                            $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                            if (! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0
                                || ! apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)
                            ) {
                                continue;
                            }

                            $product_permalink = apply_filters(
                                'woocommerce_cart_item_permalink',
                                $_product->is_visible() ? $_product->get_permalink($cart_item) : '',
                                $cart_item,
                                $cart_item_key
                            );

                            $thumbnail = apply_filters(
                                'woocommerce_cart_item_thumbnail',
                                $_product->get_image('woocommerce_thumbnail', array('class' => 'ci-thumb')),
                                $cart_item,
                                $cart_item_key
                            );

                            $name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);

                            // Short description under the name: variation / add-on data,
                            // falling back to the product's own short description.
                            $item_data = wc_get_formatted_cart_item_data($cart_item, true);
                            $desc      = $item_data ? $item_data : wp_strip_all_tags($_product->get_short_description());
                            ?>
                            <div class="cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>" data-key="<?php echo esc_attr($cart_item_key); ?>">

                                <div class="ci-product">
                                    <?php
                                    if ($product_permalink) {
                                        printf('<a href="%s" class="ci-thumb-link">%s</a>', esc_url($product_permalink), $thumbnail); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                    } else {
                                        echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                    }
                                    ?>
                                    <div class="ci-meta">
                                        <p class="ci-name">
                                            <?php
                                            if ($product_permalink) {
                                                printf('<a href="%s">%s</a>', esc_url($product_permalink), wp_kses_post($name));
                                            } else {
                                                echo wp_kses_post($name);
                                            }
                                            ?>
                                        </p>
                                        <?php if ($desc) : ?>
                                            <p class="ci-desc"><?php echo wp_kses_post(wp_trim_words($desc, 10)); ?></p>
                                        <?php endif; ?>
                                        <?php
                                        if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
                                            echo wp_kses_post(
                                                apply_filters(
                                                    'woocommerce_cart_item_backorder_notification',
                                                    '<p class="ci-desc backorder_notification">' . esc_html__('Available on backorder', 'woocommerce') . '</p>',
                                                    $product_id
                                                )
                                            );
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="ci-price" data-label="<?php esc_attr_e('Price', 'redapple'); ?>">
                                    <?php
                                    $regular = $_product->get_regular_price();

                                    if ($_product->is_on_sale() && is_numeric($regular)) {
                                        echo '<span class="old">' . wp_kses_post(wc_price(wc_get_price_to_display($_product, array('price' => $regular)))) . '</span>';
                                    }

                                    echo wp_kses_post(wc_price(wc_get_price_to_display($_product)));
                                    ?>
                                </div>

                                <div class="ci-qty">
                                    <?php if ($_product->is_sold_individually()) : ?>
                                        <span class="qstep qstep-single">1</span>
                                        <input type="hidden" name="cart[<?php echo esc_attr($cart_item_key); ?>][qty]" value="1" />
                                    <?php else : ?>
                                        <div class="qstep">
                                            <button type="button" data-act="minus" aria-label="<?php esc_attr_e('Decrease quantity', 'redapple'); ?>">&minus;</button>
                                            <?php
                                            // readonly: the value is driven by the +/- buttons only, so a
                                            // typed number can never get out of step with the stored cart.
                                            $max = $_product->get_max_purchase_quantity();
                                            ?>
                                            <input
                                                type="number"
                                                name="cart[<?php echo esc_attr($cart_item_key); ?>][qty]"
                                                value="<?php echo esc_attr($cart_item['quantity']); ?>"
                                                min="0"
                                                <?php echo ($max > 0) ? 'max="' . esc_attr($max) . '"' : ''; ?>
                                                readonly
                                                inputmode="none"
                                                aria-label="<?php echo esc_attr(sprintf(/* translators: %s: product name */ __('Quantity of %s', 'redapple'), $_product->get_name())); ?>"
                                            />
                                            <button type="button" data-act="plus" aria-label="<?php esc_attr_e('Increase quantity', 'redapple'); ?>">+</button>
                                        </div>
                                        <span class="ci-spin" aria-hidden="true"></span>
                                    <?php endif; ?>
                                </div>

                                <div class="ci-total" data-label="<?php esc_attr_e('Total', 'redapple'); ?>">
                                    <?php
                                    echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                        'woocommerce_cart_item_subtotal',
                                        $scy_cart->get_product_subtotal($_product, $cart_item['quantity']),
                                        $cart_item,
                                        $cart_item_key
                                    );
                                    ?>
                                </div>

                                <?php
                                echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                    'woocommerce_cart_item_remove_link',
                                    sprintf(
                                        '<a href="%s" class="ci-remove" aria-label="%s" data-product_id="%s" data-product_sku="%s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg></a>',
                                        esc_url(wc_get_cart_remove_url($cart_item_key)),
                                        esc_attr(sprintf(/* translators: %s: product name */ __('Remove %s from the cart', 'redapple'), $_product->get_name())),
                                        esc_attr($product_id),
                                        esc_attr($_product->get_sku())
                                    ),
                                    $cart_item_key
                                );
                                ?>
                            </div>
                            <?php
                        }
                        ?>
                    </div>

                    <?php do_action('woocommerce_cart_actions'); ?>

                    <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>

                    <!-- Submitted automatically by the quantity stepper (see script below);
                         still keyboard reachable and works with JavaScript disabled. -->
                    <button type="submit" class="cart-update" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>">
                        <?php esc_html_e('Update cart', 'woocommerce'); ?>
                    </button>

                    <?php do_action('woocommerce_after_cart_table'); ?>
                </form>

                <div class="cart-actions">
                    <a href="<?php echo esc_url($scy_shop_url); ?>" class="cart-continue">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 4l-8 8 8 8" /></svg>
                        <?php esc_html_e('Continue Shopping', 'redapple'); ?>
                    </a>
                </div>
            </div>

            <aside class="cart-aside">
                <div class="summary">
                    <h2 class="summary-title"><?php esc_html_e('Order Summary', 'redapple'); ?></h2>

                    <div class="summary-row">
                        <span><?php esc_html_e('Subtotal', 'redapple'); ?></span>
                        <span class="val js-cart-subtotal"><?php echo wp_kses_post($scy_cart->get_cart_subtotal()); ?></span>
                    </div>

                    <?php // Always rendered so the stepper can reveal it without a reload. ?>
                    <div class="summary-row save<?php echo ($scy_save > 0) ? '' : ' is-hidden'; ?>">
                        <span><?php esc_html_e('You save', 'redapple'); ?></span>
                        <span class="val js-cart-save"><?php echo ($scy_save > 0) ? '&minus;' . wp_kses_post(wc_price($scy_save)) : ''; ?></span>
                    </div>

                    <div class="summary-row">
                        <span><?php esc_html_e('Shipping', 'redapple'); ?></span>
                        <span class="val js-cart-shipping"><?php echo wp_kses_post($scy_shipping); ?></span>
                    </div>

                    <div class="summary-rule"></div>

                    <div class="summary-total">
                        <span class="lbl"><?php esc_html_e('Total', 'redapple'); ?></span>
                        <span class="amt js-cart-total"><?php echo wp_kses_post($scy_cart->get_total()); ?></span>
                    </div>

                    <p class="summary-note"><?php esc_html_e('Imposte incluse. Shipping calculated at checkout.', 'redapple'); ?></p>

                    <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn-checkout">
                        <?php esc_html_e('Proceed to Checkout', 'redapple'); ?>
                    </a>

                    <p class="summary-secure">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="10" rx="2" /><path d="M8 10V7a4 4 0 0 1 8 0v3" /></svg>
                        <?php esc_html_e('Secure payment', 'redapple'); ?>
                    </p>
                </div>
            </aside>

        </div>

    </div>
</section>

<?php do_action('woocommerce_after_cart'); ?>

<script>
window.scyCartAjax = {
    url: <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,
    nonce: <?php echo wp_json_encode(wp_create_nonce('scy-cart')); ?>
};
</script>

<script>
/* Quantity stepper + remove, over AJAX.
   The row shows a spinner and the totals are patched in place, so the page
   never reloads. Without JavaScript the form still posts to WooCommerce and
   the hidden "Update cart" button does the same job the slow way. */
(function () {
    "use strict";

    var cfg  = window.scyCartAjax;
    var form = document.querySelector(".woocommerce-cart-form");

    if (!form || !cfg) { return; }

    var timers = {};

    function rowOf(el) {
        return el.closest(".cart-item");
    }

    function setBusy(row, busy) {
        if (row) { row.classList.toggle("is-busy", busy); }

        var summary = document.querySelector(".summary");
        if (summary) { summary.classList.toggle("is-busy", busy); }
    }

    function setHTML(selector, html) {
        var el = document.querySelector(selector);
        if (el) { el.innerHTML = html; }
    }

    function apply(data) {
        Array.prototype.forEach.call(document.querySelectorAll(".cart-item"), function (row) {
            var item = data.items[row.getAttribute("data-key")];

            // Missing from the response means the line is gone.
            if (!item) { row.remove(); return; }

            var total = row.querySelector(".ci-total");
            if (total) { total.innerHTML = item.line_total; }

            var input = row.querySelector("input[type='number']");
            if (input) { input.value = item.qty; }
        });

        setHTML(".js-cart-count", data.count_text);
        setHTML(".js-cart-subtotal", data.subtotal);
        setHTML(".js-cart-shipping", data.shipping);
        setHTML(".js-cart-total", data.total);
        setHTML(".js-cart-save", data.save);

        var saveRow = document.querySelector(".summary-row.save");
        if (saveRow) { saveRow.classList.toggle("is-hidden", !data.save); }

        var badge = document.querySelector(".nav-cart-count");
        if (badge) {
            badge.textContent = data.count;
            badge.classList.toggle("is-visible", data.count > 0);
        }

        // The empty state is a different template — let the server render it.
        if (data.is_empty) { window.location.reload(); }
    }

    function send(key, qty, row) {
        setBusy(row, true);

        var body = "action=scy_cart_update"
            + "&nonce=" + encodeURIComponent(cfg.nonce)
            + "&key=" + encodeURIComponent(key)
            + "&qty=" + encodeURIComponent(qty);

        fetch(cfg.url, {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
            body: body
        })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.success) {
                    apply(res.data);
                    setBusy(row, false);
                } else {
                    // Something rejected the change — fall back to a full render.
                    window.location.reload();
                }
            })
            .catch(function () { window.location.reload(); });
    }

    // One pending request per line, so holding down "+" sends a single update.
    function queue(row) {
        var key   = row ? row.getAttribute("data-key") : "";
        var input = row ? row.querySelector("input[type='number']") : null;

        if (!key || !input) { return; }

        window.clearTimeout(timers[key]);
        timers[key] = window.setTimeout(function () {
            send(key, parseInt(input.value, 10) || 0, row);
        }, 350);
    }

    form.addEventListener("click", function (e) {
        var remove = e.target.closest(".ci-remove");

        if (remove) {
            e.preventDefault();
            var removeRow = rowOf(remove);
            if (removeRow) { send(removeRow.getAttribute("data-key"), 0, removeRow); }
            return;
        }

        var btn = e.target.closest("[data-act]");
        if (!btn) { return; }

        e.preventDefault();

        var row   = rowOf(btn);
        var input = row ? row.querySelector("input[type='number']") : null;
        if (!input) { return; }

        var val = parseInt(input.value, 10);
        var min = parseInt(input.getAttribute("min"), 10);
        var max = parseInt(input.getAttribute("max"), 10);

        if (isNaN(val)) { val = 0; }
        if (isNaN(min)) { min = 0; }

        val += (btn.getAttribute("data-act") === "plus") ? 1 : -1;

        if (val < min) { val = min; }
        if (!isNaN(max) && val > max) { val = max; }

        if (String(val) === input.value) { return; }

        input.value = val;
        queue(row);
    });
})();
</script>
