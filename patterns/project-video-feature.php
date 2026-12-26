<?php
/**
 * Title: Video feature — interview or report
 * Slug: erasmus-project-universal/project-video-feature
 * Categories: featured, pages
 * Keywords: video, interview, report, media, feature
 * Block Types: core/post-content
 * Viewport Width: 1400
 */
$epc_video_raw = function_exists( 'epc_demo_image_url' ) ? epc_demo_image_url( 'demo-video-1280x720.mp4' ) : '';
$epc_video = esc_url( $epc_video_raw );
$epc_poster_main_raw = function_exists( 'epc_demo_image_url' ) ? epc_demo_image_url( 'demo-video-poster-1280x720.jpg' ) : '';
$epc_poster_main = esc_url( $epc_poster_main_raw );
$epc_poster_1_raw = function_exists( 'epc_demo_image_url' ) ? epc_demo_image_url( 'demo-interview-poster-1-1280x720.jpg' ) : '';
$epc_poster_1 = esc_url( $epc_poster_1_raw );
$epc_poster_2_raw = function_exists( 'epc_demo_image_url' ) ? epc_demo_image_url( 'demo-interview-poster-2-1280x720.jpg' ) : '';
$epc_poster_2 = esc_url( $epc_poster_2_raw );
$epc_poster_3_raw = function_exists( 'epc_demo_image_url' ) ? epc_demo_image_url( 'demo-interview-poster-3-1280x720.jpg' ) : '';
$epc_poster_3 = esc_url( $epc_poster_3_raw );
?>
<!-- wp:group {"align":"wide","className":"epc-pattern-video-feature","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide epc-pattern-video-feature"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Interview', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'A featured video with context and speaker details', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Use this large player for a single interview, a project report or a recorded event. Replace the demo video in the block settings or edit the block and choose your own media.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:video {"src":"<?php echo $epc_video_raw; ?>","poster":"<?php echo $epc_poster_main_raw; ?>","className":"epc-pattern-video-feature__player"} -->
<figure class="wp-block-video epc-pattern-video-feature__player"><video controls poster="<?php echo $epc_poster_main; ?>" src="<?php echo $epc_video; ?>" width="1280" height="720" preload="metadata" playsinline></video><figcaption class="wp-element-caption"><?php esc_html_e( 'Demo video 1280 × 720 px — replace with your own interview.', 'erasmus-project-universal' ); ?></figcaption></figure>
<!-- /wp:video -->

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Guest name', 'erasmus-project-universal' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"epc-pattern-video-meta"} -->
<p class="epc-pattern-video-meta"><?php esc_html_e( 'Role, organisation', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Add two or three sentences to introduce the person or the reported activity. Mention the topic discussed and why it matters for the project.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Request the transcript', 'erasmus-project-universal' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->