<?php
/**
 * Title: 404
 * Slug: elisen-spa/404
 * Categories: text
 * Inserter: no
 *
 * @package elisen-spa
 * @since 1.0.0
 */

?>

<!-- wp:group {"tagName":"main","metadata":{"patternName":"elisen-spa/404","name":"404","categories":["text"]},"style":{"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0)"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/header-image.jpg' ) ); ?>","dimRatio":60,"overlayColor":"black","isUserOverlayColor":true,"minHeight":650,"align":"full","style":{"spacing":{"blockGap":"0","padding":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"750px"}} -->
<div class="wp-block-cover alignfull" style="padding-top:0;padding-bottom:0;min-height:650px"><img class="wp-block-cover__image-background " alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/header-image.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'Page not found', 'elisen-spa' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:spacer {"height":"40px"} -->
<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'elisen-spa' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","buttonUseIcon":true} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></main>
<!-- /wp:group -->