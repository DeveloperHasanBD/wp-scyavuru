<?php
/**
 * Site footer.
 * ------------------------------------------------------------------
 * Fully data-driven:
 *   - the four link columns are WordPress menus (Appearance → Menus,
 *     locations "Footer – Navigation / Collections / Shop / Support");
 *   - the legal row is the "Footer – Legal" menu;
 *   - logos, certifications, contact details and social links come from
 *     Theme Settings → Site Identity.
 *
 * Nothing falls back to bundled placeholder artwork or sample copy — an
 * empty field simply hides its block, so the footer always shows real
 * content.
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

$scy_opt = function_exists('get_field');

$scy_footer_logo     = $scy_opt ? get_field('footer_logo', 'option') : '';
$scy_footer_wordmark = $scy_opt ? get_field('footer_wordmark', 'option') : '';
$scy_certs_label     = $scy_opt ? get_field('footer_certs_label', 'option') : '';
$scy_certs           = $scy_opt ? get_field('footer_certs', 'option') : array();

$scy_contact_title   = $scy_opt ? get_field('contact_title', 'option') : '';
$scy_address         = $scy_opt ? get_field('contact_address', 'option') : '';
$scy_phone           = $scy_opt ? get_field('contact_phone', 'option') : '';
$scy_email           = $scy_opt ? get_field('contact_email', 'option') : '';
$scy_hours           = $scy_opt ? get_field('contact_hours', 'option') : '';

$scy_social_title    = $scy_opt ? get_field('social_title', 'option') : '';
$scy_social          = $scy_opt ? get_field('social_links', 'option') : array();

$scy_has_contact = ($scy_address || $scy_phone || $scy_email || $scy_hours || $scy_social);

/**
 * One footer link column: heading + menu.
 *
 * @param string $location Registered menu location.
 * @param string $title    Column heading from Theme Settings.
 */
