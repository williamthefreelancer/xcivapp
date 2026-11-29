<?php
/**
 * Site header chrome (nav + account). Used by classic header.php and FSE snf/site-header.
 *
 * @package Super_Ninety_Four
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$snf_primary_items = snf_primary_menu_items();
$snf_logged_in     = is_user_logged_in();
?>
<header class="snf-header snf-header--with-nav<?php echo $snf_logged_in ? ' snf-header--member' : ' snf-header--guest'; ?>">
	<div class="snf-container snf-header__container">
		<div class="snf-header__brand">
			<a class="snf-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img
					src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/logo-white.svg' ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					width="209"
					height="20"
					decoding="async"
					fetchpriority="high"
				>
			</a>
			<?php snf_render_product_switcher(); ?>
		</div>

		<nav class="snf-primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'super-ninety-four' ); ?>">
			<button
				class="snf-primary-nav__toggle"
				type="button"
				aria-expanded="false"
				aria-controls="snf-primary-nav-panel"
			>
				<span class="snf-primary-nav__toggle-label"><?php esc_html_e( 'Menu', 'super-ninety-four' ); ?></span>
				<span class="snf-primary-nav__toggle-bars" aria-hidden="true"></span>
			</button>

			<div id="snf-primary-nav-panel" class="snf-primary-nav__panel">
				<ul class="snf-primary-nav__list">
					<?php foreach ( $snf_primary_items as $item ) : ?>
							<?php
							$type     = isset( $item['type'] ) ? $item['type'] : 'link';
							$label    = isset( $item['label'] ) ? $item['label'] : '';
							$url      = isset( $item['url'] ) ? $item['url'] : '#';
							$current  = ! empty( $item['current'] );
							$children = ! empty( $item['children'] ) && is_array( $item['children'] ) ? $item['children'] : array();
							$item_class = 'snf-primary-nav__item';
							if ( 'dropdown' === $type ) {
								$item_class .= ' snf-primary-nav__item--dropdown';
							}
							if ( $current ) {
								$item_class .= ' is-current';
							}
							?>
							<?php if ( 'dropdown' === $type ) : ?>
								<li class="<?php echo esc_attr( $item_class ); ?>">
									<button
										class="snf-primary-nav__trigger"
										type="button"
										aria-expanded="false"
										aria-haspopup="true"
										<?php echo $current ? ' aria-current="true"' : ''; ?>
									>
										<span><?php echo esc_html( $label ); ?></span>
										<svg class="snf-primary-nav__chevron" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true">
											<path d="M2.5 4.25 6 7.75l3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
										</svg>
									</button>
									<div class="snf-primary-nav__dropdown" hidden>
										<ul class="snf-primary-nav__sublist" role="list">
											<?php foreach ( $children as $child ) : ?>
												<?php
												$child_type    = isset( $child['type'] ) ? $child['type'] : 'link';
												$child_label   = isset( $child['label'] ) ? $child['label'] : '';
												$child_url     = isset( $child['url'] ) ? $child['url'] : '#';
												$child_current = ! empty( $child['current'] );
												?>
												<?php if ( 'heading' === $child_type ) : ?>
													<li class="snf-primary-nav__subitem snf-primary-nav__subitem--heading<?php echo $child_current ? ' is-current' : ''; ?>">
														<a class="snf-primary-nav__heading" href="<?php echo esc_url( $child_url ); ?>"<?php echo $child_current ? ' aria-current="page"' : ''; ?>>
															<?php echo esc_html( $child_label ); ?>
														</a>
													</li>
												<?php else : ?>
													<li class="snf-primary-nav__subitem<?php echo $child_current ? ' is-current' : ''; ?>">
														<a class="snf-primary-nav__sublink" href="<?php echo esc_url( $child_url ); ?>"<?php echo $child_current ? ' aria-current="page"' : ''; ?>>
															<?php echo esc_html( $child_label ); ?>
														</a>
													</li>
												<?php endif; ?>
											<?php endforeach; ?>
										</ul>
									</div>
								</li>
							<?php else : ?>
								<li class="<?php echo esc_attr( $item_class ); ?>">
									<a class="snf-primary-nav__link" href="<?php echo esc_url( $url ); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>>
										<?php echo esc_html( $label ); ?>
									</a>
								</li>
							<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>
		</nav>

		<div class="snf-header__actions">
			<div class="snf-header__meta">
				<a class="snf-header__phone" href="tel:9804619980">980-461-9980</a>
			</div>
			<?php if ( ! $snf_logged_in ) : ?>
				<a class="snf-header__apply" href="<?php echo esc_url( function_exists( 'snf_get_apply_landing_url' ) ? snf_get_apply_landing_url() : snf_get_page_url( 'apply' ) ); ?>">
					<?php esc_html_e( 'Apply', 'super-ninety-four' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>
