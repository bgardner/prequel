<?php
/**
 * Title: Comments
 * Slug: prequel/comments
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"section","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:comments -->
	<div class="wp-block-comments">
		<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
		<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)">
			<!-- wp:comments-title /-->
			<!-- wp:comment-template -->
				<!-- wp:group {"tagName":"article","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
				<article class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--40)">
					<!-- wp:group {"tagName":"header","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<header class="wp-block-group">
						<!-- wp:avatar {"size":48} /-->
						<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"fontSize":"x-small","layout":{"type":"default"}} -->
						<div class="wp-block-group has-x-small-font-size">
							<!-- wp:comment-author-name /-->
							<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex"}} -->
							<div class="wp-block-group">
								<!-- wp:comment-date /-->
								<!-- wp:comment-edit-link /-->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:group -->
					</header>
					<!-- /wp:group -->
					<!-- wp:comment-content /-->
					<!-- wp:comment-reply-link /-->
				</article>
				<!-- /wp:group -->
			<!-- /wp:comment-template -->
			<!-- wp:comments-pagination -->
				<!-- wp:comments-pagination-previous /-->
				<!-- wp:comments-pagination-numbers /-->
				<!-- wp:comments-pagination-next /-->
			<!-- /wp:comments-pagination -->
		</div>
		<!-- /wp:group -->
		<!-- wp:post-comments-form /-->
	</div>
	<!-- /wp:comments -->
</section>
<!-- /wp:group -->
