<?php
/**
 * Title: Parallax image banner — full-width photo
 * Slug: erasmus-project-universal/project-parallax-banner
 * Categories: featured, pages
 * Keywords: parallax, image, banner, cover, scroll, photo
 * Block Types: core/post-content
 * Viewport Width: 1400
 */
$epc_demo_coaching = function_exists( 'epc_demo_image_url' ) ? esc_url( epc_demo_image_url( 'demo-coaching-1200x800.jpg' ) ) : '';
?>
<!-- wp:cover {"url":"<?php echo $epc_demo_coaching; ?>","dimRatio":60,"overlayColor":"primary","minHeight":460,"minHeightUnit":"px","align":"full","className":"epc-parallax epc-parallax--banner epc-pattern-banner epc-pattern-parallax"} -->
<div class="wp-block-cover alignfull epc-parallax epc-parallax--banner epc-pattern-banner epc-pattern-parallax" style="min-height:460px"><span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Demo photo 1200 by 800 pixels, replace with your own image', 'erasmus-project-universal' ); ?>" src="<?php echo $epc_demo_coaching; ?>" data-object-fit="cover" width="1200" height="800"/><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"},"className":"epc-pattern-banner__content"} -->
<div class="wp-block-group epc-pattern-banner__content"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Learning across Europe', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"epc-pattern-banner__title"} -->
<h2 class="wp-block-heading epc-pattern-banner__title"><?php esc_html_e( 'Skills and opportunities that move with you', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"epc-pattern-banner__lead"} -->
<p class="epc-pattern-banner__lead"><?php esc_html_e( 'A partnership connecting education, training, prisons and employers to open new pathways to work. Replace this photo with your own project image.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-fill"} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link wp-element-button" href="#project"><?php esc_html_e( 'Discover the project', 'erasmus-project-universal' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Contact us', 'erasmus-project-universal' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
