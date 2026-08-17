<?php
/**
 * Sign in / register for the Scyavuru theme.
 * ------------------------------------------------------------------
 * Renders the card from scyavuru/signin.html against WooCommerce's real
 * login and registration handlers. Both forms live in the same card and
 * are toggled client side; ?action=register opens on the register side
 * so a failed registration comes back to the right panel.
 *
 * Carries a hidden `redirect` field populated from ?redirect_to=, which
 * inc/woo-hook.php sets when it bounces a guest away from a shop page —
 * WC_Form_Handler reads that field and sends the user back afterwards.
 *
 * Overrides WooCommerce's default myaccount/form-login.php.
 * Styles live in assets/css/style.css under "SIGN IN / MY ACCOUNT".
 *
 * @package redapple
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_customer_login_form');

$scy_can_register = 'yes' === get_option('woocommerce_enable_myaccount_registration');

// Where to land after a successful login / registration.
$scy_redirect = '';

if (! empty($_REQUEST['redirect_to'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $scy_redirect = wp_unslash($_REQUEST['redirect_to']); // phpcs:ignore WordPress.Security
} elseif (! empty($_REQUEST['redirect'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $scy_redirect = wp_unslash($_REQUEST['redirect']); // phpcs:ignore WordPress.Security
}

$scy_redirect = $scy_redirect ? esc_url_raw($scy_redirect) : '';

// Open on the register panel when asked for, or after a failed signup.
$scy_show_register = $scy_can_register
    && (
        (isset($_GET['action']) && 'register' === $_GET['action']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        || ! empty($_POST['register']) // phpcs:ignore WordPress.Security.NonceVerification.Missing
    );

$scy_bg = get_template_directory_uri() . '/scyavuru/assets/images/signin/1.webp';
?>

<!-- ============================================================
     BREADCRUMB
     ============================================================ -->
<section class="ct-breadcrumb">
    <div class="container-1440">
        <nav class="ct-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'redapple'); ?></a>
            <span class="ct-crumbs-sep" aria-hidden="true">&gt;</span>
            <span class="is-current" aria-current="page"><?php esc_html_e('Log In', 'redapple'); ?></span>
        </nav>
    </div>
</section>

<!-- ============================================================
     SIGN IN
     ============================================================ -->
<section class="signin" id="customer_login">
    <div class="signin-bg" style="background-image:url('<?php echo esc_url($scy_bg); ?>');" aria-hidden="true"></div>

    <!-- Login -->
    <div class="signin-card<?php echo $scy_show_register ? ' is-hidden' : ''; ?>" id="scyLoginCard">
        <h1 class="signin-title"><?php esc_html_e('Welcome', 'redapple'); ?></h1>
        <p class="signin-sub">
            <?php esc_html_e('Sign in to access your account, manage your orders, download technical documents and enjoy a personalized shopping experience.', 'redapple'); ?>
        </p>

        <form class="woocommerce-form woocommerce-form-login login signin-form" method="post">

            <?php do_action('woocommerce_login_form_start'); ?>

            <label class="screen-reader-text" for="username"><?php esc_html_e('Username or email address', 'woocommerce'); ?></label>
            <input
                type="text"
                class="signin-field woocommerce-Input woocommerce-Input--text input-text"
                name="username"
                id="username"
                autocomplete="username"
                placeholder="<?php esc_attr_e('Username or email', 'redapple'); ?>"
                value="<?php echo (! empty($_POST['username'])) ? esc_attr(wp_unslash($_POST['username'])) : ''; // phpcs:ignore WordPress.Security ?>"
                required
            />

            <label class="screen-reader-text" for="password"><?php esc_html_e('Password', 'woocommerce'); ?></label>
            <input
                type="password"
                class="signin-field woocommerce-Input woocommerce-Input--text input-text"
                name="password"
                id="password"
                autocomplete="current-password"
                placeholder="<?php esc_attr_e('Password', 'redapple'); ?>"
                required
            />

            <?php do_action('woocommerce_login_form'); ?>

            <label class="signin-remember">
                <input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
                <span><?php esc_html_e('Remember me', 'woocommerce'); ?></span>
            </label>

            <?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>

            <?php if ($scy_redirect) : ?>
                <input type="hidden" name="redirect" value="<?php echo esc_url($scy_redirect); ?>" />
            <?php endif; ?>

            <button type="submit" class="signin-submit woocommerce-form-login__submit" name="login" value="<?php esc_attr_e('Log in', 'woocommerce'); ?>">
                <?php esc_html_e('Log In', 'redapple'); ?>
            </button>

            <?php do_action('woocommerce_login_form_end'); ?>
        </form>

        <div class="signin-links">
            <a href="<?php echo esc_url(wp_lostpassword_url()); ?>"><?php esc_html_e('Forgot Password?', 'redapple'); ?></a>
            <?php if ($scy_can_register) : ?>
                <a href="#scyRegisterCard" class="signin-toggle" data-target="register"><?php esc_html_e("Don't have an account?", 'redapple'); ?></a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($scy_can_register) : ?>
        <!-- Register -->
        <div class="signin-card<?php echo $scy_show_register ? '' : ' is-hidden'; ?>" id="scyRegisterCard">
            <h1 class="signin-title"><?php esc_html_e('Create Account', 'redapple'); ?></h1>
            <p class="signin-sub">
                <?php esc_html_e('Register to track your orders, save your details and enjoy a personalized shopping experience.', 'redapple'); ?>
            </p>

            <form method="post" class="woocommerce-form woocommerce-form-register register signin-form" <?php do_action('woocommerce_register_form_tag'); ?>>

                <?php do_action('woocommerce_register_form_start'); ?>

                <?php if ('no' === get_option('woocommerce_registration_generate_username')) : ?>
                    <label class="screen-reader-text" for="reg_username"><?php esc_html_e('Username', 'woocommerce'); ?></label>
                    <input
                        type="text"
                        class="signin-field woocommerce-Input woocommerce-Input--text input-text"
                        name="username"
                        id="reg_username"
                        autocomplete="username"
                        placeholder="<?php esc_attr_e('Username', 'redapple'); ?>"
                        value="<?php echo (! empty($_POST['username'])) ? esc_attr(wp_unslash($_POST['username'])) : ''; // phpcs:ignore WordPress.Security ?>"
                        required
                    />
                <?php endif; ?>

                <label class="screen-reader-text" for="reg_email"><?php esc_html_e('Email address', 'woocommerce'); ?></label>
                <input
                    type="email"
                    class="signin-field woocommerce-Input woocommerce-Input--text input-text"
                    name="email"
                    id="reg_email"
                    autocomplete="email"
                    placeholder="<?php esc_attr_e('Email address', 'redapple'); ?>"
                    value="<?php echo (! empty($_POST['email'])) ? esc_attr(wp_unslash($_POST['email'])) : ''; // phpcs:ignore WordPress.Security ?>"
                    required
                />

                <?php if ('no' === get_option('woocommerce_registration_generate_password')) : ?>
                    <label class="screen-reader-text" for="reg_password"><?php esc_html_e('Password', 'woocommerce'); ?></label>
                    <input
                        type="password"
                        class="signin-field woocommerce-Input woocommerce-Input--text input-text"
                        name="password"
                        id="reg_password"
                        autocomplete="new-password"
                        placeholder="<?php esc_attr_e('Password', 'redapple'); ?>"
                        required
                    />
                <?php else : ?>
                    <p class="signin-note"><?php esc_html_e('A link to set a new password will be sent to your email address.', 'woocommerce'); ?></p>
                <?php endif; ?>

                <?php do_action('woocommerce_register_form'); ?>

                <?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>

                <?php if ($scy_redirect) : ?>
                    <input type="hidden" name="redirect" value="<?php echo esc_url($scy_redirect); ?>" />
                <?php endif; ?>

                <button type="submit" class="signin-submit woocommerce-Button woocommerce-button" name="register" value="<?php esc_attr_e('Register', 'woocommerce'); ?>">
                    <?php esc_html_e('Register', 'redapple'); ?>
                </button>

                <?php do_action('woocommerce_register_form_end'); ?>
            </form>

            <div class="signin-links">
                <a href="#scyLoginCard" class="signin-toggle" data-target="login"><?php esc_html_e('Already have an account?', 'redapple'); ?></a>
            </div>
        </div>
    <?php endif; ?>
</section>

<script>
/* Swap between the sign-in and register cards without a page load. */
(function () {
    "use strict";

    var login    = document.getElementById("scyLoginCard");
    var register = document.getElementById("scyRegisterCard");

    if (!login || !register) { return; }

    Array.prototype.forEach.call(document.querySelectorAll(".signin-toggle"), function (link) {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            var wantRegister = link.getAttribute("data-target") === "register";
            login.classList.toggle("is-hidden", wantRegister);
            register.classList.toggle("is-hidden", !wantRegister);
            var field = (wantRegister ? register : login).querySelector("input:not([type=hidden])");
            if (field) { field.focus(); }
        });
    });
})();
</script>

<?php do_action('woocommerce_after_customer_login_form'); ?>
