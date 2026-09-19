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
			<p style="margin-top:15px"><?php echo esc_html__( "I'm Director of Engineering at PocketHealth in Toronto. I own the products that get patients their medical images, move imaging studies between hospitals and clinics, and pull outside records in automatically. Two engineering squads report into me, covering the on-prem software that runs inside hospitals and the cloud services behind it.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "The work is medical imaging interoperability: software inside hospital networks talking to imaging archives and radiology systems from a dozen vendors, plus the cloud services that fleet talks to. There are standards for this, DICOM and HL7, and they are older than the web. They work. The catch is that every vendor reads them a little differently. When it works, a patient opens their scan on their phone, and the next clinic already has the study before the appointment. That runs across 900+ hospitals and clinics and 3 million patients. We instrument all of it into Datadog, because you cannot attach a debugger to a hospital.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "Leadership at PocketHealth are player-coaches. Managers and directors still write code, still review, still own a piece of the system. I started here as a software engineer 8 years ago and never stopped shipping. This year I have merged more code than in any year since I joined, while running the biggest org I have run. That is down to the agent tooling we write and now run the team on: sprint planning, code review, release notes, stakeholder decks, guided production troubleshooting. It lives in a shared repo everyone installs from, and it gets sharper every week because people bring back what worked. Getting real output out of these tools is a skill, and we treat it like one. The point is reach. There is far more worth building here than a team our size could otherwise get to.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "Before healthcare tech, I spent 6+ years at Apple as a Genius. That is where I learned to explain hard technical things to people who did not ask for them.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "I studied Computer Science at the University of Toronto, with minors in Applied Statistics and Philosophy.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "When I'm not working, you'll find me snowboarding, at a baseball game, cycling, or discovering new music.", 'coreyervin' ); ?></p>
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
