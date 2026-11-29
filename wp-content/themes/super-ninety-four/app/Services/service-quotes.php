<?php
/**
 * Service quote landings (Figma quote-single-page 2166:165).
 *
 * Hook contract:
 * - Listen: template_redirect (legacy + external redirects), init/admin product seed.
 * - Emit: snf_service_quote_content, snf_service_quote_cta_url, snf_service_quote_order_processed.
 * - CTA: external sister sites for litter/courier. Janitorial Woo product is retired.
 *
 * @package Super_Ninety_Four
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sister-site URLs for services that are no longer WooCommerce products.
 *
 * @return array<string, string>
 */
function snf_get_service_quote_external_urls() {
	return array(
		'litter-pickup-service'                     => 'https://www.litterpickupserviceatsuperninetyfour.com/',
		'professional-line-sitting-courier-service' => 'https://www.xcivcourier.com/',
		'grounds-litter-pickup'                     => 'https://www.litterpickupserviceatsuperninetyfour.com/',
		'line-sitting-service'                      => 'https://www.xcivcourier.com/',
		'courier-service'                           => 'https://www.xcivcourier.com/',
		'professional-line-sitting-service'         => 'https://www.xcivcourier.com/',
	);
}

/**
 * WooCommerce product slugs that still use the quote-single landing.
 *
 * @return string[]
 */
function snf_get_service_quote_product_slugs() {
	return array();
}

/**
 * Retired service product slugs redirected to the home page (no sister site).
 *
 * @return string[]
 */
function snf_get_service_quote_retired_home_slugs() {
	return array(
		'janitorial-cleaning-service',
		'commercial-janitor-cleaning',
	);
}

/**
 * All service quote slugs (Woo + external).
 *
 * @return string[]
 */
function snf_get_service_quote_slugs() {
	return array_values(
		array_unique(
			array_merge(
				array_keys( snf_get_service_quote_external_urls() ),
				snf_get_service_quote_product_slugs()
			)
		)
	);
}

/**
 * Legacy page slug → service quote slug redirects.
 *
 * @return array<string, string>
 */
function snf_get_service_quote_legacy_redirects() {
	return array(
		'grounds-litter-pickup'             => 'litter-pickup-service',
		'line-sitting-service'              => 'professional-line-sitting-courier-service',
		'courier-service'                   => 'professional-line-sitting-courier-service',
		'professional-line-sitting-service' => 'professional-line-sitting-courier-service',
	);
}

/**
 * Whether a post is a service quote product landing.
 *
 * @param int|WP_Post|null $post Post ID or object.
 * @return bool
 */
function snf_is_service_quote_product( $post = null ) {
	$post = get_post( $post );
	if ( ! $post || 'product' !== $post->post_type ) {
		return false;
	}

	return in_array( $post->post_name, snf_get_service_quote_product_slugs(), true );
}

/**
 * Redirect to an absolute URL (allows sister-site hosts).
 *
 * @param string $url  Destination.
 * @param int    $code HTTP status.
 */
function snf_service_quote_redirect( $url, $code = 301 ) {
	$url = esc_url_raw( (string) $url );
	if ( ! $url ) {
		return;
	}

	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( $host ) {
		add_filter(
			'allowed_redirect_hosts',
			static function ( $hosts ) use ( $host ) {
				$hosts[] = $host;
				return array_unique( $hosts );
			}
		);
	}

	wp_safe_redirect( $url, (int) $code );
	exit;
}

/**
 * Permalink / destination for a service quote by slug.
 *
 * @param string $slug Product or service slug.
 * @return string
 */
function snf_get_service_quote_product_url( $slug ) {
	$slug      = sanitize_title( $slug );
	$externals = snf_get_service_quote_external_urls();
	if ( isset( $externals[ $slug ] ) ) {
		return $externals[ $slug ];
	}

	$product = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $product instanceof WP_Post && 'publish' === $product->post_status ) {
		return get_permalink( $product );
	}

	return home_url( '/product/' . $slug . '/' );
}

/**
 * Primary CTA URL for a service quote (external link or ATC → cart/checkout).
 *
 * @param string $slug Product slug.
 * @return string
 */
function snf_get_service_quote_cta_url( $slug ) {
	$slug      = sanitize_title( (string) $slug );
	$externals = snf_get_service_quote_external_urls();
	if ( isset( $externals[ $slug ] ) ) {
		$url = $externals[ $slug ];
	} else {
		$url     = snf_get_service_quote_product_url( $slug );
		$product = get_page_by_path( $slug, OBJECT, 'product' );
		if ( $product instanceof WP_Post && function_exists( 'wc_get_cart_url' ) ) {
			$url = add_query_arg( 'add-to-cart', (int) $product->ID, wc_get_cart_url() );
		}
	}

	/**
	 * Filter service quote primary CTA URL.
	 *
	 * @param string $url  CTA URL.
	 * @param string $slug Product slug.
	 */
	return (string) apply_filters( 'snf_service_quote_cta_url', $url, $slug );
}

