<?php
/**
 * Front page — marketing one-pager (matches Nuxt home).
 */
get_header();

$home       = function_exists( 'snf_get_home_content' ) ? snf_get_home_content() : array();
$hero       = function_exists( 'snf_get_home_hero' ) ? snf_get_home_hero() : array();
$society    = isset( $home['society'] ) ? $home['society'] : array();
$help       = isset( $home['help'] ) ? $home['help'] : array();
$audience   = isset( $home['audience'] ) ? $home['audience'] : array();
$for        = isset( $audience['for'] ) ? $audience['for'] : array();
$not_for    = isset( $audience['not_for'] ) ? $audience['not_for'] : array();
$newsletter = isset( $home['newsletter'] ) ? $home['newsletter'] : array();
$closing    = isset( $home['closing'] ) ? $home['closing'] : array();

$newsletter_status = isset( $_GET['snf_newsletter'] ) ? sanitize_key( wp_unslash( $_GET['snf_newsletter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$newsletter_youtube = isset( $newsletter['youtubeUrl'] )
	? (string) $newsletter['youtubeUrl']
	: ( function_exists( 'snf_newsletter_youtube_url' ) ? snf_newsletter_youtube_url() : 'https://www.youtube.com/@williamslist' );

$brand_name  = isset( $hero['brand'] ) ? (string) $hero['brand'] : __( 'SUPER NINETY FOUR', 'super-ninety-four' );
$hero_title  = isset( $hero['title'] ) ? (string) $hero['title'] : $brand_name;
$hero_lead   = isset( $hero['titleLead'] ) ? (string) $hero['titleLead'] : '';
$hero_focus  = isset( $hero['titleFocus'] ) ? (string) $hero['titleFocus'] : '';
$hero_lede   = isset( $hero['lede'] ) ? (string) $hero['lede'] : '';
$hero_image  = isset( $hero['image'] ) ? (string) $hero['image'] : '';

$admission_url   = 'https://xcivsocial.com';
$admission_label = __( 'Start your admission', 'super-ninety-four' );

$closing_title = isset( $closing['title'] ) ? (string) $closing['title'] : __( 'Clear the bar — or don’t', 'super-ninety-four' );
$closing_lede  = isset( $closing['lede'] ) ? (string) $closing['lede'] : __( 'Apply if you’re already probable.', 'super-ninety-four' );
?>
<main class="snf-home" data-figma-ready="true">
	<div id="top" class="snf-home-top-anchor" aria-hidden="true"></div>

	<section class="snf-hero snf-hero--home" aria-label="<?php echo esc_attr( $hero_title ); ?>">
		<?php if ( $hero_image ) : ?>
			<img
				class="snf-hero__media"
				src="<?php echo esc_url( $hero_image ); ?>"
				alt=""
				aria-hidden="true"
				decoding="async"
				fetchpriority="high"
			>
		<?php endif; ?>
		<div class="snf-hero__veil" aria-hidden="true"></div>
		<div class="snf-frame snf-hero__inner">
			<?php if ( $hero_lead && $hero_focus ) : ?>
				<h1 class="snf-hero__title snf-hero__title--statement snf-display">
					<span class="snf-hero__title-lead"><?php echo esc_html( $hero_lead ); ?></span>
					<span class="snf-hero__title-focus"><?php echo esc_html( $hero_focus ); ?></span>
				</h1>
			<?php else : ?>
				<h1 class="snf-hero__title snf-hero__title--statement snf-display"><?php echo esc_html( $hero_title ); ?></h1>
			<?php endif; ?>

			<?php if ( $hero_lede ) : ?>
				<p class="snf-hero__lede"><?php echo esc_html( $hero_lede ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! empty( $help['cards'] ) && is_array( $help['cards'] ) ) : ?>
		<section id="help" class="snf-section snf-frame snf-home-reveal" aria-labelledby="snf-home-help-heading">
			<header class="snf-home-section__header snf-home-section__header--center">
				<h2 id="snf-home-help-heading" class="snf-home-section__title">
					<?php echo esc_html( isset( $help['title'] ) ? $help['title'] : __( 'How Can Super Ninety Four Help You: XCIV Social', 'super-ninety-four' ) ); ?>
				</h2>
				<?php if ( ! empty( $help['lede'] ) ) : ?>
					<p class="snf-home-section__lede"><?php echo esc_html( $help['lede'] ); ?></p>
				<?php endif; ?>
			</header>
			<div class="snf-home-overlay-grid">
				<?php foreach ( $help['cards'] as $card ) : ?>
					<?php
					$card_url   = isset( $card['url'] ) ? (string) $card['url'] : $admission_url;
					$card_href  = function_exists( 'snf_home_resolve_href' ) ? snf_home_resolve_href( $card_url ) : $card_url;
					$card_title = isset( $card['title'] ) ? (string) $card['title'] : '';
					$card_body  = isset( $card['body'] ) ? (string) $card['body'] : ( isset( $card['meta'] ) ? (string) $card['meta'] : '' );
					$card_cta   = isset( $card['cta'] ) ? (string) $card['cta'] : __( 'Open XCIV Social', 'super-ninety-four' );
					$card_image = isset( $card['image'] ) ? (string) $card['image'] : '';
					$is_external = (bool) preg_match( '#^https?://#i', $card_href );
					?>
					<a
						class="snf-home-overlay-card"
						href="<?php echo esc_url( $card_href ); ?>"
						<?php echo $is_external ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>
					>
						<?php if ( $card_image ) : ?>
							<img
								class="snf-home-overlay-card__img"
								src="<?php echo esc_url( $card_image ); ?>"
								alt="<?php echo esc_attr( $card_title ); ?>"
								loading="lazy"
								decoding="async"
							>
						<?php endif; ?>
						<span class="snf-home-overlay-card__veil" aria-hidden="true"></span>
						<span class="snf-home-overlay-card__copy">
							<span class="snf-home-overlay-card__title"><?php echo esc_html( $card_title ); ?></span>
							<?php if ( $card_body ) : ?>
								<span class="snf-home-overlay-card__body"><?php echo esc_html( $card_body ); ?></span>
							<?php endif; ?>
							<span class="snf-home-overlay-card__cta"><?php echo esc_html( $card_cta ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $society ) : ?>
		<section id="society" class="snf-section snf-frame snf-home-reveal" aria-labelledby="snf-home-society-heading">
			<header class="snf-home-section__header snf-home-section__header--center">
				<h2 id="snf-home-society-heading" class="snf-home-section__title"><?php echo esc_html( $society['title'] ); ?></h2>
				<?php if ( ! empty( $society['lede'] ) ) : ?>
					<p class="snf-home-section__lede"><?php echo esc_html( $society['lede'] ); ?></p>
				<?php endif; ?>
			</header>
			<?php if ( ! empty( $society['points'] ) && is_array( $society['points'] ) ) : ?>
				<ul class="snf-home-society__points">
					<?php foreach ( $society['points'] as $point ) : ?>
						<li class="snf-home-society__point"><?php echo esc_html( $point ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<section id="fit" class="snf-section snf-frame snf-home-reveal" aria-label="<?php esc_attr_e( 'Audience', 'super-ninety-four' ); ?>">
		<div class="snf-home-audience">
			<?php if ( ! empty( $for['cards'] ) ) : ?>
				<div>
					<h2 class="snf-home-section__title snf-home-audience__heading"><?php echo esc_html( $for['title'] ); ?></h2>
					<div class="snf-home-audience__cards">
						<?php foreach ( $for['cards'] as $card ) : ?>
							<article class="snf-home-audience__card">
								<h3 class="snf-home-audience__card-title"><?php echo esc_html( $card['title'] ); ?></h3>
								<p class="snf-home-audience__card-body"><?php echo esc_html( $card['body'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $not_for['cards'] ) ) : ?>
				<div>
					<h2 class="snf-home-section__title snf-home-audience__heading"><?php echo esc_html( $not_for['title'] ); ?></h2>
					<div class="snf-home-accordion">
						<?php foreach ( $not_for['cards'] as $card ) : ?>
							<details class="snf-home-accordion__item">
								<summary class="snf-home-accordion__summary"><?php echo esc_html( $card['title'] ); ?></summary>
								<p class="snf-home-accordion__body"><?php echo esc_html( $card['body'] ); ?></p>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section id="newsletter" class="snf-section snf-frame snf-home-reveal" aria-labelledby="snf-home-newsletter-heading">
		<div class="snf-home-newsletter">
			<header class="snf-home-newsletter__header">
				<h2 id="snf-home-newsletter-heading" class="snf-home-section__title">
					<?php echo esc_html( isset( $newsletter['title'] ) ? $newsletter['title'] : __( 'The Zircoria Cryon Waiting List', 'super-ninety-four' ) ); ?>
				</h2>
				<?php if ( ! empty( $newsletter['lede'] ) ) : ?>
					<p class="snf-home-section__lede"><?php echo esc_html( $newsletter['lede'] ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( ! empty( $newsletter['benefits'] ) && is_array( $newsletter['benefits'] ) ) : ?>
				<ul class="snf-home-newsletter__benefits">
					<?php foreach ( $newsletter['benefits'] as $benefit ) : ?>
						<li><?php echo esc_html( $benefit ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( 'error' === $newsletter_status ) : ?>
				<p class="snf-home-newsletter__flash snf-home-newsletter__flash--err" role="alert">
					<?php esc_html_e( 'Please check your email address and try again.', 'super-ninety-four' ); ?>
				</p>
			<?php endif; ?>

			<form class="snf-home-newsletter__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="snf_newsletter_subscribe">
				<?php wp_nonce_field( 'snf_newsletter_subscribe', 'snf_newsletter_nonce' ); ?>
				<div class="snf-home-newsletter__honeypot" aria-hidden="true">
					<label>
						<span><?php esc_html_e( 'Website', 'super-ninety-four' ); ?></span>
						<input type="text" name="snf_newsletter_website" tabindex="-1" autocomplete="off">
					</label>
				</div>
				<div class="snf-home-newsletter__fields">
					<label class="snf-home-newsletter__field">
						<span><?php esc_html_e( 'Email', 'super-ninety-four' ); ?></span>
						<input type="email" name="snf_newsletter_email" autocomplete="email" required placeholder="<?php esc_attr_e( 'you@example.com', 'super-ninety-four' ); ?>">
					</label>
					<label class="snf-home-newsletter__field">
						<span><?php esc_html_e( 'Phone number', 'super-ninety-four' ); ?></span>
						<input type="tel" name="snf_newsletter_phone" autocomplete="tel" required placeholder="<?php esc_attr_e( '(555) 000-0000', 'super-ninety-four' ); ?>">
					</label>
				</div>
				<div class="snf-home-newsletter__actions">
					<button class="snf-home-btn snf-home-btn--primary" type="submit">
						<?php esc_html_e( 'Subscribe', 'super-ninety-four' ); ?>
					</button>
					<?php if ( $newsletter_youtube ) : ?>
						<a class="snf-home-btn snf-home-btn--outline" href="<?php echo esc_url( $newsletter_youtube ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Watch on YouTube', 'super-ninety-four' ); ?>
						</a>
					<?php endif; ?>
				</div>
				<p class="snf-home-newsletter__privacy">
					<?php esc_html_e( 'Live video and audio links stay private — SureContact sends them after you join. Unsubscribe any time.', 'super-ninety-four' ); ?>
				</p>
			</form>
		</div>
	</section>

	<section id="apply-again" class="snf-section snf-frame snf-home-reveal" aria-labelledby="snf-home-closing-heading">
		<div class="snf-home-closing">
			<h2 id="snf-home-closing-heading" class="snf-home-section__title"><?php echo esc_html( $closing_title ); ?></h2>
			<p class="snf-home-section__lede snf-home-closing__lede">
				<?php echo esc_html( $closing_lede ); ?>
			</p>
			<div class="snf-home-closing__actions">
				<a class="snf-home-btn snf-home-btn--primary" href="<?php echo esc_url( $admission_url ); ?>">
					<?php echo esc_html( $admission_label ); ?>
				</a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
