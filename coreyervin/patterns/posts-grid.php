<?php
/**
 * Title: Blog posts list.
 * Slug: frost/posts-grid
 * Categories: posts
 * Block Types: core/query
 */
?>
<!-- wp:query {"queryId":0,"query":{"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
		<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:25px;padding-bottom:25px">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontWeight":"500"}},"fontSize":"large"} /-->
				<!-- wp:post-date {"textColor":"secondary","fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:post-terms {"term":"category","textColor":"secondary","fontSize":"x-small"} /-->
			<!-- wp:post-excerpt {"moreText":"","excerptLength":30,"style":{"spacing":{"margin":{"top":"10px"}}},"fontSize":"small"} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph {"textColor":"secondary"} -->
		<p class="has-secondary-color has-text-color"><?php echo esc_html__( 'No posts found.', 'coreyervin' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|medium"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--medium)">
		<!-- wp:query-pagination-previous {"fontSize":"small"} /-->
		<!-- wp:query-pagination-next {"fontSize":"small"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:query -->
