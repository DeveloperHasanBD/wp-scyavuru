<?php

/**
 * The header for our theme
 *
 * Displays the <head> section and the site navigation (transparent on the
 * homepage, solid on other pages).
 *
 * NOTE: The homepage hero / background slider is NOT part of the header
 * anymore. It is a separate section that gets added to the homepage content.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

/*
 * Show the cart + account icons in the header only on the WooCommerce
 * shop, single product, product taxonomy, cart and checkout pages
 * (matches the static shop / shop-single / cart / checkout designs).
 */
$scy_show_nav_icons = false;
if (function_exists('is_shop')) {
    $scy_show_nav_icons = is_shop()
        || is_product()
        || is_cart()
        || is_checkout()
        || is_page('wishlist')
        || (function_exists('is_product_taxonomy') && is_product_taxonomy());
}

/*
 * Transparent vs solid navbar.
 *
 * Every content page in the design opens with a full-bleed banner (the
 * homepage hero, or the .page-banner on Contact / Our Story / Blog /
 * Collections / Certificazioni), and the navbar sits transparently on top of
 * it — none of the static templates carry the solid variant.
 *
 * The shop screens are the exception: shop, single product, product
 * taxonomies, cart, checkout, my account and the wishlist have no banner
 * behind the navbar, so those get the solid background to keep the menu
 * readable.
 */
$scy_solid_header = false;
if (class_exists('WooCommerce')) {
    $scy_solid_header = (function_exists('is_woocommerce') && is_woocommerce())
        || (function_exists('is_cart') && is_cart())
        || (function_exists('is_checkout') && is_checkout())
        || (function_exists('is_account_page') && is_account_page())
        || is_page('wishlist');
}

/*
 * The collection taxonomy is a product taxonomy, so it lands in the solid set
 * above. That is right when its archive falls through to the shop listing
 * (woocommerce/archive-product.php), which has a light hero and no banner.
 *
 * It is only wrong while a taxonomy-collection.php template exists in the
 * theme, because that one opens with a full-bleed banner like the other
 * content pages. Testing for the file keeps the navbar correct either way —
 * delete the template and the navbar goes solid again on its own.
 */
if (is_tax('collection') && locate_template('taxonomy-collection.php')) {
    $scy_solid_header = false;
}

/**
 * Filter whether the navbar uses the solid background on this request.
 *
 * @param bool $scy_solid_header True for the solid navbar, false for transparent.
 */
$scy_solid_header = (bool) apply_filters('scy_solid_header', $scy_solid_header);

?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<?php if ($scy_show_nav_icons) : ?>
	<style>
		.nav-icons { display: flex; align-items: center; gap: 18px; margin-left: 8px; }
		.nav-icons a { display: inline-flex; align-items: center; opacity: .95; transition: opacity .2s ease; }
		.nav-icons a:hover { opacity: .65; }
		.nav-icons img { width: 20px; height: 20px; display: block; }
		.nav-cart { position: relative; display: inline-flex; }
		.nav-cart-count {
			position: absolute; top: -9px; right: -11px; min-width: 19px; height: 19px;
			padding: 0 5px; display: none; align-items: center; justify-content: center;
			background: #6d5c3c; color: #ffffff; font-size: 12px; font-weight: 700; line-height: 1;
			border-radius: 999px; box-shadow: 0 0 0 2px #877a68;
		}
		.nav-cart-count.is-visible { display: inline-flex; }
		.nav-wish { position: relative; display: inline-flex; }
		.nav-wish-count {
			position: absolute; top: -9px; right: -11px; min-width: 19px; height: 19px;
			padding: 0 5px; display: none; align-items: center; justify-content: center;
			background: #6d5c3c; color: #ffffff; font-size: 12px; font-weight: 700; line-height: 1;
			border-radius: 999px; box-shadow: 0 0 0 2px #877a68;
		}
		.nav-wish-count.is-visible { display: inline-flex; }
	</style>
	<?php endif; ?>

	<!-- ============================================================
	     SITE NAVIGATION
	     Transparent everywhere, so it overlays the homepage hero and
	     the inner pages' top banner exactly as the design shows. Only
	     the shop screens (which have no banner) use the solid variant.
	     The nav is position:fixed, so it stays pinned to the top no
	     matter what follows it.
	     ============================================================ -->
	<nav class="navbar navbar-expand-lg hero-navbar<?php echo $scy_solid_header ? ' is-solid' : ''; ?>">
		<div class="container-fluid hero-container">
			<a class="navbar-brand p-0" href="<?php echo esc_url(home_url('/')); ?>">
				<?php
				// Logo comes from Theme Settings → Site Identity. Falls back to
				// the site title so the brand link is never empty.
				$scy_logo     = function_exists('get_field') ? get_field('header_logo', 'option') : '';
				$scy_logo_alt = function_exists('get_field') ? get_field('logo_alt', 'option') : '';

				if (! $scy_logo_alt) {
					$scy_logo_alt = get_bloginfo('name');
				}

				if (! empty($scy_logo['url'])) :
					?>
					<img src="<?php echo esc_url($scy_logo['url']); ?>" alt="<?php echo esc_attr($scy_logo_alt); ?>" class="hero-logo" />
				<?php else : ?>
					<span class="hero-logo-text"><?php echo esc_html(get_bloginfo('name')); ?></span>
				<?php endif; ?>
			</a>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
				data-bs-target="#heroNav" aria-controls="heroNav"
				aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse justify-content-end" id="heroNav">
				<ul class="navbar-nav align-items-lg-center hero-menu">
					<?php
					/*
					 * Dynamic navigation.
					 * Managed in WP Admin → Appearance → Menus → "Primary menu"
					 * location. Markup is produced by Scy_Header_Navwalker
					 * (see inc/enqueue.php) so the design classes stay intact.
					 */
					scy_header_menu();
					?>
					<li class="nav-item nav-sep"><span>|</span></li>
					<li class="nav-item"><a class="nav-link" href="#" data-lang>ita</a></li>
					<?php if ($scy_show_nav_icons) : ?>
					<li class="nav-item">
						<span class="nav-icons">
							<?php $scy_wish_count = function_exists('scy_get_wishlist') ? count(scy_get_wishlist()) : 0; ?>
							<a href="<?php echo esc_url(function_exists('scy_wishlist_url') ? scy_wishlist_url() : home_url('/wishlist/')); ?>" aria-label="Wishlist" class="nav-wish">
								<img src="<?php echo get_template_directory_uri(); ?>/scyavuru/assets/images/shop-single/icons/5.svg" alt="Wishlist" />
								<span class="nav-wish-count<?php echo $scy_wish_count > 0 ? ' is-visible' : ''; ?>" aria-hidden="true"><?php echo esc_html($scy_wish_count); ?></span>
							</a>
							<a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/')); ?>" aria-label="Cart" class="nav-cart">
								<img src="<?php echo get_template_directory_uri(); ?>/scyavuru/assets/images/shop-single/icons/6.svg" alt="Cart" />
								<?php
								$scy_cart_count = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
								?>
								<span class="nav-cart-count<?php echo $scy_cart_count > 0 ? ' is-visible' : ''; ?>" aria-hidden="true"><?php echo esc_html($scy_cart_count); ?></span>
							</a>
							<a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/my-account/')); ?>" aria-label="Account">
								<img src="<?php echo get_template_directory_uri(); ?>/scyavuru/assets/images/shop-single/icons/7.svg" alt="Account" />
							</a>
						</span>
					</li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</nav>
