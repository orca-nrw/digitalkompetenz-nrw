<?php
/**
 * Title: DigitalCheck.nrw Hinweis
 * Slug: dk-theme/digitalcheck-cta
 * Categories: dk-sections
 * Keywords: digitalcheck, hinweis, cross-link
 * Description: White card inside the grey band pointing to the sister offering DigitalCheck.nrw.
 * Viewport Width: 1400
 */

$dk_logo = get_theme_file_uri( 'assets/images/logo-digitalcheck-nrw.webp' );
?>
<!-- wp:group {"align":"full","className":"dk-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-band">

	<!-- wp:group {"className":"dk-digitalcheck","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-digitalcheck">

		<!-- wp:image {"sizeSlug":"large"} -->
		<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $dk_logo ); ?>" alt="<?php echo esc_attr__( 'Logo DigitalCheck NRW — Digital weiterwissen.', 'dk-theme' ); ?>"/></figure>
		<!-- /wp:image -->

		<!-- wp:group {"className":"dk-digitalcheck__text","layout":{"type":"default"}} -->
		<div class="wp-block-group dk-digitalcheck__text">

			<!-- wp:heading {"level":2,"className":"dk-digitalcheck__title"} -->
			<h2 class="wp-block-heading dk-digitalcheck__title"><?php echo esc_html__( 'Sie möchten Ihre digitalen Kompetenzen außerhalb des Hochschulkontextes testen?', 'dk-theme' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php printf( esc_html__( 'Dann schauen Sie beim %s vorbei.', 'dk-theme' ), '<strong>Digitalcheck.nrw</strong>' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://www.digitalcheck.nrw/" title="<?php echo esc_attr__( 'Öffnet die Website digitalcheck.nrw', 'dk-theme' ); ?>"><?php echo esc_html__( 'Zum DigitalCheck', 'dk-theme' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
