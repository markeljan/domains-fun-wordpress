<?php
/**
 * Admin-only setup for one public portfolio per site.
 *
 * @package DomainsFunStorefront
 */

namespace DomainsFunStorefront;

defined( 'ABSPATH' ) || exit;

function settings_menu() {
	add_options_page(
		__( 'Domain storefront', 'domains-fun-storefront' ),
		__( 'Domain storefront', 'domains-fun-storefront' ),
		'manage_options',
		SLUG,
		__NAMESPACE__ . '\settings_screen'
	);
}
add_action( 'admin_menu', __NAMESPACE__ . '\settings_menu' );

function settings_url() {
	return admin_url( 'options-general.php?page=' . SLUG );
}

function settings_link( $links ) {
	if ( current_user_can( 'manage_options' ) ) {
		array_unshift( $links, '<a href="' . esc_url( settings_url() ) . '">' . esc_html__( 'Settings', 'domains-fun-storefront' ) . '</a>' );
	}
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __DIR__ . '/domains-fun-storefront.php' ), __NAMESPACE__ . '\settings_link' );

function save_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Only a site administrator can change the storefront.', 'domains-fun-storefront' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'domains_fun_storefront_save' );
	if ( isset( $_POST['dfun_remove'] ) ) {
		delete_option( OPTION );
	} else {
		$url = isset( $_POST['dfun_page'] ) && is_string( $_POST['dfun_page'] ) ? sanitize_text_field( wp_unslash( $_POST['dfun_page'] ) ) : '';
		$id  = portfolio_id( $url );
		if ( '' === $id || ! isset( $_POST['dfun_consent'] ) || '1' !== $_POST['dfun_consent'] ) {
			wp_die(
				esc_html__( 'Paste a public domains.fun portfolio link and confirm the connection. Your previous settings are unchanged.', 'domains-fun-storefront' ),
				'',
				array( 'response' => 400, 'back_link' => true )
			);
		}
		update_option( OPTION, $id, false );
	}
	wp_safe_redirect( settings_url() );
	exit;
}
add_action( 'admin_post_domains_fun_storefront_save', __NAMESPACE__ . '\save_settings' );

function settings_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$id   = configured_id();
	$url  = '' !== $id ? 'https://domains.fun/p/' . $id : '';
	$rows = '' !== $id ? fetch_rows() : null;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Domain storefront', 'domains-fun-storefront' ); ?></h1>
		<p><?php esc_html_e( 'Keep your website here and manage the domains you offer in one public portfolio.', 'domains-fun-storefront' ); ?></p>
		<?php if ( $url ) : ?>
			<div class="notice <?php echo $rows ? 'notice-success' : 'notice-warning'; ?> inline">
				<p><strong>
				<?php
				if ( null === $rows ) {
					esc_html_e( 'Connected, but listings could not be loaded. Check the link and try again.', 'domains-fun-storefront' );
				} elseif ( ! $rows ) {
					esc_html_e( 'No visible listings. Check that the portfolio and its names are public.', 'domains-fun-storefront' );
				} else {
					/* translators: %s: Number of public listings. */
					printf( esc_html( _n( '%s public domain ready to display.', '%s public domains ready to display.', count( $rows ), 'domains-fun-storefront' ) ), esc_html( number_format_i18n( count( $rows ) ) ) );
				}
				?>
				</strong> <a href="<?php echo esc_url( $url ); ?>" rel="noreferrer"><?php esc_html_e( 'View public portfolio', 'domains-fun-storefront' ); ?></a></p>
			</div>
		<?php endif; ?>
		<h2><?php esc_html_e( '1. Connect your public listings', 'domains-fun-storefront' ); ?></h2>
		<p><a href="https://domains.fun/app?tab=page" rel="noreferrer"><?php esc_html_e( 'Open Portfolio page on domains.fun', 'domains-fun-storefront' ); ?></a>.
		<?php esc_html_e( 'Choose your public listings, publish the page and copy its link. No API key or registrar password is needed.', 'domains-fun-storefront' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'domains_fun_storefront_save' ); ?>
			<input type="hidden" name="action" value="domains_fun_storefront_save">
			<label for="dfun-page"><strong><?php esc_html_e( 'Public portfolio URL', 'domains-fun-storefront' ); ?></strong></label><br>
			<input id="dfun-page" name="dfun_page" class="large-text code" type="url" value="<?php echo esc_attr( $url ); ?>" required autocomplete="off" maxlength="120" placeholder="https://domains.fun/p/…">
			<p><label><input type="checkbox" name="dfun_consent" required value="1">
			<?php esc_html_e( 'Let this site read my public portfolio from domains.fun and display its names, descriptions, asking prices and links to the offer pages.', 'domains-fun-storefront' ); ?></label></p>
			<p class="description"><?php esc_html_e( 'When showing the storefront or these settings, WordPress sends the public portfolio ID and your server’s network address to domains.fun. The plugin sends no visitor details. Buyers visit domains.fun when they select a listing.', 'domains-fun-storefront' ); ?>
			<a href="https://domains.fun/privacy" rel="noreferrer"><?php esc_html_e( 'Privacy', 'domains-fun-storefront' ); ?></a> · <a href="https://domains.fun/terms" rel="noreferrer"><?php esc_html_e( 'Terms', 'domains-fun-storefront' ); ?></a></p>
			<?php submit_button( $url ? __( 'Update portfolio', 'domains-fun-storefront' ) : __( 'Connect portfolio', 'domains-fun-storefront' ) ); ?>
		</form>
		<h2><?php esc_html_e( '2. Add it to a page', 'domains-fun-storefront' ); ?></h2>
		<p><?php esc_html_e( 'Insert the Domain storefront block, or add this shortcode to an existing page.', 'domains-fun-storefront' ); ?> <code>[domains_fun_storefront]</code></p>
		<p><?php esc_html_e( 'Preview the page before publishing. Exclude that page from page caches and clear old copies when a listing changes or sells.', 'domains-fun-storefront' ); ?></p>
		<?php if ( current_user_can( 'edit_pages' ) ) : ?>
			<a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=page' ) ); ?>"><?php esc_html_e( 'Create a page', 'domains-fun-storefront' ); ?></a>
		<?php endif; ?>
		<?php if ( $url ) : ?>
			<hr>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<?php wp_nonce_field( 'domains_fun_storefront_save' ); ?>
				<input type="hidden" name="action" value="domains_fun_storefront_save">
				<input type="hidden" name="dfun_remove" value="1">
				<p><?php esc_html_e( 'Disconnecting hides the storefront on this site. Your listings on domains.fun stay published.', 'domains-fun-storefront' ); ?></p>
				<?php submit_button( __( 'Disconnect portfolio', 'domains-fun-storefront' ), 'secondary', 'submit', false ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
