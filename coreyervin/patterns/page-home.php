<?php
/**
 * Title: Portfolio Homepage
 * Slug: frost/page-home
 * Categories: coreyervin-page
 */
?>
<!-- wp:pattern {"slug":"frost/hero-portfolio"} /-->
<!-- wp:pattern {"slug":"frost/career-timeline"} /-->
<!-- wp:pattern {"slug":"frost/projects-grid"} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|x-large","left":"30px","right":"30px"},"margin":{"top":"0px"}},"border":{"top":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--neutral);border-top-width:1px;margin-top:0px;padding-top:var(--wp--preset--spacing--large);padding-right:30px;padding-bottom:var(--wp--preset--spacing--x-large);padding-left:30px">
	<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--small)"><?php echo esc_html__( 'Recent Writing', 'coreyervin' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px"},"blockGap":"5px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:15px;padding-bottom:15px">
				<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontWeight":"500"}},"fontSize":"medium"} /-->
				<!-- wp:post-date {"textColor":"secondary","fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"textColor":"secondary"} -->
			<p class="has-secondary-color has-text-color"><?php echo esc_html__( 'No posts yet. Check back soon!', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->

	<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|small"}}},"fontSize":"small"} -->
	<p class="has-small-font-size" style="margin-top:var(--wp--preset--spacing--small)"><a href="/writing/"><?php echo esc_html__( 'View all posts', 'coreyervin' ); ?> &rarr;</a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
