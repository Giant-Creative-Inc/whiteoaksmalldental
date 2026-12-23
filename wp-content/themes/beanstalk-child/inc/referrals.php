<?php
/**
 * Referral pages.
 *
 * @package BeanstalkChild
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sends the empty /referrals/ parent page to the General Patient Referral page.
 *
 * /referrals/ only groups the referral types (General, CBCT) and was the
 * original single referral page's URL. It redirects while it has no content
 * and the general page is published, so filling the parent in later (or an
 * environment without the child page) turns the redirect off by itself.
 * The query string is kept so tracking parameters survive.
 *
 * @return void
 */
function white_oaks_redirect_referrals_parent() {
	if ( ! is_page( 'referrals' ) || is_preview() ) {
		return;
	}
	$parent = get_queried_object();
	if ( ! $parent instanceof WP_Post || $parent->post_parent || '' !== trim( $parent->post_content ) ) {
		return;
	}
	$general = get_page_by_path( 'referrals/general-patient-referral' );
	if ( ! $general || 'publish' !== $general->post_status ) {
		return;
	}
	$target = get_permalink( $general );
	$query  = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_QUERY );
	if ( $query ) {
		$target .= '?' . $query;
	}
	if ( wp_safe_redirect( $target, 301, 'White Oaks referrals' ) ) {
		exit;
	}
}
add_action( 'template_redirect', 'white_oaks_redirect_referrals_parent', 9 );
