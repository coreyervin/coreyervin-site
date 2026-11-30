<?php
/**
 * Title: About Page
 * Slug: frost/page-about
 * Categories: coreyervin-page
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|large","left":"30px","right":"30px"},"margin":{"top":"0px"}}},"layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0px;padding-top:var(--wp--preset--spacing--x-large);padding-right:30px;padding-bottom:var(--wp--preset--spacing--large);padding-left:30px">
	<!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|large"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-top">
		<!-- wp:column {"verticalAlignment":"top","width":"35%"} -->
		<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:35%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"5px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri() ) . '/assets/images/headshot.jpg'; ?>" alt="<?php echo esc_attr__( 'Corey Ervin', 'coreyervin' ); ?>" style="border-radius:5px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"top","width":"65%"} -->
		<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:65%">
			<!-- wp:heading {"level":1,"style":{"typography":{"letterSpacing":"-1px","lineHeight":"1.1"}},"fontSize":"max-48"} -->
			<h1 class="wp-block-heading has-max-48-font-size" style="letter-spacing:-1px;line-height:1.1"><?php echo esc_html__( 'About', 'coreyervin' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"20px"}}},"fontSize":"medium"} -->
			<p class="has-medium-font-size" style="margin-top:20px"><?php echo esc_html__( "Hey, I'm Corey.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "I'm Director of Engineering at PocketHealth in Toronto. I lead the products that help patients access their medical imaging and move imaging studies between hospitals and clinics.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "Most people still get a copy of their MRI by calling a records department and picking up a CD. We deliver it to their phone instead, and send it to their next provider before the appointment. We're now in over 900 hospitals and clinics, and when a transfer is slow, someone is waiting on a diagnosis.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "A big part of the challenge is that much of our software runs inside hospital networks we never have direct access to. Every site is configured differently and every imaging vendor interprets the standards in its own way. Making that reliable at scale is a problem most engineers never get to work on.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "I joined PocketHealth eight years ago as a software engineer, then led our technical services and provider engineering teams before stepping into the Director role. I still build every week, and I don't plan to stop. Before that, I spent over six years at Apple, mostly at the Genius Bar, where I first saw what strong people leadership looks like.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "I believe agentic workflows are the future of software engineering, and AI drives almost everything I do, from writing code to hiring and team planning. It's let us build things that never would have made sense for a team our size, and more importantly, actually finish them. We get work into production, then measure whether it's solving the problem for patients and providers.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "What I care about most is the outcome. What we build reaches people during some of the most stressful moments of their lives, so whether it actually works for them matters a lot more than how clever the solution is.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "I studied Computer Science at the University of Toronto, with minors in Applied Statistics and Philosophy. Outside of work, you'll find me snowboarding, playing baseball, out on my gravel bike, or digging through new music.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|x-large","left":"30px","right":"30px"},"margin":{"top":"0px"}},"border":{"top":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--neutral);border-top-width:1px;margin-top:0px;padding-top:var(--wp--preset--spacing--medium);padding-right:30px;padding-bottom:var(--wp--preset--spacing--x-large);padding-left:30px">
	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Connect', 'coreyervin' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|small"},"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--small)">
		<!-- wp:group {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:15px;padding-bottom:15px">
			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size"><?php echo esc_html__( 'LinkedIn', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
			<p class="has-secondary-color has-text-color has-small-font-size"><a href="https://linkedin.com/in/coreyervin"><?php echo esc_html__( 'linkedin.com/in/coreyervin', 'coreyervin' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:15px;padding-bottom:15px">
			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size"><?php echo esc_html__( 'GitHub', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
			<p class="has-secondary-color has-text-color has-small-font-size"><a href="https://github.com/coreyervin"><?php echo esc_html__( 'github.com/coreyervin', 'coreyervin' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:15px;padding-bottom:15px">
			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size"><?php echo esc_html__( 'Instagram', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
			<p class="has-secondary-color has-text-color has-small-font-size"><a href="https://instagram.com/coreyervin"><?php echo esc_html__( '@coreyervin', 'coreyervin' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:15px;padding-bottom:15px">
			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size"><?php echo esc_html__( 'Email', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
			<p class="has-secondary-color has-text-color has-small-font-size"><a href="mailto:coreyervin@me.com"><?php echo esc_html__( 'coreyervin@me.com', 'coreyervin' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|medium"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--medium)">
		<!-- wp:button {"fontSize":"small"} -->
		<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Download Resume', 'coreyervin' ); ?> &darr;</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
