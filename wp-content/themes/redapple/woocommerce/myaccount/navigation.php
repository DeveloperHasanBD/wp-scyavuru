<?php
/**
 * My Account navigation for the Scyavuru theme.
 * ------------------------------------------------------------------
 * The previous override emitted Bootstrap .list-group anchors with no
 * <li> wrappers, so WooCommerce's `is-active` class never landed and the
 * current page could not be highlighted. Back to the standard ul/li
 * markup, styled in assets/css/style.css under "MY ACCOUNT".
 *
 * Overrides WooCommerce's default myaccount/navigation.php.
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_account_navigation');
?>
<nav class="woocommerce-MyAccount-navigation" aria-label="<?php esc_attr_e('Account pages', 'woocommerce'); ?>">
    <ul>
        <?php foreach (wc_get_account_menu_items() as $endpoint => $label) : ?>
            <li class="<?php echo esc_attr(wc_get_account_menu_item_classes($endpoint)); ?>">
                <a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>">
                    <?php echo esc_html($label); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
<?php do_action('woocommerce_after_account_navigation'); ?>
