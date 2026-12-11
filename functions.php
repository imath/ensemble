<?php
/**
 * Ensemble functions and definitions
 *
 * @package /ensemble
 *
 * @since 1.0.0
 */

if ( ! function_exists( 'ensemble_setup' ) ) {
	/**
	 * Set-up Ensemble theme support.
	 *
	 * @since 1.0.0
	 */
	function ensemble_setup() {
		add_theme_support( 'wp-block-styles' );

		// Use specific post formats.
		add_theme_support( 'post-formats', array( 'link', 'status' ) );

		// Use specific thumbnail size.
		set_post_thumbnail_size( 800, 400, true );

		// Enqueue editor styles.
		add_editor_style( 'style.css' );

		// Translations.
		load_theme_textdomain( 'ensemble', get_theme_file_path( '/languages' ) );
	}
}
add_action( 'after_setup_theme', 'ensemble_setup' );

/**
 * Enqueue the style.css file.
 *
 * @since 1.0.0
 */
function ensemble_enqueue_styles() {
	wp_enqueue_style(
		'ensemble',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'ensemble_enqueue_styles' );

/**
 * Workaround to customize the post content's more link.
 *
 * @todo Check why the `wp:post-content` block does not include an attribute to
 *       customize the post content's more link.
 *
 * @since 1.0.0
 *
 * @return string The customized post content's more link.
 */
function ensemble_content_more_link() {
	return sprintf(
		'<p class="ensemble-more-link">
			<a href="%1$s" class="more-link">%2$s &rarr;</a>
		</p>',
		esc_url( get_the_permalink() ),
		sprintf(
			wp_kses(
				/* translators: %s: Name of current post. Only visible to screen readers */
				__( 'Poursuivre la lecture<span class="screen-reader-text"> de "%s"</span>', 'ensemble' ),
				array(
					'span' => array(
						'class' => array(),
					),
				)
			),
			esc_html( get_the_title() )
		)
	);
}
add_filter( 'the_content_more_link', 'ensemble_content_more_link', 10, 0 );

/**
 * Workaround to make sure query pagination labels are translated.
 *
 * This function hooks `render_block_context` to transport the `core/query-pagination` block
 * context inside the 'ensemble/pagination' pattern so that the `core/query-pagination-previous`
 * & the `core/query-pagination-next` blocks can use it.
 *
 * @since 1.0.0
 *
 * @param array         $context      Default context.
 * @param array         $parsed_block Block being rendered, filtered by `render_block_data`.
 * @param WP_Block|null $parent_block If this is a nested block, a reference to the parent block.
 * @return string The customized post content's more link.
 */
function ensemble_render_query_pagination_block_context( $context, $parsed_block, $parent_block ) {
	static $pagination_context = array();

	if ( isset( $parsed_block['blockName'], $parsed_block['attrs']['slug'], $parent_block->context ) && 'core/pattern' === $parsed_block['blockName'] && 'ensemble/pagination' === $parsed_block['attrs']['slug'] ) {
		$pagination_context = $parent_block->context;

		if ( isset( $parent_block->attributes['paginationArrow'] ) ) {
			$pagination_context['paginationArrow'] = $parent_block->attributes['paginationArrow'];
		}
	} elseif ( $pagination_context && isset( $parsed_block['blockName'] ) ) {
		if ( 'core/query-pagination-next' === $parsed_block['blockName'] || 'core/query-pagination-previous' === $parsed_block['blockName'] ) {
			$context = $pagination_context;
		} else {
			$pagination_context = array();
		}
	}

	return $context;
}
add_filter( 'render_block_context', 'ensemble_render_query_pagination_block_context', 10, 3 );
