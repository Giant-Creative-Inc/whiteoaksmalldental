<?php
/**
 * Backport of the Beanstalk 1.4.1 Breadcrumbs block helpers.
 *
 * This site runs Beanstalk 1.1.0. The breadcrumb section below is copied
 * verbatim from Beanstalk 1.4.1 `inc/integrations/rank-math.php` (with
 * `blocks/breadcrumbs/`), so upgrading the parent replaces this file cleanly:
 * delete it and its require in functions.php when moving to 1.4.1 or later.
 *
 * @package Beanstalk
 */

if ( ! function_exists( 'beanstalk_rank_math_enabled' ) ) {
	/**
	 * Whether Rank Math is active (1.4's `beanstalk_integrations` switch is not backported).
	 *
	 * @param string $feature Unused feature key.
	 * @return bool
	 */
	function beanstalk_rank_math_enabled( $feature = '' ) {
		unset( $feature );
		return defined( 'RANK_MATH_VERSION' );
	}
}

/*
 * Breadcrumbs.
 *
 * The `beanstalk/breadcrumbs` block prints Rank Math's own trail, so the
 * visible crumbs and the BreadcrumbList schema always agree. An editorial
 * trail can be stored in `beanstalk_breadcrumb` post meta as
 * `array( 'trail' => array( array( 'page' => ID ), array( 'label' => …, 'url' => '/path/' ) ) )`.
 * Children adjust the printed crumbs, on the page and in the editor preview,
 * with the `beanstalk_breadcrumb_crumbs` filter.
 */

/**
 * A post's breadcrumb label: its Rank Math breadcrumb title, else its title.
 *
 * @param int $post_id Post.
 * @return string
 */
function beanstalk_breadcrumb_label( $post_id ) {
	$label = get_post_meta( $post_id, 'rank_math_breadcrumb_title', true );

	return $label ? $label : get_the_title( $post_id );
}

/**
 * Inserts a post's editorial trail between Home and the post crumb.
 *
 * A stored trail replaces everything between Home and the post, ancestors
 * included, on the page (where it also feeds Rank Math's schema) and in the
 * editor preview.
 *
 * @param array $crumbs  Crumbs: [label, url, …], Home first, post last.
 * @param int   $post_id Post being shown.
 * @return array
 */
function beanstalk_breadcrumb_trail( $crumbs, $post_id ) {
	if ( count( $crumbs ) < 2 || ! $post_id ) {
		return $crumbs;
	}

	$meta  = get_post_meta( $post_id, 'beanstalk_breadcrumb', true );
	$trail = array();

	foreach ( (array) ( is_array( $meta ) ? ( $meta['trail'] ?? array() ) : array() ) as $entry ) {
		if ( ! empty( $entry['page'] ) && 'publish' === get_post_status( (int) $entry['page'] ) ) {
			$trail[] = array( beanstalk_breadcrumb_label( (int) $entry['page'] ), get_permalink( (int) $entry['page'] ) );
		} elseif ( ! empty( $entry['label'] ) && ! empty( $entry['url'] ) ) {
			$trail[] = array( $entry['label'], home_url( $entry['url'] ) );
		}
	}

	/**
	 * Filters the crumbs inserted between Home and the current post.
	 *
	 * @param array $trail   Crumbs: [label, url].
	 * @param int   $post_id Post being shown.
	 */
	$trail = (array) apply_filters( 'beanstalk_breadcrumb_trail', $trail, $post_id );

	if ( ! $trail ) {
		return $crumbs;
	}

	return array_merge( array( $crumbs[0] ), $trail, array( end( $crumbs ) ) );
}

/**
 * Adds the editorial trail to Rank Math's crumbs, which also feed its schema.
 *
 * @param array $crumbs Rank Math crumbs: [label, url, hide_in_schema].
 * @return array
 */
function beanstalk_rank_math_breadcrumb_items( $crumbs ) {
	if ( ! beanstalk_rank_math_enabled() || ! is_singular() ) {
		return $crumbs;
	}

	return beanstalk_breadcrumb_trail( $crumbs, get_queried_object_id() );
}
add_filter( 'rank_math/frontend/breadcrumb/items', 'beanstalk_rank_math_breadcrumb_items' );

