<?php
/**
 * Breadcrumbs block: Rank Math's trail as an accessible list.
 *
 * @package Beanstalk
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$beanstalk_crumb_post = (int) ( $block->context['postId'] ?? 0 );

if ( ! $beanstalk_crumb_post && is_singular() ) {
	$beanstalk_crumb_post = (int) get_queried_object_id();
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Labels and URLs are escaped by the markup helper; wrapper attributes come from core.
echo beanstalk_breadcrumb_markup( beanstalk_breadcrumb_crumbs( $beanstalk_crumb_post ), get_block_wrapper_attributes( array( 'class' => 'beanstalk-breadcrumbs' ) ) );
