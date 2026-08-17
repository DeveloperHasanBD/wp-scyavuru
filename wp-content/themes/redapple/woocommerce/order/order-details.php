<?php
/**
 * Order details table for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Shown on the "order received" page and under My Account → Orders.
 * Uses the same summary-card language as the checkout aside instead of
 * WooCommerce's default table.
 *
 * Overrides WooCommerce's default order/order-details.php.
 *
 * @package redapple
 *
 * @var WC_Order $order
 * @var bool     $show_downloads
 */

defined('ABSPATH') || exit;

$order = isset($order) ? $order : false;

if (! $order) {
    $order_id = isset($order_id) ? absint($order_id) : 0;
    $order    = $order_id ? wc_get_order($order_id) : false;
}

if (! $order) {
    return;
}

$order_items        = $order->get_items(apply_filters('woocommerce_purchase_order_item_types', 'line_item'));
$show_purchase_note = $order->has_status(apply_filters('woocommerce_purchase_note_order_statuses', array('completed', 'processing')));
$downloads          = $order->get_downloadable_items();
$show_downloads     = $order->has_downloadable_item() && $order->is_download_permitted();

if ($show_downloads) {
    wc_get_template(
        'order/order-downloads.php',
        array(
            'downloads'  => $downloads,
            'show_title' => true,
        )
    );
}
?>

<section class="woocommerce-order-details order-card">

    <?php do_action('woocommerce_order_details_before_order_table', $order); ?>

    <h2 class="order-card-title woocommerce-order-details__title"><?php esc_html_e('Order details', 'woocommerce'); ?></h2>

    <div class="order-card-body">

        <?php do_action('woocommerce_order_details_before_order_table_items', $order); ?>

        <?php
        foreach ($order_items as $item_id => $item) {
            $product = $item->get_product();
            ?>
            <div class="co-item">
                <span class="co-thumb-wrap">
                    <?php
                    if ($product) {
                        echo $product->get_image('woocommerce_gallery_thumbnail', array('class' => 'co-thumb')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                    ?>
                    <span class="co-qbadge" aria-hidden="true"><?php echo esc_html($item->get_quantity()); ?></span>
                </span>

                <span class="co-iname">
                    <?php
                    $name = apply_filters('woocommerce_order_item_name', $item->get_name(), $item, false);

                    if ($product && $product->is_visible()) {
                        printf('<a href="%s">%s</a>', esc_url($product->get_permalink($item)), wp_kses_post($name));
                    } else {
                        echo wp_kses_post($name);
                    }

                    do_action('woocommerce_order_item_meta_start', $item_id, $item, $order, false);
                    wc_display_item_meta($item);
                    do_action('woocommerce_order_item_meta_end', $item_id, $item, $order, false);

                    if ($show_purchase_note && $product && $product->get_purchase_note()) {
                        echo '<span class="co-idesc">' . wp_kses_post(do_shortcode($product->get_purchase_note())) . '</span>';
                    }
                    ?>
                </span>

                <span class="co-iprice"><?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?></span>
            </div>
            <?php
        }
        ?>

        <?php do_action('woocommerce_order_details_after_order_table_items', $order); ?>

        <div class="co-totals">
            <?php foreach ($order->get_order_item_totals() as $key => $total) : ?>
                <?php if ('order_total' === $key) : ?>
                    <div class="co-rule"></div>
                    <div class="co-grandtotal">
                        <span class="lbl"><?php echo esc_html($total['label']); ?></span>
                        <span class="amt"><?php echo wp_kses_post($total['value']); ?></span>
                    </div>
                <?php else : ?>
                    <div class="co-row">
                        <span><?php echo esc_html($total['label']); ?></span>
                        <span class="val"><?php echo wp_kses_post($total['value']); ?></span>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if ($order->get_customer_note()) : ?>
                <div class="co-row">
                    <span><?php esc_html_e('Note:', 'woocommerce'); ?></span>
                    <span class="val"><?php echo wp_kses_post(nl2br(wptexturize($order->get_customer_note()))); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php do_action('woocommerce_order_details_after_order_table', $order); ?>
</section>

<?php do_action('woocommerce_after_order_details', $order); ?>

<?php if ($show_customer_details = ! empty($show_customer_details)) : ?>
    <?php wc_get_template('order/order-details-customer.php', array('order' => $order)); ?>
<?php endif; ?>
