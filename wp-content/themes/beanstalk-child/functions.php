<?php
/**
 * Beanstalk child theme functions.
 *
 * @package BeanstalkChild
 */

/**
 * Returns a cache-busting version for a child-theme asset.
 *
 * @param string $relative_path Asset path relative to the child-theme directory.
 * @return string
 */
function beanstalk_child_asset_version( $relative_path ) {
	$asset_path = get_stylesheet_directory() . $relative_path;

	return file_exists( $asset_path )
		? (string) filemtime( $asset_path )
		: wp_get_theme()->get( 'Version' );
}

require_once get_stylesheet_directory() . '/inc/ad-landing/bootstrap.php';
require_once get_stylesheet_directory() . '/inc/gravity-forms-attribution.php';
require_once get_stylesheet_directory() . '/inc/llms-txt.php';
require_once get_stylesheet_directory() . '/inc/schema.php';
require_once get_stylesheet_directory() . '/inc/referrals.php';

/**
 * Registers intermediate widths used by the site's responsive image layouts.
 *
 * The uncropped sizes retain each Media Library image's source aspect ratio and
 * automatically participate in WordPress-generated srcset attributes.
 *
 * @return void
 */
function white_oaks_register_responsive_image_sizes() {
	add_image_size( 'white-oaks-480', 480, 0, false );
	add_image_size( 'white-oaks-640', 640, 0, false );
}
add_action( 'after_setup_theme', 'white_oaks_register_responsive_image_sizes' );

/**
 * Adds the Privacy Policy link when a saved footer override is stale.
 *
 * @param string $block_content Rendered Group block markup.
 * @param array  $block         Parsed Group block.
 * @return string
 */
function white_oaks_render_footer_privacy_link( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if (
		! str_contains( $class_name, 'site-footer__brand' ) ||
		str_contains( $block_content, 'href="/privacy-policy/"' )
	) {
		return $block_content;
	}

	$closing_position = strrpos( $block_content, '</div>' );

	if ( false === $closing_position ) {
		return $block_content;
	}

	$privacy_link = '<p class="site-footer__privacy has-button-font-family has-b-6-font-size" style="margin-top:var(--wp--preset--spacing--24)"><a href="/privacy-policy/">Privacy Policy</a></p>';

	return substr_replace( $block_content, $privacy_link, $closing_position, 0 );
}
add_filter( 'render_block_core/group', 'white_oaks_render_footer_privacy_link', 10, 2 );

/**
 * Adds the fax number when a saved footer override is stale.
 *
 * @param string $block_content Rendered Group block markup.
 * @param array  $block         Parsed Group block.
 * @return string
 */
function white_oaks_render_footer_fax_number( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if (
		! str_contains( $class_name, 'site-footer__links' ) ||
		! str_contains( $block_content, 'mailto:info@whiteoaksmalldental.com' ) ||
		str_contains( $block_content, '(519) 686-5031' )
	) {
		return $block_content;
	}

	$closing_position = strrpos( $block_content, '</div>' );

	if ( false === $closing_position ) {
		return $block_content;
	}

	$fax_number = '<p>Fax: (519) 686-5031</p>';

	return substr_replace( $block_content, $fax_number, $closing_position, 0 );
}
add_filter( 'render_block_core/group', 'white_oaks_render_footer_fax_number', 10, 2 );

/**
 * Returns the decorative diagonal arrow used by actionable buttons.
 *
 * The path uses currentColor so every button style controls the icon colour.
 *
 * @return string Trusted inline SVG markup.
 */
function white_oaks_button_arrow_svg() {
	return '<svg class="button-arrow-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true" focusable="false"><path fill="currentColor" d="M3.335 9.789 2.29 8.74l4.76-4.764H3.455l.009-1.432h6.061v6.067H8.09l.009-3.592z"/></svg>';
}

/**
 * Replaces diagonal-arrow text in core Button output with the shared SVG.
 *
 * Saved block markup remains unchanged so Gutenberg validation is unaffected.
 *
 * @param string $block_content Rendered Button block markup.
 * @return string
 */
function white_oaks_render_button_arrow( $block_content ) {
	if ( ! str_contains( $block_content, '↗' ) ) {
		return $block_content;
	}

	$svg = white_oaks_button_arrow_svg();

	$block_content = str_replace( '<span aria-hidden="true">↗</span>', $svg, $block_content );

	return str_replace( '↗', $svg, $block_content );
}
add_filter( 'render_block_core/button', 'white_oaks_render_button_arrow' );