/**
 * Quote landing content keyed by product slug.
 *
 * @param string $slug Product slug.
 * @return array<string, mixed>|null
 */
function snf_get_service_quote( $slug = '' ) {
	$slug     = $slug ? sanitize_title( $slug ) : '';
	$img_base = get_template_directory_uri() . '/assets/images/services/';

	$quotes = array(
		'litter-pickup-service' => array(
			'title'            => __( 'Litter Pickup Service', 'super-ninety-four' ),
			'lede'             => __( 'Cleaning up litter around parking lots so properties are clean and professionals or client that come to those offices with a smile.', 'super-ninety-four' ),
			'image'            => $img_base . 'litter-pickup-service-image-2.jpg',
			'can_heading'      => __( 'What Can SUPER NINETY FOUR Do For You?', 'super-ninety-four' ),
			'can_items'        => array(
				__( 'Mapped walk routes for parks, lots, and tenant frontage', 'super-ninety-four' ),
				__( 'Bagged debris removed before peak guest hours', 'super-ninety-four' ),
				__( 'Bar-tenant curb lines kept camera-ready', 'super-ninety-four' ),
				__( 'Photo log of cleared zones after each visit', 'super-ninety-four' ),
				__( 'One invoice lane for multi-site property managers', 'super-ninety-four' ),
			),
			'cannot_heading'   => __( 'What SUPER NINETY FOUR Can Not Do For You?', 'super-ninety-four' ),
			'cannot_items'     => array(
				__( 'Interior suite or restroom janitorial cleaning', 'super-ninety-four' ),
				__( 'Landscaping, mowing, or hardscape repair', 'super-ninety-four' ),
				__( 'Hazardous or regulated waste removal', 'super-ninety-four' ),
				__( 'Same-hour emergency sweeps outside booked windows', 'super-ninety-four' ),
				__( 'Unofficial cash work without a documented route', 'super-ninety-four' ),
			),
			'pricing_heading'  => __( 'Service Pricing Is', 'super-ninety-four' ),
			'plan_title'       => __( '4X/Weekly Overnight (Sun-Wed)', 'super-ninety-four' ),
			'price'            => '$400.00/mo',
			'card_description' => __( 'Exterior litter pickup on a fixed overnight route for business-park grounds and bar-tenant frontage — bagged, logged, and cleared to a photographed standard.', 'super-ninety-four' ),
			'cta_label'        => __( 'Get Quote Now', 'super-ninety-four' ),
			'cta_url'          => snf_get_service_quote_cta_url( 'litter-pickup-service' ),
		),
		'professional-line-sitting-courier-service' => array(
			'title'            => __( 'Professional Line Sitting & Courier Service', 'super-ninety-four' ),
			'lede'             => __( 'Trained sitters and discreet couriers hold your place and move consumer goods so principals reclaim the hours without losing the drop, release, or handoff window.', 'super-ninety-four' ),
			'image'            => $img_base . 'lifestyle-service-image-1.jpg',
			'can_heading'      => __( 'What Can SUPER NINETY FOUR Do For You?', 'super-ninety-four' ),
			'can_items'        => array(
				__( 'On-site presence through the full queue window', 'super-ninety-four' ),
				__( 'Live status pings before your handover', 'super-ninety-four' ),
				__( 'Rules-aware holding for retail and release events', 'super-ninety-four' ),
				__( 'Pickup and delivery across mapped club corridors', 'super-ninety-four' ),
				__( 'Receipt photo log when goods change hands', 'super-ninety-four' ),
			),
			'cannot_heading'   => __( 'What SUPER NINETY FOUR Can Not Do For You?', 'super-ninety-four' ),
			'cannot_items'     => array(
				__( 'Guarantee stock if the retailer sells out before you arrive', 'super-ninety-four' ),
				__( 'Break posted venue or retailer queue rules', 'super-ninety-four' ),
				__( 'Transport illegal, hazardous, or restricted goods', 'super-ninety-four' ),
				__( 'Overnight holding without a booked request', 'super-ninety-four' ),
				__( 'Proxy identity fraud or ticket scalping', 'super-ninety-four' ),
			),
			'pricing_heading'  => __( 'Service Pricing Is', 'super-ninety-four' ),
			'plan_title'       => __( 'On-Demand Line & Courier Window', 'super-ninety-four' ),
			'price'            => '$400.00/mo',
			'card_description' => __( 'Line sitting and courier runs for consumer-goods drops: we hold your place, ping status, and hand off with a photographed receipt — one request, one outcome.', 'super-ninety-four' ),
			'cta_label'        => __( 'Get Quote Now', 'super-ninety-four' ),
			'cta_url'          => snf_get_service_quote_cta_url( 'professional-line-sitting-courier-service' ),
		),
	);

	/**
	 * Filter service quote landing content.
	 *
	 * @param array $quotes Quote definitions keyed by product slug.
	 */
	$quotes = apply_filters( 'snf_service_quote_content', $quotes );

	if ( $slug && isset( $quotes[ $slug ] ) ) {
		return $quotes[ $slug ];
	}

	return null;
}

