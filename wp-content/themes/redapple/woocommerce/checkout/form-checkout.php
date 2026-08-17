<?php
/**
 * Checkout page for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Renders the design from scyavuru/checkout.html against the real
 * WooCommerce checkout. Fields still come from
 * $checkout->get_checkout_fields(), so country/state behaviour,
 * validation and every field filter keep working — they are just
 * grouped into the four numbered blocks the design calls for.
 *
 * Layout differs from stock WooCommerce in one way: payment sits in
 * the left column (block 4) while the order review sits in the aside.
 * inc/woo-hook.php unhooks woocommerce_checkout_payment from
 * woocommerce_checkout_order_review so it is only rendered once.
 *
 * Overrides WooCommerce's default checkout/form-checkout.php.
 * Styles live in assets/css/style.css under "CHECKOUT PAGE".
 *
 * @package redapple
 *
 * @var WC_Checkout $checkout
 */

defined('ABSPATH') || exit;

$scy_cart_url  = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$scy_shop_url  = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
$scy_shop_name = 'Products';

if (function_exists('wc_get_page_id')) {
    $scy_shop_pid = wc_get_page_id('shop');
    if ($scy_shop_pid > 0 && get_the_title($scy_shop_pid)) {
        $scy_shop_name = get_the_title($scy_shop_pid);
    }
}

// Billing fields, split into the "Contact" and "Shipping Address" blocks.
$scy_fields       = $checkout->get_checkout_fields('billing');
$scy_contact_keys = array('billing_email', 'billing_phone');
$scy_needs_ship   = WC()->cart && WC()->cart->needs_shipping() && WC()->cart->show_shipping();
$scy_step         = 0;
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
            <a href="<?php echo esc_url($scy_cart_url); ?>"><?php esc_html_e('Cart', 'redapple'); ?></a>
            <span class="ct-crumbs-sep" aria-hidden="true">&gt;</span>
            <span class="is-current" aria-current="page"><?php esc_html_e('Checkout', 'redapple'); ?></span>
        </nav>
    </div>
</section>

<!-- ============================================================
     CHECKOUT
     ============================================================ -->
