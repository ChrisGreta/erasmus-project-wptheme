<?php
/**
 * Title: Photo gallery — three columns
 * Slug: erasmus-project-universal/project-photo-gallery
 * Categories: featured, pages
 * Keywords: gallery, photos, images, columns, mosaic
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
<!-- wp:group {"align":"wide","className":"epc-pattern-photo-gallery","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide epc-pattern-photo-gallery"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Gallery', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'A simple three-photo gallery', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-media"} -->
<figure class="wp-block-image size-full epc-pattern-media"><img src="<?php echo $epc_demo_workshop; ?>" alt="<?php esc_attr_e( 'Demo workshop image 1200 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1200" height="800"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Workshop — 1200 × 800 px', 'erasmus-project-universal' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-media"} -->
<figure class="wp-block-image size-full epc-pattern-media"><img src="<?php echo $epc_demo_coaching; ?>" alt="<?php esc_attr_e( 'Demo coaching image 1200 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1200" height="800"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Coaching — 1200 × 800 px', 'erasmus-project-universal' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-media"} -->
<figure class="wp-block-image size-full epc-pattern-media"><img src="<?php echo $epc_demo_classroom; ?>" alt="<?php esc_attr_e( 'Demo classroom image 1200 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1200" height="800"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Training room — 1200 × 800 px', 'erasmus-project-universal' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->