<?php
/**
 * Title: CTA-Banner
 * Slug: dk-theme/cta
 * Categories: dk-sections
 * Keywords: cta, banner, abschluss, aufruf
 * Description: Full-bleed closing banner over a photo with a centred heading, lead and the two primary calls to action.
 * Viewport Width: 1400
 */

$dk_cta_bg = get_theme_file_uri( 'assets/images/hero-bg.webp' );
?>
<!-- wp:group {"align":"full","className":"dk-cta dk-on-dark","style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( $dk_cta_bg ); ?>","source":"file"}},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}},"color":{"text":"#ffffff"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-cta dk-on-dark has-text-color" style="color:#ffffff;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:group {"className":"dk-cta__text","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-cta__text">

		<!-- wp:heading {"textAlign":"center","level":2,"style":{"color":{"text":"#ffffff"}},"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-text-align-center has-text-color has-xx-large-font-size" style="color:#ffffff"><?php echo esc_html__( 'Digital weiterkommen', 'dk-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","style":{"color":{"text":"#ffffff"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
		<p class="has-text-align-center has-text-color" style="color:#ffffff;margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Digitalkompetenz.nrw ist Ihr persönlicher Einstieg in digitale Weiterbildung rund um die Hochschule. Kostenlos, praxisnah, direkt anwendbar.', 'dk-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"24px"}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
			<!-- wp:button {"className":"is-style-light"} -->
			<div class="wp-block-button is-style-light"><a class="wp-block-button__link wp-element-button" href="https://digitalkompetenz.nrw/moodle/mod/testmaker5/view.php/3/" title="<?php echo esc_attr__( 'Öffnet den Kompetenz-Check auf digitalkompetenz.nrw', 'dk-theme' ); ?>"><?php echo esc_html__( 'Kompetenz-Check starten', 'dk-theme' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline-light"} -->
			<div class="wp-block-button is-style-outline-light"><a class="wp-block-button__link wp-element-button" href="https://digitalkompetenz.nrw/einstellungen" title="<?php echo esc_attr__( 'Öffnet den Weiterbildungskatalog auf digitalkompetenz.nrw', 'dk-theme' ); ?>"><?php echo esc_html__( 'Zum Weiterbildungskatalog', 'dk-theme' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
