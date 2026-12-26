<?php
/**
 * Title: Image and text — split section
 * Slug: erasmus-project-universal/project-split-image
 * Categories: featured, pages
 * Keywords: image, text, columns, split, media
 * Block Types: core/post-content
 * Viewport Width: 1400
 */
$epc_demo_base = function_exists( 'epc_demo_image_url' ) ? epc_demo_image_url() : '';
$epc_demo_workshop = esc_url( $epc_demo_base . 'demo-workshop-1200x800.jpg' );
$epc_demo_coaching = esc_url( $epc_demo_base . 'demo-coaching-1200x800.jpg' );
$epc_demo_classroom = esc_url( $epc_demo_base . 'demo-classroom-1200x800.jpg' );
$epc_demo_portrait = esc_url( $epc_demo_base . 'demo-portrait-800x800.jpg' );
$epc_demo_partners = esc_url( $epc_demo_base . 'demo-partners-1600x900.jpg' );
?>
<!-- wp:group {"align":"wide","className":"epc-pattern-split","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide epc-pattern-split"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-media"} -->
<figure class="wp-block-image size-full epc-pattern-media"><img src="<?php echo $epc_demo_workshop; ?>" alt="<?php esc_attr_e( 'Demo image 1200 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1200" height="800"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Demo image 1200 × 800 px — replace with your own photo.', 'erasmus-project-universal' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'About the activity', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'An image beside a clear, readable text block', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Use this composition to present a work package, a training session or a local activity. Write two or three short paragraphs and keep the photo on the left.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'A simple, concrete objective', 'erasmus-project-universal' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Who took part and where', 'erasmus-project-universal' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'One useful result or next step', 'erasmus-project-universal' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#deliverables"><?php esc_html_e( 'See the results', 'erasmus-project-universal' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->