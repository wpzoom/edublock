<?php
/**
 * Title: Call-to-action with text, button
 * Slug: edublock/general-cta-button
 * Categories: edublock-general
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:spacer {"height":"151px"} -->
<div style="height:151px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"86%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:86%"><!-- wp:heading {"textAlign":"left","textColor":"white","fontSize":"max-48"} -->
<h2 class="has-text-align-left has-white-color has-text-color has-max-48-font-size"><?php /* translators: %s: line break tag. */ printf( esc_html__( 'Ready to enroll in %sour University?', 'edublock' ), '<br>' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"14%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:14%"><!-- wp:buttons {"className":"wpz-alt-button","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-buttons wpz-alt-button"><!-- wp:button {"align":"right","style":{"border":{"radius":"4px"}},"className":"wpz-alt-button"} -->
<div class="wp-block-button alignright wpz-alt-button"><a class="wp-block-button__link wp-element-button" style="border-radius:4px"><?php echo esc_html__( 'Get in touch', 'edublock' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:spacer {"height":"152px"} -->
<div style="height:152px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->