<?php
/**
 * Title: Parallax image and text — split section
 * Slug: erasmus-project-universal/project-parallax-split
 * Categories: featured, pages
 * Keywords: parallax, image, text, photo, scroll, split
 * Block Types: core/post-content
 * Viewport Width: 1400
 */
$epc_demo_workshop = function_exists( 'epc_demo_image_url' ) ? esc_url( epc_demo_image_url( 'demo-workshop-1200x800.jpg' ) ) : '';
?>
<!-- wp:group {"align":"full","className":"epc-section epc-parallax-split-section epc-pattern-parallax-split","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull epc-section epc-parallax-split-section epc-pattern-parallax-split"><!-- wp:columns {"verticalAlignment":"center","className":"epc-parallax-split"} -->
<div class="wp-block-columns are-vertically-aligned-center epc-parallax-split"><!-- wp:column {"width":"52%","className":"epc-parallax-media"} -->
<div class="wp-block-column epc-parallax-media" style="flex-basis:52%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"epc-parallax-media__image"} -->
<figure class="wp-block-image size-large epc-parallax-media__image"><img src="<?php echo $epc_demo_workshop; ?>" alt="<?php esc_attr_e( 'Demo workshop image 1200 by 800 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" width="1200" height="800"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"48%","className":"epc-parallax-split__content"} -->
<div class="wp-block-column epc-parallax-split__content" style="flex-basis:48%"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'From the field', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Learning together, across borders', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Use this section to tell a concrete story: a workshop, a shared practice or a result co-built by the partners. The image moves gently while you scroll; replace it with any 1200 × 800 px photo.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#deliverables"><?php esc_html_e( 'See the results', 'erasmus-project-universal' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
