<?php
/**
 * Title: Header
 * Slug: dk-theme/header
 * Inserter: no
 */

$dk_logo = get_theme_file_uri( 'assets/images/logo-dknrw-claim.svg' );
?>
<!-- wp:group {"align":"full","className":"dk-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-header">
<!-- wp:group {"className":"dk-header__inner","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group dk-header__inner">
<!-- wp:image {"linkDestination":"custom","className":"dk-header__logo"} -->
<figure class="wp-block-image dk-header__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( $dk_logo ); ?>" alt="<?php echo esc_attr__( 'Digitalkompetenz.nrw – zur Startseite', 'dk-theme' ); ?>"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"dk-header__nav","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group dk-header__nav">
<!-- wp:dk/menu {"location":"primary"} /-->

<!-- wp:polylang/language-switcher {"dropdown":true,"showNames":true,"showFlags":false,"forceHome":false,"hideCurrent":false,"hideIfNoTranslation":false,"className":"dk-lang-switcher"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