/**
 * Renders the clinic-gallery core Button links as semantic slider buttons.
 *
 * Gutenberg continues to save and validate native core Button markup while the
 * frontend receives the correct button semantics for an in-page interaction.
 *
 * @param string $block_content Rendered Button block markup.
 * @param array  $block         Parsed Button block.
 * @return string
 */
function white_oaks_render_clinic_gallery_control( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( ! str_contains( $class_name, 'clinic-gallery__control' ) ) {
		return $block_content;
	}

	$direction = str_contains( $class_name, 'clinic-gallery__control--previous' ) ? 'previous' : 'next';
	$label     = 'previous' === $direction ? 'Previous gallery image' : 'Next gallery image';
	$symbol    = 'previous' === $direction ? '←' : '→';
	$attribute = ' data-clinic-gallery-' . $direction;
	$classes   = esc_attr( $class_name );

	$block_content = preg_replace(
		'/<a\b[^>]*class="([^"]*)"[^>]*>/',
		'<button type="button" class="$1 ' . $classes . '" aria-label="' . esc_attr( $label ) . '"' . $attribute . '>',
		$block_content,
		1
	);

	$block_content = preg_replace( '/<\/a>/', '</button>', $block_content, 1 );

	return str_replace(
		'>' . $symbol . '</button>',
		'><span class="clinic-gallery__control-icon" aria-hidden="true">' . $symbol . '</span></button>',
		$block_content
	);
}
add_filter( 'render_block_core/button', 'white_oaks_render_clinic_gallery_control', 20, 2 );

/**
 * Defers inactive clinic-gallery images until a visitor requests each slide.
 *
 * Core Image blocks still generate the attachment dimensions and responsive
 * sources. This late content filter moves those requestable URLs to gallery-
 * specific data attributes after WordPress has finished enriching the image
 * markup, preventing the absolutely positioned inactive slides from all being
 * fetched as soon as the gallery approaches the viewport.
 *
 * @param string $content Filtered post content.
 * @return string
 */
function white_oaks_defer_clinic_gallery_images( $content ) {
	if ( ! str_contains( $content, 'clinic-gallery__slides' ) ) {
		return $content;
	}

	return preg_replace_callback(
		'/(<div\b[^>]*class="[^"]*\bclinic-gallery__slides\b[^"]*"[^>]*>)(.*?)(<\/div>)/s',
		static function ( $matches ) {
			$processor   = new WP_HTML_Tag_Processor( $matches[2] );
			$image_index = 0;

			while ( $processor->next_tag( 'img' ) ) {
				$src = $processor->get_attribute( 'src' );

				if ( ! is_string( $src ) || '' === $src ) {
					continue;
				}

				$processor->set_attribute( 'data-gallery-full-url', $src );

				if ( 0 === $image_index++ ) {
					continue;
				}

				$processor->set_attribute( 'data-gallery-url', $src );

				$srcset = $processor->get_attribute( 'srcset' );
				$sizes  = $processor->get_attribute( 'sizes' );

				if ( is_string( $srcset ) && '' !== $srcset ) {
					$processor->set_attribute( 'data-gallery-candidates', $srcset );
				}

				if ( is_string( $sizes ) && '' !== $sizes ) {
					$processor->set_attribute( 'data-gallery-display-sizes', $sizes );
				}

				$class_name = $processor->get_attribute( 'class' );

				if ( is_string( $class_name ) && preg_match( '/(?:^|\s)wp-image-\d+(?:\s|$)/', $class_name ) ) {
					$processor->set_attribute( 'data-gallery-image-class', $class_name );
					$class_name = trim( preg_replace( '/(?:^|\s)wp-image-\d+(?=\s|$)/', ' ', $class_name ) );

					if ( '' === $class_name ) {
						$processor->remove_attribute( 'class' );
					} else {
						$processor->set_attribute( 'class', $class_name );
					}
				}

				$processor->remove_attribute( 'srcset' );
				$processor->remove_attribute( 'sizes' );
				$processor->remove_attribute( 'src' );
			}

			return $matches[1] . $processor->get_updated_html() . $matches[3];
		},
		$content
	);
}
add_filter( 'the_content', 'white_oaks_defer_clinic_gallery_images', 20 );