/**
 * Delete obsolete service inquiry scaffolding pages (products are kept).
 */
function snf_delete_service_inquiry_scaffolding_pages() {
	if ( get_option( 'snf_service_quote_scaffold_cleaned_v1' ) ) {
		return;
	}

	$slugs = array(
		'grounds-litter-pickup',
		'line-sitting-service',
		'courier-service',
		'commercial-janitor-cleaning',
		'service-inquiries',
		'parking-lot-commercial-grounds-cleaning',
		'professional-line-sitting-service',
		'commercial-janitorial-cleaning-consulting',
	);

	foreach ( $slugs as $slug ) {
		foreach ( array( 'page', 'event', 'post' ) as $post_type ) {
			$legacy = get_page_by_path( $slug, OBJECT, $post_type );
			if ( $legacy instanceof WP_Post && 'product' !== $legacy->post_type ) {
				wp_delete_post( $legacy->ID, true );
			}
		}
	}

	update_option( 'snf_service_quote_scaffold_cleaned_v1', 1, false );
}
add_action( 'after_switch_theme', 'snf_delete_service_inquiry_scaffolding_pages' );
add_action( 'admin_init', 'snf_delete_service_inquiry_scaffolding_pages', 32 );

/**
 * Redirect retired service product URLs and legacy pages to sister sites / remaining products.
 */
function snf_redirect_legacy_service_quote_pages() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}

	$request_path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
	if ( ! $request_path ) {
		return;
	}

	$externals = snf_get_service_quote_external_urls();
	foreach ( $externals as $slug => $external_url ) {
		if ( preg_match( '#/product/' . preg_quote( $slug, '#' ) . '/?$#', $request_path ) ) {
			snf_service_quote_redirect( $external_url, 301 );
		}
	}

	foreach ( snf_get_service_quote_retired_home_slugs() as $slug ) {
		if (
			preg_match( '#/product/' . preg_quote( $slug, '#' ) . '/?$#', $request_path )
			|| preg_match( '#/' . preg_quote( $slug, '#' ) . '/?$#', $request_path )
		) {
			snf_service_quote_redirect( home_url( '/' ), 301 );
		}
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		return;
	}

	foreach ( snf_get_service_quote_legacy_redirects() as $legacy_slug => $product_slug ) {
		if ( preg_match( '#/' . preg_quote( $legacy_slug, '#' ) . '/?$#', $request_path ) ) {
			snf_service_quote_redirect( snf_get_service_quote_product_url( $product_slug ), 301 );
		}
	}
}
add_action( 'template_redirect', 'snf_redirect_legacy_service_quote_pages', 16 );

/**
 * Numeric catalog price for a service quote (from quote price string).
 *
 * @param array<string, mixed> $quote Quote definition.
 * @return string
 */
function snf_get_service_quote_catalog_price( $quote ) {
	$raw = isset( $quote['price'] ) ? (string) $quote['price'] : '400';
	if ( preg_match( '/(\d+(?:\.\d+)?)/', $raw, $m ) ) {
		return $m[1];
	}

	return '400';
}

/**
 * Ensure a single service quote WooCommerce product exists and is categorized.
 *
 * @param string $slug Product slug.
 * @return int Product ID or 0.
 */
function snf_ensure_service_quote_product( $slug ) {
	$slug = sanitize_title( (string) $slug );
	if ( '' === $slug || ! in_array( $slug, snf_get_service_quote_product_slugs(), true ) ) {
		return 0;
	}

	$quote = snf_get_service_quote( $slug );
	if ( ! $quote ) {
		return 0;
	}

	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $post instanceof WP_Post ) {
		$product_id = (int) $post->ID;
		if ( 'publish' !== $post->post_status ) {
			wp_update_post(
				array(
					'ID'          => $product_id,
					'post_status' => 'publish',
				)
			);
		}
	} else {
		$product_id = wp_insert_post(
			array(
				'post_title'   => $quote['title'],
				'post_name'    => $slug,
				'post_content' => $quote['card_description'],
				'post_excerpt' => $quote['lede'],
				'post_status'  => 'publish',
				'post_type'    => 'product',
			),
			true
		);

		if ( is_wp_error( $product_id ) || ! $product_id ) {
			return 0;
		}

		$product_id = (int) $product_id;
		$price      = snf_get_service_quote_catalog_price( $quote );

		wp_set_object_terms( $product_id, 'simple', 'product_type' );
		update_post_meta( $product_id, '_virtual', 'yes' );
		update_post_meta( $product_id, '_sold_individually', 'yes' );
		update_post_meta( $product_id, '_manage_stock', 'no' );
		update_post_meta( $product_id, '_price', $price );
		update_post_meta( $product_id, '_regular_price', $price );
		update_post_meta( $product_id, '_catalog_visibility', 'visible' );
	}

	if ( taxonomy_exists( 'product_cat' ) && term_exists( 'services', 'product_cat' ) ) {
		wp_set_object_terms( $product_id, 'services', 'product_cat', true );
	}

	if ( ! has_post_thumbnail( $product_id ) && function_exists( 'snf_attach_theme_service_image' ) ) {
		$image_map = function_exists( 'snf_get_default_service_product_images' )
			? snf_get_default_service_product_images()
			: array();
		$filename  = isset( $image_map[ $slug ] ) ? $image_map[ $slug ] : '';
		if ( $filename ) {
			snf_attach_theme_service_image( $product_id, $filename );
		}
	}

	return $product_id;
}

