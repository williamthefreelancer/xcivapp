<?php
/**
 * One-shot: keep only the Home page; delete every other page.
 *
 * Usage:
 *   wp eval-file wp-content/themes/super-ninety-four/bin/snf-home-only-pages.php
 *   php -d display_errors=1 wp-content/themes/super-ninety-four/bin/snf-home-only-pages.php
 */

$wp_load = dirname( __DIR__, 4 ) . '/wp-load.php';
if ( ! defined( 'ABSPATH' ) ) {
	if ( ! is_readable( $wp_load ) ) {
		fwrite( STDERR, "Cannot find wp-load.php at {$wp_load}\n" );
		exit( 1 );
	}
	require_once $wp_load;
}

delete_option( 'snf_home_only_pages_v1' );
delete_option( 'snf_obsolete_pages_cleaned' );
delete_option( 'snf_theme_menus_version' );

if ( function_exists( 'snf_ensure_site_pages' ) ) {
	snf_ensure_site_pages();
}

if ( function_exists( 'snf_ensure_theme_menus' ) ) {
	snf_ensure_theme_menus();
}

$pages = get_posts(
	array(
		'post_type'      => 'page',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);

echo "Remaining pages:\n";
foreach ( $pages as $page ) {
	echo '- ' . $page->post_name . ' (id=' . (int) $page->ID . ', status=' . $page->post_status . ")\n";
}
echo 'front=' . (int) get_option( 'page_on_front' ) . ' show_on_front=' . get_option( 'show_on_front' ) . "\n";