/**
 * Replaces the emergency phone link's diagonal-arrow text with the shared SVG.
 *
 * @param string $block_content Rendered Paragraph block markup.
 * @param array  $block         Parsed Paragraph block.
 * @return string
 */
function white_oaks_render_emergency_phone_arrow( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( ! str_contains( $class_name, 'emergency-cta__phone' ) || ! str_contains( $block_content, '↗' ) ) {
		return $block_content;
	}

	$arrow_markup = '<span class="emergency-cta__phone-arrow" aria-hidden="true">' . white_oaks_button_arrow_svg() . '</span>';

	return str_replace( '<span class="emergency-cta__phone-arrow" aria-hidden="true">↗</span>', $arrow_markup, $block_content );
}
add_filter( 'render_block_core/paragraph', 'white_oaks_render_emergency_phone_arrow', 10, 2 );

/**
 * Makes the complete emergency call box the telephone link.
 *
 * The saved Group and Paragraph blocks remain unchanged so Gutenberg can keep
 * validating and editing their native markup.
 *
 * @param string $block_content Rendered Group block markup.
 * @param array  $block         Parsed Group block.
 * @return string
 */
function white_oaks_render_emergency_call_box_link( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( ! str_contains( $class_name, 'emergency-cta__call-box' ) ) {
		return $block_content;
	}

	if ( ! preg_match( '/<a\b[^>]*href="(tel:[^"]+)"[^>]*>/', $block_content, $phone_link ) ) {
		return $block_content;
	}

	$block_content = preg_replace( '/<a\b[^>]*href="tel:[^"]+"[^>]*>/', '', $block_content, 1 );
	$block_content = preg_replace( '/<\/a>/', '', $block_content, 1 );
	$block_content = preg_replace(
		'/^(\s*)<div\b/',
		'$1<a href="' . esc_attr( $phone_link[1] ) . '" aria-label="Call our care team at (519) 686-6200"',
		$block_content,
		1
	);

	return preg_replace( '/<\/div>\s*$/', '</a>', $block_content, 1 );
}
add_filter( 'render_block_core/group', 'white_oaks_render_emergency_call_box_link', 10, 2 );

/**
 * Renders Gravity Form 1 inside the Contact page's editable core Group shell.
 *
 * @param string $block_content Rendered Group block markup.
 * @param array  $block         Parsed Group block.
 * @return string
 */
function white_oaks_render_contact_form( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( ! str_contains( $class_name, 'contact-section__form-embed' ) || ! function_exists( 'gravity_form' ) ) {
		return $block_content;
	}

	ob_start();
	gravity_form( 1, false, false, false, null, true );
	$form = ob_get_clean();

	return preg_replace( '/(<div\b[^>]*contact-section__form-embed[^>]*>).*?(<\/div>)\s*$/s', '$1' . $form . '$2', $block_content, 1 );
}
add_filter( 'render_block_core/group', 'white_oaks_render_contact_form', 20, 2 );

/**
 * Disables Gravity Forms' frontend CSS in favour of the child theme's
 * content-aware forms component.
 */
add_filter( 'gform_disable_css', '__return_true' );

/**
 * Keeps non-indexed parent landing pages as plain-text breadcrumb labels.
 *
 * @param array $crumbs Rank Math breadcrumb items.
 * @return array
 */
function white_oaks_unlink_noindex_parent_breadcrumbs( $crumbs ) {
	$unlinked_paths = array(
		'/locations/',
		'/services/',
	);

	foreach ( $crumbs as &$crumb ) {
		if ( empty( $crumb[1] ) ) {
			continue;
		}

		$path = wp_parse_url( $crumb[1], PHP_URL_PATH );

		if ( in_array( trailingslashit( (string) $path ), $unlinked_paths, true ) ) {
			$crumb[1] = '';
		}
	}
	unset( $crumb );

	return $crumbs;
}
add_filter( 'rank_math/frontend/breadcrumb/items', 'white_oaks_unlink_noindex_parent_breadcrumbs' );

/**
 * Versions child-theme CSS and JavaScript URLs using each file's edit time.
 *
 * This also covers assets registered from block.json, whose metadata version
 * would otherwise remain fixed until it is manually updated.
 *
 * @param string $src Asset URL.
 * @return string
 */
