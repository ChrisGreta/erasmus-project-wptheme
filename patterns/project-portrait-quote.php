<?php
/**
 * Title: Portrait and quote — testimonial
 * Slug: erasmus-project-universal/project-portrait-quote
 * Categories: featured, pages
 * Keywords: quote, portrait, testimonial, image, columns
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
<!-- wp:group {"align":"wide","className":"epc-pattern-portrait-quote","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide epc-pattern-portrait-quote"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"38%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:38%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"epc-pattern-media epc-pattern-media--portrait"} -->
<figure class="wp-block-image size-full epc-pattern-media epc-pattern-media--portrait"><img src="<?php echo $epc_demo_portrait; ?>" alt="<?php esc_attr_e( 'Demo portrait 800 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="800" height="800"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Demo image 800 × 800 px — replace with your own portrait.', 'erasmus-project-universal' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"62%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Participant voice', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"epc-pattern-quote"} -->
<blockquote class="wp-block-quote epc-pattern-quote"><p><?php esc_html_e( '“Write a short testimonial here. One or two sentences are enough to show the human impact of the project.”', 'erasmus-project-universal' ); ?></p><cite><?php esc_html_e( 'First name, role or organisation', 'erasmus-project-universal' ); ?></cite></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Add a little context below the quote, for example the activity where the person took part, or a link to a longer story.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->