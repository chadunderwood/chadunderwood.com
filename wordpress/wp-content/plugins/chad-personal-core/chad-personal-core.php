<?php
/**
 * Plugin Name: Chad Personal Core
 * Description: Site behavior for chadunderwood.com: /essays/ rewrites & permalinks, /essays/feed/ 301, head SEO, JSON-LD schema, findability, staging guards, and XML-RPC disable.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Chad Underwood
 * Text Domain: chad-personal-core
 *
 * @package Chad_Personal_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'CHAD_PERSONAL_CORE_VERSION', '1.0.0' );
define( 'CHAD_PERSONAL_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once CHAD_PERSONAL_CORE_DIR . 'inc/rewrites.php';
require_once CHAD_PERSONAL_CORE_DIR . 'inc/seo.php';
require_once CHAD_PERSONAL_CORE_DIR . 'inc/schema.php';
require_once CHAD_PERSONAL_CORE_DIR . 'inc/findability.php';

/**
 * On plugin activation: ensure /essays/%postname%/ permalink structure,
 * register custom rewrite rules, and flush rewrites once.
 */
function chad_personal_core_activate() {
	global $wp_rewrite;
	$desired = '/essays/%postname%/';
	if ( get_option( 'permalink_structure' ) !== $desired ) {
		if ( $wp_rewrite instanceof WP_Rewrite ) {
			$wp_rewrite->set_permalink_structure( $desired );
		} else {
			update_option( 'permalink_structure', $desired );
		}
	}
	chad_personal_essays_rewrite();
	chad_personal_essays_feed_rewrite();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'chad_personal_core_activate' );

/**
 * On plugin deactivation: flush rewrite rules cleanly.
 */
function chad_personal_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'chad_personal_core_deactivate' );
