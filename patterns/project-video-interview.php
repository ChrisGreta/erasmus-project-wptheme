<?php
/**
 * Title: Interview — video and speaker profile
 * Slug: erasmus-project-universal/project-video-interview
 * Categories: featured, pages
 * Keywords: interview, video, portrait, speaker, testimonial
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
<!-- wp:group {"align":"wide","className":"epc-pattern-video-interview","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide epc-pattern-video-interview"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:video {"src":"<?php echo $epc_video_raw; ?>","poster":"<?php echo $epc_poster_main_raw; ?>","className":"epc-pattern-video-interview__player"} -->
<figure class="wp-block-video epc-pattern-video-interview__player"><video controls poster="<?php echo $epc_poster_main; ?>" src="<?php echo $epc_video; ?>" width="1280" height="720" preload="metadata" playsinline></video><figcaption class="wp-element-caption"><?php esc_html_e( 'Demo video 1280 × 720 px — replace with your own interview.', 'erasmus-project-universal' ); ?></figcaption></figure>
<!-- /wp:video --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Interview', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Name of the interviewee', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"epc-pattern-video-meta"} -->
<p class="epc-pattern-video-meta"><?php esc_html_e( 'Role and organisation', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Introduce the speaker in a few lines: experience, involvement in the project and main message of the interview.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"epc-pattern-quote"} -->
<blockquote class="wp-block-quote epc-pattern-quote"><p><?php esc_html_e( '“A short key sentence from the interview can be highlighted here.”', 'erasmus-project-universal' ); ?></p></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph -->
<p><a href="#contact"><?php esc_html_e( 'Read the full transcript →', 'erasmus-project-universal' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->