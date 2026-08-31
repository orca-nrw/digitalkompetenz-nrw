<?php
/**
 * Title: Footer
 * Slug: dk-theme/footer
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"dk-footer","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-footer">
<!-- wp:group {"className":"dk-footer__inner","layout":{"type":"default"}} -->
<div class="wp-block-group dk-footer__inner">

<!-- wp:site-logo {"width":168} /-->

<!-- wp:group {"className":"dk-footer__social","layout":{"type":"default"}} -->
<div class="wp-block-group dk-footer__social">
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Folge uns auf', 'dk-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:template-part {"slug":"social","tagName":"div","className":"dk-footer__social-icons"} /-->
</div>
<!-- /wp:group -->

<!-- wp:dk/menu {"location":"footer","className":"dk-footer__links"} /-->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
