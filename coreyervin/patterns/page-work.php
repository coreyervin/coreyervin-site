<?php
/**
 * Title: Work Page
 * Slug: frost/page-work
 * Categories: coreyervin-page
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|large","left":"30px","right":"30px"},"margin":{"top":"0px"}}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0px;padding-top:var(--wp--preset--spacing--x-large);padding-right:30px;padding-bottom:var(--wp--preset--spacing--large);padding-left:30px">
	<!-- wp:heading {"level":1,"style":{"typography":{"letterSpacing":"-1px","lineHeight":"1.1"}},"fontSize":"max-48"} -->
	<h1 class="wp-block-heading has-max-48-font-size" style="letter-spacing:-1px;line-height:1.1"><?php echo esc_html__( 'Work', 'coreyervin' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"20px"}}},"textColor":"secondary","fontSize":"large"} -->
	<p class="has-secondary-color has-text-color has-large-font-size" style="margin-top:20px"><?php echo esc_html__( "Eight years building healthcare technology at PocketHealth, from writing the code to owning the product line. Plus a background in consumer tech at Apple.", 'coreyervin' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|large","left":"30px","right":"30px"},"margin":{"top":"0px"}}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0px;padding-top:var(--wp--preset--spacing--medium);padding-right:30px;padding-bottom:var(--wp--preset--spacing--large);padding-left:30px">
	<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--small)"><?php echo esc_html__( 'Experience', 'coreyervin' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:25px;padding-bottom:25px">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
				<p class="has-large-font-size" style="font-weight:600"><?php echo esc_html__( 'PocketHealth', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
				<p class="has-secondary-color has-text-color has-small-font-size"><?php echo esc_html__( 'Sep 2026 - Present', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Director of Engineering', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px"}}}} -->
			<p style="margin-top:10px"><?php echo esc_html__( "Own engineering for PocketHealth's image exchange business: getting patients their imaging records, moving studies between providers, and pulling in records from outside hospitals automatically. Two squads, including an engineering manager who reports to me, spanning software installed inside 900+ hospitals and clinics, the cloud services it talks to, and the web apps providers and patients use. Accountable for roadmap, quarterly planning, hiring, reliability, on-call, the engineering relationship with our hospital and enterprise customers, and for bringing the two squads together into one engineering group.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:25px;padding-bottom:25px">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
				<p class="has-large-font-size" style="font-weight:600"><?php echo esc_html__( 'PocketHealth', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
				<p class="has-secondary-color has-text-color has-small-font-size"><?php echo esc_html__( 'Jan 2024 - Sep 2026', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Engineering Manager', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px"}}}} -->
			<p style="margin-top:10px"><?php echo esc_html__( "Ran the provider engineering team and everything it owns: the gateway software installed inside hospitals, the HL7 engine that reads their messages, and the cloud services that get records to patients, move studies between providers, and pull in outside records automatically. Rebuilt and hired the team, and set how it works. Reworked how the gateway discovers new studies at a hospital, sharply increasing the share of records that reach patients the same day on our largest revenue line. Led a 14-month observability program across six services: OpenTelemetry end to end into Datadog, dashboards version-controlled next to the code, patient data kept out of all of it. It is how the team debugs hospital-side failures today. Ran a long modernization of the gateway, a .NET Framework codebase years into production: feature modules with clear boundaries, one 80-branch startup conditional broken into per-integration modules, the DICOM layer pulled into its own library, and the DICOM library swapped under the whole fleet behind flags before deleting the old one. All incremental, all shipped live to sites we do not control, because you cannot hotfix 900 hospitals.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:25px;padding-bottom:25px">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
				<p class="has-large-font-size" style="font-weight:600"><?php echo esc_html__( 'PocketHealth', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
				<p class="has-secondary-color has-text-color has-small-font-size"><?php echo esc_html__( 'Dec 2020 - Jan 2024', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Manager, Technical Services', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px"}}}} -->
			<p style="margin-top:10px"><?php echo esc_html__( "Led the team that got PocketHealth working inside hospital networks: integrations, deployments, and the support behind both. 10+ people. We built and deployed 500+ interfaces to hospital imaging and radiology systems, across InteleRad, Sectra, Agfa, Syngo, and most of the rest of the market. Each one is a hospital with its own archive, its own radiology system, and its own rules about what is allowed to leave the building. By the end we were moving records for 1.2 million patients across 600+ healthcare organizations.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:25px;padding-bottom:25px">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
				<p class="has-large-font-size" style="font-weight:600"><?php echo esc_html__( 'PocketHealth', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
				<p class="has-secondary-color has-text-color has-small-font-size"><?php echo esc_html__( 'Apr 2018 - Dec 2020', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Software Engineer', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px"}}}} -->
			<p style="margin-top:10px"><?php echo esc_html__( "Wrote the software that runs inside hospitals and gets imaging out: pulling scans from the imaging archive, pulling reports from the radiology system, and matching both to the right patient. C#, .NET and Angular. This is where I learned that software running in someone else's building fails in ways you cannot reproduce at your desk.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:25px;padding-bottom:25px">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
				<p class="has-large-font-size" style="font-weight:600"><?php echo esc_html__( 'FIVE Studios', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
				<p class="has-secondary-color has-text-color has-small-font-size"><?php echo esc_html__( 'Jan 2018 - Jan 2022', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Co-Founder & Software Engineer', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px"}}}} -->
			<p style="margin-top:10px"><?php echo esc_html__( "A small web studio I ran on the side. E-commerce and event booking for small businesses, mostly. Won Ontario's Starter Company PLUS grant in 2018. Good training in scoping work honestly, because there was nobody else to hand it to.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"},"border":{"bottom":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--neutral);border-bottom-width:1px;padding-top:25px;padding-bottom:25px">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
				<p class="has-large-font-size" style="font-weight:600"><?php echo esc_html__( 'Apple', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
				<p class="has-secondary-color has-text-color has-small-font-size"><?php echo esc_html__( 'Aug 2011 - Feb 2018', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Genius & Specialist', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px"}}}} -->
			<p style="margin-top:10px"><?php echo esc_html__( "Six years at Apple, most of it behind the Genius Bar. Back-to-back appointments, a fixed window to diagnose each one, and someone standing on the other side of the counter who was usually having a bad day about it. Apple trains the human half of that as hard as the technical half: work out what is actually wrong, be right, then explain it to a stressed person who did not ask for the detail. I still use it every week, in incident reviews, exec updates, and most of the hard conversations I have as a manager. Apple Certified Mac and iOS Technician.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="padding-top:25px;padding-bottom:25px">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
				<p class="has-large-font-size" style="font-weight:600"><?php echo esc_html__( 'Geek Squad', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
				<p class="has-secondary-color has-text-color has-small-font-size"><?php echo esc_html__( 'Sep 2009 - Apr 2011', 'coreyervin' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
			<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Computer Technician', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px"}}}} -->
			<p style="margin-top:10px"><?php echo esc_html__( "Where the diagnosing started. CompTIA A+.", 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|x-large","left":"30px","right":"30px"},"margin":{"top":"0px"}},"border":{"top":{"color":"var:preset|color|neutral","width":"1px"}}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--neutral);border-top-width:1px;margin-top:0px;padding-top:var(--wp--preset--spacing--large);padding-right:30px;padding-bottom:var(--wp--preset--spacing--x-large);padding-left:30px">
	<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--small)"><?php echo esc_html__( 'Education', 'coreyervin' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"25px"},"blockGap":"10px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group" style="padding-top:25px;padding-bottom:25px">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
			<p class="has-large-font-size" style="font-weight:600"><?php echo esc_html__( 'University of Toronto', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small"} -->
			<p class="has-secondary-color has-text-color has-small-font-size"><?php echo esc_html__( '2012 - 2017', 'coreyervin' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:paragraph {"textColor":"secondary","fontSize":"medium"} -->
		<p class="has-secondary-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Honours Bachelor of Science', 'coreyervin' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"10px"}}}} -->
		<p style="margin-top:10px"><?php echo esc_html__( 'Computer Science major with minors in Applied Statistics and Philosophy.', 'coreyervin' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
