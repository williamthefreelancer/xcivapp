<?php
/**
 * Retire public archive listing surfaces.
 *
 * Redirects CPT archives, Woo shop/taxonomy catalogs, generic WP archives,
 * and the Expo marketplace page to curated hubs. Singles, cart, checkout,
 * and My Account stay available.
 *
 * @package SuperNinetyFour
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Destination for a retired archive kind.
 *
 * @param string $kind events|shop|media|expo|default.
 * @return string
 */
function snf_get_archive_retirement_destination( $kind = 'default' ) {
	unset( $kind );
	// Home-only mode: every retired archive lands on the front page.
	return home_url( '/' );
}

/**
 * Whether the current request is a retired archive surface.
 *
 * @return string|false Destination kind, or false when not retiring.
 */
function snf_get_retired_archive_kind() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return false;
	}

	// Never retire commerce or singular destinations.
	if ( is_singular() ) {
		return false;
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return false;
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return false;
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return false;
	}

	if ( function_exists( 'snf_is_expo_marketplace_page' ) && snf_is_expo_marketplace_page() ) {
		return 'expo';
	}

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return 'shop';
	}
	if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		return 'shop';
	}

	if ( is_post_type_archive( 'event' ) ) {
		return 'events';
	}

	if ( is_post_type_archive( array( 'snf_video', 'snf_audio' ) ) ) {
		return 'media';
	}

	// Blog / generic WP archives (not the static front page).
	if ( is_home() && ! is_front_page() ) {
		return 'default';
	}
	if ( is_category() || is_tag() || is_tax() || is_author() || is_date() || is_post_type_archive() ) {
		return 'default';
	}

	return false;
}

/**
 * Redirect retired archive URLs to curated hubs.
 */
function snf_redirect_retired_archives() {
	$kind = snf_get_retired_archive_kind();
	if ( ! $kind ) {
		return;
	}

	$dest = snf_get_archive_retirement_destination( $kind );
	if ( ! $dest ) {
		return;
	}

	// Preserve text search when present.
	$q = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( '' === $q && isset( $_GET['s'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$q = sanitize_text_field( wp_unslash( $_GET['s'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	if ( '' !== $q ) {
		$dest = add_query_arg( 'q', $q, $dest );
	}

	wp_safe_redirect( $dest, 301 );
	exit;
}
add_action( 'template_redirect', 'snf_redirect_retired_archives', 6 );
