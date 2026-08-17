<?php
/**
 * Empty cart page for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Renders the empty state from scyavuru/cart.html.
 *
 * Overrides WooCommerce's default cart/cart-empty.php.
 * Styles live in assets/css/style.css under "CART PAGE".
 *
 * @package redapple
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
            <span class="is-current" aria-current="page"><?php esc_html_e('Cart', 'redapple'); ?></span>
        </nav>
    </div>
</section>

<!-- ============================================================
     CART — empty state
     ============================================================ -->
<section class="cart">
    <div class="container-1440">

        <h1 class="cart-title"><?php esc_html_e('Shopping Cart', 'redapple'); ?></h1>
        <p class="cart-sub"><?php esc_html_e('Your cart is currently empty.', 'redapple'); ?></p>

        <?php
        /*
         * WooCommerce and plugins print their notices here
         * (@hooked wc_empty_cart_message - 10).
         */
        do_action('woocommerce_cart_is_empty');
        ?>

        <div class="cart-empty">
            <div class="cart-empty-ico">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1" /><circle cx="20" cy="21" r="1" /><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" /></svg>
            </div>
            <h2><?php esc_html_e('Your cart is empty', 'redapple'); ?></h2>
            <p><?php esc_html_e("Looks like you haven't added anything yet. Explore our Sicilian specialties.", 'redapple'); ?></p>

            <?php if (function_exists('wc_get_page_id') && wc_get_page_id('shop') > 0) : ?>
                <a class="btn-checkout" href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', $scy_shop_url)); ?>">
                    <?php esc_html_e('Browse Products', 'redapple'); ?>
                </a>
            <?php endif; ?>
        </div>

    </div>
</section>
