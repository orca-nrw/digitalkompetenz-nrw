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

<!-- wp:social-links {"iconColor":"contrast","iconColorValue":"#363634","size":"has-normal-icon-size","className":"is-style-logos-only","layout":{"type":"flex"}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only">
<!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook","label":"<?php echo esc_attr__( 'Digitalkompetenz.nrw auf Facebook', 'dk-theme' ); ?>"} /-->
<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram","label":"<?php echo esc_attr__( 'Digitalkompetenz.nrw auf Instagram', 'dk-theme' ); ?>"} /-->
<!-- wp:social-link {"url":"https://www.linkedin.com/","service":"linkedin","label":"<?php echo esc_attr__( 'Digitalkompetenz.nrw auf LinkedIn', 'dk-theme' ); ?>"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:group -->

<!-- wp:navigation {"className":"dk-footer__links","overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Footer', 'dk-theme' ); ?>","layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"30px"}}} /-->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
