/**
 * Breadcrumbs block editor: previews the server-rendered Rank Math trail.
 *
 * Hand-authored without a build step so the parent keeps its Vite pipeline.
 * The trail is page data, not block content, so the block saves nothing.
 */
( function ( blocks, blockEditor, element, ServerSideRender ) {
	const el = element.createElement;

	blocks.registerBlockType( 'beanstalk/breadcrumbs', {
		edit( props ) {
			return el(
				'div',
				blockEditor.useBlockProps(),
				el( ServerSideRender, {
					block: 'beanstalk/breadcrumbs',
					attributes: props.attributes,
					skipBlockSupportAttributes: true,
					urlQueryArgs: props.context.postId
						? { post_id: props.context.postId }
						: {},
				} )
			);
		},
		save() {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.element,
	window.wp.serverSideRender
);
