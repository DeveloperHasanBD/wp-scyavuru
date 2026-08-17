<?php
/**
 * Order downloads for the Scyavuru theme.
 * ------------------------------------------------------------------
 * WooCommerce's default is a four-column table. Rendered here as the
 * same download cards used on My Account → Downloads.
 *
 * Overrides WooCommerce's default order/order-downloads.php.
 *
 * @package redapple
 *
 * @var array $downloads
 * @var bool  $show_title
 */

defined('ABSPATH') || exit;

if (empty($downloads)) {
    return;
}
?>
<section class="woocommerce-order-downloads">

    <?php if (! empty($show_title)) : ?>
        <h2 class="order-card-title woocommerce-order-downloads__title"><?php esc_html_e('Downloads', 'woocommerce'); ?></h2>
    <?php endif; ?>

    <div class="dl-list">
        <?php foreach ($downloads as $download) : ?>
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
                            $bits[] = esc_html($download['product_name']);
                        }

                        $bits[] = ('' === $download['downloads_remaining'] || null === $download['downloads_remaining'])
                            ? esc_html__('Unlimited downloads', 'redapple')
                            /* translators: %s: downloads remaining */
                            : sprintf(esc_html__('%s downloads remaining', 'woocommerce'), esc_html($download['downloads_remaining']));

                        $bits[] = $download['access_expires']
                            ? esc_html(date_i18n(get_option('date_format'), strtotime($download['access_expires'])))
                            : esc_html__('Never expires', 'redapple');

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
</section>
