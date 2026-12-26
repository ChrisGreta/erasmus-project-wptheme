<?php
/**
 * Title: Interview series — three video cards
 * Slug: erasmus-project-universal/project-video-series
 * Categories: featured, pages
 * Keywords: interviews, series, video, cards, columns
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
<!-- wp:group {"align":"wide","className":"epc-pattern-video-series","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide epc-pattern-video-series"><!-- wp:paragraph {"className":"epc-pattern-eyebrow"} -->
<p class="epc-pattern-eyebrow"><?php esc_html_e( 'Interview series', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Three interviews in a video grid', 'erasmus-project-universal' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Use this series to present several short interviews, testimonials or partner messages. Each card can be replaced with a different video.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"className":"epc-pattern-video-card"} -->
<div class="wp-block-column epc-pattern-video-card"><!-- wp:video {"src":"<?php echo $epc_video_raw; ?>","poster":"<?php echo $epc_poster_1_raw; ?>","className":"epc-pattern-video-card__player"} -->
<figure class="wp-block-video epc-pattern-video-card__player"><video controls poster="<?php echo $epc_poster_1; ?>" src="<?php echo $epc_video; ?>" width="1280" height="720" preload="metadata" playsinline></video></figure>
<!-- /wp:video -->

<!-- wp:group {"className":"epc-pattern-video-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group epc-pattern-video-card__body"><!-- wp:paragraph {"className":"epc-pattern-video-meta"} -->
<p class="epc-pattern-video-meta"><?php esc_html_e( 'Learner voice', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Interview with a learner', 'erasmus-project-universal' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Short description of the interview, the main topic and who took part.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><!-- wp:column {"className":"epc-pattern-video-card"} -->
<div class="wp-block-column epc-pattern-video-card"><!-- wp:video {"src":"<?php echo $epc_video_raw; ?>","poster":"<?php echo $epc_poster_2_raw; ?>","className":"epc-pattern-video-card__player"} -->
<figure class="wp-block-video epc-pattern-video-card__player"><video controls poster="<?php echo $epc_poster_2; ?>" src="<?php echo $epc_video; ?>" width="1280" height="720" preload="metadata" playsinline></video></figure>
<!-- /wp:video -->

<!-- wp:group {"className":"epc-pattern-video-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group epc-pattern-video-card__body"><!-- wp:paragraph {"className":"epc-pattern-video-meta"} -->
<p class="epc-pattern-video-meta"><?php esc_html_e( 'Trainer voice', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Interview with a trainer', 'erasmus-project-universal' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Short description of the interview, the main topic and who took part.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><!-- wp:column {"className":"epc-pattern-video-card"} -->
<div class="wp-block-column epc-pattern-video-card"><!-- wp:video {"src":"<?php echo $epc_video_raw; ?>","poster":"<?php echo $epc_poster_3_raw; ?>","className":"epc-pattern-video-card__player"} -->
<figure class="wp-block-video epc-pattern-video-card__player"><video controls poster="<?php echo $epc_poster_3; ?>" src="<?php echo $epc_video; ?>" width="1280" height="720" preload="metadata" playsinline></video></figure>
<!-- /wp:video -->

<!-- wp:group {"className":"epc-pattern-video-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group epc-pattern-video-card__body"><!-- wp:paragraph {"className":"epc-pattern-video-meta"} -->
<p class="epc-pattern-video-meta"><?php esc_html_e( 'Partner voice', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Interview with a partner', 'erasmus-project-universal' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Short description of the interview, the main topic and who took part.', 'erasmus-project-universal' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->