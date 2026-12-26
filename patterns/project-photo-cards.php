<?php
/**
 * Title: Photo cards — three image cards
 * Slug: erasmus-project-universal/project-photo-cards
 * Categories: featured, pages
 * Keywords: cards, photos, images, columns, features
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
<!-- wp:group {"align":"wide","className":"epc-pattern-photo-cards","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide epc-pattern-photo-cards"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Project highlights', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Three replaceable photos with short captions', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Use this grid of three cards to present activities, workshops or results at a glance. Each image is 1200 × 800 px.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"className":"epc-pattern-photo-card"} -->
<div class="wp-block-column epc-pattern-photo-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-photo-card__media"} -->
<figure class="wp-block-image size-full epc-pattern-photo-card__media"><img src="<?php echo $epc_demo_workshop; ?>" alt="<?php esc_attr_e( 'Demo workshop image 1200 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1200" height="800"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"epc-pattern-photo-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group epc-pattern-photo-card__body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Workshop', 'erasmus-project-universal' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Short description of a collective work session or training activity.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><!-- wp:column {"className":"epc-pattern-photo-card"} -->
<div class="wp-block-column epc-pattern-photo-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-photo-card__media"} -->
<figure class="wp-block-image size-full epc-pattern-photo-card__media"><img src="<?php echo $epc_demo_coaching; ?>" alt="<?php esc_attr_e( 'Demo coaching image 1200 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1200" height="800"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"epc-pattern-photo-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group epc-pattern-photo-card__body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Coaching', 'erasmus-project-universal' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Short description of individual or small-group support and guidance.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><!-- wp:column {"className":"epc-pattern-photo-card"} -->
<div class="wp-block-column epc-pattern-photo-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-photo-card__media"} -->
<figure class="wp-block-image size-full epc-pattern-photo-card__media"><img src="<?php echo $epc_demo_classroom; ?>" alt="<?php esc_attr_e( 'Demo classroom image 1200 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1200" height="800"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"epc-pattern-photo-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group epc-pattern-photo-card__body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Training room', 'erasmus-project-universal' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Short description of a course, a lesson or an exchange with peers.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->