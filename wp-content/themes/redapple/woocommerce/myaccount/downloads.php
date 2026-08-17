<?php
/**
 * Downloads for the Scyavuru theme.
 * ------------------------------------------------------------------
 * WooCommerce's default is a wide table; every product here carries the
 * same single Technical Data Sheet, so the list reads better as cards
 * in the shop's visual language.
 *
 * Overrides WooCommerce's default myaccount/downloads.php.
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

$scy_downloads = WC()->customer->get_downloadable_products();
$scy_shop_url  = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');

do_action('woocommerce_before_account_downloads', $scy_downloads);
?>

<?php if ($scy_downloads) : ?>

    <div class="dl-list woocommerce-MyAccount-downloads">
        <?php foreach ($scy_downloads as $download) : ?>
            <div class="dl-item">
                <span class="dl-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><path d="M14 2v6h6" /></svg>
                </span>

                <span class="dl-meta">
                    <span class="dl-name"><?php echo esc_html($download['download_name']); ?></span>
                    <span class="dl-sub">
                        <?php
                        $bits = array();

                        if (! empty($download['product_name']) && $download['product_name'] !== $download['download_name']) {
                            $bits[] = $download['product_url']
                                ? '<a href="' . esc_url($download['product_url']) . '">' . esc_html($download['product_name']) . '</a>'
                                : esc_html($download['product_name']);
                        }

                        if (! empty($download['downloads_remaining'])) {
                            /* translators: %s: downloads remaining */
                            $bits[] = sprintf(esc_html__('%s downloads remaining', 'woocommerce'), esc_html($download['downloads_remaining']));
                        }

                        if (! empty($download['access_expires'])) {
                            $bits[] = esc_html(date_i18n(get_option('date_format'), strtotime($download['access_expires'])));
                        }

                        echo wp_kses_post(implode(' &middot; ', $bits));
                        ?>
                    </span>
                </span>

                <a href="<?php echo esc_url($download['download_url']); ?>" class="dl-btn">
                    <?php echo esc_html(apply_filters('woocommerce_account_download_link_text', __('Download', 'woocommerce'), $download)); ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

<?php else : ?>

    <div class="account-empty">
        <span class="account-empty-ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" /><path d="M7 10l5 5 5-5" /><path d="M12 15V3" /></svg>
        </span>
        <h2><?php esc_html_e('No downloads available yet', 'woocommerce'); ?></h2>
        <p><?php esc_html_e('Your purchased documents and files will appear here.', 'redapple'); ?></p>
        <a class="btn-place btn-place--inline" href="<?php echo esc_url($scy_shop_url); ?>"><?php esc_html_e('Browse Products', 'redapple'); ?></a>
    </div>

<?php endif; ?>

<?php do_action('woocommerce_after_account_downloads', $scy_downloads); ?>
