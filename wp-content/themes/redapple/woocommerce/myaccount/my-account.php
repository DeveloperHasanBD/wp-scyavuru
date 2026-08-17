<?php
/**
 * My Account shell for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Adds the site breadcrumb and page heading around WooCommerce's
 * account navigation + endpoint content, then lays the two out as the
 * sidebar/content pair the rest of the shop uses.
 *
 * Overrides WooCommerce's default myaccount/my-account.php.
 * Styles live in assets/css/style.css under "MY ACCOUNT".
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

$scy_endpoint = (WC()->query && method_exists(WC()->query, 'get_current_endpoint'))
    ? WC()->query->get_current_endpoint()
    : '';

// Heading = the account menu label for this endpoint, falling back to
// WooCommerce's own endpoint title.
$scy_title = __('My Account', 'redapple');

if ($scy_endpoint) {
    $scy_menu = function_exists('wc_get_account_menu_items') ? wc_get_account_menu_items() : array();

    if (isset($scy_menu[$scy_endpoint])) {
        $scy_title = $scy_menu[$scy_endpoint];
    } elseif (WC()->query && method_exists(WC()->query, 'get_endpoint_title')) {
        $scy_endpoint_title = WC()->query->get_endpoint_title($scy_endpoint);

        if ($scy_endpoint_title) {
            $scy_title = $scy_endpoint_title;
        }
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
            <?php if ($scy_endpoint) : ?>
                <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php esc_html_e('My Account', 'redapple'); ?></a>
                <span class="ct-crumbs-sep" aria-hidden="true">&gt;</span>
            <?php endif; ?>
            <span class="is-current" aria-current="page"><?php echo esc_html($scy_title); ?></span>
        </nav>
    </div>
</section>

<!-- ============================================================
     MY ACCOUNT
     ============================================================ -->
<section class="account">
    <div class="container-1440">

        <h1 class="account-title"><?php echo esc_html($scy_title); ?></h1>

        <div class="account-layout">
            <?php
            /**
             * Account navigation.
             *
             * @hooked woocommerce_account_navigation - 10
             */
            do_action('woocommerce_account_navigation');
            ?>

            <div class="woocommerce-MyAccount-content account-content">
                <?php
                /**
                 * Account content.
                 *
                 * @hooked woocommerce_account_content - 10
                 */
                do_action('woocommerce_account_content');
                ?>
            </div>
        </div>

    </div>
</section>
