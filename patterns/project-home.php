<?php
/**
 * Title: Project home page (demo content)
 * Slug: erasmus-project-universal/project-home
 * Categories: featured
 * Description: Replace all clearly marked example content with approved project information.
 * Viewport width: 1440
 *
 * @package ErasmusProjectUniversal
 */
?>
<!-- wp:group {"className":"epu-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group epu-hero">
	<!-- wp:heading {"level":1,"fontSize":"x-large"} -->
	<h1 class="wp-block-heading has-x-large-font-size">DEMO PROJECT — Your project name</h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"fontSize":"large"} -->
	<p class="has-large-font-size">Replace this example introduction with a concise, translated summary of your Erasmus+ project.</p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#objectives">Discover the project</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"epu-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group epu-section" id="objectives">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">About the project</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p>DEMO CONTENT: describe the shared challenge, target groups and expected impact. Replace this text before publication.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"epu-section epu-section--alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group epu-section epu-section--alt">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Project objectives</h2>
	<!-- /wp:heading -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column"><!-- wp:group {"className":"epu-card","layout":{"type":"constrained"}} --><div class="wp-block-group epu-card"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Objective 1</h3><!-- /wp:heading --><!-- wp:paragraph --><p>DEMO CONTENT: replace with a measurable project objective.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column"><!-- wp:group {"className":"epu-card","layout":{"type":"constrained"}} --><div class="wp-block-group epu-card"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Objective 2</h3><!-- /wp:heading --><!-- wp:paragraph --><p>DEMO CONTENT: replace with a measurable project objective.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column"><!-- wp:group {"className":"epu-card","layout":{"type":"constrained"}} --><div class="wp-block-group epu-card"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Objective 3</h3><!-- /wp:heading --><!-- wp:paragraph --><p>DEMO CONTENT: replace with a measurable project objective.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"epu-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group epu-section">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Partners</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p>DEMO CONTENT: add partner names, logos and links, or use the partner content type.</p>
	<!-- /wp:paragraph -->
	<!-- wp:query {"query":{"perPage":12,"pages":0,"offset":0,"postType":"partner","order":"asc","orderBy":"title","inherit":false},"layout":{"type":"default"}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
		<!-- wp:group {"className":"epu-card","layout":{"type":"constrained"}} -->
		<div class="wp-block-group epu-card"><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-title {"isLink":true} /--><!-- wp:post-excerpt /--></div>
		<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"epu-section epu-section--alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group epu-section epu-section--alt">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Results and deliverables</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p>DEMO CONTENT: introduce published project outputs. Add each deliverable manually in the dashboard.</p>
	<!-- /wp:paragraph -->
	<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"epc_deliverable","order":"asc","orderBy":"title","inherit":false},"layout":{"type":"default"}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
		<!-- wp:group {"className":"epu-card","layout":{"type":"constrained"}} -->
		<div class="wp-block-group epu-card"><!-- wp:post-title {"isLink":true} /--><!-- wp:post-excerpt /--></div>
		<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"epu-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group epu-section">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Latest news</h2>
	<!-- /wp:heading -->
	<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"layout":{"type":"default"}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
		<!-- wp:group {"className":"epu-card","layout":{"type":"constrained"}} -->
		<div class="wp-block-group epu-card"><!-- wp:post-title {"isLink":true} /--><!-- wp:post-date /--><!-- wp:post-excerpt /--></div>
		<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
<!-- wp:group {"anchor":"contact","className":"epu-section epu-cta","layout":{"type":"constrained"}} -->
<div id="contact" class="wp-block-group epu-section epu-cta">
	<!-- wp:columns {"verticalAlignment":"center"} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Take part in the project</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p>DEMO CONTENT: invite readers to contact the partnership, join an event or use the project results. This CTA also showcases the published deliverables with their featured image, or a visual fallback when no image is set.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Contact the partnership</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:shortcode -->[epu_deliverables_cta limit="3"]<!-- /wp:shortcode -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
