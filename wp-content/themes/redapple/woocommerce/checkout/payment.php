<?php
/**
 * Checkout payment options for the Scyavuru theme.
 * ------------------------------------------------------------------
 * The gateway list rendered as the design's option cards instead of
 * WooCommerce's <ul>. The Place Order button is NOT here — the design
 * puts it in the order summary aside, so form-checkout.php renders it.
 *
 * IMPORTANT bits of contract with WooCommerce's checkout.js:
 *   - the wrapper keeps id="payment" and the
 *     `woocommerce-checkout-payment` class (AJAX replaces this node);
 *   - each radio keeps name="payment_method" and
 *     id="payment_method_<gateway>";
 *   - each gateway's fields sit in
 *     `.payment_box.payment_method_<gateway>`, which the script
 *     slides open when its radio is selected.
 *
 * Overrides WooCommerce's default checkout/payment.php.
 *
 * @package redapple
 *
 * @var array $available_gateways
 */

defined('ABSPATH') || exit;

$scy_is_ajax = function_exists('wp_doing_ajax') ? wp_doing_ajax() : (defined('DOING_AJAX') && DOING_AJAX);

if (! $scy_is_ajax) {
    do_action('woocommerce_review_order_before_payment');
}
?>
<div id="payment" class="woocommerce-checkout-payment co-options">
    <?php if (WC()->cart->needs_payment()) : ?>

        <?php if (! empty($available_gateways)) : ?>
            <?php foreach ($available_gateways as $gateway) : ?>
                <label class="co-option<?php echo $gateway->chosen ? ' is-active' : ''; ?> wc_payment_method payment_method_<?php echo esc_attr($gateway->id); ?>"
                    for="payment_method_<?php echo esc_attr($gateway->id); ?>">
                    <span class="co-radio" aria-hidden="true"></span>

                    <input
                        id="payment_method_<?php echo esc_attr($gateway->id); ?>"
                        type="radio"
                        class="input-radio"
                        name="payment_method"
                        value="<?php echo esc_attr($gateway->id); ?>"
                        <?php checked($gateway->chosen, true); ?>
                        data-order_button_text="<?php echo esc_attr($gateway->order_button_text); ?>"
                    />

                    <span class="co-opt-main">
                        <span class="co-opt-name">
                            <?php echo wp_kses_post($gateway->get_title()); ?>
                            <?php echo $gateway->get_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </span>
                        <?php if ($gateway->get_description()) : ?>
                            <span class="co-opt-desc"><?php echo wp_kses_post(wp_strip_all_tags($gateway->get_description())); ?></span>
                        <?php endif; ?>
                    </span>
                </label>

                <?php if ($gateway->has_fields()) : ?>
                    <div class="co-card-fields payment_box payment_method_<?php echo esc_attr($gateway->id); ?>"
                        <?php if (! $gateway->chosen) : ?>style="display:none;"<?php endif; ?>>
                        <?php $gateway->payment_fields(); ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="woocommerce-notice woocommerce-notice--info woocommerce-info">
                <?php
                echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    'woocommerce_no_available_payment_methods_message',
                    WC()->customer->get_billing_country()
                        ? esc_html__('Sorry, it seems that there are no available payment methods for your state. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce')
                        : esc_html__('Please fill in your details above to see available payment methods.', 'woocommerce')
                );
                ?>
            </p>
        <?php endif; ?>

    <?php endif; ?>

    <noscript>
        <p class="co-noscript">
            <?php
            /* translators: $1 and $2 opening and closing emphasis tags respectively */
            printf(esc_html__('Since your browser does not support JavaScript, or it is disabled, please ensure you click the %1$sUpdate Totals%2$s button before placing your order. You may be charged more than the amount stated above if you fail to do so.', 'woocommerce'), '<em>', '</em>');
            ?>
            <br /><button type="submit" class="btn-place" name="woocommerce_checkout_update_totals" value="<?php esc_attr_e('Update totals', 'woocommerce'); ?>"><?php esc_html_e('Update totals', 'woocommerce'); ?></button>
        </p>
    </noscript>
</div>
<?php
if (! $scy_is_ajax) {
    do_action('woocommerce_review_order_after_payment');
}