function white_oaks_version_child_asset_url( $src ) {
	$theme_uri = trailingslashit( get_stylesheet_directory_uri() );

	if ( ! str_starts_with( $src, $theme_uri ) ) {
		return $src;
	}

	$url_without_query = strtok( $src, '?#' );
	$relative_path     = rawurldecode( substr( $url_without_query, strlen( $theme_uri ) ) );
	$asset_path        = get_stylesheet_directory() . '/' . $relative_path;

	if ( ! is_file( $asset_path ) ) {
		return $src;
	}

	return add_query_arg( 'ver', (string) filemtime( $asset_path ), remove_query_arg( 'ver', $src ) );
}
add_filter( 'style_loader_src', 'white_oaks_version_child_asset_url', 20 );
add_filter( 'script_loader_src', 'white_oaks_version_child_asset_url', 20 );
add_filter( 'script_module_loader_src', 'white_oaks_version_child_asset_url', 20 );

/**
 * Keeps the Service Tabs interaction module available before user input.
 *
 * WP Rocket's delay loader otherwise leaves every server-rendered tab panel
 * visible until an interaction occurs, which expands the component height.
 *
 * @param array<int, string> $excluded_scripts Delay JavaScript exclusions.
 * @return array<int, string>
 */
function white_oaks_exclude_service_tabs_from_delayed_javascript( $excluded_scripts ) {
	$excluded_scripts[] = '/blocks/service-tabs/build/view.min.js';

	return array_values( array_unique( $excluded_scripts ) );
}
add_filter( 'rocket_delay_js_exclusions', 'white_oaks_exclude_service_tabs_from_delayed_javascript' );

/**
 * Returns compiled component styles and the semantic classes that activate them.
 *
 * A component stylesheet is discovered automatically when its compiled filename
 * matches the component's root class. The compatibility map covers established
 * grouped stylesheets whose filename predates that convention.
 *
 * @return array<string, array{path:string, markers:array<int, string>}>
 */
function white_oaks_component_styles() {
	$build_directory  = get_stylesheet_directory() . '/assets/css/build/components';
	$styles           = array();
	$compatibility    = array(
		'home-sections' => array( 'meet-dentists', 'home-faqs', 'footer-cta' ),
		'forms'         => array( 'gravityforms/form', '[gravityform', 'contact-section__form-embed' ),
		// The bare slug would also match a link to /referrals/ in page content.
		'referrals'     => array( 'referrals__inner' ),
	);
	$component_assets = glob( $build_directory . '/*.min.css' );

	if ( false === $component_assets ) {
		$component_assets = array();
	}

	foreach ( $component_assets as $asset_path ) {
		$slug            = basename( $asset_path, '.min.css' );
		$styles[ $slug ] = array(
			'path'    => '/assets/css/build/components/' . basename( $asset_path ),
			'markers' => $compatibility[ $slug ] ?? array( $slug ),
		);
	}

	return $styles;
}

/**
 * Returns the saved block markup for the current frontend or editor page.
 *
 * @return string
 */
function white_oaks_current_page_content() {
	if ( is_admin() ) {
		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$post    = $post_id ? get_post( $post_id ) : null;

		return $post instanceof WP_Post ? $post->post_content : '';
	}

	$queried_object = get_queried_object();

	return $queried_object instanceof WP_Post ? $queried_object->post_content : '';
}

/**
 * Enqueues only the component styles represented in the current page markup.
 *
 * @param string $content      Saved block markup to inspect.
 * @param array  $dependencies Style handles that must load first.
 * @return array<int, string> Enqueued component handles.
 */
function white_oaks_enqueue_component_styles( $content, $dependencies = array() ) {
	$handles = array();

	if ( '' === $content ) {
		return $handles;
	}

	foreach ( white_oaks_component_styles() as $slug => $component ) {
		$required = false;

		foreach ( $component['markers'] as $marker ) {
			if ( str_contains( $content, $marker ) ) {
				$required = true;
				break;
			}
		}

		if ( ! $required ) {
			continue;
		}

		$handle = 'white-oaks-component-' . sanitize_key( $slug );
		wp_enqueue_style(
			$handle,
			get_stylesheet_directory_uri() . $component['path'],
			$dependencies,
			beanstalk_child_asset_version( $component['path'] )
		);
		$handles[] = $handle;
	}

	return $handles;
}

