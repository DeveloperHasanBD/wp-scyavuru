<?php
/**
 * Order received ("thank you") page for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Renders the success state from scyavuru/checkout.html (.co-done)
 * against the real order, then lets WooCommerce print the order
 * details through woocommerce_thankyou — those tables come from
 * woocommerce/order/order-details.php, also overridden by this theme.
 *
 * Overrides WooCommerce's default checkout/thankyou.php.
 * Styles live in assets/css/style.css under "ORDER RECEIVED".
 *
 * @package redapple
 *
 * @var WC_Order $order
 */

defined('ABSPATH') || exit;

$scy_shop_url  = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
$scy_shop_name = 'Products';

if (function_exists('wc_get_page_id')) {
    $scy_shop_pid = wc_get_page_id('shop');
    if ($scy_shop_pid > 0 && get_the_title($scy_shop_pid)) {
        $scy_shop_name = get_the_title($scy_shop_pid);
    }
}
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
            <span class="is-current" aria-current="page"><?php esc_html_e('Order Received', 'redapple'); ?></span>
        </nav>
    </div>
</section>

<!-- ============================================================
     ORDER RECEIVED
     ============================================================ -->
<section class="checkout thankyou woocommerce-order">
    <div class="container-1440">

        <?php if (! $order) : ?>

            <div class="co-done">
                <div class="co-done-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5" /></svg>
                </div>
                <h2><?php esc_html_e('Thank you for your order!', 'redapple'); ?></h2>
                <p><?php echo esc_html(apply_filters('woocommerce_thankyou_order_received_text', __('Thank you. Your order has been received.', 'woocommerce'), null)); ?></p>
                <div class="co-done-actions">
                    <a href="<?php echo esc_url($scy_shop_url); ?>" class="btn-place btn-place--inline"><?php esc_html_e('Continue Shopping', 'redapple'); ?></a>
                </div>
            </div>

        <?php elseif ($order->has_status('failed')) : ?>

            <div class="co-done co-done--failed">
                <div class="co-done-ico co-done-ico--failed" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12" /></svg>
                </div>
                <h2><?php esc_html_e('Payment could not be processed', 'redapple'); ?></h2>
                <p><?php esc_html_e('Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce'); ?></p>

                <div class="co-done-actions">
                    <a href="<?php echo esc_url($order->get_checkout_payment_url()); ?>" class="btn-place btn-place--inline"><?php esc_html_e('Pay', 'woocommerce'); ?></a>
                    <?php if (is_user_logged_in()) : ?>
                        <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="co-backcart"><?php esc_html_e('My account', 'woocommerce'); ?></a>
                    <?php endif; ?>
                </div>
            </div>

        <?php else : ?>

            <div class="co-done">
                <div class="co-done-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5" /></svg>
                </div>

                <h2><?php esc_html_e('Thank you for your order!', 'redapple'); ?></h2>
                <p>
                    <?php
                    printf(
                        /* translators: %s: order number */
                        esc_html__('Your order %s has been placed successfully.', 'redapple'),
                        '<span class="oid">#' . esc_html($order->get_order_number()) . '</span>'
                    );
                    ?>
                </p>
                <p><?php esc_html_e("A confirmation email is on its way. We'll let you know when it ships.", 'redapple'); ?></p>

                <ul class="co-facts woocommerce-order-overview woocommerce-thankyou-order-details">
                    <li class="co-fact">
                        <span class="co-fact-label"><?php esc_html_e('Order number', 'woocommerce'); ?></span>
                        <span class="co-fact-value"><?php echo esc_html($order->get_order_number()); ?></span>
                    </li>
                    <li class="co-fact">
                        <span class="co-fact-label"><?php esc_html_e('Date', 'woocommerce'); ?></span>
                        <span class="co-fact-value"><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></span>
                    </li>
                    <?php if (is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email()) : ?>
                        <li class="co-fact">
                            <span class="co-fact-label"><?php esc_html_e('Email', 'woocommerce'); ?></span>
                            <span class="co-fact-value"><?php echo esc_html($order->get_billing_email()); ?></span>
                        </li>
                    <?php endif; ?>
                    <li class="co-fact">
                        <span class="co-fact-label"><?php esc_html_e('Total', 'woocommerce'); ?></span>
                        <span class="co-fact-value"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></span>
                    </li>
                    <?php if ($order->get_payment_method_title()) : ?>
                        <li class="co-fact">
                            <span class="co-fact-label"><?php esc_html_e('Payment method', 'woocommerce'); ?></span>
                            <span class="co-fact-value"><?php echo wp_kses_post($order->get_payment_method_title()); ?></span>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="co-done-actions">
                    <a href="<?php echo esc_url($scy_shop_url); ?>" class="btn-place btn-place--inline"><?php esc_html_e('Continue Shopping', 'redapple'); ?></a>
                </div>
            </div>

            <?php
            // Gateway-specific notices, then the order + customer tables
            // (woocommerce/order/order-details.php).
            do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id());
            do_action('woocommerce_thankyou', $order->get_id());
            ?>

        <?php endif; ?>

    </div>
</section>
