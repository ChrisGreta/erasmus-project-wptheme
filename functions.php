<?php
/**
 * Theme setup and presentation-only helpers.
 *
 * @package ErasmusProjectUniversal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function epu_setup() {
	load_theme_textdomain( 'erasmus-project-universal', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array( 'height' => 160, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'erasmus-project-universal' ),
			'footer'  => __( 'Footer navigation', 'erasmus-project-universal' ),
		)
	);
}
add_action( 'after_setup_theme', 'epu_setup' );

function epu_enqueue_styles() {
	$theme   = wp_get_theme();
	$version = $theme->get( 'Version' );
	$file    = get_theme_file_path( 'assets/css/theme.css' );
	if ( is_readable( $file ) ) {
		wp_register_style( 'erasmus-project-universal-style', false, array(), $version );
		wp_enqueue_style( 'erasmus-project-universal-style' );
		wp_add_inline_style( 'erasmus-project-universal-style', (string) file_get_contents( $file ) );
		return;
	}
	wp_enqueue_style(
		'erasmus-project-universal-style',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		$version
	);
}
add_action( 'wp_enqueue_scripts', 'epu_enqueue_styles' );

/**
 * Accessibility toolbar script (text size, high contrast, underlined links, reduced motion).
 */
function epu_enqueue_accessibility() {
	$theme   = wp_get_theme();
	$version = $theme->get( 'Version' );
	$file    = get_theme_file_path( 'assets/js/accessibility.js' );
	if ( is_readable( $file ) ) {
		wp_register_script( 'epu-accessibility', false, array(), $version, true );
		wp_enqueue_script( 'epu-accessibility' );
		wp_add_inline_script( 'epu-accessibility', (string) file_get_contents( $file ) );
		return;
	}
	wp_enqueue_script(
		'epu-accessibility',
		get_theme_file_uri( 'assets/js/accessibility.js' ),
		array(),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'epu_enqueue_accessibility' );

function epu_skip_link() {
	echo '<a class="epu-skip-link" href="#main-content">' . esc_html__( 'Skip to content', 'erasmus-project-universal' ) . '</a>';
}
add_action( 'wp_body_open', 'epu_skip_link' );

/**
 * Use the project logo chosen in the assistant as the site logo when none is set in the Customizer.
 */
function epu_project_custom_logo( $value ) {
	if ( $value ) {
		return $value;
	}
	if ( function_exists( 'epc_get_settings' ) ) {
		$settings = epc_get_settings();
		if ( is_array( $settings ) && ! empty( $settings['project_logo_id'] ) ) {
			return absint( $settings['project_logo_id'] );
		}
	}
	return $value;
}
add_filter( 'theme_mod_custom_logo', 'epu_project_custom_logo' );

/**
 * Floating accessibility toolbar, same controls as the CRI theme.
 */
function epu_accessibility_toolbar() {
	?>
	<div class="epu-a11y" data-epu-a11y>
		<button type="button" class="a11y-toggle" aria-expanded="false" aria-controls="epu-a11y-panel" aria-label="<?php esc_attr_e( 'Accessibility tools', 'erasmus-project-universal' ); ?>" title="<?php esc_attr_e( 'Accessibility tools', 'erasmus-project-universal' ); ?>">
			<svg class="a11y-toggle__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<circle cx="13" cy="4.2" r="2" fill="currentColor"/>
				<path d="M13 7v5.7h4l2.4 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				<path d="M13 9.5h3.8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				<circle cx="9.7" cy="16.4" r="4.4" fill="none" stroke="currentColor" stroke-width="2"/>
			</svg>
		</button>
		<div class="a11y-panel" id="epu-a11y-panel" role="region" aria-labelledby="epu-a11y-panel-title" hidden>
			<div class="a11y-panel__head">
				<p class="a11y-panel__title" id="epu-a11y-panel-title"><?php esc_html_e( 'Accessibility', 'erasmus-project-universal' ); ?></p>
				<button type="button" class="a11y-close" data-epu-a11y-close aria-label="<?php esc_attr_e( 'Close accessibility tools', 'erasmus-project-universal' ); ?>" title="<?php esc_attr_e( 'Close', 'erasmus-project-universal' ); ?>"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="a11y-panel__group" role="group" aria-labelledby="epu-a11y-size-title">
				<p class="a11y-panel__label" id="epu-a11y-size-title"><?php esc_html_e( 'Text size', 'erasmus-project-universal' ); ?></p>
				<div class="a11y-panel__row">
					<button type="button" class="a11y-btn a11y-btn--icon" data-epu-text="down" aria-label="<?php esc_attr_e( 'Reduce text size', 'erasmus-project-universal' ); ?>" title="<?php esc_attr_e( 'Reduce text size', 'erasmus-project-universal' ); ?>">A&minus;</button>
					<output class="a11y-value" data-epu-text-value aria-live="polite" aria-label="<?php esc_attr_e( 'Text size', 'erasmus-project-universal' ); ?>">100 %</output>
					<button type="button" class="a11y-btn a11y-btn--icon" data-epu-text="up" aria-label="<?php esc_attr_e( 'Increase text size', 'erasmus-project-universal' ); ?>" title="<?php esc_attr_e( 'Increase text size', 'erasmus-project-universal' ); ?>">A+</button>
					<button type="button" class="a11y-btn a11y-btn--reset" data-epu-text="reset" title="<?php esc_attr_e( 'Reset text size to default', 'erasmus-project-universal' ); ?>"><?php esc_html_e( 'Reset', 'erasmus-project-universal' ); ?></button>
				</div>
			</div>
			<div class="a11y-panel__group" role="group" aria-labelledby="epu-a11y-display-title">
				<p class="a11y-panel__label" id="epu-a11y-display-title"><?php esc_html_e( 'Display', 'erasmus-project-universal' ); ?></p>
				<button type="button" class="a11y-btn a11y-btn--toggle" data-epu-contrast aria-pressed="false"><?php esc_html_e( 'High contrast', 'erasmus-project-universal' ); ?></button>
				<button type="button" class="a11y-btn a11y-btn--toggle" data-epu-links aria-pressed="false"><?php esc_html_e( 'Underline links', 'erasmus-project-universal' ); ?></button>
				<button type="button" class="a11y-btn a11y-btn--toggle" data-epu-motion aria-pressed="false"><?php esc_html_e( 'Reduce motion', 'erasmus-project-universal' ); ?></button>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'epu_accessibility_toolbar', 20 );

function epu_empty_companion_shortcode() {
	return '';
}
if ( ! shortcode_exists( 'epc_project_footer' ) ) {
	add_shortcode( 'epc_project_footer', 'epu_empty_companion_shortcode' );
}
if ( ! shortcode_exists( 'epc_language_switcher' ) ) {
	add_shortcode( 'epc_language_switcher', 'epu_empty_companion_shortcode' );
}
if ( ! shortcode_exists( 'epc_deliverable_license' ) ) {
	add_shortcode( 'epc_deliverable_license', 'epu_empty_companion_shortcode' );
}

function epu_no_results_shortcode() {
	return '<p>' . esc_html__( 'No items were found.', 'erasmus-project-universal' ) . '</p>';
}
add_shortcode( 'epu_no_results', 'epu_no_results_shortcode' );

function epu_search_form_shortcode() {
	return get_search_form( array( 'echo' => false ) );
}
add_shortcode( 'epu_search_form', 'epu_search_form_shortcode' );

function epu_not_found_shortcode() {
	return '<h1>' . esc_html__( 'Page not found', 'erasmus-project-universal' ) . '</h1><p>' . esc_html__( 'The page you requested could not be found. Try searching the website.', 'erasmus-project-universal' ) . '</p>' . epu_search_form_shortcode();
}
add_shortcode( 'epu_not_found', 'epu_not_found_shortcode' );


/**
 * Per-site CSS: child-theme file (optional) and Customizer textarea, loaded after theme + plugin palette.
 */
function epu_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'epu_site_css',
		array(
			'title'       => __( 'Erasmus Project site CSS', 'erasmus-project-universal' ),
			'description' => __( 'Optional CSS for this site only. It is loaded after the theme stylesheet and the plugin palette. Paste the contents of a CSS file or import one with @import.', 'erasmus-project-universal' ),
			'priority'    => 160,
		)
	);
	$wp_customize->add_setting(
		'epu_site_css',
		array(
			'default'           => '',
			'sanitize_callback' => 'epu_sanitize_site_css',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'epu_site_css',
		array(
			'label'       => __( 'Site CSS', 'erasmus-project-universal' ),
			'description' => __( 'Overrides palette, typography and layout for this site without editing the theme.', 'erasmus-project-universal' ),
			'section'     => 'epu_site_css',
			'type'        => 'textarea',
			'input_attrs' => array(
				'rows'        => 16,
				'spellcheck'  => 'false',
				'placeholder' => ":root { --epu-primary: #174A7E; }",
			),
		)
	);
}
add_action( 'customize_register', 'epu_customize_register' );

