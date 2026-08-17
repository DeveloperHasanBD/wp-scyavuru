<?php
/**
 * Checkout order summary for the Scyavuru theme.
 * ------------------------------------------------------------------
 * The item list and totals card from scyavuru/checkout.html.
 *
 * IMPORTANT: the root element must keep the
 * `woocommerce-checkout-review-order-table` class — WooCommerce's
 * update_order_review AJAX call replaces whatever matches that
 * selector with this template's fresh output whenever the country,
 * shipping method or payment method changes.
 *
 * Overrides WooCommerce's default checkout/review-order.php.
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

$scy_cart = WC()->cart;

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
?>
<div class="co-summary-body woocommerce-checkout-review-order-table">

    <?php do_action('woocommerce_review_order_before_cart_contents'); ?>

    <?php
    foreach ($scy_cart->get_cart() as $cart_item_key => $cart_item) {
        $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);

        if (! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0
            || ! apply_filters('woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key)
        ) {
            continue;
        }

        $item_data = wc_get_formatted_cart_item_data($cart_item, true);
        ?>
        <div class="co-item">
            <span class="co-thumb-wrap">
                <?php echo $_product->get_image('woocommerce_gallery_thumbnail', array('class' => 'co-thumb')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="co-qbadge" aria-hidden="true"><?php echo esc_html($cart_item['quantity']); ?></span>
            </span>

            <span class="co-iname">
                <?php
                echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key));

                if ($item_data) {
                    echo '<span class="co-idesc">' . wp_kses_post($item_data) . '</span>';
                }
                ?>
            </span>

            <span class="co-iprice">
                <?php
                echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    'woocommerce_cart_item_subtotal',
                    $scy_cart->get_product_subtotal($_product, $cart_item['quantity']),
                    $cart_item,
                    $cart_item_key
                );
                ?>
            </span>
        </div>
        <?php
    }
    ?>

    <?php do_action('woocommerce_review_order_after_cart_contents'); ?>

    <div class="co-totals">

        <div class="co-row">
            <span><?php esc_html_e('Subtotal', 'redapple'); ?></span>
            <span class="val"><?php wc_cart_totals_subtotal_html(); ?></span>
        </div>

        <?php if ($scy_save > 0) : ?>
            <div class="co-row save">
                <span><?php esc_html_e('You save', 'redapple'); ?></span>
                <span class="val">&minus;<?php echo wp_kses_post(wc_price($scy_save)); ?></span>
            </div>
        <?php endif; ?>

        <?php foreach ($scy_cart->get_coupons() as $code => $coupon) : ?>
            <div class="co-row">
                <span><?php wc_cart_totals_coupon_label($coupon); ?></span>
                <span class="val"><?php wc_cart_totals_coupon_html($coupon); ?></span>
            </div>
        <?php endforeach; ?>

        <?php if ($scy_cart->needs_shipping() && $scy_cart->show_shipping()) : ?>
            <div class="co-row">
                <span><?php esc_html_e('Shipping', 'redapple'); ?></span>
                <span class="val">
                    <?php
                    $scy_ship = $scy_cart->get_cart_shipping_total();
                    echo wp_kses_post($scy_ship ? $scy_ship : esc_html__('Free', 'redapple'));
                    ?>
                </span>
            </div>
        <?php endif; ?>

        <?php foreach ($scy_cart->get_fees() as $fee) : ?>
            <div class="co-row">
                <span><?php echo esc_html($fee->name); ?></span>
                <span class="val"><?php wc_cart_totals_fee_html($fee); ?></span>
            </div>
        <?php endforeach; ?>

        <?php if (wc_tax_enabled() && ! WC()->cart->display_prices_including_tax()) : ?>
            <?php if ('itemized' === get_option('woocommerce_tax_total_display')) : ?>
                <?php foreach ($scy_cart->get_tax_totals() as $code => $tax) : ?>
                    <div class="co-row">
                        <span><?php echo esc_html($tax->label); ?></span>
                        <span class="val"><?php echo wp_kses_post($tax->formatted_amount); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="co-row">
                    <span><?php echo esc_html(WC()->countries->tax_or_vat()); ?></span>
                    <span class="val"><?php wc_cart_totals_taxes_total_html(); ?></span>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php do_action('woocommerce_review_order_before_order_total'); ?>

        <div class="co-rule"></div>

        <div class="co-grandtotal">
            <span class="lbl"><?php esc_html_e('Total', 'redapple'); ?></span>
            <span class="amt"><?php wc_cart_totals_order_total_html(); ?></span>
        </div>

        <?php do_action('woocommerce_review_order_after_order_total'); ?>
    </div>
</div>
