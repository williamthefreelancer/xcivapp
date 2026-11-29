<?php
/**
 * Theme bootstrap — loads procedural services and Support classes.
 *
 * @package SuperNinetyFour
 */

namespace SNF\Support;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Bootstrap {
	/**
	 * Service modules formerly under inc/ (procedural, behavior-preserving).
	 *
	 * @var string[]
	 */
	private static $services = array(
		'account-hub.php',
		'fse.php',
		'editor.php',
		'blocks.php',
		'memberships.php',
		'dashboard-shell.php',
		'dashboard-panels.php',
		'buddypress-profile.php',
		'access-control.php',
		'plugin-integrations.php',
		'messages.php',
		'community.php',
		'b2b-marketplace.php',
		'reciprocal.php',
		'membership-subscriptions.php',
		'supabase-payments.php',
		'stripe.php',
		'home.php',
		'contact.php',
		'events.php',
		'archive-retirement.php',
		'gathering-thankyou.php',
		'ticket-commerce.php',
		'funnels.php',
		'media-library.php',
		'admin-dashboard.php',
		'expo-marketplace.php',
		'lead-rider.php',
		'woocommerce-serp.php',
		'woocommerce-fse.php',
		'woocommerce-endpoints.php',
		'service-quotes.php',
		'schema.php',
		'performance.php',
		'theme-menus.php',
		'x-ads-pixel.php',
		'seo-meta.php',
		'newsletter.php',
		'x-daily-post.php',
		'nuxt-bridge.php',
		'rest-dashboard.php',
		'rest-content.php',
	);

	/**
	 * Boot theme services and assets.
	 */
	public static function init(): void {
		// Ensure shared Support helpers resolve before procedural services.
		class_exists( Scheduling::class );

		$services_dir = get_template_directory() . '/app/Services/';
		foreach ( self::$services as $file ) {
			$path = $services_dir . $file;
			if ( file_exists( $path ) ) {
				require_once $path;
			}
		}

		Assets::register();
	}
}