function epu_sanitize_site_css( $css ) {
	if ( ! is_string( $css ) ) {
		return '';
	}
	$css = wp_check_invalid_utf8( $css );
	$css = preg_replace( '/<\?(?:php)?|<\/?style\b/i', '', $css );
	return trim( (string) $css );
}

function epu_enqueue_site_css() {
	$dependencies = array( 'erasmus-project-universal-style' );
	if ( is_child_theme() && file_exists( get_stylesheet_directory() . '/assets/css/site.css' ) ) {
		wp_enqueue_style(
			'epu-site-css-file',
			get_stylesheet_directory_uri() . '/assets/css/site.css',
			$dependencies,
			(string) filemtime( get_stylesheet_directory() . '/assets/css/site.css' )
		);
		$dependencies[] = 'epu-site-css-file';
	}
	$css = epu_sanitize_site_css( get_theme_mod( 'epu_site_css', '' ) );
	if ( '' !== $css ) {
		wp_register_style( 'epu-site-css-inline', false, $dependencies, null );
		wp_enqueue_style( 'epu-site-css-inline' );
		wp_add_inline_style( 'epu-site-css-inline', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'epu_enqueue_site_css', 30 );

/**
 * Partner languages.
 */
function epu_get_partner_languages( $post_id ) {
	if ( function_exists( 'epc_get_partner_languages' ) ) {
		$languages = epc_get_partner_languages( $post_id );
		return is_array( $languages ) ? array_values( array_filter( $languages ) ) : array();
	}
	$languages = get_post_meta( $post_id, '_epc_partner_languages', true );
	if ( ( ! is_array( $languages ) || empty( $languages ) ) && function_exists( 'get_field' ) ) {
		$languages = get_field( 'partner_languages', $post_id );
	}
	if ( ! is_array( $languages ) ) {
		$languages = array();
	}
	return array_values( array_filter( array_map( 'sanitize_key', $languages ) ) );
}

function epu_language_label( $code ) {
	if ( function_exists( 'epc_language_label' ) ) {
		return epc_language_label( $code );
	}
	return strtoupper( (string) $code );
}

function epu_partner_languages_shortcode( $atts = array() ) {
	$atts    = shortcode_atts( array( 'post_id' => 0 ), $atts, 'epu_partner_languages' );
	$post_id = absint( $atts['post_id'] );
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	if ( ! $post_id || 'partner' !== get_post_type( $post_id ) ) {
		return '';
	}
	$languages = epu_get_partner_languages( $post_id );
	if ( empty( $languages ) ) {
		return '';
	}
	$html = '<ul class="epu-badges epu-language-badges" aria-label="' . esc_attr__( 'Partner languages', 'erasmus-project-universal' ) . '">';
	foreach ( $languages as $language ) {
		$html .= '<li class="epu-badge epu-language-badge">' . esc_html( epu_language_label( $language ) ) . '</li>';
	}
	$html .= '</ul>';
	return $html;
}
add_shortcode( 'epu_partner_languages', 'epu_partner_languages_shortcode' );

/**
 * Deliverable dates and featured media with a visual fallback.
 */
function epu_deliverable_start_date( $post_id ) {
	if ( function_exists( 'epc_deliverable_start_date' ) ) {
		return epc_deliverable_start_date( $post_id );
	}
	return (string) get_post_meta( $post_id, '_epc_start_date', true );
}

function epu_deliverable_end_date( $post_id ) {
	if ( function_exists( 'epc_deliverable_end_date' ) ) {
		return epc_deliverable_end_date( $post_id );
	}
	return (string) get_post_meta( $post_id, '_epc_end_date', true );
}

function epu_deliverable_period_shortcode( $atts = array() ) {
	$atts    = shortcode_atts( array( 'post_id' => 0 ), $atts, 'epu_deliverable_period' );
	$post_id = absint( $atts['post_id'] );
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	if ( ! $post_id || 'epc_deliverable' !== get_post_type( $post_id ) ) {
		return '';
	}
	$start = epu_deliverable_start_date( $post_id );
	$end   = epu_deliverable_end_date( $post_id );
	if ( ! $start && ! $end ) {
		return '';
	}
	$format = function ( $date ) {
		if ( ! $date ) {
			return '';
		}
		return mysql2date( get_option( 'date_format' ), $date );
	};
	$start_text = $format( $start );
	$end_text   = $format( $end );
	if ( $start_text && $end_text ) {
		/* translators: 1: start date, 2: end date. */
		$period = sprintf( _x( '%1$s â %2$s', 'deliverable date range', 'erasmus-project-universal' ), $start_text, $end_text );
	} else {
		$period = $start_text ? $start_text : $end_text;
	}
	return '<p class="epu-deliverable-period">' . esc_html( $period ) . '</p>';
}
add_shortcode( 'epu_deliverable_period', 'epu_deliverable_period_shortcode' );

function epu_deliverable_fallback_svg() {
	return '<svg class="epu-deliverable-media__icon" viewBox="0 0 64 64" aria-hidden="true" focusable="false"><path d="M16 8h21l11 11v37H16z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M37 8v11h11M23 31h18M23 39h18M23 47h12" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>';
}

function epu_deliverable_image_html( $post_id, $size = 'medium_large', $link = false ) {
	$post_id = absint( $post_id );
	if ( ! $post_id || 'epc_deliverable' !== get_post_type( $post_id ) ) {
		return '';
	}
	$title    = get_the_title( $post_id );
	$thumb_id = get_post_thumbnail_id( $post_id );
	if ( $thumb_id ) {
		$inner = wp_get_attachment_image(
			$thumb_id,
			$size,
			false,
			array(
				'class' => 'epu-deliverable-media__img',
				'alt'   => $title,
			)
		);
	} else {
		$inner = '<span class="epu-deliverable-media__fallback" aria-hidden="true">' . epu_deliverable_fallback_svg() . '</span>';
	}
	if ( $link ) {
		$attributes = ' class="epu-deliverable-media__link" href="' . esc_url( get_permalink( $post_id ) ) . '"';
		if ( ! $thumb_id ) {
			$attributes .= ' aria-label="' . esc_attr( $title ) . '"';
		}
		$inner = '<a' . $attributes . '>' . $inner . '</a>';
	}
	return '<figure class="wp-block-post-featured-image epu-deliverable-media">' . $inner . '</figure>';
}

function epu_deliverable_image_shortcode( $atts = array() ) {
	$atts    = shortcode_atts(
		array(
			'post_id' => 0,
			'size'    => 'medium_large',
			'link'    => '0',
		),
		$atts,
		'epu_deliverable_image'
	);
	$post_id = absint( $atts['post_id'] );
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$link = filter_var( $atts['link'], FILTER_VALIDATE_BOOLEAN );
	return epu_deliverable_image_html( $post_id, sanitize_key( $atts['size'] ), $link );
}
add_shortcode( 'epu_deliverable_image', 'epu_deliverable_image_shortcode' );

/**
 * CTA gallery of published deliverables. Featured images are used when present, otherwise a visual fallback.
 */
function epu_deliverables_cta_shortcode( $atts = array() ) {
	$atts  = shortcode_atts( array( 'limit' => 3 ), $atts, 'epu_deliverables_cta' );
	$limit = max( 1, min( 6, absint( $atts['limit'] ) ) );
	$query = new WP_Query(
		array(
			'post_type'           => 'epc_deliverable',
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( ! $query->have_posts() ) {
		return '<div class="epu-cta-media epu-cta-media--empty"><span class="epu-deliverable-media__fallback" aria-hidden="true">' . epu_deliverable_fallback_svg() . '</span></div>';
	}
	$html = '<div class="epu-cta-media">';
	foreach ( $query->posts as $deliverable ) {
		$html .= '<a class="epu-cta-media__item" href="' . esc_url( get_permalink( $deliverable ) ) . '">';
		$html .= epu_deliverable_image_html( $deliverable->ID, 'medium', false );
		$html .= '<span class="epu-cta-media__label">' . esc_html( get_the_title( $deliverable ) ) . '</span>';
		$html .= '</a>';
	}
	$html .= '</div>';
	wp_reset_postdata();
	return $html;
}
add_shortcode( 'epu_deliverables_cta', 'epu_deliverables_cta_shortcode' );

/**
 * Automatically enrich query cards with partner badges and deliverable media/period.
 */
function epu_append_card_details( $block_content, $block ) {
	if ( is_admin() || empty( $block['blockName'] ) || 'core/post-title' !== $block['blockName'] ) {
		return $block_content;
	}
	$post_id = get_the_ID();
	if ( ! $post_id || is_singular() ) {
		return $block_content;
	}
	$type = get_post_type( $post_id );
	if ( 'partner' === $type ) {
		$block_content .= epu_partner_languages_shortcode( array( 'post_id' => $post_id ) );
	} elseif ( 'epc_deliverable' === $type ) {
		if ( ( is_front_page() || is_search() ) && false === strpos( $block_content, 'epu-deliverable-media' ) ) {
			$block_content = epu_deliverable_image_html( $post_id, 'medium_large', true ) . $block_content;
		}
		$block_content .= epu_deliverable_period_shortcode( array( 'post_id' => $post_id ) );
		if ( function_exists( 'epc_deliverable_license_html' ) ) {
			$block_content .= epc_deliverable_license_html( $post_id );
		}
	}
	return $block_content;
}
add_filter( 'render_block', 'epu_append_card_details', 10, 2 );

function epu_deliverable_featured_image_fallback( $block_content, $block ) {
	if ( is_admin() || empty( $block['blockName'] ) || 'core/post-featured-image' !== $block['blockName'] ) {
		return $block_content;
	}
	$post_id = get_the_ID();
	if ( ! $post_id || 'epc_deliverable' !== get_post_type( $post_id ) ) {
		return $block_content;
	}
	if ( false === strpos( $block_content, '<img' ) ) {
		$link = ! empty( $block['attrs']['isLink'] );
		return epu_deliverable_image_html( $post_id, 'medium_large', $link );
	}
	return $block_content;
}
add_filter( 'render_block', 'epu_deliverable_featured_image_fallback', 10, 2 );


/**
 * Remove the Home link from the navigation block: only the header logo returns to the home page.
 */
function epu_remove_home_navigation_block( $block_content, $block ) {
	if ( is_admin() || empty( $block['blockName'] ) || 'core/navigation' !== $block['blockName'] || '' === trim( (string) $block_content ) ) {
		return $block_content;
	}
	$home = untrailingslashit( home_url() );
	if ( '' === $home ) {
		return $block_content;
	}
	$escaped = preg_quote( $home, '#' );
	$pattern = '#<li\b[^>]*class="[^"]*\bwp-block-navigation-item\b[^"]*"[^>]*>(?:(?!</li>).)*?<a\b[^>]*href="' . $escaped . '(?:/(?:[a-z]{2}(?:-[a-z]{2})?)?)?/?(?:\?[^"]*)?"[^>]*>.*?</a>(?:(?!</li>).)*?</li>#is';
	$filtered = preg_replace( $pattern, '', $block_content );
	return is_string( $filtered ) ? $filtered : $block_content;
}
add_filter( 'render_block', 'epu_remove_home_navigation_block', 20, 2 );

/**
 * Also remove the home item from classic menus when one is used.
 */
function epu_remove_home_navigation_items( $items ) {
	if ( is_admin() || ! is_array( $items ) ) {
		return $items;
	}
	$home_host = wp_parse_url( home_url(), PHP_URL_HOST );
	$home_path = untrailingslashit( (string) wp_parse_url( home_url(), PHP_URL_PATH ) );
	foreach ( $items as $key => $item ) {
		if ( empty( $item->url ) ) {
			continue;
		}
		$parts = wp_parse_url( $item->url );
		if ( empty( $parts['host'] ) || $parts['host'] !== $home_host ) {
			continue;
		}
		$path = untrailingslashit( isset( $parts['path'] ) ? (string) $parts['path'] : '' );
		if ( $path === $home_path ) {
			unset( $items[ $key ] );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'epu_remove_home_navigation_items', 10, 1 );

/**
 * Keep the site title as plain text so that only the logo links back to the home page.
 */
function epu_unlink_site_title( $block_content, $block ) {
	if ( is_admin() || empty( $block['blockName'] ) || 'core/site-title' !== $block['blockName'] || '' === trim( (string) $block_content ) ) {
		return $block_content;
	}
	$pattern = '#(<p\b[^>]*class="[^"]*\bwp-block-site-title\b[^"]*"[^>]*>\s*)<a\b[^>]*>(.*?)</a>(\s*</p>)#is';
	$filtered = preg_replace( $pattern, '$1$2$3', $block_content );
	return is_string( $filtered ) ? $filtered : $block_content;
}
add_filter( 'render_block', 'epu_unlink_site_title', 20, 2 );



/**
 * Animated counter compositions (progressive enhancement, respects reduced motion).
 */
function epu_enqueue_counters() {
	$theme = wp_get_theme();
	$version = $theme->get( 'Version' );
	$file = get_theme_file_path( 'assets/js/counters.js' );
	if ( is_readable( $file ) ) {
		wp_register_script( 'epu-counters', false, array(), $version, true );
		wp_enqueue_script( 'epu-counters' );
		wp_add_inline_script( 'epu-counters', (string) file_get_contents( $file ) );
		return;
	}
	wp_enqueue_script( 'epu-counters', get_theme_file_uri( 'assets/js/counters.js' ), array(), $version, true );
}
add_action( 'wp_enqueue_scripts', 'epu_enqueue_counters', 20 );

/**
 * Intro slider script: progressively enhances the cover-based slider
 * (arrows, dots, keyboard, swipe, autoplay with pause, reduced motion aware).
 */
function epu_enqueue_slider() {
	$theme   = wp_get_theme();
	$version = $theme->get( 'Version' );
	$file    = get_theme_file_path( 'assets/js/slider.js' );
	if ( is_readable( $file ) ) {
		wp_register_script( 'epu-slider', false, array(), $version, true );
		wp_enqueue_script( 'epu-slider' );
		wp_add_inline_script(
			'epu-slider',
			'window.epuSliderL10n = ' . wp_json_encode(
				array(
					'region' => __( 'Featured slides', 'erasmus-project-universal' ),
					'slide'  => __( 'Slide %1$d of %2$d', 'erasmus-project-universal' ),
					'prev'   => __( 'Previous slide', 'erasmus-project-universal' ),
					'next'   => __( 'Next slide', 'erasmus-project-universal' ),
					'goTo'   => __( 'Go to slide %d', 'erasmus-project-universal' ),
					'pause'  => __( 'Pause slideshow', 'erasmus-project-universal' ),
					'play'   => __( 'Play slideshow', 'erasmus-project-universal' ),
				)
			) . ';',
			'before'
		);
		wp_add_inline_script( 'epu-slider', (string) file_get_contents( $file ) );
		return;
	}
	wp_enqueue_script( 'epu-slider', get_theme_file_uri( 'assets/js/slider.js' ), array(), $version, true );
}
add_action( 'wp_enqueue_scripts', 'epu_enqueue_slider', 20 );
