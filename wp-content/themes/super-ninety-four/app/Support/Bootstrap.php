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
		'fse.php',
		'editor.php',
		'blocks.php',
		'home.php',
		'newsletter.php',
		'theme-menus.php',
		'performance.php',
		'archive-retirement.php',
		'schema.php',
		'seo-meta.php',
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
