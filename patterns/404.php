<?php
/**
 * Title: 404 page
 * Slug: prequel/404
 * Inserter: no
 */
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Page not found', 'prequel' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'The page you are looking for does not exist or is no longer available. Try searching below.', 'prequel' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search <?php echo serialize_block_attributes( [
	'label'      => __( 'Search', 'prequel' ),
	'showLabel'  => false,
	'buttonText' => __( 'Search', 'prequel' ),
] ); ?> /-->
