<?php
/**
 * Title: Footer
 * Slug: prequel/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0px"},"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"fontSize":"x-small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-x-small-font-size" style="margin-top:0px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph -->
		<p><?php
			printf(
				/* translators: 1: Copyright year, 2: Site name. */
				esc_html__( '© %1$s %2$s', 'prequel' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
		?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph -->
		<p><a href="https://briangardner.com/prequel/"><?php esc_html_e( 'Built with Prequel', 'prequel' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
