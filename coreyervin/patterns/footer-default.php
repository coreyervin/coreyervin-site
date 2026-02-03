<?php
/**
 * Title: Footer with text, links.
 * Slug: frost/footer-default
 * Categories: footer
 * Block Types: core/template-part/footer
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"20px","bottom":"20px","left":"30px","right":"30px"},"margin":{"top":"0px"}}},"layout":{"type":"constrained"},"fontSize":"small"} -->
<div class="wp-block-group alignfull has-small-font-size" style="margin-top:0px;padding-top:20px;padding-right:30px;padding-bottom:20px;padding-left:30px">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","allowOrientation":false,"justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"textColor":"secondary"} -->
		<p class="has-secondary-color has-text-color">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Corey Ervin</p>
		<!-- /wp:paragraph -->
		<!-- wp:social-links {"iconColor":"contrast","iconColorValue":"#1A1A1A","size":"has-small-icon-size","style":{"spacing":{"blockGap":{"left":"20px"}}},"className":"is-style-logos-only"} -->
		<ul class="wp-block-social-links has-small-icon-size has-icon-color is-style-logos-only">
			<!-- wp:social-link {"url":"https://linkedin.com/in/coreyervin","service":"linkedin"} /-->
			<!-- wp:social-link {"url":"https://github.com/coreyervin","service":"github"} /-->
			<!-- wp:social-link {"url":"https://instagram.com/coreyervin","service":"instagram"} /-->
			<!-- wp:social-link {"url":"mailto:coreyervin@me.com","service":"mail"} /-->
		</ul>
		<!-- /wp:social-links -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
