<?php
/**
 * Title: Home intro slider — three visual slides
 * Slug: erasmus-project-universal/project-home-slider
 * Categories: featured, pages
 * Keywords: slider, carousel, slides, intro, hero, photos, home
 * Block Types: core/post-content
 * Viewport Width: 1400
 */
if ( function_exists( 'epc_site_content_home_slider_block' ) ) {
	echo epc_site_content_home_slider_block(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
