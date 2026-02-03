<?php
/**
 * Title: Hobby Section
 * Slug: frost/hobby-section
 * Categories: featured
 */
?>
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|medium"},"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="padding-top:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium)">
	<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
		<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"5px"}}} -->
		<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri() ) . '/assets/images/sample_1200x1200.jpg'; ?>" alt="<?php echo esc_attr__( 'Hobby image', 'coreyervin' ); ?>" style="border-radius:5px"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
		<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
		<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( '[Hobby Name]', 'coreyervin' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
		<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( '[Tagline]', 'coreyervin' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
		<p style="margin-top:15px"><?php echo esc_html__( '[Description of your hobby and what it means to you. Share some favorite memories or experiences.]', 'coreyervin' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
