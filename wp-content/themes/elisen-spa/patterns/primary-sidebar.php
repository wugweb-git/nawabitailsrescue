<?php
 /**
  * Title: Primary Sidebar
  * Slug: elisen-spa/primary-sidebar
  * Categories: posts
  */
?>

<!-- wp:group {"metadata":{"patternName":"elisen-spa/primary-sidebar","name":"Primary Sidebar","categories":["posts"]},"className":"is-style-default","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"backgroundColor":"base"} -->
<div class="wp-block-group is-style-default has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"style":{"typography":{"textAlign":"left","fontStyle":"normal","fontWeight":"500"}}} -->
<h2 class="wp-block-heading has-text-align-left" style="font-style:normal;font-weight:500"><?php esc_html_e( 'Search', 'elisen-spa' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search"} /-->

<!-- wp:heading {"style":{"typography":{"textAlign":"left","fontStyle":"normal","fontWeight":"500"}}} -->
<h2 class="wp-block-heading has-text-align-left" style="font-style:normal;font-weight:500"><?php esc_html_e( 'Latest posts', 'elisen-spa' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"featuredImageAlign":"left","featuredImageSizeWidth":75,"featuredImageSizeHeight":75,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}}} /-->

<!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}}} -->
<h2 class="wp-block-heading" style="font-style:normal;font-weight:500"><?php esc_html_e( 'Categories', 'elisen-spa' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:categories /--></div>
<!-- /wp:group -->
