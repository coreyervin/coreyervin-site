<?php
/**
 * Title: Fun Page
 * Slug: frost/page-fun
 * Categories: coreyervin-page
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|medium","left":"30px","right":"30px"},"margin":{"top":"0px"}}},"layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0px;padding-top:var(--wp--preset--spacing--x-large);padding-right:30px;padding-bottom:var(--wp--preset--spacing--medium);padding-left:30px">
	<!-- wp:heading {"level":1,"style":{"typography":{"letterSpacing":"-1px","lineHeight":"1.1"}},"fontSize":"max-48"} -->
	<h1 class="wp-block-heading has-max-48-font-size" style="letter-spacing:-1px;line-height:1.1"><?php echo esc_html__( 'Fun', 'coreyervin' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"20px"}}},"textColor":"secondary","fontSize":"large"} -->
	<p class="has-secondary-color has-text-color has-large-font-size" style="margin-top:20px"><?php echo esc_html__( 'Life outside of work.', 'coreyervin' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|large","left":"30px","right":"30px"},"margin":{"top":"0px"}}},"layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0px;padding-top:var(--wp--preset--spacing--small);padding-right:30px;padding-bottom:var(--wp--preset--spacing--large);padding-left:30px">

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|medium"},"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"}},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium)">
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"5px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri() ) . '/assets/images/snowboard.jpg'; ?>" alt="<?php echo esc_attr__( 'Snowboarding', 'coreyervin' ); ?>" style="border-radius:5px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Chasing Winter', 'coreyervin' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Snowboarding', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "I transitioned my skateboarding roots to the slopes in 2018 and haven't looked back. Based in Collingwood, I log 50+ days a season at Blue Mountain while traveling annually to chase powder—from Revelstoke and Steamboat to Tremblant. This season, I'm focused on expanding my park skills and dialing in bigger jumps.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|medium"},"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"}},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"className":"is-style-columns-reverse"} -->
	<div class="wp-block-columns are-vertically-aligned-center is-style-columns-reverse" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium)">
		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Competitive Baseball', 'coreyervin' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( "On the diamond", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( 'My career on the diamond began at age four, peaking with the elite Ontario Blue Jays. After stepping away due to injury, I returned to the game six years ago. I currently pitch and play middle infield in the North Dufferin Senior Men\'s League, keeping my competitive drive alive.', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"5px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri() ) . '/assets/images/baseball.jpg'; ?>" alt="<?php echo esc_attr__( 'Baseball', 'coreyervin' ); ?>" style="border-radius:5px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|medium"},"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"}},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium)">
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"5px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri() ) . '/assets/images/cycle.jpg'; ?>" alt="<?php echo esc_attr__( 'Gravel Cycling', 'coreyervin' ); ?>" style="border-radius:5px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Gravel Cycling', 'coreyervin' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Two wheels, endless trails', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "I picked up my first gravel bike (a Canyon Grizl) in 2025 to explore the trails around Georgian Bay. I'm currently training for my first competitive race this spring: the Turas Mór.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|medium"},"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"}},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"className":"is-style-columns-reverse"} -->
	<div class="wp-block-columns are-vertically-aligned-center is-style-columns-reverse" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium)">
		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Sonic Arts', 'coreyervin' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( "Music and mixing", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( "My relationship with music has evolved from playing clarinet in competitive bands and drums in high school to digital mixing. Currently, I'm exploring the intersection of analog and digital—spinning flexible genres as a basement DJ while curating a growing library of physical media (CDs).", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"5px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri() ) . '/assets/images/dj.jpg'; ?>" alt="<?php echo esc_attr__( 'Music', 'coreyervin' ); ?>" style="border-radius:5px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|medium"},"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center" style="padding-top:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium)">
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"5px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri() ) . '/assets/images/homelab.png'; ?>" alt="<?php echo esc_attr__( 'Home Lab', 'coreyervin' ); ?>" style="border-radius:5px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Home Lab', 'coreyervin' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Self-hosted infrastructure', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"15px"}}}} -->
			<p style="margin-top:15px"><?php echo esc_html__( 'I am actively architecting a self-hosted environment running on Proxmox. My current infrastructure handles a dedicated media stack (Plex + NAS) and network-wide ad blocking via Pi-hole. This lab serves as my sandbox for experimenting with virtualization, networking, and system administration.', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
