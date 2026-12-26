<?php
/**
 * Title: Project image banner — full-width cover
 * Slug: erasmus-project-universal/project-image-banner
 * Categories: featured, pages
 * Keywords: banner, cover, hero, image, call to action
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
<!-- wp:cover {"url":"<?php echo $epc_demo_partners; ?>","dimRatio":50,"overlayColor":"primary","minHeight":480,"minHeightUnit":"px","align":"full","className":"epc-pattern-banner"} -->
<div class="wp-block-cover alignfull epc-pattern-banner" style="min-height:480px"><span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim-50 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Demo image 1600 by 900 pixels, replace with your own photo', 'erasmus-project-universal' ); ?>" src="<?php echo $epc_demo_partners; ?>" data-object-fit="cover" width="1600" height="900"/><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"},"className":"epc-pattern-banner__content"} -->
<div class="wp-block-group epc-pattern-banner__content"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Erasmus+ project', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"epc-pattern-banner__title"} -->
<h2 class="wp-block-heading epc-pattern-banner__title"><?php esc_html_e( 'A title over a replaceable full-width photo', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"epc-pattern-banner__lead"} -->
<p class="epc-pattern-banner__lead"><?php esc_html_e( 'Add a short introduction here. Replace the demo photo with your own image and keep the message focused on one idea.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-fill"} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link wp-element-button" href="#partners"><?php esc_html_e( 'Discover the partnership', 'erasmus-project-universal' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Contact us', 'erasmus-project-universal' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->