<?php
/**
 * Permalinks & rewrites: Essays archive at /essays/, singles at /essays/%postname%/.
 *
 * @package Chad_Personal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Custom query var so /essays/ can be routed to the posts index.
 *
 * @param string[] $vars Public query vars.
 * @return string[]
 */
function chad_personal_query_vars( $vars ) {
	$vars[] = 'chad_essays_archive';
	return $vars;
}
add_filter( 'query_vars', 'chad_personal_query_vars' );

/**
 * Point the posts index (blog) at /essays/.
 * Singles use permalink structure /essays/%postname%/.
 */
function chad_personal_essays_rewrite() {
	add_rewrite_rule( '^essays/?$', 'index.php?chad_essays_archive=1', 'top' );
	add_rewrite_rule( '^essays/page/([0-9]+)/?$', 'index.php?chad_essays_archive=1&paged=$matches[1]', 'top' );
}
add_action( 'init', 'chad_personal_essays_rewrite' );

/**
 * Force post permalinks to /essays/%postname%/ even if WP setting differs.
 *
 * @param string  $permalink Post permalink.
 * @param WP_Post $post      Post object.
 * @return string
 */
function chad_personal_post_link( $permalink, $post ) {
	if ( 'post' !== $post->post_type ) {
		return $permalink;
	}
	return home_url( user_trailingslashit( 'essays/' . $post->post_name ) );
}
add_filter( 'post_link', 'chad_personal_post_link', 10, 2 );

/**
 * Treat /essays/ as the posts index (is_home) so home.php loads.
 *
 * @param WP_Query $query Main query.
 */
function chad_personal_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->get( 'chad_essays_archive' ) ) {
		$query->set( 'post_type', 'post' );
		$query->set( 'chad_essays_archive', 1 );
		$query->is_home       = true;
		$query->is_posts_page = true;
		$query->is_archive    = false;
		$query->is_singular   = false;
		$query->is_page       = false;
	}
}
add_action( 'pre_get_posts', 'chad_personal_pre_get_posts' );

/**
 * Prefer home.php for the essays archive rewrite.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function chad_personal_template_include( $template ) {
	if ( get_query_var( 'chad_essays_archive' ) ) {
		$home = locate_template( 'home.php' );
		if ( $home ) {
			return $home;
		}
	}
	return $template;
}
add_filter( 'template_include', 'chad_personal_template_include' );
