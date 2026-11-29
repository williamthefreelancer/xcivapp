<?php
/**
 * Fallback template.
 */
get_header();
?>
<main class="snf-home">
	<section class="snf-hero" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<div class="snf-container snf-hero__container">
			<h1 class="snf-hero__brand snf-display"><?php bloginfo( 'name' ); ?></h1>
		</div>
	</section>
</main>
<?php
get_footer();