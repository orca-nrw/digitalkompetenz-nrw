<?php
/**
 * Title: Weitere Projektpartner
 * Slug: dk-theme/project-partners
 * Categories: dk-sections
 * Keywords: partner, orca, projektpartner
 * Description: Single inline row listing further project partners next to a short label.
 * Viewport Width: 1400
 */

$dk_logo = get_theme_file_uri( 'assets/images/logo-orca-nrw.webp' );
?>
<!-- wp:group {"align":"full","className":"dk-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-band">

	<!-- wp:group {"className":"dk-partners","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-partners">

		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Weitere Projektpartner:', 'dk-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:image {"sizeSlug":"large"} -->
		<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $dk_logo ); ?>" alt="<?php echo esc_attr__( 'Logo ORCA.nrw', 'dk-theme' ); ?>"/></figure>
		<!-- /wp:image -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
