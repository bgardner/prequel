<?php
/**
 * Title: Post terms
 * Slug: prequel/post-terms
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"footer","style":{"spacing":{"blockGap":"0"}},"fontSize":"x-small","layout":{"type":"constrained"}} -->
<footer class="wp-block-group has-x-small-font-size">
	<!-- wp:post-terms <?php echo serialize_block_attributes( [
		'term'   => 'category',
		'prefix' => __( 'In:', 'prequel' ) . ' ',
	] ); ?> /-->
	<!-- wp:post-terms <?php echo serialize_block_attributes( [
		'term'   => 'post_tag',
		'prefix' => __( 'Tags:', 'prequel' ) . ' ',
	] ); ?> /-->
</footer>
<!-- /wp:group -->