<section class="checkout">
    <div class="container-1440">

        <h1 class="checkout-title"><?php esc_html_e('Checkout', 'redapple'); ?></h1>
        <p class="checkout-sub"><?php esc_html_e('Complete your details to place the order.', 'redapple'); ?></p>

        <?php
        // Coupon / login forms and notices. Rendered after the heading so
        // the page always opens with the title rather than a notice bar.
        do_action('woocommerce_before_checkout_form', $checkout);
        ?>

        <?php
        // Guests may be required to log in before checking out.
        if (! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in()) {
            echo '<p class="co-must-login">' . esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'woocommerce'))) . '</p>';
            echo '</div></section>';
            return;
        }
        ?>

        <form name="checkout" method="post" class="checkout woocommerce-checkout checkout-layout"
            action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

            <!-- LEFT — customer details, shipping method, payment -->
            <div class="checkout-main">

                <?php do_action('woocommerce_checkout_before_customer_details'); ?>

                <!-- 1. Contact -->
                <div class="co-block">
                    <div class="co-block-head">
                        <span class="co-step"><?php echo esc_html(++$scy_step); ?></span>
                        <h2 class="co-block-title"><?php esc_html_e('Contact', 'redapple'); ?></h2>
                    </div>
                    <div class="co-grid">
                        <?php
                        foreach ($scy_contact_keys as $key) {
                            if (isset($scy_fields[$key])) {
                                woocommerce_form_field($key, $scy_fields[$key], $checkout->get_value($key));
                            }
                        }
                        ?>
                    </div>
                </div>

                <!-- 2. Shipping address (WooCommerce's billing address fields) -->
                <div class="co-block">
                    <div class="co-block-head">
                        <span class="co-step"><?php echo esc_html(++$scy_step); ?></span>
                        <h2 class="co-block-title"><?php echo esc_html($scy_needs_ship ? __('Shipping Address', 'redapple') : __('Billing Address', 'redapple')); ?></h2>
                    </div>
                    <div class="co-grid">
                        <?php
                        foreach ($scy_fields as $key => $field) {
                            if (in_array($key, $scy_contact_keys, true)) {
                                continue;
                            }
                            woocommerce_form_field($key, $field, $checkout->get_value($key));
                        }
                        ?>
                    </div>
                </div>

                <?php if ($scy_needs_ship) : ?>
                    <!-- 3. Shipping method -->
                    <div class="co-block">
                        <div class="co-block-head">
                            <span class="co-step"><?php echo esc_html(++$scy_step); ?></span>
                            <h2 class="co-block-title"><?php esc_html_e('Shipping Method', 'redapple'); ?></h2>
                        </div>
                        <?php
                        // Refreshed over AJAX via the .co-ship-methods fragment
                        // registered in inc/woo-hook.php.
                        scy_checkout_shipping_methods();
                        ?>
                    </div>
                <?php endif; ?>

                <!-- 4. Payment -->
                <div class="co-block">
                    <div class="co-block-head">
                        <span class="co-step"><?php echo esc_html(++$scy_step); ?></span>
                        <h2 class="co-block-title"><?php esc_html_e('Payment', 'redapple'); ?></h2>
                    </div>
                    <?php woocommerce_checkout_payment(); ?>
                </div>

                <?php do_action('woocommerce_checkout_after_customer_details'); ?>

                <a href="<?php echo esc_url($scy_cart_url); ?>" class="co-backcart">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 4l-8 8 8 8" /></svg>
                    <?php esc_html_e('Back to Cart', 'redapple'); ?>
                </a>
            </div>

            <!-- RIGHT — order summary -->
            <aside class="checkout-aside">
                <div class="co-summary" id="order_review">

                    <?php do_action('woocommerce_checkout_before_order_review_heading'); ?>

                    <h2 class="co-summary-title" id="order_review_heading"><?php esc_html_e('Order Summary', 'redapple'); ?></h2>

                    <?php do_action('woocommerce_checkout_before_order_review'); ?>

                    <?php // Renders checkout/review-order.php (items + totals). ?>
                    <?php do_action('woocommerce_checkout_order_review'); ?>

                    <div class="form-row place-order">
                        <?php
                        wc_get_template('checkout/terms.php');

                        do_action('woocommerce_review_order_before_submit');

                        $scy_button_text = apply_filters('woocommerce_order_button_text', __('Place order', 'woocommerce'));

                        // Deliberately no `button alt` classes: WooCommerce's own
                        // .button.alt rule would repaint this its default purple.
                        echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            'woocommerce_order_button_html',
                            '<button type="submit" class="btn-place"'
                                . ' name="woocommerce_checkout_place_order" id="place_order"'
                                . ' value="' . esc_attr($scy_button_text) . '"'
                                . ' data-value="' . esc_attr($scy_button_text) . '">'
                                . esc_html($scy_button_text)
                            . '</button>'
                        );

                        do_action('woocommerce_review_order_after_submit');

                        wp_nonce_field('woocommerce-process_checkout', 'woocommerce-process-checkout-nonce');
                        ?>
                    </div>

                    <p class="co-secure">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="10" rx="2" /><path d="M8 10V7a4 4 0 0 1 8 0v3" /></svg>
                        <?php esc_html_e('Secure encrypted payment', 'redapple'); ?>
                    </p>

                    <?php do_action('woocommerce_checkout_after_order_review'); ?>
                </div>
            </aside>

        </form>

        <?php do_action('woocommerce_after_checkout_form', $checkout); ?>

    </div>
</section>

<script>
/* Keeps the selected shipping / payment card highlighted. WooCommerce's
   own script only slides the gateway fields open, and it re-renders these
   nodes after every updated_checkout, so re-sync on that event too. */
(function () {
    "use strict";

    function sync() {
        Array.prototype.forEach.call(
            document.querySelectorAll('.co-option input[type="radio"]'),
            function (input) {
                var option = input.closest(".co-option");
                if (option) { option.classList.toggle("is-active", input.checked); }
            }
        );
    }

    document.addEventListener("change", function (e) {
        if (e.target.matches && e.target.matches('.co-option input[type="radio"]')) { sync(); }
    });

    if (window.jQuery) {
        jQuery(document.body).on("updated_checkout payment_method_selected", sync);
    }

    sync();
})();
</script>
