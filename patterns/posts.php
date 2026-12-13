<?php
/**
 * Title: Posts
 * Slug: prequel/posts
 * Inserter: no
 */
?>
<!-- wp:query {"queryId":0,"query":{"inherit":true},"layout":{"type":"constrained"}} -->
<div class="wp-block-query">
	<!-- wp:post-template -->
		<!-- wp:group {"tagName":"article","layout":{"type":"default"}} -->
		<article class="wp-block-group">
			<!-- wp:group {"tagName":"header","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"constrained"}} -->
			<header class="wp-block-group">
				<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"large"} /-->
				<!-- wp:pattern {"slug":"prequel/post-meta"} /-->
			</header>
			<!-- /wp:group -->
			<!-- wp:post-excerpt <?php echo serialize_block_attributes( [
				'moreText' => __( 'Read more', 'prequel' ),
			] ); ?> /-->
		</article>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
	<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
		<!-- wp:query-pagination-previous /-->
		<!-- wp:query-pagination-next /-->
	<!-- /wp:query-pagination -->
	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'No results found.', 'prequel' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->