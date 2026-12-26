<?php
/**
 * Remove only this site's public portfolio identifier.
 *
 * @package DomainsFunStorefront
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'domains_fun_storefront_id' );