/**
 * Crumbs for the Breadcrumbs block.
 *
 * On the post itself this is Rank Math's trail (the one its schema prints).
 * Elsewhere, such as the editor preview, the same shape is built from the post
 * data: Home → published ancestors → post, or Home → stored trail → post.
 *
 * @param int $post_id Post being shown, or 0 outside singular views.
 * @return array Crumbs: [label, url].
 */
function beanstalk_breadcrumb_crumbs( $post_id ) {
	$rank_math = beanstalk_rank_math_enabled() && class_exists( '\\RankMath\\Frontend\\Breadcrumbs' ) ? \RankMath\Frontend\Breadcrumbs::get() : false;

	if ( $rank_math && ( ! $post_id || ( is_singular() && get_queried_object_id() === $post_id ) ) ) {
		$crumbs = $rank_math->get_crumbs();
	} else {
		$general = get_option( 'rank-math-options-general', array() );
		$home    = is_array( $general ) && ! empty( $general['breadcrumbs_home_label'] ) ? $general['breadcrumbs_home_label'] : __( 'Home', 'beanstalk' );
		$crumbs  = array( array( $home, home_url( '/' ) ) );

		if ( $post_id ) {
			foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $ancestor ) {
				if ( 'publish' === get_post_status( $ancestor ) ) {
					$crumbs[] = array( beanstalk_breadcrumb_label( $ancestor ), get_permalink( $ancestor ) );
				}
			}

			$crumbs[] = array( beanstalk_breadcrumb_label( $post_id ), get_permalink( $post_id ) );
		}

		$crumbs = beanstalk_breadcrumb_trail( $crumbs, $post_id );
	}

	/**
	 * Filters the crumbs the Breadcrumbs block prints, on the page and in the
	 * editor preview alike.
	 *
	 * Rank Math's `rank_math/frontend/breadcrumb/items` filter also changes its
	 * schema but runs only on the page; mirror such changes here so the editor
	 * preview matches. A crumb with an empty URL prints as plain text.
	 *
	 * @param array $crumbs  Crumbs: [label, url], Home first, post last.
	 * @param int   $post_id Post being shown, or 0 outside singular views.
	 */
	return (array) apply_filters( 'beanstalk_breadcrumb_crumbs', $crumbs, $post_id );
}

/**
 * Accessible breadcrumb list: site-relative links, current item as text.
 *
 * @param array  $crumbs             Crumbs: [label, url].
 * @param string $wrapper_attributes Block wrapper attributes.
 * @return string
 */
function beanstalk_breadcrumb_markup( $crumbs, $wrapper_attributes = '' ) {
	$crumbs = array_values( $crumbs );

	if ( ! $crumbs ) {
		return '';
	}

	$items = array();
	$last  = count( $crumbs ) - 1;

	foreach ( $crumbs as $index => $crumb ) {
		if ( $index === $last || empty( $crumb[1] ) ) {
			$items[] = sprintf( '<li%s>%s</li>', $index === $last ? ' aria-current="page"' : '', esc_html( wp_strip_all_tags( $crumb[0] ) ) );
			continue;
		}

		$url     = wp_make_link_relative( $crumb[1] );
		$items[] = sprintf( '<li><a href="%s">%s</a></li>', esc_url( '' === $url ? '/' : $url ), esc_html( wp_strip_all_tags( $crumb[0] ) ) );
	}

	return sprintf(
		'<nav %1$s aria-label="%2$s"><ol>%3$s</ol></nav>',
		$wrapper_attributes,
		esc_attr__( 'Breadcrumb', 'beanstalk' ),
		implode( '', $items )
	);
}

/**
 * Registers the Breadcrumbs block.
 *
 * @return void
 */
function beanstalk_register_breadcrumbs_block() {
	register_block_type( get_template_directory() . '/blocks/breadcrumbs' );
}
add_action( 'init', 'beanstalk_register_breadcrumbs_block' );
