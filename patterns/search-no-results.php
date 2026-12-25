<?php
/**
 * Title: Search no-results Ensemble
 * Slug: ensemble/search-no-results
 * Inserter: no
 *
 * @package /ensemble/patterns
 *
 * @since 1.0.0
 */
?>
<!-- wp:heading {"level":3} -->
<h3><?php esc_html_e( 'Ouch, nothing there !', 'ensemble' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'We couldn’t find what you are looking for. Please use the form below to try a new search with different keywords.', 'Message to convey that a webpage could not be found', 'ensemble' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:pattern {"slug":"ensemble/search-form"} /-->
