<?php
/**
 * Plugin Name: Domain Storefront for domains.fun
 * Description: Show a selected public domain portfolio with asking prices and links to make an offer. Includes a block and a shortcode.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: domains.fun
 * Author URI: https://domains.fun/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: domains-fun-storefront
 *
 * @package DomainsFunStorefront
 */

namespace DomainsFunStorefront;

defined( 'ABSPATH' ) || exit;

const OPTION = 'domains_fun_storefront_id';
const SLUG   = 'domains-fun-storefront';

/** Accept exactly the public page address, never a user-supplied request URL. */
function portfolio_id( $value ) {
	if ( ! is_string( $value ) || strlen( $value ) > 120 ) {
		return '';
	}
	return preg_match( '~^https://domains\.fun/p/([a-zA-Z0-9_-]{24})/?$~D', trim( $value ), $matches ) ? $matches[1] : '';
}

function configured_id() {
	$value = get_option( OPTION, '' );
	return is_string( $value ) && preg_match( '/^[a-zA-Z0-9_-]{24}$/D', $value ) ? $value : '';
}

/** Return null for any incomplete or malformed response. Never display a partial catalog. */
function read_rows( $raw ) {
	if ( ! is_string( $raw ) || strlen( $raw ) > 131072 ) {
		return null;
	}
	$feed = json_decode( $raw, false, 8 );
	if ( ! is_object( $feed ) || 1 !== ( $feed->version ?? null ) || ! is_array( $feed->items ?? null ) || count( $feed->items ) > 50 ) {
		return null;
	}
	$items = array();
	foreach ( $feed->items as $row ) {
		if ( ! is_object( $row ) || ! is_string( $row->name ?? null ) || ! is_string( $row->description ?? null ) || ! property_exists( $row, 'askingUSD' ) ) {
			return null;
		}
		$name  = $row->name;
		$price = $row->askingUSD;
		if ( strlen( $name ) > 253 || false === strpos( $name, '.' ) || isset( $items[ $name ] ) || strlen( $row->description ) > 960 ) {
			return null;
		}
		foreach ( explode( '.', $name ) as $label ) {
			if ( ! preg_match( '/^[a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?$/D', $label ) ) {
				return null;
			}
		}
		if ( null !== $price && ( ! is_int( $price ) || $price < 1 || $price > 100000000 ) ) {
			return null;
		}
		$items[ $name ] = array(
			'description' => $row->description,
			'price'       => $price,
		);
	}
	return $items;
}

/** Deduplicate blocks on one page, with no stale copies across requests. */
function fetch_rows() {
	static $requests = array();
	$id = configured_id();
	if ( '' === $id ) {
		return array();
	}
	if ( ! array_key_exists( $id, $requests ) ) {
		$requests[ $id ] = null;
		$response        = wp_safe_remote_get(
			'https://domains.fun/p/' . $id . '/listings.json',
			array(
				'redirection'         => 0,
				'timeout'             => 4,
				'limit_response_size' => 131073,
				'user-agent'          => 'DomainsFunStorefront/1.0.0',
				'headers'             => array( 'Accept' => 'application/json' ),
				'cookies'             => array(),
			)
		);
		if ( ! is_wp_error( $response ) ) {
			$status = wp_remote_retrieve_response_code( $response );
			if ( 200 === $status ) {
				$requests[ $id ] = read_rows( wp_remote_retrieve_body( $response ) );
			} elseif ( 404 === $status ) {
				$requests[ $id ] = array();
			}
		}
	}
	return $requests[ $id ];
}

function storefront() {
	if ( '' === configured_id() ) {
		return '';
	}
	$rows = fetch_rows();
	if ( null === $rows ) {
		return '<p>' . esc_html__( 'Domain listings are temporarily unavailable. Please try again later.', 'domains-fun-storefront' ) . '</p>';
	}
	if ( ! $rows ) {
		return '<p>' . esc_html__( 'No domains are listed right now.', 'domains-fun-storefront' ) . '</p>';
	}
	wp_enqueue_style( SLUG );
	ob_start();
	?>
	<ul class="dfun-list" aria-label="<?php esc_attr_e( 'Domains for sale', 'domains-fun-storefront' ); ?>">
		<?php foreach ( $rows as $name => $row ) : ?>
			<?php
			$priced = null !== $row['price'];
			$url    = 'https://domains.fun/d/' . $name . '?via=wordpress' . ( $priced ? '' : '&intent=price' );
			$action = $priced ? __( 'Make an offer', 'domains-fun-storefront' ) : __( 'Ask for a price', 'domains-fun-storefront' );
			?>
			<li class="dfun-card">
				<strong class="dfun-name"><?php echo implode( '<wbr>.', array_map( 'esc_html', explode( '.', $name ) ) ); ?></strong>
				<?php if ( '' !== $row['description'] ) : ?>
					<p class="dfun-copy"><?php echo esc_html( $row['description'] ); ?></p>
				<?php endif; ?>
				<div class="dfun-actions">
					<span class="dfun-amount">
						<?php
						if ( $priced ) {
							/* translators: %s: The whole dollar asking price. */
							printf( esc_html__( 'Asking $%s USD', 'domains-fun-storefront' ), esc_html( number_format_i18n( $row['price'] ) ) );
						} else {
							esc_html_e( 'Open to offers', 'domains-fun-storefront' );
						}
						?>
					</span>
					<a class="dfun-open" href="<?php echo esc_url( $url ); ?>" rel="noreferrer nofollow"
						aria-label="<?php echo esc_attr( $action . ' · ' . $name ); ?>"><?php echo esc_html( $action ); ?> <span aria-hidden="true">↗</span></a>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return ob_get_clean();
}

function register_storefront() {
	wp_register_style( SLUG, plugins_url( 'style.css', __FILE__ ), array(), '1.0.0' );
	wp_register_script( SLUG, plugins_url( 'editor.js', __FILE__ ), array( 'wp-blocks', 'wp-block-editor', 'wp-element', 'wp-i18n', 'wp-components' ), '1.0.0', true );
	wp_set_script_translations( SLUG, SLUG );
	register_block_type( __DIR__, array( 'render_callback' => __NAMESPACE__ . '\storefront' ) );
	add_shortcode( 'domains_fun_storefront', __NAMESPACE__ . '\storefront' );
}
add_action( 'init', __NAMESPACE__ . '\register_storefront' );

if ( is_admin() ) {
	require_once __DIR__ . '/settings.php';
}
