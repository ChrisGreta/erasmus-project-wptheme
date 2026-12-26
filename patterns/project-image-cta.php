<?php
/**
 * Title: Image call to action — wide banner
 * Slug: erasmus-project-universal/project-image-cta
 * Categories: featured, pages
 * Keywords: cta, call to action, image, banner, contact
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
<!-- wp:group {"align":"wide","className":"epc-pattern-cta","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide epc-pattern-cta"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-media epc-pattern-cta__media"} -->
<figure class="wp-block-image size-full epc-pattern-media epc-pattern-cta__media"><img src="<?php echo $epc_demo_partners; ?>" alt="<?php esc_attr_e( 'Demo partners group photo 1600 by 900 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1600" height="900"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Demo image 1600 × 900 px — replace with your own photo.', 'erasmus-project-universal' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Join us', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'A wide call to action with a replaceable photo', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Close a page with a clear invitation: contact the coordinator, join an event or discover the next activity.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Get in touch', 'erasmus-project-universal' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->