if (! function_exists('scy_footer_column')) {
    function scy_footer_column($location, $title)
    {
        if (! has_nav_menu($location)) {
            return;
        }

        $menu = wp_nav_menu(
            array(
                'theme_location' => $location,
                'container'      => false,
                'items_wrap'     => '<ul class="footer-links">%3$s</ul>',
                'depth'          => 1,
                'fallback_cb'    => false,
                'echo'           => false,
            )
        );

        if (! $menu) {
            return;
        }

        printf(
            '<nav class="footer-col" aria-label="%1$s"><h4 class="footer-title">%1$s</h4>%2$s</nav>',
            esc_attr($title),
            $menu // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        );
    }
}
?>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="site-footer">
    <div class="container-1440">

        <span class="footer-rule" aria-hidden="true"></span>

        <div class="footer-main">

            <?php if ($scy_footer_logo || $scy_footer_wordmark) : ?>
                <div class="footer-brand">
                    <?php if ($scy_footer_logo) : ?>
                        <img src="<?php echo esc_url($scy_footer_logo['url']); ?>"
                            alt="<?php echo esc_attr($scy_footer_logo['alt'] ? $scy_footer_logo['alt'] : get_bloginfo('name')); ?>"
                            class="footer-logo" />
                    <?php endif; ?>

                    <?php if ($scy_footer_logo && $scy_footer_wordmark) : ?>
                        <span class="footer-brand-line" aria-hidden="true"></span>
                    <?php endif; ?>

                    <?php if ($scy_footer_wordmark) : ?>
                        <img src="<?php echo esc_url($scy_footer_wordmark['url']); ?>"
                            alt="<?php echo esc_attr($scy_footer_wordmark['alt']); ?>"
                            class="footer-wordmark" />
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php
            scy_footer_column('footer_nav_menu', $scy_opt ? get_field('footer_nav_title', 'option') : 'Navigation');
            scy_footer_column('footer_collections_menu', $scy_opt ? get_field('footer_collections_title', 'option') : 'Collections');
            scy_footer_column('footer_shop_menu', $scy_opt ? get_field('footer_shop_title', 'option') : 'Shop');
            ?>

            <?php if (has_nav_menu('footer_support_menu') || $scy_certs) : ?>
                <nav class="footer-col footer-col-support" aria-label="<?php esc_attr_e('Support', 'redapple'); ?>">
                    <?php if (has_nav_menu('footer_support_menu')) : ?>
                        <h4 class="footer-title"><?php echo esc_html($scy_opt ? get_field('footer_support_title', 'option') : 'Support'); ?></h4>
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'footer_support_menu',
                                'container'      => false,
                                'items_wrap'     => '<ul class="footer-links">%3$s</ul>',
                                'depth'          => 1,
                                'fallback_cb'    => false,
                            )
                        );
                        ?>
                    <?php endif; ?>

                    <?php if ($scy_certs) : ?>
                        <div class="footer-certs">
                            <?php if ($scy_certs_label) : ?>
                                <span class="footer-certs-label"><?php echo esc_html($scy_certs_label); ?></span>
                            <?php endif; ?>
                            <div class="footer-certs-logos">
                                <?php foreach ($scy_certs as $scy_cert) : ?>
                                    <?php if (! empty($scy_cert['cert_logo']['url'])) : ?>
                                        <img src="<?php echo esc_url($scy_cert['cert_logo']['url']); ?>"
                                            alt="<?php echo esc_attr($scy_cert['cert_logo']['alt']); ?>" />
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>

            <?php if ($scy_has_contact) : ?>
                <div class="footer-col footer-contatti">
                    <?php if ($scy_contact_title) : ?>
                        <h4 class="footer-title"><?php echo esc_html($scy_contact_title); ?></h4>
                    <?php endif; ?>

                    <?php if ($scy_address) : ?>
                        <address class="footer-address"><?php echo nl2br(esc_html($scy_address)); ?></address>
                    <?php endif; ?>

                    <?php if ($scy_phone) : ?>
                        <p class="footer-line">
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $scy_phone)); ?>"><?php echo esc_html($scy_phone); ?></a>
                        </p>
                    <?php endif; ?>

                    <?php if ($scy_email) : ?>
                        <p class="footer-line">
                            <a href="mailto:<?php echo esc_attr($scy_email); ?>"><?php echo esc_html($scy_email); ?></a>
                        </p>
                    <?php endif; ?>

                    <?php if ($scy_hours) : ?>
                        <p class="footer-hours"><?php echo nl2br(esc_html($scy_hours)); ?></p>
                    <?php endif; ?>

                    <?php if ($scy_social) : ?>
                        <?php if ($scy_social_title) : ?>
                            <h5 class="footer-follow"><?php echo esc_html($scy_social_title); ?></h5>
                        <?php endif; ?>
                        <div class="footer-social">
                            <?php foreach ($scy_social as $scy_link) : ?>
                                <?php if (empty($scy_link['social_url'])) { continue; } ?>
                                <a href="<?php echo esc_url($scy_link['social_url']); ?>"
                                    class="footer-social-btn"
                                    target="_blank" rel="noopener noreferrer"
                                    aria-label="<?php echo esc_attr($scy_link['social_label']); ?>">
                                    <?php if (! empty($scy_link['social_icon']['url'])) : ?>
                                        <img src="<?php echo esc_url($scy_link['social_icon']['url']); ?>"
                                            alt="<?php echo esc_attr($scy_link['social_label']); ?>" />
                                    <?php else : ?>
                                        <span><?php echo esc_html($scy_link['social_label']); ?></span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>

        <?php if (has_nav_menu('footer_legal_menu')) : ?>
            <span class="footer-rule footer-rule-bottom" aria-hidden="true"></span>
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'footer_legal_menu',
                    'container'      => false,
                    'items_wrap'     => '<ul class="footer-legal">%3$s</ul>',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                )
            );
            ?>
        <?php endif; ?>

    </div>
</footer>
<!-- ==================== /FOOTER ==================== -->

<?php wp_footer(); ?>
</body>

</html>
