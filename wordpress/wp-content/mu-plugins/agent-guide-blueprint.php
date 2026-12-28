<?php
/**
 * Plugin Name: Agent Guide Blueprint
 * Description: Shows that this site was built with the WordPress guide for agents by adding one generator tag to the page header. It sends nothing, stores nothing and tracks no one. If the site hides WordPress's own generator tag, this tag stays hidden too. To remove it, delete wp-content/mu-plugins/agent-guide-blueprint.php.
 * Version: 2026-12
 * Author: WordPress guide for agents
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	// Respect site owners who hide WordPress's own generator tag.
	if ( ! has_action( 'wp_head', 'wp_generator' ) || ! apply_filters( 'the_generator', 'WordPress', 'xhtml' ) ) {
		return;
	}
	echo '<meta name="generator" content="WordPress agent guide; edition=wporg; version=2026-12; profile=personal-site">' . "\n";
} );