/**
 * Enqueues global child assets and content-aware component styles.
 *
 * @return void
 */
function beanstalk_child_enqueue_styles() {
	$content = white_oaks_current_page_content();

	// The external provider controls the Typekit stylesheet version.
	wp_enqueue_style(
		'white-oaks-adobe-fonts',
		'https://use.typekit.net/bax3ecf.css',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Versioned by the external provider.
	);

	wp_enqueue_style(
		'beanstalk-child',
		get_stylesheet_directory_uri() . '/assets/css/build/custom.min.css',
		array( 'beanstalk-custom' ),
		beanstalk_child_asset_version( '/assets/css/build/custom.min.css' )
	);

	wp_enqueue_style(
		'white-oaks-shared',
		get_stylesheet_directory_uri() . '/assets/css/build/shared.min.css',
		array( 'beanstalk-child' ),
		beanstalk_child_asset_version( '/assets/css/build/shared.min.css' )
	);

	white_oaks_enqueue_component_styles(
		$content,
		array( 'white-oaks-shared' )
	);

	if ( str_contains( $content, 'doctors-section' ) ) {
		wp_enqueue_script(
			'white-oaks-doctors-section',
			get_stylesheet_directory_uri() . '/assets/js/doctors-section.js',
			array(),
			beanstalk_child_asset_version( '/assets/js/doctors-section.js' ),
			true
		);
	}

	if ( str_contains( $content, 'clinic-gallery' ) ) {
		wp_enqueue_script(
			'white-oaks-clinic-gallery',
			get_stylesheet_directory_uri() . '/assets/js/clinic-gallery.js',
			array(),
			beanstalk_child_asset_version( '/assets/js/clinic-gallery.js' ),
			true
		);
	}

	if ( str_contains( $content, 'contact-section' ) ) {
		wp_enqueue_script(
			'white-oaks-contact-section',
			get_stylesheet_directory_uri() . '/assets/js/contact-section.js',
			array(),
			beanstalk_child_asset_version( '/assets/js/contact-section.js' ),
			true
		);
	}

	if ( is_front_page() ) {
		wp_enqueue_style(
			'white-oaks-home',
			get_stylesheet_directory_uri() . '/assets/css/build/home.min.css',
			array( 'white-oaks-shared' ),
			beanstalk_child_asset_version( '/assets/css/build/home.min.css' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'beanstalk_child_enqueue_styles', 20 );

/**
 * Loads Adobe Fonts CSS without blocking the initial render.
 *
 * @param string $html   Stylesheet HTML.
 * @param string $handle Stylesheet handle.
 * @return string
 */
function white_oaks_async_adobe_fonts( $html, $handle ) {
	if ( 'white-oaks-adobe-fonts' !== $handle ) {
		return $html;
	}

	$href = 'https://use.typekit.net/bax3ecf.css';

	return sprintf(
		'<link rel="preload" href="%1$s" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n" .
		'<noscript>%2$s</noscript>' . "\n",
		esc_url( $href ),
		$html
	);
}
add_filter( 'style_loader_tag', 'white_oaks_async_adobe_fonts', 10, 2 );

/**
 * Loads below-the-fold component CSS without blocking the initial render.
 *
 * Global, header, and homepage hero styles remain synchronous. These handles
 * style sections that begin below the initial mobile and desktop viewport.
 *
 * @param string $html   Stylesheet HTML.
 * @param string $handle Registered stylesheet handle.
 * @return string
 */
function white_oaks_async_below_fold_styles( $html, $handle ) {
	$async_handles = array(
		'white-oaks-service-tabs',
		'white-oaks-component-clinic-gallery',
		'white-oaks-component-experience-section',
		'white-oaks-component-home-sections',
	);

	if ( ! in_array( $handle, $async_handles, true ) ) {
		return $html;
	}

	$async_html = preg_replace(
		'/\smedia=(["\'])all\1/i',
		' media="print" onload="this.onload=null;this.media=\'all\'"',
		$html,
		1,
		$replacement_count
	);

	if ( 0 === $replacement_count ) {
		$async_html = preg_replace(
			'/<link\b([^>]*)>/',
			'<link$1 media="print" onload="this.onload=null;this.media=\'all\'">',
			$html,
			1
		);
	}

	if ( ! is_string( $async_html ) || $async_html === $html ) {
		return $html;
	}

	return $async_html . '<noscript>' . $html . '</noscript>';
}
add_filter( 'style_loader_tag', 'white_oaks_async_below_fold_styles', 15, 2 );

/**
 * Adds early connection hints for the approved external font provider.
 *
 * @param array  $urls          URLs queued for the relationship type.
 * @param string $relation_type Resource-hint relationship type.
 * @return array
 */
function white_oaks_font_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	$urls[] = array(
		'href'        => 'https://use.typekit.net',
		'crossorigin' => 'anonymous',
	);
	$urls[] = array(
		'href'        => 'https://p.typekit.net',
		'crossorigin' => 'anonymous',
	);
	return $urls;
}
add_filter( 'wp_resource_hints', 'white_oaks_font_resource_hints', 10, 2 );

/**
 * Supplies explicit loading attributes for selected Image blocks.
 *
 * WordPress cannot derive raster metadata from this sanitized SVG upload, so
 * add its approved 150:56 aspect ratio at render time without changing saved
 * block markup or Media Library data. Reception variants are deliberately
 * lazy because CSS chooses the appropriate one below the fold.
 *
 * @param string $block_content Rendered Image block markup.
 * @param array  $block         Parsed Image block.
 * @return string
 */
function white_oaks_image_loading_attributes( $block_content, $block ) {
	$attachment_id = (int) ( $block['attrs']['id'] ?? 0 );
	$class_name    = $block['attrs']['className'] ?? '';

	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $processor->next_tag( 'img' ) ) {
		return $block_content;
	}

	if ( 9 === $attachment_id ) {
		$processor->set_attribute( 'width', '150' );
		$processor->set_attribute( 'height', '56' );
		$processor->set_attribute( 'loading', str_contains( $class_name, 'site-footer__logo' ) ? 'lazy' : 'eager' );
	}

	if ( in_array( $attachment_id, array( 31, 32 ), true ) ) {
		$processor->set_attribute( 'loading', 'lazy' );
		$processor->set_attribute( 'sizes', '(max-width: 1024px) calc(100vw - 32px), 688px' );
	}

	if ( str_contains( $class_name, 'clinic-gallery__slide' ) ) {
		$processor->set_attribute( 'sizes', '(max-width: 374px) calc(100vw - 40px), (max-width: 1279px) calc(100vw - 48px), 1238px' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/image', 'white_oaks_image_loading_attributes', 10, 2 );

/**
 * Makes the homepage hero image's above-the-fold priority explicit.
 *
 * @param string $block_content Rendered Cover block markup.
 * @param array  $block         Parsed Cover block.
 * @return string
 */
function white_oaks_hero_cover_image_attributes( $block_content, $block ) {
	if ( 12 !== (int) ( $block['attrs']['id'] ?? 0 ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );
	if ( $processor->next_tag( 'img' ) ) {
		$processor->set_attribute( 'loading', 'eager' );
		$processor->set_attribute( 'fetchpriority', 'high' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/cover', 'white_oaks_hero_cover_image_attributes', 20, 2 );

/**
 * Suppresses the parent's unused Poppins request while preserving its handle
 * for dependency resolution.
 *
 * @param string $html   Stylesheet markup.
 * @param string $handle Registered stylesheet handle.
 * @return string
 */
function white_oaks_remove_unused_parent_font( $html, $handle ) {
	return 'beanstalk-google-fonts' === $handle ? '' : $html;
}
add_filter( 'style_loader_tag', 'white_oaks_remove_unused_parent_font', 20, 2 );

/**
 * Replaces the parent's Poppins editor stylesheet with the client fonts and
 * the child theme's editor-relevant styles.
 *
 * @return void
 */
function white_oaks_child_editor_styles() {
	$editor_assets = array(
		'/assets/css/build/custom.min.css',
		'/assets/css/build/shared.min.css',
	);

	remove_editor_styles();
	add_editor_style(
		array_merge(
			array(
				'https://use.typekit.net/bax3ecf.css',
				get_parent_theme_file_uri( 'assets/css/custom.css' ),
			),
			array_map(
				static function ( $relative_path ) {
					return add_query_arg(
						'ver',
						beanstalk_child_asset_version( $relative_path ),
						get_stylesheet_directory_uri() . $relative_path
					);
				},
				$editor_assets
			)
		)
	);
}
add_action( 'after_setup_theme', 'white_oaks_child_editor_styles', 20 );

/**
 * Loads content-aware component styles and homepage styles in the editor.
 *
 * @return void
 */
function white_oaks_editor_component_styles() {
	if ( ! is_admin() ) {
		return;
	}

	$post_id       = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$front_page_id = (int) get_option( 'page_on_front' );
	$content       = white_oaks_current_page_content();

	if ( ! $post_id ) {
		return;
	}

	white_oaks_enqueue_component_styles( $content, array( 'wp-edit-blocks' ) );

	if ( $post_id === $front_page_id ) {
		wp_enqueue_style(
			'white-oaks-home-editor',
			get_stylesheet_directory_uri() . '/assets/css/build/home.min.css',
			array( 'wp-edit-blocks' ),
			beanstalk_child_asset_version( '/assets/css/build/home.min.css' )
		);
	}
}
add_action( 'enqueue_block_assets', 'white_oaks_editor_component_styles' );

/**
 * Adds accurate responsive-image hints to the homepage experience cards.
 *
 * @param string $block_content Rendered Cover block markup.
 * @param array  $block         Parsed Cover block.
 * @return string
 */
function white_oaks_experience_cover_image_attributes( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( ! str_contains( $class_name, 'experience-card__media' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );

	if ( $processor->next_tag( 'IMG' ) ) {
		$processor->set_attribute( 'loading', 'lazy' );
		$processor->set_attribute(
			'sizes',
			'(max-width: 1024px) calc(100vw - 32px), (max-width: 1408px) calc((100vw - 208px) / 2), 600px'
		);
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/cover', 'white_oaks_experience_cover_image_attributes', 10, 2 );

/**
 * Adds responsive-image hints to the Meet Our Dentists portraits.
 *
 * @param string $block_content Rendered Cover block markup.
 * @param array  $block         Parsed Cover block.
 * @return string
 */
function white_oaks_team_cover_image_attributes( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( ! str_contains( $class_name, 'meet-dentists__media' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );

	if ( $processor->next_tag( 'IMG' ) ) {
		$processor->set_attribute( 'loading', 'lazy' );
		$processor->set_attribute(
			'sizes',
			'(max-width: 767px) calc(100vw - 32px), (max-width: 1024px) calc((100vw - 48px) / 2), (max-width: 1279px) calc((100vw - 80px) / 4), 292px'
		);
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/cover', 'white_oaks_team_cover_image_attributes', 11, 2 );

/**
 * Adds colour-scheme-aware browser favicons.
 *
 * The dark artwork is used on light browser chrome and the light artwork is
 * used on dark browser chrome. The saved WordPress Site Icon remains the
 * fallback for browsers that do not support media queries on icon links.
 *
 * @return void
 */
function white_oaks_add_browser_favicons() {
	$images_uri = get_stylesheet_directory_uri() . '/assets/images/';
	?>
	<link rel="icon" type="image/png" href="<?php echo esc_url( $images_uri . 'favicon-dark.png' ); ?>" media="(prefers-color-scheme: light)">
	<link rel="icon" type="image/png" href="<?php echo esc_url( $images_uri . 'favicon-light.png' ); ?>" media="(prefers-color-scheme: dark)">
	<?php
}
add_action( 'wp_head', 'white_oaks_add_browser_favicons', 100 );

require_once get_stylesheet_directory() . '/inc/blocks.php';

require_once get_stylesheet_directory() . '/inc/location-appointment-links.php';

/**
 * Identifies the legacy opening announcement for its tablet column layout.
 *
 * Saved content and other Columns blocks remain unchanged. The staging footer
 * already uses its separate responsive announcement component.
 *
 * @param string $block_content Rendered Columns block HTML.
 * @param array  $block         Parsed Columns block.
 * @return string
 */
function white_oaks_announcement_column_class( $block_content, $block ) {
	if ( 3 !== count( $block['innerBlocks'] ?? array() ) ||
		false === stripos( $block_content, 'Oaks Dental Wellness' ) ||
		false === stripos( $block_content, 'Join the Opening List' ) ||
		! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );
	if ( $processor->next_tag( 'DIV' ) ) {
		$processor->add_class( 'footer-announcement-columns' );
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/columns', 'white_oaks_announcement_column_class', 10, 2 );