/**
 * Remove retired service Woo products (litter/courier → sister sites; janitorial removed).
 */
function snf_retire_external_service_quote_products() {
	if ( get_option( 'snf_retired_service_quote_products_v4' ) ) {
		return;
	}

	$retire = array(
		'litter-pickup-service',
		'professional-line-sitting-courier-service',
		'janitorial-cleaning-service',
		'grounds-litter-pickup',
		'line-sitting-service',
		'courier-service',
		'professional-line-sitting-service',
		'commercial-janitor-cleaning',
		'service-inquiries',
		'parking-lot-commercial-grounds-cleaning',
		'commercial-janitorial-cleaning-consulting',
	);

	foreach ( $retire as $slug ) {
		foreach ( array( 'product', 'page', 'event', 'post' ) as $post_type ) {
			$post = get_page_by_path( $slug, OBJECT, $post_type );
			if ( $post instanceof WP_Post ) {
				wp_delete_post( (int) $post->ID, true );
			}
		}
	}

	update_option( 'snf_retired_service_quote_products_v4', 1, false );
}
add_action( 'after_switch_theme', 'snf_retire_external_service_quote_products' );
add_action( 'admin_init', 'snf_retire_external_service_quote_products', 32 );
add_action( 'init', 'snf_retire_external_service_quote_products', 32 );

/**
 * Ensure remaining service quote Woo products exist.
 */
function snf_ensure_service_quote_products() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	if ( function_exists( 'snf_ensure_serp_product_categories' ) ) {
		snf_ensure_serp_product_categories();
	}

	foreach ( snf_get_service_quote_product_slugs() as $slug ) {
		snf_ensure_service_quote_product( $slug );
	}
}
add_action( 'after_switch_theme', 'snf_ensure_service_quote_products' );
add_action( 'admin_init', 'snf_ensure_service_quote_products', 33 );
add_action( 'init', 'snf_ensure_service_quote_products', 60 );

/**
 * Back-compat alias for the previous single-product ensure.
 */
function snf_ensure_line_sitting_courier_quote_product() {
	snf_ensure_service_quote_products();
}

/**
 * Emit when a paid order includes a service quote product.
 *
 * @param int $order_id Order ID.
 */
function snf_service_quote_process_order( $order_id ) {
	if ( ! function_exists( 'wc_get_order' ) ) {
		return;
	}

	$order_id = (int) $order_id;
	$order    = wc_get_order( $order_id );
	if ( ! $order || 'yes' === $order->get_meta( '_snf_service_quote_processed' ) ) {
		return;
	}

	$slugs = snf_get_service_quote_product_slugs();
	$matched = array();

	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		if ( ! $product ) {
			continue;
		}
		$slug = $product->get_slug();
		if ( in_array( $slug, $slugs, true ) ) {
			$matched[] = $slug;
		}
	}

	if ( ! $matched ) {
		return;
	}

	$order->update_meta_data( '_snf_service_quote_processed', 'yes' );
	$order->update_meta_data( '_snf_service_quote_slugs', array_values( array_unique( $matched ) ) );
	$order->save();

	/**
	 * Fires when a WooCommerce order containing service quote products is paid/processing.
	 *
	 * @param int      $order_id Order ID.
	 * @param WC_Order $order    Order.
	 * @param string[] $matched  Matched product slugs.
	 */
	do_action( 'snf_service_quote_order_processed', $order_id, $order, $matched );
}
add_action( 'woocommerce_order_status_completed', 'snf_service_quote_process_order', 30 );
add_action( 'woocommerce_order_status_processing', 'snf_service_quote_process_order', 30 );
add_action( 'woocommerce_payment_complete', 'snf_service_quote_process_order', 30 );
